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
        Schema::table('cotizacion_detalles', function (Blueprint $table) {
            $table->foreign(['cotizacione_id'], 'fk_cotizacion_detalles_cotizaciones1')->references(['id'])->on('cotizaciones')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['producto_id'], 'fk_cotizacion_detalles_productos1')->references(['id'])->on('productos')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cotizacion_detalles', function (Blueprint $table) {
            $table->dropForeign('fk_cotizacion_detalles_cotizaciones1');
            $table->dropForeign('fk_cotizacion_detalles_producto_producciones1');
            $table->dropForeign('fk_cotizacion_detalles_productos1');
        });
    }
};
