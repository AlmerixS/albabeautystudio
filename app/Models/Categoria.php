<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/*
| Categoría de producto. Equivale a una hoja del Excel de compras
| (Ropa, Medicamentos, Skin Care, Zapatos, Carteras...).
*/
class Categoria extends Model
{
    protected $fillable = [
        'nombre',
        'icono',
        'orden',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
        'orden' => 'integer',
    ];

    public function productos()
    {
        return $this->hasMany(Producto::class);
    }

    public function scopeActivas($query)
    {
        return $query->where('activo', true)->orderBy('orden')->orderBy('nombre');
    }
}
