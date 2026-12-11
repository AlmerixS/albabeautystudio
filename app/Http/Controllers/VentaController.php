<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\CompraDetalle;
use App\Models\Venta;
use App\Services\Bitacora;
use App\Services\VentaService;
use DomainException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

/*
| Ventas: registro, comprobante interno y anulación.
| La regla de precio y costo está explicada en App\Services\VentaService.
*/
class VentaController extends Controller
{
    public function index(Request $request)
    {
        $filtros = $request->validate([
            'buscar' => 'nullable|string|max:100',
            'desde' => 'nullable|date',
            'hasta' => 'nullable|date',
            'forma_pago' => ['nullable', Rule::in(Venta::FORMAS_PAGO)],
            'estado' => 'nullable|in:completada,anulada',
        ]);

        $consulta = Venta::query()
            ->with(['detalles.producto', 'cliente'])
            ->when(filled($filtros['buscar'] ?? null), function ($q) use ($filtros) {
                $buscar = trim($filtros['buscar']);
                $numero = ltrim($buscar, '#0');

                $q->where(function ($q) use ($buscar, $numero) {
                    $q->where('cliente_nombre', 'LIKE', "%{$buscar}%")
                        ->orWhereHas('cliente', fn ($c) => $c
                            ->where('nombre', 'LIKE', "%{$buscar}%")
                            ->orWhere('apellido', 'LIKE', "%{$buscar}%"))
                        ->orWhereHas('detalles.producto', fn ($p) => $p
                            ->where('nombre', 'LIKE', "%{$buscar}%")
                            ->orWhere('marca', 'LIKE', "%{$buscar}%"));

                    if (ctype_digit($numero)) {
                        $q->orWhere('id', (int) $numero);
                    }
                });
            })
            ->when(filled($filtros['desde'] ?? null), fn ($q) => $q->whereDate('fecha', '>=', $filtros['desde']))
            ->when(filled($filtros['hasta'] ?? null), fn ($q) => $q->whereDate('fecha', '<=', $filtros['hasta']))
            ->when(filled($filtros['forma_pago'] ?? null), fn ($q) => $q->where('forma_pago', $filtros['forma_pago']))
            ->when(filled($filtros['estado'] ?? null), fn ($q) => $q->where('estado', $filtros['estado']));

        // Resumen de las ventas completadas que cumplen los filtros.
        $completadas = (clone $consulta)->where('estado', 'completada')->get();
        $costo = $completadas->sum(fn ($v) => $v->costo);
        $total = (float) $completadas->sum('total');

        $resumen = [
            'ventas' => $completadas->count(),
            'total' => round($total, 2),
            'costo' => round($costo, 2),
            'utilidad' => round($total - $costo, 2),
            'promedio' => $completadas->count() ? round($total / $completadas->count(), 2) : 0,
        ];

        $ventas = $consulta
            ->orderByDesc('fecha')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        return view('ventas.index', [
            'ventas' => $ventas,
            'resumen' => $resumen,
            'filtros' => $filtros,
            'filtrosActivos' => collect($filtros)->filter(fn ($v) => filled($v))->count(),
            'formasPago' => Venta::FORMAS_PAGO,
        ]);
    }

    public function create(VentaService $ventas)
    {
        // Productos con existencia y sus lotes, del viaje más antiguo al más reciente.
        $lotes = CompraDetalle::query()
            ->join('compras', 'compras.id', '=', 'compra_detalles.compra_id')
            ->where('compra_detalles.existencia', '>', 0)
            ->orderBy('compras.fecha')
            ->orderBy('compra_detalles.id')
            ->select('compra_detalles.*', 'compras.nombre as viaje_nombre', 'compras.fecha as viaje_fecha')
            ->with('producto.categoria')
            ->get()
            ->filter(fn ($lote) => $lote->producto?->activo)
            ->groupBy('producto_id');

        $recientes = $ventas->lotesMasRecientes($lotes->keys()->all());

        $productos = $lotes->map(function ($lotesProducto, $productoId) use ($recientes) {
            $producto = $lotesProducto->first()->producto;
            $reciente = $recientes->get($productoId);

            return [
                'id' => $producto->id,
                'nombre' => $producto->nombre,
                'marca' => $producto->marca,
                'categoria' => $producto->categoria?->nombre,
                'existencia' => (int) $lotesProducto->sum('existencia'),
                'precio' => (float) $reciente->precio_venta,
                'viaje_precio' => $reciente->viaje_nombre,
                // Para estimar el costo de lo que se vende (salen primero los más antiguos).
                'lotes' => $lotesProducto->map(fn ($l) => [
                    'existencia' => (int) $l->existencia,
                    'costo' => (float) $l->costo_unitario,
                ])->values(),
            ];
        })->sortBy('nombre', SORT_NATURAL | SORT_FLAG_CASE)->values();

        $clientes = Cliente::query()
            ->where('Estado', 'Activo')
            ->orderBy('nombre')
            ->orderBy('apellido')
            ->get(['id', 'nombre', 'apellido', 'telefono']);

        return view('ventas.create', [
            'productos' => $productos,
            'clientes' => $clientes,
            'formasPago' => Venta::FORMAS_PAGO,
        ]);
    }

