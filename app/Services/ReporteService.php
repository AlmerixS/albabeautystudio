<?php

namespace App\Services;

use App\Models\Compra;
use App\Models\CompraDetalle;
use App\Models\Venta;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/*
|--------------------------------------------------------------------------
| Reportes contables
|--------------------------------------------------------------------------
|
| Ventas  → ingresos, costo real de lo vendido (según el viaje de cada
|           unidad), utilidad, descuentos, formas de pago, categorías y
|           productos más vendidos.
| Compras → inversión de cada viaje y cuánto de esa inversión ya se
|           recuperó con ventas.
| Todo se calcula para un período (fechas desde / hasta).
*/
class ReporteService
{
    public const PERIODOS = [
        'hoy' => 'Hoy',
        'semana' => 'Esta semana',
        'mes' => 'Este mes',
        'mes_anterior' => 'Mes anterior',
        'anio' => 'Este año',
        'personalizado' => 'Personalizado',
    ];

    /*
     * Fechas del período elegido.
     */
    public function periodo(Request $request): array
    {
        $preset = array_key_exists($request->query('periodo'), self::PERIODOS)
            ? $request->query('periodo')
            : 'mes';

        $hoy = now();

        [$desde, $hasta] = match ($preset) {
            'hoy' => [$hoy->copy()->startOfDay(), $hoy->copy()->endOfDay()],
            'semana' => [$hoy->copy()->startOfWeek(), $hoy->copy()->endOfWeek()],
            'mes_anterior' => [$hoy->copy()->subMonthNoOverflow()->startOfMonth(), $hoy->copy()->subMonthNoOverflow()->endOfMonth()],
            'anio' => [$hoy->copy()->startOfYear(), $hoy->copy()->endOfYear()],
            'personalizado' => [
                $this->fecha($request->query('desde'))?->startOfDay() ?? $hoy->copy()->startOfMonth(),
                $this->fecha($request->query('hasta'))?->endOfDay() ?? $hoy->copy()->endOfDay(),
            ],
            default => [$hoy->copy()->startOfMonth(), $hoy->copy()->endOfMonth()],
        };

        if ($desde->gt($hasta)) {
            [$desde, $hasta] = [$hasta->copy()->startOfDay(), $desde->copy()->endOfDay()];
        }

        return [
            'preset' => $preset,
            'desde' => $desde,
            'hasta' => $hasta,
            'etiqueta' => $desde->isSameDay($hasta)
                ? $desde->format('d/m/Y')
                : $desde->format('d/m/Y') . ' al ' . $hasta->format('d/m/Y'),
        ];
    }

    /*
     * Reporte completo del período.
     */
    public function generar(Carbon $desde, Carbon $hasta): array
    {
        $ventas = Venta::query()
            ->with(['detalles.producto.categoria', 'cliente'])
            ->whereBetween('fecha', [$desde, $hasta])
            ->orderBy('fecha')
            ->get();

        $completadas = $ventas->where('estado', 'completada')->values();
        $anuladas = $ventas->where('estado', 'anulada')->values();

        $compras = Compra::query()
            ->with('detalles.producto.categoria')
            ->whereBetween('fecha', [$desde->toDateString(), $hasta->toDateString()])
            ->orderBy('fecha')
            ->get();

        $resumenVentas = $this->resumenVentas($completadas, $anuladas);
        $resumenCompras = $this->resumenCompras($compras);

        return [
            'ventas' => $resumenVentas,
            'compras' => $resumenCompras,
            'balance' => [
                'ingresos' => $resumenVentas['ingresos'],
                'egresos' => $resumenCompras['costo'],
                'resultado' => round($resumenVentas['ingresos'] - $resumenCompras['costo'], 2),
            ],
            'inventario' => $this->inventarioActual(),
            'serie' => $this->serie($completadas, $compras, $desde, $hasta),
            'listado_ventas' => $ventas->sortByDesc('fecha')->values(),
            'viajes' => $this->viajes($compras),
            'categorias_ventas' => $this->categoriasVentas($completadas),
            'categorias_compras' => $this->categoriasCompras($compras),
            'formas_pago' => $this->formasPago($completadas),
            'top_productos' => $this->topProductos($completadas),
        ];
    }

