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
        Schema::table('productos', function (Blueprint $table) {
            $table->foreign(['corte_id'], 'fk_productos_cortes1')->references(['id'])->on('cortes')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['producto_empaque_id'], 'fk_productos_producto_empaques1')->references(['id'])->on('producto_empaques')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['producto_presentacione_id'], 'fk_productos_producto_presentaciones1')->references(['id'])->on('producto_presentaciones')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->dropForeign('fk_productos_cortes1');
            $table->dropForeign('fk_productos_producto_empaques1');
            $table->dropForeign('fk_productos_producto_presentaciones1');
        });
    }
};
