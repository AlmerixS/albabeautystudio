<?php

namespace App\Models;

use App\Support\Dispositivo;
use Illuminate\Database\Eloquent\Model;

/*
| Un registro de la bitácora: quién hizo qué, cuándo y desde dónde.
| Se escribe con App\Services\Bitacora, nunca a mano.
*/
class Actividad extends Model
{
    protected $table = 'actividades';

    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'usuario',
        'accion',
        'modulo',
        'descripcion',
        'sujeto_tipo',
        'sujeto_id',
        'cambios',
        'ip',
        'navegador',
        'metodo',
        'ruta',
    ];

    protected $casts = [
        'cambios' => 'array',
        'created_at' => 'datetime',
    ];

    /*
     * Tipos de acción: nombre para mostrar, ícono y tono de color
     * (siguiendo el patrón de colores de la app).
     */
    public const ACCIONES = [
        'crear' => ['Registro', 'fa-plus', 'rosa'],
        'editar' => ['Edición', 'fa-pen', 'gris'],
        'pago' => ['Pago', 'fa-money-bill-wave', 'verde'],
        'estado' => ['Cambio de estado', 'fa-arrows-rotate', 'ambar'],
        'cancelar' => ['Cancelación', 'fa-ban', 'rojo'],
        'anular' => ['Anulación', 'fa-ban', 'rojo'],
        'eliminar' => ['Eliminación', 'fa-trash', 'rojo'],
        'imprimir' => ['Impresión', 'fa-print', 'gris'],
        'descargar' => ['Descarga', 'fa-download', 'gris'],
        'sesion' => ['Sesión', 'fa-right-to-bracket', 'gris'],
        'seguridad' => ['Seguridad', 'fa-shield-halved', 'ambar'],
        'otro' => ['Otra acción', 'fa-circle-dot', 'gris'],
    ];

    public const MODULOS = [
        'Sesión',
        'Citas',
        'Clientes',
        'Ventas',
        'Viajes de compra',
        'Parámetros de compra',
        'Reportes',
        'Usuarios',
        'Perfil',
        'Bitácora',
        'Seguridad',
        'General',
    ];

    public function usuarioRelacion()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function getDispositivoAttribute(): string
    {
        return Dispositivo::describir($this->navegador);
    }

    public function getIconoDispositivoAttribute(): string
    {
        return Dispositivo::icono($this->navegador);
    }

    public function getAccionNombreAttribute(): string
    {
        return self::ACCIONES[$this->accion][0] ?? ucfirst($this->accion);
    }

    public function getAccionIconoAttribute(): string
    {
        return self::ACCIONES[$this->accion][1] ?? 'fa-circle-dot';
    }

    public function getAccionTonoAttribute(): string
    {
        return self::ACCIONES[$this->accion][2] ?? 'gris';
    }
}
