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
        Schema::table('ventas', function (Blueprint $table) {
            $table->foreign(['cliente_id'], 'fk_ventas_clientes1')->references(['id'])->on('clientes')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['cotizacione_id'], 'fk_ventas_cotizaciones1')->references(['id'])->on('cotizaciones')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['sede_id'], 'fk_ventas_sedes1')->references(['id'])->on('sedes')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['user_id'], 'fk_ventas_users1')->references(['id'])->on('users')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['venta_statu_id'], 'fk_ventas_venta_status1')->references(['id'])->on('venta_status')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['venta_tipo_id'], 'fk_ventas_venta_tipos1')->references(['id'])->on('venta_tipos')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ventas', function (Blueprint $table) {
            $table->dropForeign('fk_ventas_clientes1');
            $table->dropForeign('fk_ventas_cotizaciones1');
            $table->dropForeign('fk_ventas_sedes1');
            $table->dropForeign('fk_ventas_users1');
            $table->dropForeign('fk_ventas_venta_status1');
            $table->dropForeign('fk_ventas_venta_tipos1');
        });
    }
};
