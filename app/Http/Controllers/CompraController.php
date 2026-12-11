<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\Compra;
use App\Models\ParametroCompra;
use App\Services\Bitacora;
use App\Services\CalculadoraCompraService;
use Illuminate\Http\Request;

/*
| Viajes de compra. Cada viaje guarda sus propios parámetros
| (dólar, ISV, gastos, margen), copiados de los valores por defecto.
*/
class CompraController extends Controller
{
    private const CAMPOS_DE_CALCULO = [
        'tipo_cambio',
        'porcentaje_isv_usa',
        'porcentaje_gasto',
        'multiplicador_venta',
    ];

    public function index()
    {
        $compras = Compra::withCount('detalles')
            ->withSum('detalles', 'cantidad')
            ->withSum('detalles', 'costo_global')
            ->latest('fecha')
            ->latest('id')
            ->paginate(12);

        return view('compras.index', compact('compras'));
    }

    public function create()
    {
        $parametros = ParametroCompra::actual();

        return view('compras.create', compact('parametros'));
    }

    public function store(Request $request)
    {
        $datos = $this->validar($request);

        $datos['pais'] = $datos['pais'] ?? 'Estados Unidos';
        $datos['estado'] = 'abierta';

        $compra = Compra::create($datos);

        Bitacora::registrar('crear', 'Viajes de compra', "Creó el viaje de compra «{$compra->nombre}» del {$compra->fecha->format('d/m/Y')}", $compra);

        return redirect()
            ->route('compras.detalles.create', $compra)
            ->with(
                'success',
                'Viaje creado. Ya puedes registrar los productos que compraste.'
            );
    }

    public function show(Compra $compra)
    {
        $compra->load([
            'detalles' => fn ($query) => $query->orderBy('id'),
            'detalles.producto.categoria',
        ]);

        // Pestañas: categorías activas + cualquier otra que ya tenga productos en el viaje.
        $idsEnViaje = $compra->detalles
            ->pluck('producto.categoria_id')
            ->filter()
            ->unique();

        $categorias = Categoria::query()
            ->where(fn ($q) => $q->where('activo', true)->orWhereIn('id', $idsEnViaje))
            ->orderBy('orden')
            ->orderBy('nombre')
            ->get();

        // Una pestaña por categoría (como las hojas del Excel), más "todo el viaje".
        $pestanas = collect([
            'todas' => [
                'nombre' => 'Todo el viaje',
                'icono' => 'fa-plane-departure',
                'categoria_id' => null,
                'detalles' => $compra->detalles,
            ],
        ]);

        foreach ($categorias as $categoria) {
            $pestanas->put('c' . $categoria->id, [
                'nombre' => $categoria->nombre,
                'icono' => $categoria->icono,
                'categoria_id' => $categoria->id,
                'detalles' => $compra->detalles->where('producto.categoria_id', $categoria->id)->values(),
            ]);
        }

        $sinCategoria = $compra->detalles->whereNull('producto.categoria_id')->values();

        if ($sinCategoria->isNotEmpty()) {
            $pestanas->put('sin', [
                'nombre' => 'Sin categoría',
                'icono' => 'fa-circle-question',
                'categoria_id' => null,
                'detalles' => $sinCategoria,
            ]);
        }

        $pestanas = $pestanas->map(fn ($pestana) => $pestana + [
            'resumen' => $this->resumen($pestana['detalles']),
        ]);

        return view('compras.show', compact('compra', 'categorias', 'pestanas'));
    }

    /*
     * Totales de un grupo de productos (equivale a la fila TOTALES del Excel).
     */
    private function resumen($detalles): array
    {
        return [
            'productos' => $detalles->count(),
            'unidades' => (int) $detalles->sum('cantidad'),
            'compra_usd' => round($detalles->sum(fn ($d) => $d->cantidad * (float) $d->precio_compra_usd), 2),
            'neto_usd' => round($detalles->sum(fn ($d) => $d->cantidad * (float) $d->valor_neto_usd), 2),
            'costo' => round($detalles->sum(fn ($d) => (float) $d->costo_global), 2),
            'venta' => round($detalles->sum(fn ($d) => $d->cantidad * (float) $d->precio_venta), 2),
            'utilidad' => round($detalles->sum(fn ($d) => (float) $d->utilidad_total), 2),
            'vendidos' => (int) $detalles->sum('vendidos'),
            'existencia' => (int) $detalles->sum('existencia'),
        ];
    }

