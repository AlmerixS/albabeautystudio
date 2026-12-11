<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('compras', function (Blueprint $table) {
            $table->id();

            // Nombre del lote o viaje
            $table->string('nombre');

            $table->date('fecha');

            $table->string('pais')
                ->default('Estados Unidos');

            $table->string('ciudad')
                ->nullable();

            // Moneda en la que se realiza la compra
            $table->string('moneda')
                ->default('USD');

            // Conversión de USD a lempiras
            $table->decimal('tipo_cambio', 10, 4);

            // Porcentaje de impuesto de Estados Unidos
            // Ejemplo: 8.25%
            $table->decimal('porcentaje_isv_usa', 5, 2)
                ->default(8.25);

            // Porcentaje de gastos adicionales
            // Ejemplo: 14%
            $table->decimal('porcentaje_gasto', 5, 2)
                ->default(14.00);

            // Multiplicador para calcular el precio sugerido
            // Ejemplo: costo × 1.80
            $table->decimal('multiplicador_venta', 5, 2)
                ->default(1.80);

            $table->text('observaciones')
                ->nullable();

            $table->enum('estado', [
                'abierta',
                'cerrada',
            ])->default('abierta');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compras');
    }
};
