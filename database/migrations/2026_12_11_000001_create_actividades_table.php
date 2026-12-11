<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| Bitácora de actividad: cada acción que hace un usuario en la app
| (registrar, editar, cancelar, imprimir, descargar, iniciar sesión...).
*/
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('actividades', function (Blueprint $table) {
            $table->id();

            // Si el usuario se elimina, el registro se conserva con su nombre
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('usuario', 150)->nullable();

            $table->string('accion', 30);
            $table->string('modulo', 50);
            $table->string('descripcion', 500);

            // Lo que se tocó (por ejemplo una cita o una venta) y qué cambió
            $table->string('sujeto_tipo', 100)->nullable();
            $table->unsignedBigInteger('sujeto_id')->nullable();
            $table->json('cambios')->nullable();

            $table->string('ip', 45)->nullable();
            $table->string('navegador', 255)->nullable();
            $table->string('metodo', 10)->nullable();
            $table->string('ruta', 255)->nullable();

            $table->timestamp('created_at')->useCurrent();

            $table->index('created_at');
            $table->index(['user_id', 'created_at']);
            $table->index(['modulo', 'created_at']);
            $table->index(['sujeto_tipo', 'sujeto_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('actividades');
    }
};
