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
        Schema::create('citas', function (Blueprint $table) {
            $table->id();

            // Cliente registrado (opcional)
            $table->foreignId('cliente_id')
                ->nullable()
                ->constrained('clientes')
                ->nullOnDelete();

            // Cliente escrito manualmente
            $table->string('cliente_manual')->nullable();

            // Servicio o zonas a trabajar
            $table->text('zonas');

            /*
            * Tratamiento por sesiones.
            * Ejemplo:
            * tratamiento: Depilación láser
            * sesiones_totales: 6
            * numero_sesion: 2
            */
            $table->string('tratamiento')->nullable();

            $table->unsignedSmallInteger('sesiones_totales')
                ->nullable();

            $table->unsignedSmallInteger('numero_sesion')
                ->nullable();

            // Valores de la cita
            $table->decimal('precio', 10, 2);

            $table->decimal('abono', 10, 2)
                ->nullable();

            /*
            * Solo se llena cuando existe un abono.
            * Ejemplos: Efectivo, Transferencia.
            */
            $table->string('forma_pago', 30)
                ->nullable();

            $table->decimal('saldo_pendiente', 10, 2)
                ->nullable();

            $table->time('hora');
            $table->date('fecha_cita');

            $table->string('estado')
                ->default('Pendiente');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('citas');
    }
};

//https://xhamster.com/videos/big-tittied-booty-call-babe-comes-over-to-get-a-hard-dicking-xhXidHV