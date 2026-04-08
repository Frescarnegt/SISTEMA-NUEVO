<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class VentaTiposTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('venta_tipos')->delete();
        
        \DB::table('venta_tipos')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'CRÉDITO',
                'created_at' => '2024-11-28 17:14:12',
                'updated_at' => '2024-11-28 17:14:12',
                'deleted_at' => NULL,
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'CONTADO',
                'created_at' => '2024-11-28 17:14:23',
                'updated_at' => '2024-11-28 17:14:23',
                'deleted_at' => NULL,
            ),
        ));
        
        
    }
}