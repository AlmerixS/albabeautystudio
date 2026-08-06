<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class CompraDetalle extends Model
{

    use HasFactory;



    protected $fillable = [

        'compra_id',

        'producto_id',

        'cantidad',

        'precio_compra_usd',

        'precio_venta',

        'isv_usa',

        'valor_neto_usd',

        'precio_compra_l',

        'gastos_asignados',

        'costo_unitario',

        'utilidad',

        'utilidad_total',

        'costo_global',

        'vendidos',

        'existencia'

    ];



    public function compra()
    {
        return $this->belongsTo(Compra::class);
    }



    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }


}