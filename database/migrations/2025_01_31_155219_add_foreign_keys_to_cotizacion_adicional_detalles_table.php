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
        Schema::table('cotizacion_adicional_detalles', function (Blueprint $table) {
            $table->foreign(['adicional_producto_id'], 'fk_cotizacion_adicional_detalles_adicional_productos1')->references(['id'])->on('adicional_productos')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['cotizacione_id'], 'fk_cotizacion_adicional_detalles_cotizaciones1')->references(['id'])->on('cotizaciones')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cotizacion_adicional_detalles', function (Blueprint $table) {
            $table->dropForeign('fk_cotizacion_adicional_detalles_adicional_productos1');
            $table->dropForeign('fk_cotizacion_adicional_detalles_cotizaciones1');
        });
    }
};
