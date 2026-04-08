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
        Schema::table('sede_traslados', function (Blueprint $table) {
            $table->foreign(['sede_envia_id'], 'fk_sede_traslados_sedes1')->references(['id'])->on('sedes')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['sede_recibe_id'], 'fk_sede_traslados_sedes2')->references(['id'])->on('sedes')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['user_envia_id'], 'fk_sede_traslados_users1')->references(['id'])->on('users')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['user_recibe_id'], 'fk_sede_traslados_users2')->references(['id'])->on('users')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['user_repartidor_id'], 'fk_sede_traslados_users3')->references(['id'])->on('users')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sede_traslados', function (Blueprint $table) {
            $table->dropForeign('fk_sede_traslados_sedes1');
            $table->dropForeign('fk_sede_traslados_sedes2');
            $table->dropForeign('fk_sede_traslados_users1');
            $table->dropForeign('fk_sede_traslados_users2');
            $table->dropForeign('fk_sede_traslados_users3');
        });
    }
};
