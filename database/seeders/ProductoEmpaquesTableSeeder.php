<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductoEmpaquesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('producto_empaques')->delete();
        
        \DB::table('producto_empaques')->insert(array (
            0 => 
            array (
                'id' => 1,
                'producto_presentacione_id' => 1,
                'name' => 'BOLSA GRANDE 20 LIBRAS',
                'abreviatura' => 'BG20LB',
                'created_at' => '2024-11-28 17:10:12',
                'updated_at' => '2024-12-02 18:31:02',
                'deleted_at' => NULL,
            ),
            1 => 
            array (
                'id' => 2,
                'producto_presentacione_id' => 2,
                'name' => 'BOLSA 10 LIBRAS',
                'abreviatura' => 'B10LB',
                'created_at' => '2024-11-28 17:10:46',
                'updated_at' => '2024-12-02 18:30:43',
                'deleted_at' => NULL,
            ),
            2 => 
            array (
                'id' => 3,
                'producto_presentacione_id' => 2,
                'name' => 'BOLSA 1 LIBRA',
                'abreviatura' => 'B1LB',
                'created_at' => '2024-11-28 17:11:23',
                'updated_at' => '2024-12-02 18:30:19',
                'deleted_at' => NULL,
            ),
        ));
        
        
    }
}