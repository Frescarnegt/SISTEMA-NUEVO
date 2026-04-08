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
        Schema::create('pagos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('pago_tipo_id')->index('fk_pagos_pago_tipos1_idx');
            $table->unsignedInteger('venta_id')->nullable()->index('fk_pagos_ventas1_idx');
            $table->unsignedInteger('cotizacione_id')->nullable()->index('fk_pagos_cotizaciones1_idx');
            $table->unsignedBigInteger('user_id')->index('fk_pagos_users1_idx');
            $table->unsignedInteger('cliente_id')->index('fk_pagos_clientes1_idx');
            $table->decimal('valor')->unsigned();
            $table->string('is_legacy', 2)->nullable();
            $table->integer('confirmacion_neolink')->unsigned()->nullable();
            $table->integer('confirmacion_transferencia')->unsigned()->nullable();
            $table->integer('numero_cheque')->nullable()->unsigned();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pagos');
    }
};
