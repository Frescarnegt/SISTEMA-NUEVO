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
        Schema::create('cliente_direcciones', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('cliente_id')->index('fk_cliente_direcciones_clientes1_idx');
            $table->string('departamento', 100);
            $table->string('municipio', 100);
            $table->string('direccion', 250);
            $table->string('nombre', 250)->nullable();
            $table->string('principal', 2)->nullable();
            $table->decimal('lat', 9, 4)->nullable();
            $table->decimal('long', 9, 4)->nullable();
            $table->string('horarios')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cliente_direcciones');
    }
};
