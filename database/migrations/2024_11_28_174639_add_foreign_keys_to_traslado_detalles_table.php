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
        Schema::table('traslado_detalles', function (Blueprint $table) {
            $table->foreign(['producto_produccione_id'], 'fk_traslado_detalles_producto_producciones1')->references(['id'])->on('producto_producciones')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['sede_traslado_id'], 'fk_traslado_detalles_sede_traslados1')->references(['id'])->on('sede_traslados')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['user_id'], 'fk_traslado_detalles_users1')->references(['id'])->on('users')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('traslado_detalles', function (Blueprint $table) {
            $table->dropForeign('fk_traslado_detalles_producto_producciones1');
            $table->dropForeign('fk_traslado_detalles_sede_traslados1');
            $table->dropForeign('fk_traslado_detalles_users1');
        });
    }
};
