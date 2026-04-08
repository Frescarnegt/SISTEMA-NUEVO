<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class SedesTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('sedes')->delete();
        
        \DB::table('sedes')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'Planta Central',
                'numero_de_establecimiento_sat' => 1,
                'direccion' => '5nta Ave, 14-48 zona 12, Guatemala Guatemala',
                'lat' => '14.6040',
                'lon' => '-90.5441',
                'created_at' => '2024-11-20 14:04:42',
                'updated_at' => '2024-11-20 14:04:42',
                'deleted_at' => NULL,
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'Sucursal Antigua',
                'numero_de_establecimiento_sat' => 2,
                'direccion' => 'Calzada Santa Lucia Norte 11A, Antigua Guatemala, Sacatepéquez',
                'lat' => '14.5557',
                'lon' => '-90.7379',
                'created_at' => '2024-11-20 14:07:18',
                'updated_at' => '2024-11-20 14:10:55',
                'deleted_at' => NULL,
            ),
            2 => 
            array (
                'id' => 3,
                'name' => 'Sucursal Chiquimulilla',
                'numero_de_establecimiento_sat' => null,
                'direccion' => 'Centro Comercial Los Conacastes, Chiquimulilla, Santa Rosa',
                'lat' => '14.0780',
                'lon' => '-90.3816',
                'created_at' => '2024-11-20 14:10:13',
                'updated_at' => '2024-11-20 14:10:13',
                'deleted_at' => NULL,
            ),
        ));
        
        
    }
}