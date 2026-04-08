<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class VentaStatusTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('venta_status')->delete();
        
        \DB::table('venta_status')->insert(array(
            array(
                'id' => 10,
                'name' => 'FINALIZADA',
                'comments' => 'SIN PENDIENTES DE ENTREGA O PAGO',
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => NULL,
            ),
            array(
                'id' => 9,
                'name' => 'ENTREGADA',
                'comments' => 'PEDIDO ENTREGADO AL CLIENTE',
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => NULL,
            ),
            array(
                'id' => 8,
                'name' => 'LISTA PARA ENTREGAR',
                'comments' => 'PRODUCTOS LISTOS PARA ENTREGAR',
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => NULL,
            ),
            array(
                'id' => 7,
                'name' => 'FALTA DE PAGO',
                'comments' => 'TIENE DEUDA DE PAGO',
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => NULL,
            ),
            array(
                'id' => 6,
                'name' => 'EN TRANSITO',
                'comments' => 'EL PILOTO TIENE EN SU PODER EL PEDIDO',
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => NULL,
            ),
            array(
                'id' => 5,
                'name' => 'CONFIRMADA',
                'comments' => 'COTIZACIÓN AUTORIZADA POR EL CLIENTE',
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => NULL,
            ),
            array(
                'id' => 4,
                'name' => 'SELECCIONADA',
                'comments' => 'PRODUCTOS SELECCIONADOS',
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => NULL,
            ),
            array(
                'id' => 3,
                'name' => 'PRE CONFIRMADA',
                'comments' => 'COTIZACIÓN AUTORIZADA POR EL CLIENTE ANTES DE LOS PESOS REALES',
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => NULL,
            ),
            array(
                'id' => 2,
                'name' => 'EN PROCESO',
                'comments' => 'COTIZACIÓN CREADA',
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => NULL,
            ),
            array(
                'id' => 1,
                'name' => 'CANCELADA',
                'comments' => 'COTIZACIÓN CANCELADA POR CUALQUIER MOTIVO',
                'created_at' => now(),
                'updated_at' => now(),
                'deleted_at' => NULL,
            ),
        ));
        
        
        
    }
}