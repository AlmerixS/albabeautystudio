<?php

namespace App\Http\Controllers;

use App\Models\Viaje;
use Illuminate\Http\Request;

class ViajeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
      public function index()
    {

        $viajes = Viaje::latest()
                    ->get();


        return view(
            'viajes.index',
            compact('viajes')
        );

    }



    public function create()
    {

        return view('viajes.create');

    }



    public function store(Request $request)
    {

        $request->validate([

            'nombre'=>'required',
            'fecha'=>'required',
            'tipo_cambio'=>'required'

        ]);



        Viaje::create([

            'nombre'=>$request->nombre,

            'fecha'=>$request->fecha,

            'pais'=>$request->pais,

            'ciudad'=>$request->ciudad,

            'moneda'=>$request->moneda,

            'tipo_cambio'=>$request->tipo_cambio,

            'gastos_generales'=>$request->gastos_generales,

            'observaciones'=>$request->observaciones


        ]);



        return redirect()
                ->route('viajes.index')
                ->with(
                    'success',
                    'Viaje creado correctamente'
                );

    }

    /**
     * Display the specified resource.
     */
    public function show(Viaje $viaje)
    {

        $viaje->load('detalles.producto');


        return view(
            'viajes.show',
            compact('viaje')
        );

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Viaje $viaje)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Viaje $viaje)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Viaje $viaje)
    {

        $viaje->delete();


        return back();

    }

}
