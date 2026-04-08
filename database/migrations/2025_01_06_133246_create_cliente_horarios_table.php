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
        Schema::create('cliente_horarios', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('cliente_id')->index('fk_cliente_horarios_clientes1_idx');
            $table->string('dia', 7);
            $table->time('hora');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cliente_horarios');
    }
};
