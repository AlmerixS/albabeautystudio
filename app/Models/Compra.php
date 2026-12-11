<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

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
        'porcentaje_isv_usa',
        'porcentaje_gasto',
        'multiplicador_venta',
        'observaciones',
        'estado',
    ];

    protected $casts = [
        'fecha' => 'date',
        'tipo_cambio' => 'decimal:4',
        'porcentaje_isv_usa' => 'decimal:2',
        'porcentaje_gasto' => 'decimal:2',
        'multiplicador_venta' => 'decimal:2',
    ];

    public function detalles()
    {
        return $this->hasMany(CompraDetalle::class);
    }
}