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
        Schema::create('sedes', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('name', 70);
            $table->string('name_comercial', 70)->nullable();
            $table->tinyInteger('numero_de_establecimiento_sat')->unsigned()->nullable();
            $table->string('departamento', 200)->nullable();
            $table->string('municipio', 200)->nullable();
            $table->string('direccion', 200)->nullable();
            $table->decimal('lat', 8, 4)->nullable();
            $table->decimal('lon', 8, 4)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sedes');
    }
};
