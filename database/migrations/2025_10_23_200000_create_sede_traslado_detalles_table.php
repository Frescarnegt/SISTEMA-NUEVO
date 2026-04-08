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
        Schema::create('sede_traslado_detalles', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('sede_traslado_id')->index('fk_sede_traslado_detalles_sede_traslados1_idx');
            $table->unsignedInteger('producto_id')->index('fk_sede_traslado_detalles_productos1_idx');
            $table->unsignedDecimal('peso', 7, 2);
            $table->unsignedDecimal('peso_real', 7, 2)->nullable();
            $table->unsignedDecimal('peso_recibido', 7, 2)->nullable();
            $table->timestamp('fecha');
            $table->timestamp('fecha_completado')->nullable();
            $table->timestamp('fecha_enviado')->nullable();
            $table->timestamp('fecha_recibido')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sede_traslado_detalles');
    }
};