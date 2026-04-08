<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ClienteTiposTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('cliente_tipos')->delete();
        
        \DB::table('cliente_tipos')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'REVENTA',
                'created_at' => '2024-11-20 13:45:54',
                'updated_at' => '2024-11-20 13:45:54',
                'deleted_at' => NULL,
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'MINORISTA',
                'created_at' => '2024-11-20 13:46:07',
                'updated_at' => '2024-11-20 13:46:07',
                'deleted_at' => NULL,
            ),
            2 => 
            array (
                'id' => 3,
                'name' => 'MAYORISTA',
                'created_at' => '2024-11-20 13:46:19',
                'updated_at' => '2024-11-20 13:46:19',
                'deleted_at' => NULL,
            ),
        ));
        
        
    }
}