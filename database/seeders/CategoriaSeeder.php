<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

/*
| Categorías iniciales: las mismas hojas que usa el Excel de compras.
*/
class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            ['nombre' => 'Ropa', 'icono' => 'fa-shirt'],
            ['nombre' => 'Medicamentos', 'icono' => 'fa-pills'],
            ['nombre' => 'Skin Care', 'icono' => 'fa-pump-soap'],
            ['nombre' => 'Zapatos', 'icono' => 'fa-shoe-prints'],
            ['nombre' => 'Carteras', 'icono' => 'fa-bag-shopping'],
        ];

        foreach ($categorias as $orden => $categoria) {
            Categoria::firstOrCreate(
                ['nombre' => $categoria['nombre']],
                $categoria + ['orden' => $orden + 1, 'activo' => true]
            );
        }
    }
}
