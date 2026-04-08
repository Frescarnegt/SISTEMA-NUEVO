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
            // 1) Hacer date el campo fecha
            $table->unsignedBigInteger('user_repartidor_id')->nullable()->change();
            $table->datetime('fecha')->change();
            $table->unsignedBigInteger('user_completa_id')->after('user_repartidor_id')->index('fk_sede_traslados_users4_idx')->nullable();
            $table->timestamp('fecha_completado')->after('fecha')->nullable();
            $table->timestamp('fecha_enviado')->after('fecha_completado')->nullable();
            $table->timestamp('fecha_recibido')->after('fecha_enviado')->nullable();
            $table->foreign(['user_completa_id'], 'fk_sede_traslados_users4')->references(['id'])->on('users')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sede_traslados', function (Blueprint $table) {
            $table->dropForeign('fk_sede_traslados_users4');
            $table->dropColumn('user_completa_id');
            $table->dropColumn('fecha_completado');
            $table->dropColumn('fecha_enviado');
            $table->dropColumn('fecha_recibido');
        });
    }
};
