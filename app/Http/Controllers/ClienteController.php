<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Cita;
use App\Services\Bitacora;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Cuántas citas tiene y cuánto debe de citas que ya pasaron
        $clientes = Cliente::withCount(['citas as citas_activas' => fn ($q) => $q->where('estado', '<>', 'Cancelada')])
            ->withSum(['citas as debe' => fn ($q) => $q->saldosPendientes()], 'saldo_pendiente')
            ->get();

        return view('clientes.index', compact('clientes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('clientes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $nuevocliente = new Cliente;
        $nuevocliente->dni= $request->dni ;        
        $nuevocliente->nombre = $request->nombre ;  
        $nuevocliente->apellido = $request->apellido ;  
        $nuevocliente->telefono = $request->codigo_pais .preg_replace('/[^0-9]/', '', $request->telefono);
        $nuevocliente->sexo = $request->sexo ;  
        $nuevocliente->save();

        Bitacora::registrar('crear', 'Clientes', "Registró a la clienta {$nuevocliente->nombre} {$nuevocliente->apellido}", $nuevocliente);
       
        return redirect()->route('clientes.index')->with('Completado');
    }

    /**
     * Display the specified resource.
     */
    public function show(Cliente $cliente)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($idcliente)
    {
        $buscarcliente = Cliente::findOrFail($idcliente);
        return view('clientes.edit', compact('buscarcliente'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $idcliente)
    {
        $editarclien = Cliente::find($idcliente);
        $editarclien->dni = $request ->dni ;
        $editarclien-> nombre= $request ->nombre ;
        $editarclien->apellido = $request ->apellido ;
        $editarclien->telefono = $request ->telefono ; 
        $editarclien->sexo = $request -> sexo;       

        $cambios = Bitacora::cambios($editarclien);
        $editarclien->save();

        Bitacora::registrar('editar', 'Clientes', "Editó los datos de {$editarclien->nombre} {$editarclien->apellido}", $editarclien, $cambios);
       

        return redirect()->route('clientes.index');
    }


    public function deshabilitar($id)
    {
        $clientes = Cliente::findOrFail($id);
        $clientes->Estado = 'Deshabilitado';
        $clientes->save();

        Bitacora::registrar('estado', 'Clientes', "Deshabilitó a {$clientes->nombre} {$clientes->apellido}", $clientes);
        
        return redirect()->route('clientes.index');
    }

     public function verDeshabilitadas()
    {
        $veractivas = Cliente::all();
        return view('clientes.veractivas', compact('veractivas'));
    }


     public function activar($id)
    {
        $clientes = Cliente::findOrFail($id);
        $clientes->Estado = 'Activo';
        $clientes->save();

        Bitacora::registrar('estado', 'Clientes', "Volvió a activar a {$clientes->nombre} {$clientes->apellido}", $clientes);
        
        return redirect()->route('clientes.index');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cliente $cliente)
    {
        //
    }

    public function registarDesdeCita(Cita $cita)
    {
        // Si la cita ya tiene un cliente registrado,
        // no necesitamos volver a registrar nada.
        if ($cita->cliente_id) {

            return redirect()
                ->route('citas.historial', $cita->cliente_id);
        }

        return view('clientes.registrarDesdeCita', compact('cita'));
    }

    public function guardarDesdeCita(Request $request, Cita $cita)
    {
        $request->validate([
            'dni' => 'nullable|string|max:20',
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'codigo_pais' => 'required',
            'telefono' => 'required|string|max:20',
            'sexo' => 'nullable|string',
        ]);

        $nuevocliente = new Cliente();

        $nuevocliente->dni = $request->dni;
        $nuevocliente->nombre = $request->nombre;
        $nuevocliente->apellido = $request->apellido;

        $nuevocliente->telefono =
            $request->codigo_pais .
            preg_replace('/[^0-9]/', '', $request->telefono);

        $nuevocliente->sexo = $request->sexo;

        $nuevocliente->save();

        // Vincular la cita con el nuevo cliente
        $cita->cliente_id = $nuevocliente->id;
        $cita->cliente_manual = null;
        $cita->save();

        Bitacora::registrar(
            'crear',
            'Clientes',
            "Registró a la clienta {$nuevocliente->nombre} {$nuevocliente->apellido} desde una cita y la vinculó",
            $nuevocliente
        );

        return redirect()
            ->route('citas.historial', $nuevocliente->id)
            ->with('success', 'Cliente registrado correctamente y cita vinculada.');
    }
}
