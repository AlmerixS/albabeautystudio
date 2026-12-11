<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VentaDetalle extends Model
{
    protected $fillable = [
        'venta_id',
        'producto_id',
        'cantidad',
        'precio_unitario',
        'precio_sugerido',
        'subtotal',
        'costo_total',
    ];

    protected $casts = [
        'precio_unitario' => 'decimal:2',
        'precio_sugerido' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'costo_total' => 'decimal:2',
    ];

    public function venta()
    {
        return $this->belongsTo(Venta::class);
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    /*
     * De qué lotes (viajes) salieron las unidades vendidas.
     */
    public function lotes()
    {
        return $this->hasMany(VentaDetalleLote::class);
    }

    public function getUtilidadAttribute(): float
    {
        return round((float) $this->subtotal - (float) $this->costo_total, 2);
    }

    
}