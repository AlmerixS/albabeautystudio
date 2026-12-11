<?php

namespace App\Services;

use App\Models\CompraDetalle;
use App\Models\Producto;
use App\Models\Venta;
use DomainException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/*
|--------------------------------------------------------------------------
| Ventas
|--------------------------------------------------------------------------
|
| Regla de precios (un mismo producto puede venir de varios viajes):
|
|   PRECIO  → se cobra el precio actual: el precio sugerido del viaje MÁS
|             RECIENTE en que se compró el producto. Se puede cambiar en
|             cada venta (rebaja, redondeo...).
|
|   COSTO   → las unidades salen primero del viaje MÁS ANTIGUO que aún
|             tiene existencia (PEPS / FIFO). Cada unidad se descuenta con
|             el costo real que tuvo, así la utilidad es exacta.
*/
class VentaService
{
    /*
     * Lote (producto dentro de un viaje) más reciente de cada producto.
     *
     * @return Collection<int, CompraDetalle> indexado por producto_id
     */
    public function lotesMasRecientes(array $productoIds): Collection
    {
        return CompraDetalle::query()
            ->join('compras', 'compras.id', '=', 'compra_detalles.compra_id')
            ->whereIn('compra_detalles.producto_id', $productoIds)
            ->orderByDesc('compras.fecha')
            ->orderByDesc('compra_detalles.id')
            ->select('compra_detalles.*', 'compras.nombre as viaje_nombre', 'compras.fecha as viaje_fecha')
            ->get()
            ->unique('producto_id')
            ->keyBy('producto_id');
    }

    public function precioActual(Producto $producto): ?float
    {
        $lote = $this->lotesMasRecientes([$producto->id])->get($producto->id);

        return $lote ? (float) $lote->precio_venta : null;
    }

    /*
     * Lotes con existencia de un producto, del viaje más antiguo al más reciente.
     */
    public function lotesDisponibles(int $productoId, bool $bloquear = false): Collection
    {
        $consulta = CompraDetalle::query()
            ->join('compras', 'compras.id', '=', 'compra_detalles.compra_id')
            ->where('compra_detalles.producto_id', $productoId)
            ->where('compra_detalles.existencia', '>', 0)
            ->orderBy('compras.fecha')
            ->orderBy('compra_detalles.id')
            ->select('compra_detalles.*');

        if ($bloquear) {
            $consulta->lockForUpdate();
        }

        return $consulta->get();
    }

