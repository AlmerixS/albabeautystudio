<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/*
| Unidades de una línea de venta que salieron de un lote concreto
| (un producto dentro de un viaje de compra).
*/
class VentaDetalleLote extends Model
{
    protected $fillable = [
        'venta_detalle_id',
        'compra_detalle_id',
        'cantidad',
        'costo_unitario',
    ];

    protected $casts = [
        'cantidad' => 'integer',
        'costo_unitario' => 'decimal:2',
    ];

    public function ventaDetalle()
    {
        return $this->belongsTo(VentaDetalle::class);
    }

    public function compraDetalle()
    {
        return $this->belongsTo(CompraDetalle::class);
    }
}
