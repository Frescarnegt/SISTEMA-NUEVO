<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class AgenciaVirtualesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('agencia_virtuales')->delete();
        
        \DB::table('agencia_virtuales')->insert(array (
            0 => 
            array (
                'id' => 1,
                'nit' => '101986513',
                'password' => 'Frescarne2019',
                'password_fel' => 'Frescarne2024&',
                'created_at' => '2025-01-20 15:51:24',
                'updated_at' => '2025-01-20 15:51:24',
                'deleted_at' => NULL,
            ),
        ));
        
        
    }
}