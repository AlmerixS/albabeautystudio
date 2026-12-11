<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Compra;
use App\Models\CompraDetalle;
use App\Models\Producto;
use App\Services\Bitacora;
use App\Services\CalculadoraCompraService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/*
| Productos de un viaje de compra (equivale a las filas de cada hoja del Excel).
*/
class CompraDetalleController extends Controller
{
    /*
     * Captura rápida: varias filas a la vez, como en el Excel.
     */
    public function create(Request $request, Compra $compra)
    {
        if ($compra->estado !== 'abierta') {
            return redirect()
                ->route('compras.show', $compra)
                ->with('error', 'El viaje está cerrado. Reábrelo para agregar productos.');
        }

        $categorias = Categoria::activas()->get(['id', 'nombre', 'icono']);

        $categoriaInicial = $categorias->firstWhere('id', (int) $request->query('categoria'))?->id;

        // Catálogo para autocompletar: al escribir un producto ya conocido
        // se llenan solos la marca y la categoría.
        $catalogo = Producto::where('activo', true)
            ->orderBy('nombre')
            ->get(['id', 'nombre', 'marca', 'categoria_id']);

        return view(
            'compras.productos.create',
            compact('compra', 'categorias', 'categoriaInicial', 'catalogo')
        );
    }

    public function buscarProductos(Request $request)
    {
        $buscar = trim($request->input('buscar', ''));

        if (mb_strlen($buscar) < 2) {
            return response()->json([]);
        }

        $productos = Producto::query()
            ->with('categoria:id,nombre')
            ->where('activo', true)
            ->where(function ($query) use ($buscar) {
                $query->where('nombre', 'LIKE', "%{$buscar}%")
                    ->orWhere('marca', 'LIKE', "%{$buscar}%");
            })
            ->orderBy('nombre')
            ->limit(20)
            ->get(['id', 'nombre', 'marca', 'categoria_id']);

        return response()->json($productos);
    }

    public function store(
        Request $request,
        Compra $compra,
        CalculadoraCompraService $calculadora
    ) {
        if ($compra->estado !== 'abierta') {
            return back()->with(
                'error',
                'El viaje está cerrado. Reábrelo para agregar productos.'
            );
        }

        // Se ignoran las filas que quedaron completamente vacías.
        $filas = collect($request->input('filas', []))
            ->filter(fn ($fila) => filled($fila['nombre'] ?? null)
                || filled($fila['cantidad'] ?? null)
                || filled($fila['precio_compra_usd'] ?? null))
            ->values()
            ->all();

        $request->merge(['filas' => $filas]);

        $request->validate([
            'filas' => 'required|array|min:1',
            'filas.*.nombre' => 'required|string|max:255',
            'filas.*.marca' => 'nullable|string|max:255',
            'filas.*.categoria_id' => 'nullable|exists:categorias,id',
            'filas.*.cantidad' => 'required|integer|min:1',
            'filas.*.precio_compra_usd' => 'required|numeric|min:0.01',
        ], [
            'filas.required' => 'Agrega al menos un producto.',
            'filas.*.nombre.required' => 'Fila :position: falta el nombre del producto.',
            'filas.*.cantidad.required' => 'Fila :position: falta la cantidad.',
            'filas.*.cantidad.min' => 'Fila :position: la cantidad debe ser al menos 1.',
            'filas.*.precio_compra_usd.required' => 'Fila :position: falta el precio en dólares.',
            'filas.*.precio_compra_usd.min' => 'Fila :position: el precio debe ser mayor que cero.',
        ]);

        try {
            DB::transaction(function () use ($filas, $compra, $calculadora) {
                foreach ($filas as $indice => $fila) {
                    $producto = $this->obtenerProducto($fila, $indice + 1);

                    $calculadora->registrarDetalle(
                        $compra,
                        $producto,
                        (int) $fila['cantidad'],
                        (float) $fila['precio_compra_usd']
                    );
                }
            });
        } catch (DomainException $exception) {
            return back()
                ->withInput()
                ->with('error', $exception->getMessage());
        }

        $nombres = collect($filas)->pluck('nombre')->map(fn ($n) => trim($n));

        Bitacora::registrar(
            'crear',
            'Viajes de compra',
            'Agregó ' . count($filas) . " producto(s) al viaje «{$compra->nombre}»: "
                . $nombres->take(5)->implode(', ')
                . ($nombres->count() > 5 ? ' y ' . ($nombres->count() - 5) . ' más' : ''),
            $compra
        );

        // Volver a la pestaña de la categoría si todas las filas eran de la misma.
        $categoriasUsadas = collect($filas)->pluck('categoria_id')->filter()->unique();

        return redirect()
            ->route('compras.show', [
                $compra,
                'pestana' => $categoriasUsadas->count() === 1 ? 'c' . $categoriasUsadas->first() : 'todas',
            ])
            ->with(
                'success',
                count($filas) . ' producto(s) agregado(s) y calculado(s) correctamente.'
            );
    }