    private function resumenVentas(Collection $completadas, Collection $anuladas): array
    {
        $ingresos = round((float) $completadas->sum('total'), 2);
        $costo = round($completadas->sum(fn (Venta $v) => (float) $v->detalles->sum('costo_total')), 2);
        $utilidad = round($ingresos - $costo, 2);

        // Rebajas en el precio de cada línea + descuento general de la venta.
        $rebajas = $completadas->sum(fn (Venta $v) => $v->detalles->sum(function ($d) {
            return $d->precio_sugerido
                ? max(0, ((float) $d->precio_sugerido - (float) $d->precio_unitario) * $d->cantidad)
                : 0;
        }));

        return [
            'cantidad' => $completadas->count(),
            'unidades' => (int) $completadas->sum(fn (Venta $v) => $v->detalles->sum('cantidad')),
            'ingresos' => $ingresos,
            'costo' => $costo,
            'utilidad' => $utilidad,
            'margen' => $ingresos > 0 ? round($utilidad / $ingresos * 100, 1) : 0,
            'promedio' => $completadas->count() ? round($ingresos / $completadas->count(), 2) : 0,
            'descuentos' => round((float) $completadas->sum('descuento') + $rebajas, 2),
            'anuladas' => $anuladas->count(),
            'anuladas_monto' => round((float) $anuladas->sum('total'), 2),
        ];
    }

    private function resumenCompras(Collection $compras): array
    {
        $detalles = $compras->flatMap->detalles;

        $costo = round((float) $detalles->sum('costo_global'), 2);
        $ventaEsperada = round($detalles->sum(fn ($d) => $d->cantidad * (float) $d->precio_venta), 2);

        return [
            'viajes' => $compras->count(),
            'productos' => $detalles->count(),
            'unidades' => (int) $detalles->sum('cantidad'),
            'usd' => round($detalles->sum(fn ($d) => $d->cantidad * (float) $d->precio_compra_usd), 2),
            'usd_neto' => round($detalles->sum(fn ($d) => $d->cantidad * (float) $d->valor_neto_usd), 2),
            'costo' => $costo,
            'venta_esperada' => $ventaEsperada,
            'utilidad_esperada' => round($ventaEsperada - $costo, 2),
        ];
    }

    /*
     * Inventario a la fecha de hoy (no depende del período).
     */
    private function inventarioActual(): array
    {
        $fila = CompraDetalle::query()
            ->where('existencia', '>', 0)
            ->selectRaw('COALESCE(SUM(existencia), 0) as unidades')
            ->selectRaw('COALESCE(SUM(existencia * costo_unitario), 0) as costo')
            ->selectRaw('COALESCE(SUM(existencia * precio_venta), 0) as venta')
            ->first();

        return [
            'unidades' => (int) $fila->unidades,
            'costo' => round((float) $fila->costo, 2),
            'venta' => round((float) $fila->venta, 2),
        ];
    }

