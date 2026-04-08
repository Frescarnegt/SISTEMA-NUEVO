<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductoPresentacionesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('producto_presentaciones')->delete();
        
        \DB::table('producto_presentaciones')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'PIEZAS ENTERA',
                'abreviatura' => 'PE',
                'created_at' => '2024-11-28 17:05:24',
                'updated_at' => '2024-12-02 18:29:44',
                'deleted_at' => NULL,
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'PORCIONADO / CORTADO',
                'abreviatura' => 'PC',
                'created_at' => '2024-11-28 17:05:36',
                'updated_at' => '2024-12-02 18:29:34',
                'deleted_at' => NULL,
            ),
        ));
        
        
    }
}