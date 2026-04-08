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
        Schema::create('venta_detalles', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('venta_id')->index('fk_venta_detalles_ventas1_idx');
            $table->unsignedInteger('producto_id')->index('fk_venta_detalles_productos1_idx');
            $table->unsignedBigInteger('producto_produccione_id')->index('fk_venta_detalles_producto_producciones1_idx');
            $table->decimal('precio', 6)->unsigned();
            $table->decimal('peso', 6)->unsigned();
            $table->decimal('subtotal', 7)->unsigned();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('venta_detalles');
    }
};
