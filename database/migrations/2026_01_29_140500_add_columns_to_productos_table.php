<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->decimal('stock_actual', 10, 2)->after('producto_presentacione_id')->default(0)->nullable();
            $table->decimal('ingresos', 10, 2)->after('stock_actual')->default(0)->nullable();
            $table->decimal('egresos', 10, 2)->after('ingresos')->default(0)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->dropColumn('stock_actual');
            $table->dropColumn('ingresos');
            $table->dropColumn('egresos');
        });
    }
};
