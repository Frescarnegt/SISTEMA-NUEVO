<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PagoTiposTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('pago_tipos')->delete();
        
        \DB::table('pago_tipos')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'EFECTIVO',
                'created_at' => '2024-11-28 18:16:42',
                'updated_at' => '2024-11-28 18:16:42',
                'deleted_at' => NULL,
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'NEOLINK',
                'created_at' => '2024-11-28 18:17:04',
                'updated_at' => '2024-11-28 18:17:59',
                'deleted_at' => NULL,
            ),
            2 => 
            array (
                'id' => 3,
                'name' => 'CHEQUE',
                'created_at' => '2024-11-28 18:17:19',
                'updated_at' => '2024-11-28 18:17:19',
                'deleted_at' => NULL,
            ),
            3 => 
            array (
                'id' => 4,
                'name' => 'TRANSFERENCIA',
                'created_at' => '2024-11-28 18:17:31',
                'updated_at' => '2024-11-28 18:17:41',
                'deleted_at' => NULL,
            ),
        ));
        
        
    }
}