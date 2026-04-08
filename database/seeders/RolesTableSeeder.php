<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class RolesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('roles')->delete();
        
        \DB::table('roles')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'DEV',
                'guard_name' => 'web',
                'created_at' => '2024-05-02 14:17:50',
                'updated_at' => '2024-05-02 14:17:50',
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'SUPERADMIN',
                'guard_name' => 'web',
                'created_at' => '2024-05-02 14:17:50',
                'updated_at' => '2024-05-02 14:17:50',
            ),
            2 => 
            array (
                'id' => 3,
                'name' => 'ADMIN',
                'guard_name' => 'web',
                'created_at' => '2024-05-02 14:17:50',
                'updated_at' => '2024-05-02 14:17:50',
            ),
            3 => 
            array (
                'id' => 4,
                'name' => 'CARNICERO',
                'guard_name' => 'web',
                'created_at' => '2024-05-02 14:17:50',
                'updated_at' => '2024-05-02 14:17:50',
            ),
            4 => 
            array (
                'id' => 5,
                'name' => 'VENDEDOR',
                'guard_name' => 'web',
                'created_at' => '2024-05-02 14:17:50',
                'updated_at' => '2024-05-02 14:17:50',
            ),
            5 => 
            array (
                'id' => 6,
                'name' => 'SECRETARIA',
                'guard_name' => 'web',
                'created_at' => '2024-05-02 14:17:50',
                'updated_at' => '2024-05-02 14:17:50',
            ),
            6 => 
            array (
                'id' => 7,
                'name' => 'REPARTIDOR',
                'guard_name' => 'web',
                'created_at' => '2024-05-02 14:17:50',
                'updated_at' => '2024-05-02 14:17:50',
            ),
            7 => 
            array (
                'id' => 8,
                'name' => 'DEPENDIENTE DE MOSTRADOR',
                'guard_name' => 'web',
                'created_at' => '2024-05-02 14:17:50',
                'updated_at' => '2025-01-21 02:12:59',
            ),
            8 => 
            array (
                'id' => 9,
                'name' => 'CLIENTE',
                'guard_name' => 'web',
                'created_at' => '2024-05-02 14:17:50',
                'updated_at' => '2025-01-21 02:13:15',
            ),
            9 => 
            array (
                'id' => 10,
                'name' => 'CONTABILIDAD',
                'guard_name' => 'web',
                'created_at' => '2025-01-28 09:29:59',
                'updated_at' => '2025-01-28 09:29:59',
            ),
            10 => 
            array (
                'id' => 11,
                'name' => 'ADMINISTRATIVO',
                'guard_name' => 'web',
                'created_at' => '2025-01-28 09:31:14',
                'updated_at' => '2025-01-28 09:31:14',
            ),
        ));
        
        
    }
}