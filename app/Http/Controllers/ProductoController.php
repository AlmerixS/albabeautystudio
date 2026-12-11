<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Compra;
use App\Models\CompraDetalle;
use App\Models\Producto;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

/*
|--------------------------------------------------------------------------
| Inventario de productos
|--------------------------------------------------------------------------
|
| Reúne los productos de todos los viajes de compra. Se puede ver:
|   - por producto: un producto con el total de todos sus viajes
|   - por viaje:    cada compra de un producto en un viaje (lote)
*/
class ProductoController extends Controller
{
    /*
     * Con esta cantidad o menos se considera "stock bajo".
     */
    public const STOCK_BAJO = 2;

    private const POR_PAGINA = 40;

    public function index(Request $request)
    {
        $filtros = $request->validate([
            'buscar' => 'nullable|string|max:100',
            'categoria' => 'nullable|string|max:20',
            'marca' => 'nullable|string|max:255',
            'viaje' => 'nullable|integer',
            'desde' => 'nullable|date',
            'hasta' => 'nullable|date',
            'stock' => 'nullable|in:con,bajo,agotado',
            'vista' => 'nullable|in:producto,viaje',
            'orden' => 'nullable|in:nombre,existencia,reciente,valor',
        ]);

        $vista = $filtros['vista'] ?? 'producto';
        $orden = $filtros['orden'] ?? ($vista === 'viaje' ? 'reciente' : 'nombre');

        $detalles = $this->detallesFiltrados($filtros);

        $filas = $vista === 'viaje'
            ? $this->porViaje($detalles, $filtros['stock'] ?? null, $orden)
            : $this->porProducto($detalles, $filtros['stock'] ?? null, $orden);

        $resumen = $this->resumen($filas, $vista);

        $pagina = LengthAwarePaginator::resolveCurrentPage();

        $filas = new LengthAwarePaginator(
            $filas->forPage($pagina, self::POR_PAGINA)->values(),
            $filas->count(),
            self::POR_PAGINA,
            $pagina,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        return view('productos.index', [
            'filas' => $filas,
            'resumen' => $resumen,
            'vista' => $vista,
            'orden' => $orden,
            'filtros' => $filtros,
            'filtrosActivos' => collect($filtros)->except(['vista', 'orden'])->filter(fn ($v) => filled($v))->count(),
            'categorias' => Categoria::orderBy('orden')->orderBy('nombre')->get(['id', 'nombre']),
            'marcas' => Producto::whereNotNull('marca')
                ->where('marca', '!=', '')
                ->distinct()
                ->orderBy('marca')
                ->pluck('marca'),
            'viajes' => Compra::orderByDesc('fecha')->orderByDesc('id')->get(['id', 'nombre', 'fecha']),
            'stockBajo' => self::STOCK_BAJO,
        ]);
    }

    /*
     * Compras de productos (lotes) que cumplen los filtros de producto y de viaje.
     */
    private function detallesFiltrados(array $filtros): Collection
    {
        return CompraDetalle::query()
            ->with(['producto.categoria', 'compra:id,nombre,fecha,estado'])
            ->whereHas('producto', function ($q) use ($filtros) {
                if (filled($filtros['buscar'] ?? null)) {
                    $buscar = trim($filtros['buscar']);
                    $q->where(fn ($q) => $q
                        ->where('nombre', 'LIKE', "%{$buscar}%")
                        ->orWhere('marca', 'LIKE', "%{$buscar}%"));
                }

                if (($filtros['categoria'] ?? null) === 'sin') {
                    $q->whereNull('categoria_id');
                } elseif (filled($filtros['categoria'] ?? null)) {
                    $q->where('categoria_id', (int) $filtros['categoria']);
                }

                if (filled($filtros['marca'] ?? null)) {
                    $q->where('marca', $filtros['marca']);
                }
            })
            ->whereHas('compra', function ($q) use ($filtros) {
                if (filled($filtros['viaje'] ?? null)) {
                    $q->where('id', $filtros['viaje']);
                }

                if (filled($filtros['desde'] ?? null)) {
                    $q->whereDate('fecha', '>=', $filtros['desde']);
                }

                if (filled($filtros['hasta'] ?? null)) {
                    $q->whereDate('fecha', '<=', $filtros['hasta']);
                }
            })
            ->get();
    }

    /*
     * Un renglón por producto, sumando todos sus viajes.
     */
    private function porProducto(Collection $detalles, ?string $stock, string $orden): Collection
    {
        $filas = $detalles
            ->groupBy('producto_id')
            ->map(function (Collection $lotes) {
                $lotes = $lotes->sortByDesc(fn ($d) => $d->compra->fecha->format('Ymd') . str_pad($d->id, 10, '0', STR_PAD_LEFT))->values();
                $ultimo = $lotes->first();

                return (object) [
                    'producto' => $ultimo->producto,
                    'lotes' => $lotes,
                    'viajes' => $lotes->pluck('compra_id')->unique()->count(),
                    'comprados' => (int) $lotes->sum('cantidad'),
                    'vendidos' => (int) $lotes->sum('vendidos'),
                    'existencia' => (int) $lotes->sum('existencia'),
                    'ultima_compra' => $ultimo->compra->fecha,
                    'ultimo_costo' => (float) $ultimo->costo_unitario,
                    'ultimo_precio' => (float) $ultimo->precio_venta,
                    'valor_costo' => round($lotes->sum(fn ($d) => $d->existencia * (float) $d->costo_unitario), 2),
                    'valor_venta' => round($lotes->sum(fn ($d) => $d->existencia * (float) $d->precio_venta), 2),
                ];
            })
            ->values();

        return $this->ordenar($this->filtrarStock($filas, $stock), $orden, fn ($f) => $f->producto->nombre);
    }

    /*
     * Un renglón por cada compra de un producto en un viaje.
     */
    private function porViaje(Collection $detalles, ?string $stock, string $orden): Collection
    {
        $filas = $detalles->map(fn (CompraDetalle $d) => (object) [
            'detalle' => $d,
            'producto' => $d->producto,
            'compra' => $d->compra,
            'comprados' => (int) $d->cantidad,
            'vendidos' => (int) $d->vendidos,
            'existencia' => (int) $d->existencia,
            'ultima_compra' => $d->compra->fecha,
            'valor_costo' => round($d->existencia * (float) $d->costo_unitario, 2),
            'valor_venta' => round($d->existencia * (float) $d->precio_venta, 2),
        ]);

        return $this->ordenar($this->filtrarStock($filas, $stock), $orden, fn ($f) => $f->producto->nombre);
    }

    private function filtrarStock(Collection $filas, ?string $stock): Collection
    {
        return match ($stock) {
            'con' => $filas->filter(fn ($f) => $f->existencia > 0),
            'bajo' => $filas->filter(fn ($f) => $f->existencia > 0 && $f->existencia <= self::STOCK_BAJO),
            'agotado' => $filas->filter(fn ($f) => $f->existencia === 0),
            default => $filas,
        };
    }

    private function ordenar(Collection $filas, string $orden, callable $nombre): Collection
    {
        $porNombre = fn ($a, $b) => strnatcasecmp($nombre($a), $nombre($b));

        $criterios = match ($orden) {
            'existencia' => [fn ($a, $b) => $b->existencia <=> $a->existencia, $porNombre],
            'reciente' => [fn ($a, $b) => $b->ultima_compra <=> $a->ultima_compra, $porNombre],
            'valor' => [fn ($a, $b) => $b->valor_costo <=> $a->valor_costo, $porNombre],
            default => [$porNombre],
        };

        return $filas->sortBy($criterios)->values();
    }

    private function resumen(Collection $filas, string $vista): array
    {
        return [
            'productos' => $vista === 'producto'
                ? $filas->count()
                : $filas->pluck('producto.id')->unique()->count(),
            'comprados' => (int) $filas->sum('comprados'),
            'vendidos' => (int) $filas->sum('vendidos'),
            'existencia' => (int) $filas->sum('existencia'),
            'valor_costo' => round($filas->sum('valor_costo'), 2),
            'valor_venta' => round($filas->sum('valor_venta'), 2),
            'agotados' => $filas->filter(fn ($f) => $f->existencia === 0)->count(),
            'bajos' => $filas->filter(fn ($f) => $f->existencia > 0 && $f->existencia <= self::STOCK_BAJO)->count(),
        ];
    }
}