    /*
     * Corregir cantidad, precio o categoría de un producto del viaje.
     */
    public function update(
        Request $request,
        Compra $compra,
        CompraDetalle $detalle,
        CalculadoraCompraService $calculadora
    ) {
        if ($compra->id !== $detalle->compra_id) {
            abort(404);
        }

        $datos = $request->validate([
            'categoria_id' => 'nullable|exists:categorias,id',
            'cantidad' => 'required|integer|min:1',
            'precio_compra_usd' => 'required|numeric|min:0.01',
        ]);

        $antes = [
            'Cantidad' => (string) $detalle->cantidad,
            'Precio USD' => number_format((float) $detalle->precio_compra_usd, 2),
            'Categoría' => optional($detalle->producto->categoria)->nombre ?? 'Sin categoría',
        ];

        try {
            DB::transaction(function () use ($detalle, $datos, $calculadora) {
                $detalle->producto->update([
                    'categoria_id' => $datos['categoria_id'] ?? null,
                ]);

                $calculadora->actualizarDetalle(
                    $detalle,
                    (int) $datos['cantidad'],
                    (float) $datos['precio_compra_usd']
                );
            });
        } catch (DomainException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        $detalle->refresh()->load('producto.categoria');

        $despues = [
            'Cantidad' => (string) $detalle->cantidad,
            'Precio USD' => number_format((float) $detalle->precio_compra_usd, 2),
            'Categoría' => optional($detalle->producto->categoria)->nombre ?? 'Sin categoría',
        ];

        $cambios = collect($antes)
            ->filter(fn ($valor, $campo) => $valor !== $despues[$campo])
            ->map(fn ($valor, $campo) => ['antes' => $valor, 'despues' => $despues[$campo]])
            ->all();

        Bitacora::registrar(
            'editar',
            'Viajes de compra',
            "Corrigió «{$detalle->producto->nombre}» en el viaje «{$compra->nombre}»",
            $detalle,
            $cambios
        );

        return redirect()
            ->route('compras.show', [
                $compra,
                'pestana' => $detalle->producto->categoria_id ? 'c' . $detalle->producto->categoria_id : 'sin',
            ])
            ->with('success', "{$detalle->producto->nombre}: corregido y recalculado.");
    }

    public function destroy(Compra $compra, CompraDetalle $detalle)
    {
        if ($compra->id !== $detalle->compra_id) {
            abort(404);
        }

        if ($compra->estado !== 'abierta') {
            return back()->with(
                'error',
                'El viaje está cerrado. Reábrelo para eliminar productos.'
            );
        }

        if ($detalle->vendidos > 0 || $detalle->ventaLotes()->exists()) {
            return back()->with(
                'error',
                'No puedes eliminar un producto que ya tiene ventas registradas (aunque estén anuladas).'
            );
        }

        $nombreProducto = optional($detalle->producto)->nombre ?? 'un producto';
        $detalle->delete();

        Bitacora::registrar('eliminar', 'Viajes de compra', "Quitó «{$nombreProducto}» del viaje «{$compra->nombre}»", $compra);

        return back()->with(
            'success',
            'Producto eliminado del viaje correctamente.'
        );
    }

    /*
     * Busca el producto en el catálogo por nombre (sin importar mayúsculas
     * ni espacios de más) o lo crea. La categoría elegida en la fila se
     * guarda en el producto.
     */
    private function obtenerProducto(array $fila, int $numeroFila): Producto
    {
        $nombre = trim(preg_replace('/\s+/', ' ', $fila['nombre']));
        $marca = filled($fila['marca'] ?? null) ? trim($fila['marca']) : null;
        $categoriaId = filled($fila['categoria_id'] ?? null) ? (int) $fila['categoria_id'] : null;

        $producto = Producto::firstOrCreate(
            ['nombre_normalizado' => Producto::normalizarNombre($nombre)],
            [
                'nombre' => $nombre,
                'marca' => $marca,
                'categoria_id' => $categoriaId,
                'activo' => true,
            ]
        );

        if (!$producto->activo) {
            throw new DomainException(
                "Fila {$numeroFila}: el producto \"{$producto->nombre}\" está deshabilitado en el catálogo."
            );
        }

        if (!$producto->wasRecentlyCreated) {
            $cambios = [];

            if ($categoriaId && $producto->categoria_id !== $categoriaId) {
                $cambios['categoria_id'] = $categoriaId;
            }

            if ($marca && blank($producto->marca)) {
                $cambios['marca'] = $marca;
            }

            if ($cambios) {
                $producto->update($cambios);
            }
        }

        return $producto;
    }
}
