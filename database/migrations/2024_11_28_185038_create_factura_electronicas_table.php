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
        Schema::create('factura_electronicas', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('cotizacione_id')->index('fk_facturas_cotizaciones1_idx');
            $table->unsignedTinyInteger('sede_id')->index('fk_facturas_sedes1_idx');
            $table->unsignedBigInteger('user_id')->index('fk_facturas_users1_idx');
            $table->longText('xml')->nullable();
            $table->string('numero_autorizacion', 200)->nullable();
            $table->string('serie', 200)->nullable();
            $table->string('numero', 200)->nullable();
            $table->string('nit_receptor', 200)->nullable();
            $table->string('nombre_receptor', 200)->nullable();
            $table->string('fecha_emision', 200)->nullable();
            $table->string('fecha_certificacion', 200)->nullable();
            $table->string('numero_acceso', 200)->nullable();
            $table->string('fase_id', 200)->nullable();
            $table->string('uri_verificador_qr', 200)->nullable();
            $table->string('direccion_receptor', 200)->nullable();
            $table->string('url_fel', 200)->nullable();
            $table->decimal('total', 12, 6)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('factura_electronicas');
    }
};
