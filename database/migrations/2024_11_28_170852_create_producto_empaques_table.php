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
        Schema::create('producto_empaques', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('producto_presentacione_id')->index('fk_producto_empaques_producto_presentaciones1_idx');
            $table->string('name', 60);
            $table->string('abreviatura', 60)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('producto_empaques');
    }
};
