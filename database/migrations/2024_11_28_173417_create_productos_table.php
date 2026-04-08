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
        Schema::create('productos', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('corte_id')->index('fk_productos_cortes1_idx');
            $table->unsignedInteger('producto_empaque_id')->index('fk_productos_producto_empaques1_idx');
            $table->unsignedInteger('producto_presentacione_id')->index('fk_productos_producto_presentaciones1_idx');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};