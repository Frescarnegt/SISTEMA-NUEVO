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
        Schema::create('cliente_telefonos', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('cliente_id')->index('fk_cliente_telefonos_clientes1_idx');
            $table->string('numero', 12);
            $table->string('principal', 2)->nullable();
            $table->string('whatsapp', 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cliente_telefonos');
    }
};
