<?php

namespace App\Models;

use App\Models\Cliente;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Cita extends Model
{
    protected $casts = [
        'fecha_cita' => 'date',
        'precio' => 'decimal:2',
        'abono' => 'decimal:2',
        'saldo_pendiente' => 'decimal:2',
        'sesiones_totales' => 'integer',
        'numero_sesion' => 'integer',
    ];

    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    /*
     * Nombre de la clienta (registrada o escrita a mano).
     */
    public function getNombreClienteAttribute(): string
    {
        if ($this->cliente) {
            return trim($this->cliente->nombre . ' ' . $this->cliente->apellido);
        }

        return $this->cliente_manual ?: 'Sin nombre';
    }

    /*
     * Fecha y hora legibles: 10/12/2026 a las 03:30 pm
     */
    public function getFechaLegibleAttribute(): string
    {
        $fecha = $this->fecha_cita ? $this->fecha_cita->format('d/m/Y') : '';
        $hora = $this->hora ? Carbon::parse($this->hora)->format('h:i a') : '';

        return trim($fecha . ($hora ? ' a las ' . $hora : ''));
    }

    public function fechaYaPaso(): bool
    {
        return Carbon::parse(
            $this->getRawOriginal('fecha_cita') . ' ' .
            $this->getRawOriginal('hora')
        )->isPast();
    }
    
    /*
     * Saldos pendientes: citas que ya pasaron, no se cancelaron y todavía deben dinero.
     */
    public function scopeSaldosPendientes($query)
    {
        return $query->where('estado', 'Pendiente')
            ->where('saldo_pendiente', '>', 0)
            ->whereRaw('TIMESTAMP(fecha_cita, hora) < NOW()');
    }

    public function pagos()
    {
        return $this->hasMany(CitaPago::class)
            ->orderByDesc('fecha_pago');
    }
}