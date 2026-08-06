<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Compra extends Model
{

    use HasFactory;


    protected $fillable = [

        'nombre',
        'fecha',
        'pais',
        'ciudad',
        'moneda',
        'tipo_cambio',
        'porcentaje_gasto',
        'observaciones',
        'estado'

    ];



    public function detalles()
    {
        return $this->hasMany(CompraDetalle::class);
    }


}