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
        Schema::create('cotizacion_detalles', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('cotizacione_id')->index('fk_cotizacion_detalles_cotizaciones1_idx');
            $table->unsignedInteger('producto_id')->index('fk_cotizacion_detalles_productos1_idx');
            $table->decimal('precio', 6)->unsigned();
            $table->decimal('peso_solicitado', 6)->unsigned();
            $table->decimal('peso_real', 6)->unsigned()->nullable();
            $table->decimal('subtotal_solicitado', 7)->unsigned();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cotizacion_detalles');
    }
};
