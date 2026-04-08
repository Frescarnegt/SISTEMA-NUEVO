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
        Schema::create('cliente_producto_precios', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('cliente_id')->index('fk_cliente_producto_precios_clientes1_idx');
            $table->unsignedInteger('producto_id')->index('fk_cliente_producto_precios_productos1_idx');
            $table->decimal('price', 6);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cliente_producto_precios');
    }
};
