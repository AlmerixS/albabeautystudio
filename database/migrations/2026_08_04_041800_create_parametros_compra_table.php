<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| Valores por defecto con los que se crea cada viaje nuevo.
| Es una tabla de una sola fila: cada viaje copia estos valores
| al crearse, así un cambio aquí no altera viajes anteriores.
*/
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parametros_compra', function (Blueprint $table) {
            $table->id();
            $table->decimal('tipo_cambio', 10, 4)->default(26.22);
            $table->decimal('porcentaje_isv_usa', 5, 2)->default(8.25);
            $table->decimal('porcentaje_gasto', 5, 2)->default(14.00);
            $table->decimal('multiplicador_venta', 5, 2)->default(1.80);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('parametros_compra');
    }
};
