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
        Schema::table('producto_precios', function (Blueprint $table) {
            $table->foreign(['precio_regla_id'], 'fk_producto_precios_precio_reglas1')->references(['id'])->on('precio_reglas')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['producto_id'], 'fk_producto_precios_productos1')->references(['id'])->on('productos')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('producto_precios', function (Blueprint $table) {
            $table->dropForeign('fk_producto_precios_precio_reglas1');
            $table->dropForeign('fk_producto_precios_productos1');
        });
    }
};
