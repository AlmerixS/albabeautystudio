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
        Schema::create('productos', function (Blueprint $table) {
               $table->id();

                // Nombre mostrado al usuario
                $table->string('nombre');

                // Nombre limpio para comparar duplicados
                $table->string('nombre_normalizado')
                    ->nullable();

                $table->string('marca')
                    ->nullable();

                $table->foreignId('categoria_id')
                    ->nullable()
                    ->constrained('categorias')
                    ->nullOnDelete();

                $table->boolean('activo')
                    ->default(true);

                $table->timestamps();



        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
