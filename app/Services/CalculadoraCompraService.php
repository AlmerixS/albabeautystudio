<?php

namespace App\Services;

use App\Models\Compra;
use App\Models\CompraDetalle;
use App\Models\Producto;
use App\Models\VentaDetalle;
use App\Models\VentaDetalleLote;
use DomainException;
use Illuminate\Support\Facades\DB;

/*
|--------------------------------------------------------------------------
| Calculadora de compras
|--------------------------------------------------------------------------
|
| Replica las fórmulas del Excel de compras, por producto:
|
|   ISV USA            = precio $ × ISV%            (8.25 %)
|   Valor neto $       = precio $ + ISV
|   Precio en L        = valor neto $ × tipo de cambio (26.22)
|   Gastos             = precio en L × gastos%      (14 %)
|   Costo por producto = precio en L + gastos
|   Precio sugerido    = costo × multiplicador      (1.8)
|   Utilidad           = precio sugerido − costo
|   Utilidad total     = utilidad × cantidad
|   Costo global       = costo × cantidad
|
| Los porcentajes y el tipo de cambio salen del viaje (compra), así cada
| viaje conserva los valores con los que se compró.
*/
class CalculadoraCompraService
{
    /*
     * Calcula todos los valores de un producto con los parámetros del viaje.
     * No guarda nada: sirve para guardar y para previsualizar.
     */
    public function calcular(Compra $compra, int $cantidad, float $precioCompraUsd): array
    {
        $isvPorcentaje = (float) $compra->porcentaje_isv_usa / 100;
        $gastoPorcentaje = (float) $compra->porcentaje_gasto / 100;
        $tipoCambio = (float) $compra->tipo_cambio;
        $multiplicadorVenta = (float) $compra->multiplicador_venta;

        // Igual que en Excel: se calcula con todos los decimales
        // y solo se redondea al guardar cada valor.
        $isvUsa = $precioCompraUsd * $isvPorcentaje;
        $valorNetoUsd = $precioCompraUsd + $isvUsa;
        $precioCompraL = $valorNetoUsd * $tipoCambio;
        $gastosAsignados = $precioCompraL * $gastoPorcentaje;
        $costoUnitario = $precioCompraL + $gastosAsignados;
        $precioVenta = $costoUnitario * $multiplicadorVenta;
        $utilidad = $precioVenta - $costoUnitario;

        return [
            'cantidad' => $cantidad,
            'precio_compra_usd' => round($precioCompraUsd, 2),
            'isv_usa' => round($isvUsa, 4),
            'valor_neto_usd' => round($valorNetoUsd, 4),
            'precio_compra_l' => round($precioCompraL, 2),
            'gastos_asignados' => round($gastosAsignados, 2),
            'costo_unitario' => round($costoUnitario, 2),
            'precio_venta' => round($precioVenta, 2),
            'utilidad' => round($utilidad, 2),
            'utilidad_total' => round($cantidad * $utilidad, 2),
            'costo_global' => round($cantidad * $costoUnitario, 2),
        ];
    }

    public function registrarDetalle(
        Compra $compra,
        Producto $producto,
        int $cantidad,
        float $precioCompraUsd
    ): CompraDetalle {
        $this->validar($compra, $cantidad, $precioCompraUsd);

        $detalle = new CompraDetalle();
        $detalle->compra_id = $compra->id;
        $detalle->producto_id = $producto->id;
        $detalle->forceFill($this->calcular($compra, $cantidad, $precioCompraUsd));
        $detalle->vendidos = 0;
        $detalle->existencia = $cantidad;
        $detalle->save();

        return $detalle;
    }

    /*
     * Corrige cantidad y/o precio de un producto ya registrado.
     * La cantidad no puede quedar por debajo de lo ya vendido.
     */
    public function actualizarDetalle(
        CompraDetalle $detalle,
        int $cantidad,
        float $precioCompraUsd
    ): CompraDetalle {
        $compra = $detalle->compra;

        $this->validar($compra, $cantidad, $precioCompraUsd);

        if ($cantidad < $detalle->vendidos) {
            throw new DomainException(
                "Ya se vendieron {$detalle->vendidos} unidad(es); la cantidad no puede ser menor."
            );
        }

        DB::transaction(function () use ($detalle, $compra, $cantidad, $precioCompraUsd) {
            $this->aplicar($detalle, $compra, $cantidad, $precioCompraUsd);
        });

        return $detalle;
    }

    /*
     * Vuelve a calcular todos los productos de un viaje con sus parámetros
     * actuales (por ejemplo, después de corregir el tipo de cambio).
     * También actualiza el costo de las ventas que salieron de este viaje.
     */
    public function recalcularCompra(Compra $compra): int
    {
        return DB::transaction(function () use ($compra) {
            $detalles = $compra->detalles()->get();

            foreach ($detalles as $detalle) {
                $this->aplicar(
                    $detalle,
                    $compra,
                    (int) $detalle->cantidad,
                    (float) $detalle->precio_compra_usd
                );
            }

            return $detalles->count();
        });
    }

    private function validar(Compra $compra, int $cantidad, float $precioCompraUsd): void
    {
        if ($compra->estado !== 'abierta') {
            throw new DomainException('El viaje está cerrado; reábrelo para hacer cambios.');
        }

        if ($cantidad <= 0) {
            throw new DomainException('La cantidad debe ser mayor que cero.');
        }

        if ($precioCompraUsd <= 0) {
            throw new DomainException('El precio de compra debe ser mayor que cero.');
        }
    }

    private function aplicar(
        CompraDetalle $detalle,
        Compra $compra,
        int $cantidad,
        float $precioCompraUsd
    ): void {
        $costoAnterior = (float) $detalle->costo_unitario;

        $detalle->forceFill($this->calcular($compra, $cantidad, $precioCompraUsd));
        $detalle->existencia = $cantidad - (int) $detalle->vendidos;
        $detalle->save();

        if (abs($costoAnterior - (float) $detalle->costo_unitario) >= 0.005) {
            $this->actualizarCostoDeVentas($detalle);
        }
    }

    /*
     * Las ventas guardan el costo de lo vendido para calcular la utilidad.
     * Si el costo del lote cambia, esas ventas se actualizan también.
     */
    private function actualizarCostoDeVentas(CompraDetalle $detalle): void
    {
        $ventaDetalleIds = VentaDetalleLote::where('compra_detalle_id', $detalle->id)
            ->pluck('venta_detalle_id')
            ->unique();

        if ($ventaDetalleIds->isEmpty()) {
            return;
        }

        VentaDetalleLote::where('compra_detalle_id', $detalle->id)
            ->update(['costo_unitario' => $detalle->costo_unitario]);

        VentaDetalle::whereIn('id', $ventaDetalleIds)
            ->with('lotes')
            ->get()
            ->each(function (VentaDetalle $ventaDetalle) {
                $ventaDetalle->update([
                    'costo_total' => round(
                        $ventaDetalle->lotes->sum(
                            fn ($lote) => $lote->cantidad * (float) $lote->costo_unitario
                        ),
                        2
                    ),
                ]);
            });
    }
}
