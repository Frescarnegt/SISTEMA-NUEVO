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
        Schema::table('sede_traslado_detalles', function (Blueprint $table) {
            $table->foreign(['sede_traslado_id'], 'fk_sede_traslado_detalles_sede_traslados1')->references(['id'])->on('sede_traslados')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['producto_id'], 'fk_sede_traslado_detalles_productos1')->references(['id'])->on('productos')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sede_traslado_detalles', function (Blueprint $table) {
            $table->dropForeign('fk_sede_traslado_detalles_sede_traslados1');
            $table->dropForeign('fk_sede_traslado_detalles_productos1');
        });
    }
};