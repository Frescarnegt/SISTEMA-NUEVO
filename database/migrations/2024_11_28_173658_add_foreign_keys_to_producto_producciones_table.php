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
        Schema::table('producto_producciones', function (Blueprint $table) {
            $table->foreign(['producto_id'], 'fk_producto_producciones_productos1')->references(['id'])->on('productos')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['sede_id'], 'fk_producto_producciones_sedes1')->references(['id'])->on('sedes')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('producto_producciones', function (Blueprint $table) {
            $table->dropForeign('fk_producto_producciones_productos1');
            $table->dropForeign('fk_producto_producciones_sedes1');
        });
    }
};
