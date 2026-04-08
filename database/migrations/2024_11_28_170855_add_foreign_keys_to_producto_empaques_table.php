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
        Schema::table('producto_empaques', function (Blueprint $table) {
            $table->foreign(['producto_presentacione_id'], 'fk_producto_empaques_producto_presentaciones1')->references(['id'])->on('producto_presentaciones')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('producto_empaques', function (Blueprint $table) {
            $table->dropForeign('fk_producto_empaques_producto_presentaciones1');
        });
    }
};