    /*
     * Registra la venta, descuenta el inventario y guarda de qué viaje
     * salió cada unidad.
     *
     * $datos: fecha, cliente_id, cliente_nombre, forma_pago, referencia_pago,
     *         monto_recibido, descuento, observaciones,
     *         lineas: [ [producto_id, cantidad, precio_unitario], ... ]
     */
    public function registrar(array $datos, ?int $userId): Venta
    {
        return DB::transaction(function () use ($datos, $userId) {
            $lineas = collect($datos['lineas']);

            if ($lineas->pluck('producto_id')->duplicates()->isNotEmpty()) {
                throw new DomainException('Hay un producto repetido en la venta; súmalo en una sola línea.');
            }

            $sugeridos = $this->lotesMasRecientes($lineas->pluck('producto_id')->all());

            $venta = Venta::create([
                'fecha' => $datos['fecha'],
                'cliente_id' => $datos['cliente_id'] ?? null,
                'cliente_nombre' => ($datos['cliente_id'] ?? null) ? null : ($datos['cliente_nombre'] ?? null),
                'user_id' => $userId,
                'subtotal' => 0,
                'descuento' => 0,
                'total' => 0,
                'forma_pago' => $datos['forma_pago'],
                'referencia_pago' => $datos['referencia_pago'] ?? null,
                'foto_transferencia' => $datos['foto_transferencia'] ?? null,
                'observaciones' => $datos['observaciones'] ?? null,
                'estado' => 'completada',
            ]);

            $subtotal = 0;

            foreach ($lineas as $linea) {
                $producto = Producto::findOrFail($linea['producto_id']);
                $cantidad = (int) $linea['cantidad'];
                $precio = round((float) $linea['precio_unitario'], 2);

                $lotes = $this->lotesDisponibles($producto->id, true);
                $disponible = (int) $lotes->sum('existencia');

                if ($disponible < $cantidad) {
                    throw new DomainException(
                        "No hay suficiente existencia de {$producto->nombre}: hay {$disponible} y se quieren vender {$cantidad}."
                    );
                }

                // Salen primero las unidades del viaje más antiguo.
                $restante = $cantidad;
                $costoTotal = 0;
                $consumidos = [];

                foreach ($lotes as $lote) {
                    if ($restante <= 0) {
                        break;
                    }

                    $tomar = min($restante, (int) $lote->existencia);

                    $lote->existencia -= $tomar;
                    $lote->vendidos += $tomar;
                    $lote->save();

                    $costoTotal += $tomar * (float) $lote->costo_unitario;
                    $restante -= $tomar;

                    $consumidos[] = [
                        'compra_detalle_id' => $lote->id,
                        'cantidad' => $tomar,
                        'costo_unitario' => $lote->costo_unitario,
                    ];
                }

                $subtotalLinea = round($cantidad * $precio, 2);

                $detalle = $venta->detalles()->create([
                    'producto_id' => $producto->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $precio,
                    'precio_sugerido' => $sugeridos->get($producto->id)?->precio_venta,
                    'subtotal' => $subtotalLinea,
                    'costo_total' => round($costoTotal, 2),
                ]);

                $detalle->lotes()->createMany($consumidos);

                $subtotal += $subtotalLinea;
            }

            $subtotal = round($subtotal, 2);
            $descuento = round((float) ($datos['descuento'] ?? 0), 2);

            if ($descuento < 0 || $descuento > $subtotal) {
                throw new DomainException('El descuento no puede ser mayor que el subtotal.');
            }

            $total = round($subtotal - $descuento, 2);

            $montoRecibido = null;
            $cambio = null;

            if ($datos['forma_pago'] === 'Efectivo' && filled($datos['monto_recibido'] ?? null)) {
                $montoRecibido = round((float) $datos['monto_recibido'], 2);

                if ($montoRecibido < $total) {
                    throw new DomainException(
                        'El efectivo recibido (L. ' . number_format($montoRecibido, 2) . ') es menor que el total (L. ' . number_format($total, 2) . ').'
                    );
                }

                $cambio = round($montoRecibido - $total, 2);
            }

            $venta->update([
                'subtotal' => $subtotal,
                'descuento' => $descuento,
                'total' => $total,
                'monto_recibido' => $montoRecibido,
                'cambio' => $cambio,
            ]);

            return $venta;
        });
    }

    /*
     * Anula una venta: las unidades regresan al viaje del que salieron.
     * La venta no se borra; queda marcada como anulada con su motivo.
     */
    public function anular(Venta $venta, string $motivo): void
    {
        if ($venta->anulada) {
            throw new DomainException('Esta venta ya estaba anulada.');
        }

        DB::transaction(function () use ($venta, $motivo) {
            $venta->load('detalles.lotes');

            foreach ($venta->detalles as $detalle) {
                foreach ($detalle->lotes as $lote) {
                    $compraDetalle = CompraDetalle::lockForUpdate()->find($lote->compra_detalle_id);

                    if ($compraDetalle) {
                        $compraDetalle->existencia += $lote->cantidad;
                        $compraDetalle->vendidos -= $lote->cantidad;
                        $compraDetalle->save();
                    }
                }
            }

            $venta->update([
                'estado' => 'anulada',
                'anulada_at' => now(),
                'motivo_anulacion' => $motivo,
            ]);
        });
    }
}
