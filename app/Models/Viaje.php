<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Viaje extends Model
{
     protected $fillable = [

        'nombre',
        'fecha',
        'pais',
        'ciudad',
        'moneda',
        'tipo_cambio',
        'gastos_generales',
        'observaciones',
        'estado'

    ];

    public function detalles()
    {
        return $this->hasMany(CompraDetalle::class);
    }
}
