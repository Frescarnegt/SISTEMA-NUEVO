<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class UsersTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('users')->delete();
        
        \DB::table('users')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'Gerson Altamirano',
                'username' => 'gersonaltamirano',
                'email' => 'gersonaltamirano@gmail.com',
                'email_verified_at' => NULL,
                'password' => '$2y$12$NyQaXu3RRhvfhSzg7hxN0ucQmHImDfpVWV7Jou5cvI0nh8M2TaQHi',
                'two_factor_secret' => NULL,
                'two_factor_recovery_codes' => NULL,
                'two_factor_confirmed_at' => NULL,
                'remember_token' => NULL,
                'current_team_id' => NULL,
                'profile_photo_path' => NULL,
                'created_at' => '2024-04-27 19:21:24',
                'updated_at' => '2024-04-27 19:21:24',
                'deleted_at' => NULL,
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'Super Admin',
                'username' => 'SUPERADMIN',
                'email' => 'superadmin@frescarne.com',
                'email_verified_at' => NULL,
                'password' => '$2y$12$LfqmNKrAlFWCPxAYu8BJluaxMdbUT5bmVlyGP0PAqC8mA9sIfX5lW', //Admin123
                'two_factor_secret' => NULL,
                'two_factor_recovery_codes' => NULL,
                'two_factor_confirmed_at' => NULL,
                'remember_token' => NULL,
                'current_team_id' => NULL,
                'profile_photo_path' => NULL,
                'created_at' => '2024-04-27 19:21:24',
                'updated_at' => '2024-04-27 19:21:24',
                'deleted_at' => NULL,
            ),
            2 => 
            array (
                'id' => 3,
                'name' => 'REPARTIDOR1',
                'username' => 'REPARTIDOR1',
                'email' => 'REPARTIDOR1@frescarne.com',
                'email_verified_at' => NULL,
                'password' => '$2y$12$LfqmNKrAlFWCPxAYu8BJluaxMdbUT5bmVlyGP0PAqC8mA9sIfX5lW', //Admin123
                'two_factor_secret' => NULL,
                'two_factor_recovery_codes' => NULL,
                'two_factor_confirmed_at' => NULL,
                'remember_token' => NULL,
                'current_team_id' => NULL,
                'profile_photo_path' => NULL,
                'created_at' => '2024-04-27 19:21:24',
                'updated_at' => '2024-04-27 19:21:24',
                'deleted_at' => NULL,
            ),            
            3 => 
            array (
                'id' => 4,
                'name' => 'REPARTIDOR2',
                'username' => 'REPARTIDOR2',
                'email' => 'REPARTIDOR2@frescarne.com',
                'email_verified_at' => NULL,
                'password' => '$2y$12$LfqmNKrAlFWCPxAYu8BJluaxMdbUT5bmVlyGP0PAqC8mA9sIfX5lW', //Admin123
                'two_factor_secret' => NULL,
                'two_factor_recovery_codes' => NULL,
                'two_factor_confirmed_at' => NULL,
                'remember_token' => NULL,
                'current_team_id' => NULL,
                'profile_photo_path' => NULL,
                'created_at' => '2024-04-27 19:21:24',
                'updated_at' => '2024-04-27 19:21:24',
                'deleted_at' => NULL,
            ),
            4 => 
            array (
                'id' => 5,
                'name' => 'CARNICERO1',
                'username' => 'CARNICERO1',
                'email' => 'CARNICERO1@frescarne.com',
                'email_verified_at' => NULL,
                'password' => '$2y$12$LfqmNKrAlFWCPxAYu8BJluaxMdbUT5bmVlyGP0PAqC8mA9sIfX5lW', //Admin123
                'two_factor_secret' => NULL,
                'two_factor_recovery_codes' => NULL,
                'two_factor_confirmed_at' => NULL,
                'remember_token' => NULL,
                'current_team_id' => NULL,
                'profile_photo_path' => NULL,
                'created_at' => '2024-04-27 19:21:24',
                'updated_at' => '2024-04-27 19:21:24',
                'deleted_at' => NULL,
            ),
            5 => 
            array (
                'id' => 6,
                'name' => 'CARNICERO2',
                'username' => 'CARNICERO2',
                'email' => 'CARNICERO2@frescarne.com',
                'email_verified_at' => NULL,
                'password' => '$2y$12$LfqmNKrAlFWCPxAYu8BJluaxMdbUT5bmVlyGP0PAqC8mA9sIfX5lW', //Admin123
                'two_factor_secret' => NULL,
                'two_factor_recovery_codes' => NULL,
                'two_factor_confirmed_at' => NULL,
                'remember_token' => NULL,
                'current_team_id' => NULL,
                'profile_photo_path' => NULL,
                'created_at' => '2024-04-27 19:21:24',
                'updated_at' => '2024-04-27 19:21:24',
                'deleted_at' => NULL,
            ),
        ));
        
    }
}