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
        Schema::create('cotizacion_detalle_producciones', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('cotizacione_id')->index('fk_cotizacion_detalle_producciones_cotizaciones1_idx');
            $table->unsignedBigInteger('cotizacion_detalle_id')->index('fk_cotizacion_detalle_producciones_cotizacion_detalles1_idx');
            $table->unsignedBigInteger('producto_produccione_id')->index('fk_cotizacion_detalle_producciones_producto_producciones1_idx');
            $table->decimal('peso', 7)->unsigned();
            $table->decimal('precio', 7)->unsigned();
            $table->decimal('subtotal')->unsigned();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cotizacion_detalle_producciones');
    }
};
