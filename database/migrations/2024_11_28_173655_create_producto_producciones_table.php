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
        Schema::create('producto_producciones', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedInteger('producto_id')->index('fk_producto_producciones_productos1_idx');
            $table->unsignedTinyInteger('sede_id')->index('fk_producto_producciones_sedes1_idx');
            $table->string('codigo_barra', 18)->comment('3 caracteres para el TPU
                6 caracteres para la fecha
                4 caracteres para el secuencial
                4 para el peso
                1 para el usuario empacador'
            );
            $table->string('plu', 3);
            $table->string('fecha', 6);
            $table->string('secuencial', 4);
            $table->string('peso', 4);
            $table->string('usuario_empacador', 1);
            $table->timestamp('vendido')->nullable();
            $table->timestamp('reservado')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('producto_producciones');
    }
};
