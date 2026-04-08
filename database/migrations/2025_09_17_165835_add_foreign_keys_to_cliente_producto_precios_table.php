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
        Schema::table('cliente_producto_precios', function (Blueprint $table) {
            $table->foreign(['cliente_id'], 'fk_cliente_producto_precios_clientes1')->references(['id'])->on('clientes')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['producto_id'], 'fk_cliente_producto_precios_productos1')->references(['id'])->on('productos')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('cliente_producto_precios', function (Blueprint $table) {
            $table->dropForeign('fk_cliente_producto_precios_clientes1');
            $table->dropForeign('fk_cliente_producto_precios_productos1');
        });
    }
};
