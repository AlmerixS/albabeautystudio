<?php

namespace App\Models;

use App\Support\Dispositivo;
use Illuminate\Database\Eloquent\Model;

/*
| Un ingreso de un usuario a la app (fecha, hora, IP y navegador).
*/
class InicioSesion extends Model
{
    protected $table = 'inicios_sesion';

    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'ip',
        'navegador',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /*
     * Nombre corto del navegador y sistema, a partir del user agent.
     */
    public function getDispositivoAttribute(): string
    {
        return Dispositivo::describir($this->navegador);
    }
}
