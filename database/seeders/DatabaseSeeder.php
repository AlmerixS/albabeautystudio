<?php

namespace Database\Seeders;

use App\Models\ParametroCompra;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(CategoriaSeeder::class);

        // Valores por defecto de los viajes de compra (fila única).
        ParametroCompra::actual();
    }
}
