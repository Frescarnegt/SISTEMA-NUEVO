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
        Schema::create('traslado_detalles', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('sede_traslado_id')->index('fk_traslado_detalles_sede_traslados1_idx');
            $table->unsignedBigInteger('user_id')->nullable()->index('fk_traslado_detalles_users1_idx')->comment('si hay algun comentario se registra al user');
            $table->unsignedBigInteger('producto_produccione_id')->index('fk_traslado_detalles_producto_producciones1_idx');
            $table->string('comentario', 250)->nullable();
            $table->timestamp('recibido')->nullable();
            $table->timestamp('repartidor_recibido')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('traslado_detalles');
    }
};
