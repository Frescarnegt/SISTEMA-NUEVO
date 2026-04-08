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
        Schema::create('precio_reglas', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('producto_presentacione_id')->index('fk_precio_reglas_producto_presentaciones1_idx');
            $table->unsignedInteger('producto_empaque_id')->index('fk_precio_reglas_producto_empaques1_idx');
            $table->decimal('desde_libras', 4,2);
            $table->decimal('hasta_libras', 6,2);
            $table->string('comentarios', 200)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('precio_reglas');
    }
};
