<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateLogErroresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('log_errores', function (Blueprint $table) {
            $table->mediumIncrements('id');
            $table->unsignedTinyInteger('sede_id')->nullable();
            $table->unsignedTinyInteger('punto_venta_id')->nullable();
            $table->unsignedBigInteger('user_id')->index('fk_log_errores_users1_idx');
            $table->string('description', 1500);
            $table->string('modelo', 100);
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('log_errores');
    }
}
