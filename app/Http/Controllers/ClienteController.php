<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clientes = Cliente::all();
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
        $editarclien->save();
       

        return redirect()->route('clientes.index');
    }


    public function deshabilitar($id)
    {
        $clientes = Cliente::find($id);
        $clientes->Estado = 'Deshabilitado';
        $clientes->save();
        
        return redirect()->route('clientes.index');
    }

     public function verDeshabilitadas()
    {
        $veractivas = Cliente::all();
        return view('clientes.veractivas', compact('veractivas'));
    }


     public function activar($id)
    {
        $clientes = Cliente::find($id);
        $clientes->Estado = 'Activo';
        $clientes->save();
        
        return redirect()->route('clientes.index');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Cliente $cliente)
    {
        //
    }
}
