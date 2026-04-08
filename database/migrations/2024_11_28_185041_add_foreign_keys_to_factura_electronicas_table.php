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
        Schema::table('factura_electronicas', function (Blueprint $table) {
            $table->foreign(['sede_id'], 'fk_factura_electronicas_sedes1')->references(['id'])->on('sedes')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['user_id'], 'fk_factura_electronicas_users1')->references(['id'])->on('users')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['cotizacione_id'], 'fk_factura_electronicas_cotizaciones1')->references(['id'])->on('cotizaciones')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('factura_electronicas', function (Blueprint $table) {
            $table->dropForeign('fk_factura_electronicas_sedes1');
            $table->dropForeign('fk_factura_electronicas_users1');
            $table->dropForeign('fk_factura_electronicas_cotizaciones1');
        });
    }
};
