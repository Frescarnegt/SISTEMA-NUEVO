<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SedePrecioReglasTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('sede_precio_reglas')->delete();
        
        \DB::table('sede_precio_reglas')->insert(array (
            0 => 
            array (
                'id' => 1,
                'sede_id' => 1,
                'precio_regla_id' => 1,
                'desde_libras' => '50.00',
                'hasta_libras' => '9999.00',
                'created_at' => '2024-12-13 12:51:46',
                'updated_at' => '2024-12-13 12:51:46',
                'deleted_at' => NULL,
            ),
            1 => 
            array (
                'id' => 2,
                'sede_id' => 1,
                'precio_regla_id' => 2,
                'desde_libras' => '5.00',
                'hasta_libras' => '49.99',
                'created_at' => '2024-12-13 12:51:46',
                'updated_at' => '2024-12-13 12:51:46',
                'deleted_at' => NULL,
            ),
            2 => 
            array (
                'id' => 3,
                'sede_id' => 1,
                'precio_regla_id' => 3,
                'desde_libras' => '50.00',
                'hasta_libras' => '9999.00',
                'created_at' => '2024-12-13 12:51:46',
                'updated_at' => '2024-12-13 12:51:46',
                'deleted_at' => NULL,
            ),
            3 => 
            array (
                'id' => 4,
                'sede_id' => 1,
                'precio_regla_id' => 4,
                'desde_libras' => '20.00',
                'hasta_libras' => '49.99',
                'created_at' => '2024-12-13 12:51:46',
                'updated_at' => '2025-01-10 11:33:20',
                'deleted_at' => NULL,
            ),
            4 => 
            array (
                'id' => 5,
                'sede_id' => 1,
                'precio_regla_id' => 5,
                'desde_libras' => '10.00',
                'hasta_libras' => '9999.00',
                'created_at' => '2024-12-13 12:51:46',
                'updated_at' => '2025-01-10 11:33:20',
                'deleted_at' => NULL,
            ),
            5 => 
            array (
                'id' => 6,
                'sede_id' => 1,
                'precio_regla_id' => 6,
                'desde_libras' => '0.00',
                'hasta_libras' => '19.99',
                'created_at' => '2024-12-13 12:51:46',
                'updated_at' => '2025-01-10 11:33:20',
                'deleted_at' => NULL,
            ),
            6 => 
            array (
                'id' => 7,
                'sede_id' => 1,
                'precio_regla_id' => 7,
                'desde_libras' => '0.00',
                'hasta_libras' => '9.99',
                'created_at' => '2024-12-13 12:51:46',
                'updated_at' => '2025-01-10 11:33:20',
                'deleted_at' => NULL,
            ),
            7 => 
            array (
                'id' => 8,
                'sede_id' => 2,
                'precio_regla_id' => 1,
                'desde_libras' => '50.00',
                'hasta_libras' => '9999.00',
                'created_at' => '2024-12-13 12:51:46',
                'updated_at' => '2024-12-13 12:51:46',
                'deleted_at' => NULL,
            ),
            8 => 
            array (
                'id' => 9,
                'sede_id' => 2,
                'precio_regla_id' => 2,
                'desde_libras' => '5.00',
                'hasta_libras' => '49.99',
                'created_at' => '2024-12-13 12:51:46',
                'updated_at' => '2024-12-13 12:51:46',
                'deleted_at' => NULL,
            ),
            9 => 
            array (
                'id' => 10,
                'sede_id' => 2,
                'precio_regla_id' => 3,
                'desde_libras' => '50.00',
                'hasta_libras' => '9999.00',
                'created_at' => '2024-12-13 12:51:46',
                'updated_at' => '2024-12-13 12:51:46',
                'deleted_at' => NULL,
            ),
            10 => 
            array (
                'id' => 11,
                'sede_id' => 2,
                'precio_regla_id' => 4,
                'desde_libras' => '20.00',
                'hasta_libras' => '49.99',
                'created_at' => '2024-12-13 12:51:46',
                'updated_at' => '2025-01-10 11:33:20',
                'deleted_at' => NULL,
            ),
            11 => 
            array (
                'id' => 12,
                'sede_id' => 2,
                'precio_regla_id' => 7,
                'desde_libras' => '0.00',
                'hasta_libras' => '9999.00',
                'created_at' => '2024-12-13 12:51:46',
                'updated_at' => '2024-12-13 12:51:46',
                'deleted_at' => NULL,
            ),
            12 => 
            array (
                'id' => 13,
                'sede_id' => 3,
                'precio_regla_id' => 1,
                'desde_libras' => '50.00',
                'hasta_libras' => '9999.00',
                'created_at' => '2024-12-13 12:51:46',
                'updated_at' => '2024-12-13 12:51:46',
                'deleted_at' => NULL,
            ),
            13 => 
            array (
                'id' => 14,
                'sede_id' => 3,
                'precio_regla_id' => 2,
                'desde_libras' => '5.00',
                'hasta_libras' => '49.99',
                'created_at' => '2024-12-13 12:51:46',
                'updated_at' => '2024-12-13 12:51:46',
                'deleted_at' => NULL,
            ),
            14 => 
            array (
                'id' => 15,
                'sede_id' => 3,
                'precio_regla_id' => 3,
                'desde_libras' => '50.00',
                'hasta_libras' => '9999.00',
                'created_at' => '2024-12-13 12:51:46',
                'updated_at' => '2024-12-13 12:51:46',
                'deleted_at' => NULL,
            ),
            15 => 
            array (
                'id' => 16,
                'sede_id' => 3,
                'precio_regla_id' => 4,
                'desde_libras' => '20.00',
                'hasta_libras' => '49.99',
                'created_at' => '2024-12-13 12:51:46',
                'updated_at' => '2025-01-10 11:33:20',
                'deleted_at' => NULL,
            ),
            16 => 
            array (
                'id' => 17,
                'sede_id' => 3,
                'precio_regla_id' => 7,
                'desde_libras' => '0.00',
                'hasta_libras' => '9999.00',
                'created_at' => '2024-12-13 12:51:46',
                'updated_at' => '2024-12-13 12:51:46',
                'deleted_at' => NULL,
            ),
        ));
        
        
    }
}