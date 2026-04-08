<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PrecioReglasTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('precio_reglas')->delete();
        
        \DB::table('precio_reglas')->insert(array (
            0 => 
            array (
                'id' => 1,
                'producto_presentacione_id' => 1,
                'producto_empaque_id' => 1,
                'desde_libras' => '50.00',
                'hasta_libras' => '9999.00',
                'comentarios' => NULL,
                'created_at' => '2024-11-29 15:34:22',
                'updated_at' => '2024-11-29 15:34:22',
                'deleted_at' => NULL,
            ),
            1 => 
            array (
                'id' => 2,
                'producto_presentacione_id' => 1,
                'producto_empaque_id' => 1,
                'desde_libras' => '5.00',
                'hasta_libras' => '49.99',
                'comentarios' => NULL,
                'created_at' => '2024-11-29 15:35:34',
                'updated_at' => '2024-12-09 18:24:33',
                'deleted_at' => NULL,
            ),
            2 => 
            array (
                'id' => 3,
                'producto_presentacione_id' => 2,
                'producto_empaque_id' => 2,
                'desde_libras' => '50.00',
                'hasta_libras' => '9999.00',
                'comentarios' => NULL,
                'created_at' => '2024-11-29 15:36:06',
                'updated_at' => '2024-11-29 15:36:06',
                'deleted_at' => NULL,
            ),
            3 => 
            array (
                'id' => 4,
                'producto_presentacione_id' => 2,
                'producto_empaque_id' => 2,
                'desde_libras' => '20.00',
                'hasta_libras' => '49.99',
                'comentarios' => NULL,
                'created_at' => '2024-11-29 15:36:33',
                'updated_at' => '2024-11-29 15:36:33',
                'deleted_at' => NULL,
            ),
            4 => 
            array (
                'id' => 5,
                'producto_presentacione_id' => 2,
                'producto_empaque_id' => 3,
                'desde_libras' => '10.00',
                'hasta_libras' => '9999.00',
                'comentarios' => NULL,
                'created_at' => '2024-11-29 15:37:01',
                'updated_at' => '2024-11-29 15:37:01',
                'deleted_at' => NULL,
            ),
            5 => 
            array (
                'id' => 6,
                'producto_presentacione_id' => 2,
                'producto_empaque_id' => 2,
                'desde_libras' => '0.00',
                'hasta_libras' => '19.99',
                'comentarios' => NULL,
                'created_at' => '2024-11-29 15:37:14',
                'updated_at' => '2024-12-09 18:23:34',
                'deleted_at' => NULL,
            ),
            6 => 
            array (
                'id' => 7,
                'producto_presentacione_id' => 2,
                'producto_empaque_id' => 3,
                'desde_libras' => '0.00',
                'hasta_libras' => '9.99',
                'comentarios' => NULL,
                'created_at' => '2024-12-09 18:23:09',
                'updated_at' => '2024-12-09 18:23:09',
                'deleted_at' => NULL,
            ),
        ));
        
        
    }
}