    public function store(Request $request, VentaService $ventas)
    {
        $datos = $request->validate([
            'fecha' => 'required|date',
            'cliente_id' => 'nullable|exists:clientes,id',
            'cliente_nombre' => 'nullable|string|max:150',
            'forma_pago' => ['required', Rule::in(Venta::FORMAS_PAGO)],
            'tipo_referencia' => 'nullable|in:numero,foto',
            'referencia_pago' => 'nullable|string|max:100',
            'foto_transferencia' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'monto_recibido' => 'nullable|numeric|min:0',
            'descuento' => 'nullable|numeric|min:0',
            'observaciones' => 'nullable|string|max:1000',
            'lineas' => 'required|array|min:1',
            'lineas.*.producto_id' => 'required|exists:productos,id',
            'lineas.*.cantidad' => 'required|integer|min:1',
            'lineas.*.precio_unitario' => 'required|numeric|min:0',
        ], [
            'lineas.required' => 'Agrega al menos un producto a la venta.',
            'forma_pago.required' => 'Elige la forma de pago.',
            'foto_transferencia.image' => 'El comprobante debe ser una imagen.',
            'foto_transferencia.mimes' => 'El comprobante debe ser JPG, PNG o WEBP.',
            'foto_transferencia.max' => 'La foto del comprobante pesa más de 5 MB.',
        ]);

        // Transferencia: número de referencia o foto del comprobante (una de las dos).
        $esTransferencia = $datos['forma_pago'] === 'Transferencia';
        $usaFoto = $esTransferencia && ($datos['tipo_referencia'] ?? 'numero') === 'foto';

        $datos['referencia_pago'] = $esTransferencia && !$usaFoto ? ($datos['referencia_pago'] ?? null) : null;
        $datos['foto_transferencia'] = $usaFoto && $request->hasFile('foto_transferencia')
            ? $request->file('foto_transferencia')->store('comprobantes-transferencia', 'local')
            : null;

        try {
            $venta = $ventas->registrar($datos, $request->user()?->id);
        } catch (DomainException $e) {
            if ($datos['foto_transferencia']) {
                Storage::disk('local')->delete($datos['foto_transferencia']);
            }

            return back()->withInput()->with('error', $e->getMessage());
        }

        $venta->load('detalles', 'cliente');
        $unidades = $venta->detalles->sum('cantidad');

        Bitacora::registrar(
            'crear',
            'Ventas',
            "Registró la venta {$venta->numero} a {$venta->nombre_cliente} por " . Bitacora::lempiras($venta->total)
                . " ({$unidades} unid., {$venta->forma_pago})",
            $venta
        );

        return redirect()
            ->route('ventas.show', $venta)
            ->with('success', "Venta {$venta->numero} registrada por L. " . number_format($venta->total, 2) . '.');
    }

    public function show(Venta $venta)
    {
        $venta->load(['detalles.producto.categoria', 'detalles.lotes.compraDetalle.compra', 'cliente', 'usuario']);

        return view('ventas.show', compact('venta'));
    }

    public function comprobante(Venta $venta)
    {
        $venta->load(['detalles.producto', 'cliente', 'usuario']);

        Bitacora::registrar('imprimir', 'Ventas', "Abrió el comprobante de la venta {$venta->numero} para imprimir", $venta);

        return view('ventas.comprobante', compact('venta'));
    }

    /*
     * Foto del comprobante de transferencia. Está en una carpeta privada:
     * solo se ve con sesión iniciada (la ruta está dentro del middleware auth).
     */
    public function fotoTransferencia(Venta $venta)
    {
        abort_unless(
            $venta->foto_transferencia && Storage::disk('local')->exists($venta->foto_transferencia),
            404
        );

        return Storage::disk('local')->response($venta->foto_transferencia);
    }

    public function anular(Request $request, Venta $venta, VentaService $ventas)
    {
        $datos = $request->validate([
            'motivo' => 'required|string|max:255',
        ], [
            'motivo.required' => 'Escribe el motivo de la anulación.',
        ]);

        try {
            $ventas->anular($venta, $datos['motivo']);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        Bitacora::registrar(
            'anular',
            'Ventas',
            "Anuló la venta {$venta->numero} por " . Bitacora::lempiras($venta->total) . ". Motivo: {$datos['motivo']}",
            $venta
        );

        return redirect()
            ->route('ventas.show', $venta)
            ->with('success', "Venta {$venta->numero} anulada. Las unidades regresaron al inventario.");
    }
}
