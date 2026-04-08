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
        Schema::table('venta_detalles', function (Blueprint $table) {
            $table->foreign(['producto_produccione_id'], 'fk_venta_detalles_producto_producciones1')->references(['id'])->on('producto_producciones')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['producto_id'], 'fk_venta_detalles_productos1')->references(['id'])->on('productos')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['venta_id'], 'fk_venta_detalles_ventas1')->references(['id'])->on('ventas')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('venta_detalles', function (Blueprint $table) {
            $table->dropForeign('fk_venta_detalles_producto_producciones1');
            $table->dropForeign('fk_venta_detalles_productos1');
            $table->dropForeign('fk_venta_detalles_ventas1');
        });
    }
};
