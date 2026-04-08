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
        Schema::create('ventas', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedTinyInteger('sede_id')->index('fk_ventas_sedes1_idx');
            $table->unsignedBigInteger('user_id')->index('fk_ventas_users1_idx');
            $table->unsignedInteger('cotizacione_id')->nullable()->index('fk_ventas_cotizaciones1_idx');
            $table->unsignedInteger('venta_tipo_id')->index('fk_ventas_venta_tipos1_idx');
            $table->unsignedInteger('cliente_id')->nullable()->index('fk_ventas_clientes1_idx');
            $table->unsignedInteger('venta_statu_id')->index('fk_ventas_venta_status1_idx');
            $table->decimal('total')->unsigned();
            $table->string('cometarios', 600)->nullable();
            $table->string('facturar', 2);
            $table->integer('confirmacion_neolink')->unsigned()->nullable();
            $table->integer('confirmacion_transferencia')->unsigned()->nullable();
            $table->string('direccion_entrega', 250);
            $table->tinyInteger('dias_credito')->unsigned();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ventas');
    }
};
