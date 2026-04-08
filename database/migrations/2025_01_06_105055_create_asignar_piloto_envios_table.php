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
        Schema::create('asignar_piloto_envios', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedBigInteger('user_id')->index('fk_asignar_piloto_envios_users1_idx');
            $table->unsignedInteger('cotizacione_id')->nullable()->index('fk_asignar_piloto_envios_cotizaciones1_idx');
            $table->unsignedInteger('venta_id')->nullable()->index('fk_asignar_piloto_envios_ventas1_idx');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asignar_piloto_envios');
    }
};
