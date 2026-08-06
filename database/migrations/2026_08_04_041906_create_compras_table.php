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

            // Nombre del lote/viaje
            $table->string('nombre');

            $table->date('fecha');


            $table->string('pais')
                ->default('Estados Unidos');


            $table->string('ciudad')
                ->nullable();


            // Moneda de compra
            $table->string('moneda')
                ->default('USD');


            // Conversión a moneda local
            $table->decimal('tipo_cambio',10,4);


            // Porcentaje aplicado a los costos
            // Ejemplo: 14%
            $table->decimal('porcentaje_gasto',5,2)
                ->default(14);



            $table->text('observaciones')
                ->nullable();



            $table->enum('estado',[
                'abierta',
                'cerrada'
            ])
            ->default('abierta');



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
