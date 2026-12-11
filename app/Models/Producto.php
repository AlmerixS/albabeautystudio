<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Producto extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'nombre_normalizado',
        'marca',
        'categoria_id',
        'activo',
    ];

    protected $casts = [
        'activo' => 'boolean',
    ];

    /*
     * Clave para reconocer un producto aunque se escriba distinto:
     * sin tildes, en mayúsculas y sin espacios de más.
     * "Jabón  CeraVe" y "jabon cerave" dan "JABON CERAVE".
     */
    public static function normalizarNombre($nombre)
    {
        return mb_strtoupper(
            trim(
                preg_replace('/\s+/', ' ', Str::ascii((string) $nombre))
            )
        );
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function detalles()
    {
        return $this->hasMany(CompraDetalle::class);
    }

     public function ventaDetalles()
    {
        return $this->hasMany(VentaDetalle::class);
    }   
}