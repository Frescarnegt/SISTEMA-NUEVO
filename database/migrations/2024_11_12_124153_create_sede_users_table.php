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
        Schema::create('sede_users', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedTinyInteger('sede_id')->index('fk_sede_users_sedes1_idx');
            $table->unsignedBigInteger('user_id')->index('fk_sede_users_users1_idx');
            $table->date('fecha_inicio');
            $table->date('fecha_fin')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sede_users');
    }
};
