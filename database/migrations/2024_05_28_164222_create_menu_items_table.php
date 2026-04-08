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
        Schema::create('menu_items', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('menu_group_id')->nullable()->index('fk_menu_items_menu_groups1_idx');
            $table->unsignedInteger('menu_item_id')->nullable()->index('fk_menu_items_menu_items1_idx');
            $table->string('name', 100);
            $table->unsignedTinyInteger('order');
            $table->string('description', 100)->nullable();
            $table->string('route', 100)->nullable();
            $table->string('permission', 100);
            $table->string('icon', 100)->nullable();
            $table->string('url', 200)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_items');
    }
};
