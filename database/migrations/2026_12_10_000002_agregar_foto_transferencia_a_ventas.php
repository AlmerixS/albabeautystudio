<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
| Foto del comprobante de transferencia (alternativa al número de referencia).
| Se guarda en storage/app/private y solo se ve con sesión iniciada.
*/
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->string('foto_transferencia')->nullable()->after('referencia_pago');
        });
    }

    public function down(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->dropColumn('foto_transferencia');
        });
    }
};
