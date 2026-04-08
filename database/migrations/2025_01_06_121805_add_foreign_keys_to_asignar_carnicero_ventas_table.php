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
        Schema::table('asignar_carnicero_ventas', function (Blueprint $table) {
            $table->foreign(['cotizacione_id'], 'fk_asignar_carnicero_ventas_cotizaciones1')->references(['id'])->on('cotizaciones')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['user_id'], 'fk_asignar_carnicero_ventas_users1')->references(['id'])->on('users')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['venta_id'], 'fk_asignar_carnicero_ventas_ventas1')->references(['id'])->on('ventas')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asignar_carnicero_ventas', function (Blueprint $table) {
            $table->dropForeign('fk_asignar_carnicero_ventas_cotizaciones1');
            $table->dropForeign('fk_asignar_carnicero_ventas_users1');
            $table->dropForeign('fk_asignar_carnicero_ventas_ventas1');
        });
    }
};
