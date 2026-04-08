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
        Schema::table('cotizacion_detalle_producciones', function (Blueprint $table) {
            $table->foreign(['cotizacion_detalle_id'], 'fk_cotizacion_detalle_producciones_cotizacion_detalles1')->references(['id'])->on('cotizacion_detalles')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['cotizacione_id'], 'fk_cotizacion_detalle_producciones_cotizaciones1')->references(['id'])->on('cotizaciones')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['producto_produccione_id'], 'fk_cotizacion_detalle_producciones_producto_producciones1')->references(['id'])->on('producto_producciones')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cotizacion_detalle_producciones', function (Blueprint $table) {
            $table->dropForeign('fk_cotizacion_detalle_producciones_cotizacion_detalles1');
            $table->dropForeign('fk_cotizacion_detalle_producciones_cotizaciones1');
            $table->dropForeign('fk_cotizacion_detalle_producciones_producto_producciones1');
        });
    }
};
