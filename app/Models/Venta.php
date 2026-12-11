<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/*
| Venta registrada en la tienda (comprobante interno, no factura fiscal).
*/
class Venta extends Model
{
    public const FORMAS_PAGO = ['Efectivo', 'Transferencia'];

    protected $fillable = [
        'fecha',
        'cliente_id',
        'cliente_nombre',
        'user_id',
        'subtotal',
        'descuento',
        'total',
        'forma_pago',
        'referencia_pago',
        'foto_transferencia',
        'monto_recibido',
        'cambio',
        'observaciones',
        'estado',
        'anulada_at',
        'motivo_anulacion',
    ];

    protected $casts = [
        'fecha' => 'datetime',
        'anulada_at' => 'datetime',
        'subtotal' => 'decimal:2',
        'descuento' => 'decimal:2',
        'total' => 'decimal:2',
        'monto_recibido' => 'decimal:2',
        'cambio' => 'decimal:2',
    ];

    public function detalles()
    {
        return $this->hasMany(VentaDetalle::class);
    }

    public function cliente()
    {
        return $this->belongsTo(Cliente::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function scopeCompletadas($query)
    {
        return $query->where('estado', 'completada');
    }

    public function getAnuladaAttribute(): bool
    {
        return $this->estado === 'anulada';
    }

    /*
     * Número de venta con formato: #0001.
     */
    public function getNumeroAttribute(): string
    {
        return '#' . str_pad($this->id, 4, '0', STR_PAD_LEFT);
    }

    /*
     * Nombre a mostrar del cliente (registrado, escrito a mano o consumidor final).
     */
    public function getNombreClienteAttribute(): string
    {
        if ($this->cliente) {
            return trim($this->cliente->nombre . ' ' . $this->cliente->apellido);
        }

        return $this->cliente_nombre ?: 'Consumidor final';
    }

    /*
     * Costo real de lo vendido (según el viaje del que salió cada unidad).
     */
    public function getCostoAttribute(): float
    {
        return round((float) $this->detalles->sum('costo_total'), 2);
    }

    public function getUtilidadAttribute(): float
    {
        return round((float) $this->total - $this->costo, 2);
    }
}
