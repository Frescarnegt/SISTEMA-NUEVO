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
        Schema::create('sede_traslados', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedTinyInteger('sede_envia_id')->index('fk_sede_traslados_sedes1_idx');
            $table->unsignedTinyInteger('sede_recibe_id')->index('fk_sede_traslados_sedes2_idx');
            $table->unsignedBigInteger('user_envia_id')->index('fk_sede_traslados_users1_idx');
            $table->unsignedBigInteger('user_recibe_id')->nullable()->index('fk_sede_traslados_users2_idx');
            $table->unsignedBigInteger('user_repartidor_id')->index('fk_sede_traslados_users3_idx');
            $table->string('fecha', 45);
            $table->string('status', 45)->comment('En Sede Envia En Transito Entregada');
            $table->string('comentario_envia', 500)->nullable();
            $table->string('comentario_recibe', 500)->nullable();
            $table->string('comentario_repartidor', 500)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sede_traslados');
    }
};
