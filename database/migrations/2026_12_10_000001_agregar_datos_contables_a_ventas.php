<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| Datos para llevar una contabilidad interna de cada venta:
| cliente, descuento, pago recibido, quién la registró y anulación.
*/
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->foreignId('cliente_id')
                ->nullable()
                ->after('fecha')
                ->constrained('clientes')
                ->nullOnDelete();
            $table->string('cliente_nombre')->nullable()->after('cliente_id');
            $table->foreignId('user_id')
                ->nullable()
                ->after('cliente_nombre')
                ->constrained('users')
                ->nullOnDelete();

            $table->decimal('subtotal', 10, 2)->default(0)->after('user_id');
            $table->decimal('descuento', 10, 2)->default(0)->after('subtotal');

            $table->string('referencia_pago')->nullable()->after('forma_pago');
            $table->decimal('monto_recibido', 10, 2)->nullable()->after('referencia_pago');
            $table->decimal('cambio', 10, 2)->nullable()->after('monto_recibido');

            $table->enum('estado', ['completada', 'anulada'])->default('completada')->after('observaciones');
            $table->timestamp('anulada_at')->nullable()->after('estado');
            $table->string('motivo_anulacion')->nullable()->after('anulada_at');
        });

        Schema::table('venta_detalles', function (Blueprint $table) {
            // Precio actual del producto al momento de vender (para ver descuentos).
            $table->decimal('precio_sugerido', 10, 2)->nullable()->after('precio_unitario');
        });
    }

    public function down(): void
    {
        Schema::table('venta_detalles', function (Blueprint $table) {
            $table->dropColumn('precio_sugerido');
        });

        Schema::table('ventas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('cliente_id');
            $table->dropConstrainedForeignId('user_id');
            $table->dropColumn([
                'cliente_nombre',
                'subtotal',
                'descuento',
                'referencia_pago',
                'monto_recibido',
                'cambio',
                'estado',
                'anulada_at',
                'motivo_anulacion',
            ]);
        });
    }
};
