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
        Schema::table('sede_precio_reglas', function (Blueprint $table) {
            $table->foreign(['precio_regla_id'], 'fk_sede_precio_reglas_precio_reglas1')->references(['id'])->on('precio_reglas')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['sede_id'], 'fk_sede_precio_reglas_sedes1')->references(['id'])->on('sedes')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sede_precio_reglas', function (Blueprint $table) {
            $table->dropForeign('fk_sede_precio_reglas_precio_reglas1');
            $table->dropForeign('fk_sede_precio_reglas_sedes1');
        });
    }
};
