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
       Schema::create('compra_detalles', function (Blueprint $table) {

    $table->id();



            /*
            Relación con compra/lote
            */

            $table->foreignId('compra_id')
                ->constrained('compras')
                ->cascadeOnDelete();



            /*
            Producto del catálogo
            */

            $table->foreignId('producto_id')
                ->constrained('productos')
                ->cascadeOnDelete();




            /*
            Datos ingresados
            */


            $table->integer('cantidad');


            $table->decimal(
                'precio_compra_usd',
                10,
                2
            );


            $table->decimal(
                'precio_venta',
                10,
                2
            );




            /*
            Datos calculados
            */


            $table->decimal(
                'isv_usa',
                10,
                4
            )
            ->default(0);



            $table->decimal(
                'valor_neto_usd',
                10,
                4
            );



            $table->decimal(
                'precio_compra_l',
                10,
                2
            );



            $table->decimal(
                'gastos_asignados',
                10,
                2
            )
            ->default(0);




            $table->decimal(
                'costo_unitario',
                10,
                2
            );



            $table->decimal(
                'utilidad',
                10,
                2
            );



            $table->decimal(
                'utilidad_total',
                10,
                2
            );



            $table->decimal(
                'costo_global',
                10,
                2
            );




            /*
            Inventario
            */


            $table->integer('vendidos')
                ->default(0);



            $table->integer('existencia');



            $table->timestamps();


});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compra_detalles');
    }
};
