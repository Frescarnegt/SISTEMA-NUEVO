<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class MenuGroupsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('menu_groups')->delete();
        
        \DB::table('menu_groups')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'Admin',
                'order' => 1,
                'created_at' => '2024-05-27 17:58:35',
                'updated_at' => '2024-05-27 20:17:49',
                'deleted_at' => NULL,
            ),
        ));
        
        
    }
}