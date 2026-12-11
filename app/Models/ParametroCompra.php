<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/*
| Valores por defecto para los viajes nuevos (dólar, ISV, gastos, margen).
| Hay una sola fila; usa ParametroCompra::actual() para obtenerla.
*/
class ParametroCompra extends Model
{
    protected $table = 'parametros_compra';

    protected $fillable = [
        'tipo_cambio',
        'porcentaje_isv_usa',
        'porcentaje_gasto',
        'multiplicador_venta',
    ];

    protected $casts = [
        'tipo_cambio' => 'decimal:4',
        'porcentaje_isv_usa' => 'decimal:2',
        'porcentaje_gasto' => 'decimal:2',
        'multiplicador_venta' => 'decimal:2',
    ];

    public static function actual(): self
    {
        return static::query()->first() ?? static::create([
            'tipo_cambio' => 26.22,
            'porcentaje_isv_usa' => 8.25,
            'porcentaje_gasto' => 14.00,
            'multiplicador_venta' => 1.80,
        ]);
    }
}
