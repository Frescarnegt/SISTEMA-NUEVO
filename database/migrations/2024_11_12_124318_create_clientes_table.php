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
        Schema::create('clientes', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('cliente_tipo_id')->index('fk_clientes_cliente_tipos1_idx')->nullable();
            $table->string('name', 250);
            $table->string('email', 250)->nullable();
            $table->string('nit', 12)->nullable();
            $table->string('dpi', 13)->nullable();
            $table->string('nombre_a_facturar', 250)->nullable();
            $table->string('nombre_receptor', 250)->nullable();
            $table->unsignedDecimal('limite_credito', 10,2)->default(0);
            $table->unsignedSmallInteger('dias_credito')->default(0);
            $table->unsignedSmallInteger('facturas_permitidas')->default(0)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
