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
        Schema::create('cotizaciones', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedTinyInteger('sede_id')->index('fk_cotizaciones_sedes1_idx');
            $table->unsignedBigInteger('user_id')->index('fk_cotizaciones_users1_idx');
            $table->unsignedInteger('cliente_id')->index('fk_cotizaciones_clientes1_idx');
            $table->unsignedInteger('venta_tipo_id')->index('fk_cotizaciones_venta_tipos1_idx');
            $table->unsignedInteger('venta_statu_id')->index('fk_cotizaciones_venta_status1_idx');
            $table->unsignedInteger('pago_tipo_id')->index('fk_cotizaciones_pago_tipos1_idx')->nullable();
            $table->string('direccion_entrega', 250);
            $table->unsignedInteger('direccion_id');
            $table->tinyInteger('dias_credito')->unsigned();
            $table->decimal('total_solicitado')->unsigned();
            $table->decimal('total_real')->unsigned()->nullable();
            $table->string('comentarios', 500)->nullable(); 
            $table->string('facturar', 2);
            $table->string('nit', 10)->nullable();
            $table->string('nombre_a_facturar', 150)->nullable();
            $table->string('nombre_receptor', 150)->nullable();
            $table->string('url_fel', 400)->nullable();
            $table->integer('confirmacion_neolink')->unsigned()->nullable();
            $table->integer('confirmacion_transferencia')->unsigned()->nullable();
            $table->string('despacho_en_local', 2);
            $table->string('manual', 2);
            $table->string('is_legacy', 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cotizaciones');
    }
};