    /*
     * Ingresos, costo de lo vendido, utilidad y compras por día (o por mes
     * si el período es largo), para la gráfica.
     */
    private function serie(Collection $ventas, Collection $compras, Carbon $desde, Carbon $hasta): array
    {
        $porMes = $desde->diffInDays($hasta) > 62;
        $formato = $porMes ? 'Y-m' : 'Y-m-d';

        $pasos = $porMes
            ? CarbonPeriod::create($desde->copy()->startOfMonth(), '1 month', $hasta->copy()->startOfMonth())
            : CarbonPeriod::create($desde->copy()->startOfDay(), '1 day', $hasta->copy()->startOfDay());

        $meses = ['', 'Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];

        $ventasPorClave = $ventas->groupBy(fn ($v) => $v->fecha->format($formato));
        $comprasPorClave = $compras->groupBy(fn ($c) => $c->fecha->format($formato));

        $serie = ['etiquetas' => [], 'ingresos' => [], 'costo' => [], 'utilidad' => [], 'compras' => []];

        foreach ($pasos as $fecha) {
            $clave = $fecha->format($formato);
            $grupo = $ventasPorClave->get($clave, collect());
            $ingresos = (float) $grupo->sum('total');
            $costo = (float) $grupo->sum(fn ($v) => $v->detalles->sum('costo_total'));

            $serie['etiquetas'][] = $porMes
                ? $meses[(int) $fecha->format('n')] . ' ' . $fecha->format('y')
                : $fecha->format('d/m');
            $serie['ingresos'][] = round($ingresos, 2);
            $serie['costo'][] = round($costo, 2);
            $serie['utilidad'][] = round($ingresos - $costo, 2);
            $serie['compras'][] = round((float) $comprasPorClave->get($clave, collect())->sum(fn ($c) => $c->detalles->sum('costo_global')), 2);
        }

        $serie['agrupado'] = $porMes ? 'mes' : 'dia';

        return $serie;
    }

    /*
     * Cada viaje del período: inversión y cuánto se ha recuperado vendiendo
     * sus unidades (ventas hasta hoy).
     */
    private function viajes(Collection $compras): Collection
    {
        $ids = $compras->flatMap->detalles->pluck('id');

        $realizado = DB::table('venta_detalle_lotes as l')
            ->join('venta_detalles as vd', 'vd.id', '=', 'l.venta_detalle_id')
            ->join('ventas as v', 'v.id', '=', 'vd.venta_id')
            ->where('v.estado', 'completada')
            ->whereIn('l.compra_detalle_id', $ids->isEmpty() ? [0] : $ids)
            ->groupBy('l.compra_detalle_id')
            ->select('l.compra_detalle_id')
            ->selectRaw('SUM(l.cantidad) as unidades')
            ->selectRaw('SUM(l.cantidad * vd.precio_unitario) as ingresos')
            ->selectRaw('SUM(l.cantidad * l.costo_unitario) as costo')
            ->get()
            ->keyBy('compra_detalle_id');

        return $compras->map(function (Compra $compra) use ($realizado) {
            $detalles = $compra->detalles;
            $costo = round((float) $detalles->sum('costo_global'), 2);
            $ventas = $detalles->map(fn ($d) => $realizado->get($d->id));

            $ingresos = round((float) $ventas->sum(fn ($r) => $r->ingresos ?? 0), 2);
            $costoVendido = round((float) $ventas->sum(fn ($r) => $r->costo ?? 0), 2);
            $unidades = (int) $detalles->sum('cantidad');
            $vendidas = (int) $ventas->sum(fn ($r) => $r->unidades ?? 0);

            return (object) [
                'compra' => $compra,
                'productos' => $detalles->count(),
                'unidades' => $unidades,
                'usd' => round($detalles->sum(fn ($d) => $d->cantidad * (float) $d->precio_compra_usd), 2),
                'costo' => $costo,
                'venta_esperada' => round($detalles->sum(fn ($d) => $d->cantidad * (float) $d->precio_venta), 2),
                'vendidas' => $vendidas,
                'existencia' => (int) $detalles->sum('existencia'),
                'porcentaje_vendido' => $unidades > 0 ? round($vendidas / $unidades * 100) : 0,
                'ingresos' => $ingresos,
                'utilidad' => round($ingresos - $costoVendido, 2),
                'recuperado' => $costo > 0 ? round($ingresos / $costo * 100) : 0,
            ];
        });
    }

    private function categoriasVentas(Collection $ventas): Collection
    {
        return $ventas
            ->flatMap->detalles
            ->groupBy(fn ($d) => $d->producto?->categoria?->nombre ?? 'Sin categoría')
            ->map(fn ($grupo, $nombre) => (object) [
                'nombre' => $nombre,
                'unidades' => (int) $grupo->sum('cantidad'),
                'ingresos' => round((float) $grupo->sum('subtotal'), 2),
                'costo' => round((float) $grupo->sum('costo_total'), 2),
                'utilidad' => round((float) $grupo->sum('subtotal') - (float) $grupo->sum('costo_total'), 2),
            ])
            ->sortByDesc('ingresos')
            ->values();
    }

    private function categoriasCompras(Collection $compras): Collection
    {
        return $compras
            ->flatMap->detalles
            ->groupBy(fn ($d) => $d->producto?->categoria?->nombre ?? 'Sin categoría')
            ->map(fn ($grupo, $nombre) => (object) [
                'nombre' => $nombre,
                'unidades' => (int) $grupo->sum('cantidad'),
                'usd' => round($grupo->sum(fn ($d) => $d->cantidad * (float) $d->precio_compra_usd), 2),
                'costo' => round((float) $grupo->sum('costo_global'), 2),
                'venta_esperada' => round($grupo->sum(fn ($d) => $d->cantidad * (float) $d->precio_venta), 2),
            ])
            ->sortByDesc('costo')
            ->values();
    }

    private function formasPago(Collection $ventas): Collection
    {
        return $ventas
            ->groupBy('forma_pago')
            ->map(fn ($grupo, $forma) => (object) [
                'nombre' => $forma,
                'cantidad' => $grupo->count(),
                'total' => round((float) $grupo->sum('total'), 2),
            ])
            ->sortByDesc('total')
            ->values();
    }

    private function topProductos(Collection $ventas, int $limite = 10): Collection
    {
        return $ventas
            ->flatMap->detalles
            ->groupBy('producto_id')
            ->map(function ($grupo) {
                $producto = $grupo->first()->producto;

                return (object) [
                    'nombre' => $producto?->nombre ?? 'Producto eliminado',
                    'marca' => $producto?->marca,
                    'unidades' => (int) $grupo->sum('cantidad'),
                    'ingresos' => round((float) $grupo->sum('subtotal'), 2),
                    'utilidad' => round((float) $grupo->sum('subtotal') - (float) $grupo->sum('costo_total'), 2),
                ];
            })
            ->sortByDesc('ingresos')
            ->take($limite)
            ->values();
    }

    private function fecha(?string $valor): ?Carbon
    {
        if (blank($valor)) {
            return null;
        }

        try {
            return Carbon::createFromFormat('Y-m-d', $valor);
        } catch (\Throwable) {
            return null;
        }
    }
}
