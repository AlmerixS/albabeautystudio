<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use Illuminate\Http\Request;


class CompraController extends Controller
{

    /**
     * Mostrar todas las compras
     */
    public function index()
    {

        $compras = Compra::latest()
            ->get();


        return view(
            'compras.index',
            compact('compras')
        );

    }



    /**
     * Formulario crear compra
     */
    public function create()
    {

        return view(
            'compras.create'
        );

    }




    /**
     * Guardar compra
     */
    public function store(Request $request)
    {
        
        $request->validate([

            'nombre' => 'required|string|max:255',

            'fecha' => 'required|date',

            'pais' => 'nullable|string|max:255',

            'ciudad' => 'nullable|string|max:255',

            'moneda' => 'required|string|max:10',

            'tipo_cambio' => 'required|numeric|min:0',

            'porcentaje_gasto' => 'required|numeric|min:0',

            'observaciones' => 'nullable|string',

        ]);

       

        Compra::create([

            'nombre'=>$request->nombre,

            'fecha'=>$request->fecha,

            'pais'=>$request->pais ?? 'Estados Unidos',

            'ciudad'=>$request->ciudad,

            'moneda'=>$request->moneda,

            'tipo_cambio'=>$request->tipo_cambio,

            'porcentaje_gasto'=>$request->porcentaje_gasto,

            'observaciones'=>$request->observaciones,

            'estado'=>'abierta'

        ]);



        return redirect()

            ->route('compras.index')

            ->with(
                'success',
                'Compra creada correctamente'
            );

    }




    /**
     * Mostrar detalle de una compra
     */
    public function show(Compra $compra)
    {

        $compra->load([
            'detalles.producto'
        ]);


        return view(
            'compras.show',
            compact('compra')
        );

    }





    /**
     * Formulario editar
     */
    public function edit(Compra $compra)
    {

        return view(
            'viajes.edit',
            compact('compra')
        );

    }





    /**
     * Actualizar compra
     */
    public function update(Request $request, Compra $compra)
    {

        $request->validate([

            'nombre'=>'required|string|max:255',

            'fecha'=>'required|date',

            'tipo_cambio'=>'required|numeric',

            'porcentaje_gasto'=>'required|numeric'

        ]);



        $compra->update([

            'nombre'=>$request->nombre,

            'fecha'=>$request->fecha,

            'pais'=>$request->pais,

            'ciudad'=>$request->ciudad,

            'moneda'=>$request->moneda,

            'tipo_cambio'=>$request->tipo_cambio,

            'porcentaje_gasto'=>$request->porcentaje_gasto,

            'observaciones'=>$request->observaciones

        ]);



        return redirect()

            ->route('compras.index')

            ->with(
                'success',
                'Compra actualizada correctamente'
            );

    }





    /**
     * Eliminar compra
     */
    public function destroy(Compra $compra)
    {

        $compra->delete();


        return redirect()

            ->route('compras.index')

            ->with(
                'success',
                'Compra eliminada correctamente'
            );

    }

}