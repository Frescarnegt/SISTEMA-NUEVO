<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CorteCategoriasTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('corte_categorias')->delete();
        
        \DB::table('corte_categorias')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'RES',
                'created_at' => '2024-11-28 17:02:06',
                'updated_at' => '2024-11-28 17:02:06',
                'deleted_at' => NULL,
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'CERDO',
                'created_at' => '2024-11-28 17:02:18',
                'updated_at' => '2024-11-28 17:02:18',
                'deleted_at' => NULL,
            ),
            2 => 
            array (
                'id' => 3,
                'name' => 'POLLO',
                'created_at' => '2024-11-28 17:02:28',
                'updated_at' => '2024-11-28 17:02:28',
                'deleted_at' => NULL,
            ),
        ));
        
        
    }
}