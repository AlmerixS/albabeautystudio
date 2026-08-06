<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use App\Models\Producto;
use App\Models\CompraDetalle;
use Illuminate\Http\Request;


class CompraDetalleController extends Controller
{


    public function create(Compra $compra)
    {

        $productos = Producto::where('activo', true)
            ->orderBy('nombre')
            ->get();


        return view(
            'compras.productos.create',
            compact(
                'compra',
                'productos'
            )
        );

    }




    public function store(Request $request, Compra $compra)
    {

        $request->validate([

            'cantidad' => 'required|integer|min:1',

            'precio_compra_usd' => 'required|numeric|min:0',

            'precio_venta' => 'required|numeric|min:0',

        ]);



        /*
        |--------------------------------------------------------------------------
        | Buscar o crear producto
        |--------------------------------------------------------------------------
        */


        if($request->producto_id)
        {

            // Producto existente

            $producto = Producto::findOrFail(
                $request->producto_id
            );


        }
        else
        {

            // Producto nuevo

            $nombreNormalizado =
                Producto::normalizarNombre(
                    $request->nombre_producto
                );


            $producto = Producto::create([

                'nombre'=>$request->nombre_producto,

                'nombre_normalizado'=>$nombreNormalizado,

                'marca'=>$request->marca,

                'categoria'=>$request->categoria,

                'activo'=>true

            ]);

        }




        /*
        |--------------------------------------------------------------------------
        | Cálculos del producto
        |--------------------------------------------------------------------------
        */


        $cantidad = $request->cantidad;


        $precioCompraUsd =
            $request->precio_compra_usd;



        // ISV USA 8.25%

        $isv =
            $precioCompraUsd * 0.0825;



        // Valor neto USD

        $valorNetoUsd =
            $precioCompraUsd + $isv;




        // Conversión a moneda local

        $precioCompraL =
            $valorNetoUsd * $compra->tipo_cambio;




        // Gastos según porcentaje del viaje

        $gastos =
            $precioCompraL *
            ($compra->porcentaje_gasto / 100);




        // Costo unitario

        $costoUnitario =
            $precioCompraL + $gastos;



        // Utilidad por unidad

        $utilidad =
            $request->precio_venta - $costoUnitario;



        // Utilidad total

        $utilidadTotal =
            $utilidad * $cantidad;



        // Costo global

        $costoGlobal =
            $costoUnitario * $cantidad;




        /*
        |--------------------------------------------------------------------------
        | Guardar detalle
        |--------------------------------------------------------------------------
        */


        CompraDetalle::create([


            'compra_id'=>$compra->id,

            'producto_id'=>$producto->id,


            'cantidad'=>$cantidad,


            'precio_compra_usd'=>$precioCompraUsd,


            'isv_usa'=>$isv,


            'valor_neto_usd'=>$valorNetoUsd,


            'precio_compra_l'=>$precioCompraL,


            'gastos_asignados'=>$gastos,


            'costo_unitario'=>$costoUnitario,


            'precio_venta'=>$request->precio_venta,


            'utilidad'=>$utilidad,


            'utilidad_total'=>$utilidadTotal,


            'costo_global'=>$costoGlobal,


            'vendidos'=>0,


            'existencia'=>$cantidad,


        ]);



        return redirect()

            ->route(
                'compras.show',
                $compra
            )

            ->with(
                'success',
                'Producto agregado correctamente'
            );

    }


}