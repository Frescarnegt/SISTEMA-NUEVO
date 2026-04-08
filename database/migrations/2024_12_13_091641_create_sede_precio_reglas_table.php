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
        Schema::create('sede_precio_reglas', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedTinyInteger('sede_id')->index('fk_sede_precio_reglas_sedes1_idx');
            $table->unsignedInteger('precio_regla_id')->index('fk_sede_precio_reglas_precio_reglas1_idx');
            $table->decimal('desde_libras', 7)->unsigned()->nullable();
            $table->decimal('hasta_libras', 7)->unsigned()->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sede_precio_reglas');
    }
};
