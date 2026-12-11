<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CitaPago extends Model
{
    protected $fillable = [
        'cita_id',
        'monto',
        'forma_pago',
        'fecha_pago',
        'observaciones',
    ];

    protected $casts = [
        'monto' => 'decimal:2',
        'fecha_pago' => 'datetime',
    ];

    public function cita()
    {
        return $this->belongsTo(Cita::class);
    }
}