    public function edit(Compra $compra)
    {
        if ($compra->estado === 'cerrada') {
            return redirect()
                ->route('compras.show', $compra)
                ->with('error', 'El viaje está cerrado. Reábrelo para editarlo.');
        }

        $compra->loadCount('detalles');

        return view('compras.edit', compact('compra'));
    }

    public function update(
        Request $request,
        Compra $compra,
        CalculadoraCompraService $calculadora
    ) {
        if ($compra->estado === 'cerrada') {
            return back()->with(
                'error',
                'El viaje está cerrado. Reábrelo para editarlo.'
            );
        }

        $datos = $this->validar($request);
        $datos['pais'] = $datos['pais'] ?? 'Estados Unidos';

        $cambiaronParametros = collect(self::CAMPOS_DE_CALCULO)
            ->contains(fn ($campo) => abs((float) $datos[$campo] - (float) $compra->{$campo}) > 0.00001);

        $compra->fill($datos);
        $cambios = Bitacora::cambios($compra);
        $compra->save();

        $mensaje = 'Viaje actualizado correctamente.';

        if ($cambiaronParametros) {
            $recalculados = $calculadora->recalcularCompra($compra);

            if ($recalculados > 0) {
                $mensaje = "Viaje actualizado. Se recalcularon {$recalculados} producto(s) con los nuevos valores.";
            }
        }

        Bitacora::registrar(
            'editar',
            'Viajes de compra',
            "Editó el viaje «{$compra->nombre}»" . (! empty($recalculados) ? " y se recalcularon {$recalculados} producto(s)" : ''),
            $compra,
            $cambios
        );

        return redirect()
            ->route('compras.show', $compra)
            ->with('success', $mensaje);
    }

    /*
     * Cerrar un viaje congela sus valores; reabrirlo permite corregirlos.
     */
    public function cambiarEstado(Compra $compra)
    {
        $compra->update([
            'estado' => $compra->estado === 'abierta' ? 'cerrada' : 'abierta',
        ]);

        Bitacora::registrar(
            'estado',
            'Viajes de compra',
            ($compra->estado === 'cerrada' ? 'Cerró' : 'Reabrió') . " el viaje «{$compra->nombre}»",
            $compra
        );

        return back()->with(
            'success',
            $compra->estado === 'cerrada'
                ? 'Viaje cerrado. Sus valores quedan fijos.'
                : 'Viaje reabierto. Ya puedes corregir productos y parámetros.'
        );
    }

    public function destroy(Compra $compra)
    {
        if ($compra->estado === 'cerrada') {
            return back()->with(
                'error',
                'No puedes eliminar un viaje cerrado.'
            );
        }

        $tieneVentas = $compra->detalles()
            ->where(fn ($q) => $q->where('vendidos', '>', 0)->orWhereHas('ventaLotes'))
            ->exists();

        if ($tieneVentas) {
            return back()->with(
                'error',
                'No puedes eliminar este viaje porque ya tiene productos vendidos.'
            );
        }

        $nombre = $compra->nombre;
        $compra->delete();

        Bitacora::registrar('eliminar', 'Viajes de compra', "Eliminó el viaje de compra «{$nombre}»", $compra);

        return redirect()
            ->route('compras.index')
            ->with('success', 'Viaje eliminado correctamente.');
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'nombre' => 'required|string|max:255',
            'fecha' => 'required|date',
            'pais' => 'nullable|string|max:255',
            'ciudad' => 'nullable|string|max:255',
            'moneda' => 'required|in:USD',
            'tipo_cambio' => 'required|numeric|min:0.0001',
            'porcentaje_isv_usa' => 'required|numeric|min:0|max:100',
            'porcentaje_gasto' => 'required|numeric|min:0|max:100',
            'multiplicador_venta' => 'required|numeric|min:0.01',
            'observaciones' => 'nullable|string',
        ]);
    }
}
