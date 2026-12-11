<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| De qué lote (producto de un viaje) salió cada unidad vendida.
| Permite saber el costo real de cada venta y recalcularlo
| si se corrigen los parámetros del viaje.
*/
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('venta_detalle_lotes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('venta_detalle_id')
                ->constrained('venta_detalles')
                ->cascadeOnDelete();
            $table->foreignId('compra_detalle_id')
                ->constrained('compra_detalles')
                ->restrictOnDelete();
            $table->integer('cantidad');
            $table->decimal('costo_unitario', 10, 2);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('venta_detalle_lotes');
    }
};
