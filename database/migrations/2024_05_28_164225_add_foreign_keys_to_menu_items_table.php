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
        Schema::table('menu_items', function (Blueprint $table) {
            $table->foreign(['menu_group_id'], 'fk_menu_items_menu_groups1')->references(['id'])->on('menu_groups')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['menu_item_id'], 'fk_menu_items_menu_items1')->references(['id'])->on('menu_items')->onUpdate('no action')->onDelete('no action');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('menu_items', function (Blueprint $table) {
            $table->dropForeign('fk_menu_items_menu_groups1');
            $table->dropForeign('fk_menu_items_menu_items1');
        });
    }
};
