<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\CitaPago;
use App\Models\Cliente;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\User;
use App\Services\Bitacora;
use Illuminate\Http\Request;

class CitaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $buscar = trim($request->input('buscar'));

        $citas = Cita::with('cliente')
            ->where('estado', 'Pendiente')
            ->whereRaw('TIMESTAMP(fecha_cita, hora) >= NOW()')
            ->when($buscar, function ($query, $buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->whereHas('cliente', function ($cliente) use ($buscar) {
                        $cliente->where('nombre', 'LIKE', "%{$buscar}%")
                            ->orWhere('apellido', 'LIKE', "%{$buscar}%");
                    })
                    ->orWhere('cliente_manual', 'LIKE', "%{$buscar}%")
                    ->orWhere('zonas', 'LIKE', "%{$buscar}%");
                });
            })
            ->orderBy('fecha_cita')
            ->orderBy('hora')
            ->paginate(12)
            ->withQueryString();

        return view('citas.index', compact('citas', 'buscar'));
    }


    /*
     * Saldos pendientes: citas que ya pasaron pero todavía deben dinero.
     */
    public function saldosPendientes(Request $request)
    {
        $buscar = trim((string) $request->input('buscar'));

        $consulta = Cita::saldosPendientes()
            ->when($buscar, function ($query, $buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->whereHas('cliente', function ($cliente) use ($buscar) {
                        $cliente->where('nombre', 'LIKE', "%{$buscar}%")
                            ->orWhere('apellido', 'LIKE', "%{$buscar}%");
                    })
                    ->orWhere('cliente_manual', 'LIKE', "%{$buscar}%")
                    ->orWhere('zonas', 'LIKE', "%{$buscar}%");
                });
            });

        $totalPorCobrar = (clone $consulta)->sum('saldo_pendiente');
        $totalCuentas = (clone $consulta)->count();

        $citas = $consulta
            ->with('cliente')
            ->orderByDesc('fecha_cita')
            ->orderByDesc('hora')
            ->paginate(12)
            ->withQueryString();

        return view('citas.saldos', compact('citas', 'buscar', 'totalPorCobrar', 'totalCuentas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $clientes = Cliente::all();
        return view('citas.create', compact('clientes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $datos = $request->validate([
        'cliente_id' => 'nullable|exists:clientes,id',
        'cliente_manual' => 'nullable|string|max:255',

        'zonas' => 'required|string',
        'tratamiento' => 'nullable|string|max:255',
        'sesiones_totales' => 'nullable|integer|min:1|max:100',
        'numero_sesion' => 'nullable|integer|min:1|max:100',

        'precio' => 'required|numeric|min:0.01',
        'abono' => 'nullable|numeric|min:0',
        'forma_pago' => 'nullable|in:Efectivo,Transferencia',

        'hora' => 'required',
        'fecha_cita' => 'required|date',
    ]);

    $clienteId = $datos['cliente_id'] ?? null;
    $clienteManual = trim($datos['cliente_manual'] ?? '');

    if (!$clienteId && $clienteManual === '') {
        return back()
            ->withErrors([
                'cliente' => 'Debe seleccionar un cliente o escribir uno nuevo.',
            ])
            ->withInput();
    }

    $tratamiento = trim($datos['tratamiento'] ?? '');

    if ($tratamiento !== '') {
        if (empty($datos['sesiones_totales']) || empty($datos['numero_sesion'])) {
            return back()
                ->withErrors([
                    'tratamiento' => 'Indica el total de sesiones y el número de esta sesión.',
                ])
                ->withInput();
        }

        if ($datos['numero_sesion'] > $datos['sesiones_totales']) {
            return back()
                ->withErrors([
                    'numero_sesion' => 'El número de sesión no puede ser mayor que las sesiones totales.',
                ])
                ->withInput();
        }
    } else {
        $datos['tratamiento'] = null;
        $datos['sesiones_totales'] = null;
        $datos['numero_sesion'] = null;
    }

    $abono = (float) ($datos['abono'] ?? 0);
    $precio = (float) $datos['precio'];

    if ($abono > $precio) {
        return back()
            ->withErrors([
                'abono' => 'El abono no puede ser mayor que el precio total.',
            ])
            ->withInput();
    }

    if ($abono > 0 && empty($datos['forma_pago'])) {
        return back()
            ->withErrors([
                'forma_pago' => 'Selecciona la forma de pago del abono.',
            ])
            ->withInput();
    }

    if ($abono <= 0) {
        $datos['forma_pago'] = null;
    }

    $cita = new Cita();

    $cita->cliente_id = $clienteId;
    $cita->cliente_manual = $clienteId
        ? null
        : $clienteManual;

    $cita->zonas = $datos['zonas'];

    $cita->tratamiento = $datos['tratamiento'];
    $cita->sesiones_totales = $datos['sesiones_totales'];
    $cita->numero_sesion = $datos['numero_sesion'];

    $cita->precio = $precio;
    $cita->abono = $abono;
    $cita->forma_pago = $datos['forma_pago'];
    $cita->saldo_pendiente = $precio - $abono;

    $cita->hora = $datos['hora'];
    $cita->fecha_cita = $datos['fecha_cita'];

    $cita->estado = $cita->saldo_pendiente <= 0
        ? 'Pagada'
        : 'Pendiente';

    $cita->save();

    if ($abono > 0) {
    CitaPago::create([
        'cita_id' => $cita->id,
        'monto' => $abono,
        'forma_pago' => $datos['forma_pago'],
        'fecha_pago' => now(),
        'observaciones' => 'Abono inicial al registrar la cita.',
    ]);
}

    Bitacora::registrar(
        'crear',
        'Citas',
        "Registró una cita para {$cita->nombre_cliente} el {$cita->fecha_legible}"
            . ($abono > 0 ? ' con un abono de ' . Bitacora::lempiras($abono) : ''),
        $cita
    );

    return redirect()
        ->route('citas.index')
        ->with('success', 'Cita registrada correctamente.');
}

    /**
     * Display the specified resource.
     */
    public function show(Cita $cita)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $cita = Cita::findOrFail($id);

        $clientes = Cliente::all();

        return view('citas.edit', compact('cita','clientes'));
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, $id)
    {
        $cita = Cita::with('pagos')->findOrFail($id);

        $datos = $request->validate([
            'cliente_id' => 'nullable|exists:clientes,id',
            'cliente_manual' => 'nullable|string|max:255',

            'zonas' => 'required|string',
            'tratamiento' => 'nullable|string|max:255',
            'sesiones_totales' => 'nullable|integer|min:1|max:100',
            'numero_sesion' => 'nullable|integer|min:1|max:100',

            'precio' => 'required|numeric|min:0.01',
            'hora' => 'required',
            'fecha_cita' => 'required|date',
        ]);

        $clienteId = $datos['cliente_id'] ?? null;
        $clienteManual = trim($datos['cliente_manual'] ?? '');

        if (!$clienteId && $clienteManual === '') {
            return back()
                ->withErrors([
                    'cliente' => 'Debe seleccionar un cliente o escribir uno nuevo.',
                ])
                ->withInput();
        }

        $tratamiento = trim($datos['tratamiento'] ?? '');

        if ($tratamiento !== '') {
            if (empty($datos['sesiones_totales']) || empty($datos['numero_sesion'])) {
                return back()
                    ->withErrors([
                        'tratamiento' => 'Indica el total de sesiones y el número de esta sesión.',
                    ])
                    ->withInput();
            }

            if ($datos['numero_sesion'] > $datos['sesiones_totales']) {
                return back()
                    ->withErrors([
                        'numero_sesion' => 'El número de sesión no puede ser mayor que las sesiones totales.',
                    ])
                    ->withInput();
            }
        } else {
            $datos['tratamiento'] = null;
            $datos['sesiones_totales'] = null;
            $datos['numero_sesion'] = null;
        }

        /*
        * Los pagos se conservan como historial.
        * Nunca se editan desde esta pantalla.
        */
        $abonoTotal = (float) $cita->pagos->sum('monto');
        $precio = (float) $datos['precio'];

        if ($precio < $abonoTotal) {
            return back()
                ->withErrors([
                    'precio' => 'El precio no puede ser menor que los abonos ya registrados: L. ' .
                        number_format($abonoTotal, 2),
                ])
                ->withInput();
        }

        $cita->cliente_id = $clienteId;
        $cita->cliente_manual = $clienteId ? null : $clienteManual;

        $cita->zonas = $datos['zonas'];
        $cita->tratamiento = $datos['tratamiento'];
        $cita->sesiones_totales = $datos['sesiones_totales'];
        $cita->numero_sesion = $datos['numero_sesion'];

        $cita->precio = $precio;
        $cita->abono = $abonoTotal;
        $cita->saldo_pendiente = $precio - $abonoTotal;

        $cita->hora = $datos['hora'];
        $cita->fecha_cita = $datos['fecha_cita'];

        if ($cita->estado !== 'Cancelada') {
            $cita->estado = $cita->saldo_pendiente <= 0
                ? 'Pagada'
                : 'Pendiente';
        }

        $cambios = Bitacora::cambios($cita);

        $cita->save();

        $cita->load('cliente');

        Bitacora::registrar(
            'editar',
            'Citas',
            "Editó la cita de {$cita->nombre_cliente} del {$cita->fecha_legible}",
            $cita,
            $cambios
        );

        return redirect()
            ->route('citas.edit', $cita)
            ->with('success', 'Cita actualizada correctamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cita $cita)
    {
        //
    }

    public function pagar(Cita $cita)
    {
        $cita->estado = 'Pagada';
        $cita->saldo_pendiente = 0;
        $cita->save();

        Bitacora::registrar('pago', 'Citas', "Marcó como pagada la cita de {$cita->nombre_cliente} del {$cita->fecha_legible}", $cita);
    }

    public function cancelar($id)
    {
        $cita = Cita::findOrFail($id);
        $cita->estado = 'Cancelada';
        $cita->save();

        Bitacora::registrar('cancelar', 'Citas', "Canceló la cita de {$cita->nombre_cliente} del {$cita->fecha_legible}", $cita);

        return redirect()->route('citas.index');
    }

    public function obtenerAbono($id)
    {
        $cita = Cita::find($id);
        return view('citas.abonar', compact('cita'));
    }

    public function abonar(Request $request, Cita $cita)
    {
        $datos = $request->validate([
            'monto' => 'required|numeric|min:0.01',
            'forma_pago' => 'required|in:Efectivo,Transferencia',
            'observaciones' => 'nullable|string|max:1000',
        ]);

        $monto = (float) $datos['monto'];
        $saldoActual = (float) $cita->saldo_pendiente;

        if ($monto > $saldoActual) {
            return back()->with(
                'error',
                'El abono no puede ser mayor que el saldo pendiente.'
            );
        }

        CitaPago::create([
            'cita_id' => $cita->id,
            'monto' => $monto,
            'forma_pago' => $datos['forma_pago'],
            'fecha_pago' => now(),
            'observaciones' => $datos['observaciones'] ?? null,
        ]);

        $abonoTotal = (float) $cita->pagos()->sum('monto');

        $cita->abono = $abonoTotal;
        $cita->saldo_pendiente = (float) $cita->precio - $abonoTotal;
        $cita->forma_pago = $datos['forma_pago'];

        if ($cita->saldo_pendiente <= 0) {
            $cita->saldo_pendiente = 0;
            $cita->estado = 'Pagada';
        }

        $cita->save();

        Bitacora::registrar(
            'pago',
            'Citas',
            'Registró un abono de ' . Bitacora::lempiras($monto) . " ({$datos['forma_pago']}) a la cita de {$cita->nombre_cliente}"
                . ($cita->estado === 'Pagada'
                    ? ' y quedó pagada'
                    : '; saldo pendiente ' . Bitacora::lempiras($cita->saldo_pendiente)),
            $cita
        );

        return redirect()
            ->route('citas.edit', $cita)
            ->with('success', 'Abono registrado correctamente.');
    }  

    public function verPagadas(Request $request)
    {
        $buscar = trim((string) $request->input('buscar'));
        $citas = $this->citasPorEstado('Pagada', $buscar);

        return view('citas.completadas', compact('citas', 'buscar'));
    }

    /*
     * Las canceladas ya no tienen lista propia: se ven en el historial de cada
     * clienta y en el historial general.
     */
    public function verCanceladas()
    {
        return redirect()->route('citas.historialGeneral', ['estado' => 'canceladas']);
    }

    /**
     * Citas de un estado cuya fecha y hora todavía no pasan (las próximas),
     * con búsqueda por cliente o zona. Las que ya pasaron solo se ven en el
     * historial general, para que estas listas no crezcan sin fin.
     */
    private function citasPorEstado(string $estado, string $buscar)
    {
        return Cita::with('cliente')
            ->where('estado', $estado)
            ->whereRaw('TIMESTAMP(fecha_cita, hora) >= NOW()')
            ->when($buscar, function ($query, $buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->whereHas('cliente', function ($cliente) use ($buscar) {
                        $cliente->where('nombre', 'LIKE', "%{$buscar}%")
                            ->orWhere('apellido', 'LIKE', "%{$buscar}%");
                    })
                    ->orWhere('cliente_manual', 'LIKE', "%{$buscar}%")
                    ->orWhere('zonas', 'LIKE', "%{$buscar}%");
                });
            })
            ->orderBy('fecha_cita')
            ->orderBy('hora')
            ->paginate(12)
            ->withQueryString();
    }

    /**
     * Historial general: todas las citas, de cualquier estado y fecha.
     */
    public const FILTROS_HISTORIAL = [
        'todas' => 'Todas',
        'proximas' => 'Pendientes próximas',
        'vencidas' => 'Saldos pendientes',
        'pagadas' => 'Pagadas',
        'canceladas' => 'Canceladas',
    ];

    public function historialGeneral(Request $request)
    {
        $buscar = trim((string) $request->input('buscar'));
        $filtro = array_key_exists($request->input('estado'), self::FILTROS_HISTORIAL)
            ? $request->input('estado')
            : 'todas';
        $desde = $request->date('desde');
        $hasta = $request->date('hasta');

        $consulta = Cita::query()
            ->when($buscar, function ($query, $buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->whereHas('cliente', function ($cliente) use ($buscar) {
                        $cliente->where('nombre', 'LIKE', "%{$buscar}%")
                            ->orWhere('apellido', 'LIKE', "%{$buscar}%");
                    })
                    ->orWhere('cliente_manual', 'LIKE', "%{$buscar}%")
                    ->orWhere('zonas', 'LIKE', "%{$buscar}%")
                    ->orWhere('tratamiento', 'LIKE', "%{$buscar}%");
                });
            })
            ->when($desde, fn ($q) => $q->whereDate('fecha_cita', '>=', $desde))
            ->when($hasta, fn ($q) => $q->whereDate('fecha_cita', '<=', $hasta));

        // Totales del rango y la búsqueda (sin importar el filtro de estado)
        $resumen = (clone $consulta)
            ->selectRaw("
                COUNT(*) as total,
                SUM(estado = 'Pagada') as pagadas,
                SUM(estado = 'Cancelada') as canceladas,
                SUM(estado = 'Pendiente' AND TIMESTAMP(fecha_cita, hora) < NOW()) as vencidas,
                SUM(estado = 'Pendiente' AND TIMESTAMP(fecha_cita, hora) >= NOW()) as proximas,
                SUM(CASE WHEN estado <> 'Cancelada' THEN abono ELSE 0 END) as cobrado,
                SUM(CASE WHEN estado = 'Pendiente' THEN saldo_pendiente ELSE 0 END) as por_cobrar
            ")
            ->first();

        match ($filtro) {
            'proximas' => $consulta->where('estado', 'Pendiente')->whereRaw('TIMESTAMP(fecha_cita, hora) >= NOW()'),
            'vencidas' => $consulta->where('estado', 'Pendiente')->whereRaw('TIMESTAMP(fecha_cita, hora) < NOW()'),
            'pagadas' => $consulta->where('estado', 'Pagada'),
            'canceladas' => $consulta->where('estado', 'Cancelada'),
            default => null,
        };

        $citas = $consulta
            ->with('cliente')
            ->orderByDesc('fecha_cita')
            ->orderByDesc('hora')
            ->paginate(25)
            ->withQueryString();

        return view('citas.historial_general', [
            'citas' => $citas,
            'buscar' => $buscar,
            'filtro' => $filtro,
            'filtros' => self::FILTROS_HISTORIAL,
            'desde' => $desde?->format('Y-m-d'),
            'hasta' => $hasta?->format('Y-m-d'),
            'resumen' => $resumen,
        ]);
    }

    public function pdf(Cita $cita)
    {

        $cita->load('cliente');

        $pdf = Pdf::loadView(
            'pdf.cita',
            compact('cita')
        );

        Bitacora::registrar('imprimir', 'Citas', "Generó el PDF de la cita de {$cita->nombre_cliente} del {$cita->fecha_legible}", $cita);


        return $pdf->stream('cita-'.$cita->id.'.pdf');

    }

    public function reporte(Request $request)
    {

        $citas = Cita::whereBetween(
            'fecha_cita',
            [
                $request->fecha_inicio,
                $request->fecha_fin
            ]
        )->get();


        $pdf = Pdf::loadView(
            'pdf.reporte_citas',
            compact('citas')
        );

        Bitacora::registrar(
            'imprimir',
            'Citas',
            'Generó el reporte de citas del ' . \Carbon\Carbon::parse($request->fecha_inicio)->format('d/m/Y')
                . ' al ' . \Carbon\Carbon::parse($request->fecha_fin)->format('d/m/Y')
                . ' (' . $citas->count() . ' citas)'
        );


        return $pdf->stream(
            'reporte-citas.pdf'
        );

    }

    public function createDesdeHistorial(Cliente $cliente)
    {
        return view(
            'citas.createDesdeHistorial',
            compact('cliente')
        );
    }
    public function storeDesdeHistorial(Request $request, Cliente $cliente)
{
    $datos = $request->validate([
        'zonas' => 'required|string',
        'tratamiento' => 'nullable|string|max:255',
        'sesiones_totales' => 'nullable|integer|min:1|max:100',
        'numero_sesion' => 'nullable|integer|min:1|max:100',
        'precio' => 'required|numeric|min:0.01',
        'abono' => 'nullable|numeric|min:0',
        'forma_pago' => 'nullable|in:Efectivo,Transferencia',
        'hora' => 'required',
        'fecha_cita' => 'required|date',
    ]);

    $tratamiento = trim($datos['tratamiento'] ?? '');

    if ($tratamiento !== '') {

        if (
            empty($datos['sesiones_totales']) ||
            empty($datos['numero_sesion'])
        ) {
            return back()
                ->withErrors([
                    'tratamiento' =>
                        'Indica el total de sesiones y el número de esta sesión.',
                ])
                ->withInput();
        }

        if (
            $datos['numero_sesion'] >
            $datos['sesiones_totales']
        ) {
            return back()
                ->withErrors([
                    'numero_sesion' =>
                        'El número de sesión no puede ser mayor que las sesiones totales.',
                ])
                ->withInput();
        }

    } else {

        $datos['tratamiento'] = null;
        $datos['sesiones_totales'] = null;
        $datos['numero_sesion'] = null;
    }

    $abono = (float) ($datos['abono'] ?? 0);

    $precio = (float) $datos['precio'];

    if ($abono > $precio) {

        return back()
            ->withErrors([
                'abono' =>
                    'El abono no puede ser mayor que el precio total.',
            ])
            ->withInput();
    }

    if ($abono > 0 && empty($datos['forma_pago'])) {

        return back()
            ->withErrors([
                'forma_pago' =>
                    'Selecciona la forma de pago del abono.',
            ])
            ->withInput();
    }

    if ($abono <= 0) {
        $datos['forma_pago'] = null;
    }

    $cita = new Cita();

    // El cliente viene directamente de la URL
    $cita->cliente_id = $cliente->id;

    // Nunca será una cita manual
    $cita->cliente_manual = null;

    $cita->zonas = $datos['zonas'];

    $cita->tratamiento = $datos['tratamiento'];

    $cita->sesiones_totales =
        $datos['sesiones_totales'];

    $cita->numero_sesion =
        $datos['numero_sesion'];

    $cita->precio = $precio;

    $cita->abono = $abono;

    $cita->forma_pago =
        $datos['forma_pago'];

    $cita->saldo_pendiente =
        $precio - $abono;

    $cita->hora =
        $datos['hora'];

    $cita->fecha_cita =
        $datos['fecha_cita'];

    $cita->estado =
        $cita->saldo_pendiente <= 0
            ? 'Pagada'
            : 'Pendiente';

    $cita->save();


    if ($abono > 0) {

        CitaPago::create([
            'cita_id' => $cita->id,
            'monto' => $abono,
            'forma_pago' => $datos['forma_pago'],
            'fecha_pago' => now(),
            'observaciones' =>
                'Abono inicial al registrar la cita.',
        ]);
    }

    $cita->setRelation('cliente', $cliente);

    Bitacora::registrar(
        'crear',
        'Citas',
        "Registró una cita para {$cita->nombre_cliente} el {$cita->fecha_legible}"
            . ($abono > 0 ? ' con un abono de ' . Bitacora::lempiras($abono) : ''),
        $cita
    );


    return redirect()
        ->route('citas.historial', $cliente->id)
        ->with(
            'success',
            'Nueva cita registrada correctamente.'
        );
}

    public function nuevaCitaCliente($cliente)
    {
        $cliente = Cliente::findOrFail($cliente);

        return view('citas.nueva_cliente', compact('cliente'));
    }

    /*
     * Historial de una clienta registrada, separado en pendientes (próximas),
     * realizadas (la fecha ya pasó) y canceladas.
     */
    public function historial(Request $request, $cliente)
    {
        $buscar = trim((string) $request->input('buscar'));

        $clienteModel = Cliente::findOrFail($cliente);

        $citas = Cita::where('cliente_id', $clienteModel->id)
            ->when($buscar, function ($query, $buscar) {
                $query->where(function ($q) use ($buscar) {
                    $q->where('zonas', 'LIKE', "%{$buscar}%")
                        ->orWhere('tratamiento', 'LIKE', "%{$buscar}%")
                        ->orWhere('observaciones', 'LIKE', "%{$buscar}%");
                });
            })
            ->orderByDesc('fecha_cita')
            ->orderByDesc('hora')
            ->get();

        [$canceladas, $activas] = $citas->partition(fn ($cita) => $cita->estado === 'Cancelada');
        [$realizadas, $pendientes] = $activas->partition(fn ($cita) => $cita->fechaYaPaso());

        $grupos = [
            'pendientes' => $pendientes->sortBy(fn ($c) => $c->getRawOriginal('fecha_cita') . ' ' . $c->hora)->values(),
            'realizadas' => $realizadas->values(),
            'canceladas' => $canceladas->values(),
        ];

        // Pestaña abierta: la que pidió, o la primera que tenga citas
        $pestana = $request->input('pestana');
        if (! array_key_exists($pestana, $grupos)) {
            $pestana = collect($grupos)->search(fn ($grupo) => $grupo->isNotEmpty()) ?: 'pendientes';
        }

        $resumen = [
            'total' => $activas->count(),
            'pagado' => $activas->sum('abono'),
            // Debe: solo citas que ya pasaron (igual que en Saldos pendientes)
            'debe' => $realizadas->where('estado', 'Pendiente')->sum('saldo_pendiente'),
            'por_pagar' => $grupos['pendientes']->where('estado', 'Pendiente')->sum('saldo_pendiente'),
            'ultima' => $realizadas->first()?->fecha_cita,
            'proxima' => $grupos['pendientes']->first()?->fecha_cita,
        ];

        return view('citas.historial', compact(
            'clienteModel',
            'buscar',
            'grupos',
            'pestana',
            'resumen'
        ));
    }
}
