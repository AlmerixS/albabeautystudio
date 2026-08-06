<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Cliente;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\User;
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
            ->when($buscar, function($query, $buscar){

                $query->where(function($q) use ($buscar){

                    $q->whereHas('cliente', function($cliente) use ($buscar){

                        $cliente->where('nombre','LIKE',"%{$buscar}%")
                                ->orWhere('apellido','LIKE',"%{$buscar}%");

                    })
                    ->orWhere('cliente_manual','LIKE',"%{$buscar}%")
                    ->orWhere('zonas','LIKE',"%{$buscar}%");

                });

            })
            ->get();


        return view('citas.index', compact('citas','buscar'));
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
        $request->validate([

        'zonas' => 'required',
        'precio' => 'required|numeric',
        'abono' => 'nullable|numeric',
        'hora' => 'required',
        'fecha_cita' => 'required|date',

    ]);

    // Validar que exista un cliente
    if(empty($request->cliente_id) && empty($request->cliente_manual)){
        return back()
            ->withErrors([
                'cliente' => 'Debe seleccionar un cliente o escribir uno nuevo.'
            ])
            ->withInput();
    }

    $cita = new Cita();

    $cita->cliente_id = $request->cliente_id ?: null;
    $cita->cliente_manual = $request->cliente_manual ?: null;

    $cita->zonas = $request->zonas;
    $cita->precio = $request->precio;
    $cita->abono = $request->abono ?? 0;
    $cita->saldo_pendiente = $request->precio - ($request->abono ?? 0);
    $cita->hora = $request->hora;
    $cita->fecha_cita = $request->fecha_cita;

    $cita->save();

    return redirect()->route('citas.index')->with('success','Cita registrada correctamente.');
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

        $cita = Cita::findOrFail($id);


        $request->validate([

            'zonas'=>'required',
            'precio'=>'required|numeric',
            'hora'=>'required',
            'fecha_cita'=>'required|date',

        ]);
        // Validar cliente

        if(!$request->cliente_id && !$request->cliente_manual){

            return back()
            ->withErrors([
                'cliente'=>'Debe seleccionar un cliente o escribir uno nuevo.'
            ])
            ->withInput();

        }

        // Cliente registrado

        if($request->cliente_id){
            $cita->cliente_id=$request->cliente_id;

            $cita->cliente_manual=null;
        }else{
            // Cliente manual


            $cita->cliente_id=null;

            $cita->cliente_manual=$request->cliente_manual;


        }

        // Datos editables
        $cita->zonas=$request->zonas;
        $cita->precio=$request->precio;
        // Mantener abono

        $abono=$cita->abono ?? 0;
        // Actualizar saldo

        $cita->saldo_pendiente=$request->precio-$abono;
        $cita->hora=$request->hora;
        $cita->fecha_cita=$request->fecha_cita;
        // No tocar estado

        $cita->estado=$cita->estado;



        $cita->save();



        return redirect()
        ->route('citas.index')
        ->with('success','Cita actualizada correctamente.');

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
    }

    public function cancelar($id)
    {
        $cita = Cita::find($id);
        $cita->Estado = 'Cancelada';
        $cita->save();

        return redirect()->route('citas.index');
    }

    public function obtenerAbono($id)
    {
        $cita = Cita::find($id);
        return view('citas.abonar', compact('cita'));
    }

    public function abonar(Request $request, Cita $cita)
    {
        $monto = $request->input('monto');
        $cita->abono += $monto;
        $cita->saldo_pendiente -= $monto;
        if ($cita->saldo_pendiente <= 0) {
            $cita->estado = 'Pagada';
            $cita->saldo_pendiente = 0;
        }
        $cita->save();

        return redirect()->route('citas.index');
    }   

    public function verPagadas(Request $request)
    {
        $buscar = trim($request->input('buscar'));

        $citas = Cita::with('cliente')
            ->when($buscar, function($query, $buscar){
                $query->whereHas('cliente', function ($q) use ($buscar) {
                    $q->where('nombre', 'LIKE', "%{$buscar}%")
                    ->orWhere('apellido', 'LIKE', "%{$buscar}%");
                })
                ->orWhere('zonas', 'LIKE', "%{$buscar}%");
            })
            ->get();

        return view('citas.completadas', compact('citas','buscar'));
    }

    public function verCanceladas(Request $request)
    {
        $buscar = trim($request->input('buscar'));

        $citas = Cita::with('cliente')
            ->when($buscar, function($query, $buscar){
                $query->whereHas('cliente', function ($q) use ($buscar) {
                    $q->where('nombre', 'LIKE', "%{$buscar}%")
                    ->orWhere('apellido', 'LIKE', "%{$buscar}%");
                })
                ->orWhere('zonas', 'LIKE', "%{$buscar}%");
            })
            ->get();

        return view('citas.canceladas', compact('citas','buscar'));
    }

    public function pdf(Cita $cita)
    {

        $cita->load('cliente');

        $pdf = Pdf::loadView(
            'pdf.cita',
            compact('cita')
        );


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


        return $pdf->stream(
            'reporte-citas.pdf'
        );

    }

    public function nuevaCitaCliente($cliente)
    {
        $cliente = Cliente::findOrFail($cliente);

        return view('citas.nueva_cliente', compact('cliente'));
    }
}
