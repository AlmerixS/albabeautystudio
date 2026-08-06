<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Producto extends Model
{

    use HasFactory;


    protected $fillable = [

        'nombre',
        'nombre_normalizado',
        'marca',
        'categoria',
        'activo'

    ];



    public static function normalizarNombre($nombre)
    {

        return strtoupper(
            trim(
                preg_replace('/\s+/', ' ', $nombre)
            )
        );

    }



    public function detalles()
    {
        return $this->hasMany(CompraDetalle::class);
    }


}