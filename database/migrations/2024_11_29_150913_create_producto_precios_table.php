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
        Schema::create('producto_precios', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('producto_id')->index('fk_producto_precios_productos1_idx');
            $table->unsignedInteger('precio_regla_id')->index('fk_producto_precios_precio_reglas1_idx');
            $table->decimal('precio', 5)->unsigned();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('producto_precios');
    }
};
