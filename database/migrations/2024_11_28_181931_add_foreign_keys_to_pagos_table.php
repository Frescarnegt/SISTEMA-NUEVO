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
        Schema::table('pagos', function (Blueprint $table) {
            $table->foreign(['cotizacione_id'], 'fk_pagos_cotizaciones1')->references(['id'])->on('cotizaciones')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['pago_tipo_id'], 'fk_pagos_pago_tipos1')->references(['id'])->on('pago_tipos')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['venta_id'], 'fk_pagos_ventas1')->references(['id'])->on('ventas')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['user_id'], 'fk_pagos_users1')->references(['id'])->on('users')->onUpdate('no action')->onDelete('no action');
            $table->foreign(['cliente_id'], 'fk_pagos_clientes1')->references(['id'])->on('clientes')->onUpdate('no action')->onDelete('no action');

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pagos', function (Blueprint $table) {
            $table->dropForeign('fk_pagos_cotizaciones1');
            $table->dropForeign('fk_pagos_pago_tipos1');
            $table->dropForeign('fk_pagos_ventas1');
            $table->dropForeign('fk_pagos_users1');
            $table->dropForeign('fk_pagos_clientes1');
        });
    }
};
