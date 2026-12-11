<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CompraDetalle extends Model
{
    use HasFactory;

    /*
     * Solo datos que deben poder venir desde el formulario.
     * Los demás se calcularán internamente en el sistema.
     */
    protected $fillable = [
        'compra_id',
        'producto_id',
        'cantidad',
        'precio_compra_usd',
    ];

    protected $casts = [
        'cantidad' => 'integer',
        'vendidos' => 'integer',
        'existencia' => 'integer',

        'precio_compra_usd' => 'decimal:2',
        'isv_usa' => 'decimal:4',
        'valor_neto_usd' => 'decimal:4',

        'precio_compra_l' => 'decimal:2',
        'gastos_asignados' => 'decimal:2',
        'costo_unitario' => 'decimal:2',
        'precio_venta' => 'decimal:2',
        'utilidad' => 'decimal:2',
        'utilidad_total' => 'decimal:2',
        'costo_global' => 'decimal:2',
    ];

    public function compra()
    {
        return $this->belongsTo(Compra::class);
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    /*
     * Unidades de este lote que se han vendido (y en qué venta).
     */
    public function ventaLotes()
    {
        return $this->hasMany(VentaDetalleLote::class);
    }

    /*
     * Desglose de dólares: precio + ISV de USA, multiplicado por la cantidad.
     */
    public function getTotalCompraUsdAttribute()
    {
        return round($this->cantidad * $this->precio_compra_usd, 2);
    }

    public function getTotalNetoUsdAttribute()
    {
        return round($this->cantidad * $this->valor_neto_usd, 2);
    }

    /*
     * Este valor no se guarda en la base de datos.
     * Se calcula cuando necesites mostrarlo.
     */
    public function getTotalVentaAttribute()
    {
        return round($this->cantidad * $this->precio_venta, 2);
    }
}