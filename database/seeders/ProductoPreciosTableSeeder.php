<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductoPreciosTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('producto_precios')->delete();
        
        \DB::table('producto_precios')->insert(array (
            0 => 
            array (
                'id' => 1,
                'producto_id' => 1,
                'precio_regla_id' => 1,
                'precio' => '25.00',
                'created_at' => '2024-12-26 17:10:56',
                'updated_at' => '2024-12-26 17:10:56',
                'deleted_at' => NULL,
            ),
            1 => 
            array (
                'id' => 2,
                'producto_id' => 1,
                'precio_regla_id' => 2,
                'precio' => '26.70',
                'created_at' => '2024-12-26 17:10:56',
                'updated_at' => '2024-12-26 17:10:56',
                'deleted_at' => NULL,
            ),
            2 => 
            array (
                'id' => 3,
                'producto_id' => 2,
                'precio_regla_id' => 1,
                'precio' => '26.50',
                'created_at' => '2024-12-26 17:11:05',
                'updated_at' => '2024-12-26 17:11:05',
                'deleted_at' => NULL,
            ),
            3 => 
            array (
                'id' => 4,
                'producto_id' => 2,
                'precio_regla_id' => 2,
                'precio' => '28.50',
                'created_at' => '2024-12-26 17:11:05',
                'updated_at' => '2024-12-26 17:11:05',
                'deleted_at' => NULL,
            ),
            4 => 
            array (
                'id' => 5,
                'producto_id' => 3,
                'precio_regla_id' => 1,
                'precio' => '27.00',
                'created_at' => '2024-12-26 17:11:26',
                'updated_at' => '2024-12-26 17:11:26',
                'deleted_at' => NULL,
            ),
            5 => 
            array (
                'id' => 6,
                'producto_id' => 3,
                'precio_regla_id' => 2,
                'precio' => '28.80',
                'created_at' => '2024-12-26 17:11:26',
                'updated_at' => '2024-12-26 17:11:26',
                'deleted_at' => NULL,
            ),
            6 => 
            array (
                'id' => 7,
                'producto_id' => 4,
                'precio_regla_id' => 3,
                'precio' => '29.50',
                'created_at' => '2024-12-26 17:11:26',
                'updated_at' => '2024-12-26 17:11:26',
                'deleted_at' => NULL,
            ),
            7 => 
            array (
                'id' => 8,
                'producto_id' => 4,
                'precio_regla_id' => 4,
                'precio' => '31.75',
                'created_at' => '2024-12-26 17:11:26',
                'updated_at' => '2024-12-26 17:11:26',
                'deleted_at' => NULL,
            ),
            8 => 
            array (
                'id' => 9,
                'producto_id' => 5,
                'precio_regla_id' => 5,
                'precio' => '32.50',
                'created_at' => '2024-12-26 17:11:26',
                'updated_at' => '2024-12-26 17:11:26',
                'deleted_at' => NULL,
            ),
            9 => 
            array (
                'id' => 10,
                'producto_id' => 4,
                'precio_regla_id' => 6,
                'precio' => '40.00',
                'created_at' => '2024-12-26 17:11:26',
                'updated_at' => '2024-12-26 17:11:26',
                'deleted_at' => NULL,
            ),
            10 => 
            array (
                'id' => 11,
                'producto_id' => 5,
                'precio_regla_id' => 7,
                'precio' => '40.00',
                'created_at' => '2024-12-26 17:11:26',
                'updated_at' => '2024-12-26 17:11:26',
                'deleted_at' => NULL,
            ),
            11 => 
            array (
                'id' => 12,
                'producto_id' => 6,
                'precio_regla_id' => 1,
                'precio' => '27.50',
                'created_at' => '2024-12-26 17:25:45',
                'updated_at' => '2024-12-26 17:25:45',
                'deleted_at' => NULL,
            ),
            12 => 
            array (
                'id' => 13,
                'producto_id' => 6,
                'precio_regla_id' => 2,
                'precio' => '29.50',
                'created_at' => '2024-12-26 17:25:45',
                'updated_at' => '2024-12-26 17:25:45',
                'deleted_at' => NULL,
            ),
            13 => 
            array (
                'id' => 14,
                'producto_id' => 7,
                'precio_regla_id' => 1,
                'precio' => '23.50',
                'created_at' => '2024-12-26 17:25:50',
                'updated_at' => '2024-12-26 17:25:50',
                'deleted_at' => NULL,
            ),
            14 => 
            array (
                'id' => 15,
                'producto_id' => 7,
                'precio_regla_id' => 2,
                'precio' => '25.00',
                'created_at' => '2024-12-26 17:25:50',
                'updated_at' => '2024-12-26 17:25:50',
                'deleted_at' => NULL,
            ),
            15 => 
            array (
                'id' => 16,
                'producto_id' => 8,
                'precio_regla_id' => 1,
                'precio' => '27.50',
                'created_at' => '2024-12-26 17:26:07',
                'updated_at' => '2024-12-26 17:26:07',
                'deleted_at' => NULL,
            ),
            16 => 
            array (
                'id' => 17,
                'producto_id' => 8,
                'precio_regla_id' => 2,
                'precio' => '29.50',
                'created_at' => '2024-12-26 17:26:07',
                'updated_at' => '2024-12-26 17:26:07',
                'deleted_at' => NULL,
            ),
            17 => 
            array (
                'id' => 18,
                'producto_id' => 9,
                'precio_regla_id' => 3,
                'precio' => '28.50',
                'created_at' => '2024-12-26 17:26:07',
                'updated_at' => '2024-12-26 17:26:07',
                'deleted_at' => NULL,
            ),
            18 => 
            array (
                'id' => 19,
                'producto_id' => 9,
                'precio_regla_id' => 4,
                'precio' => '30.00',
                'created_at' => '2024-12-26 17:26:07',
                'updated_at' => '2024-12-26 17:26:07',
                'deleted_at' => NULL,
            ),
            19 => 
            array (
                'id' => 20,
                'producto_id' => 10,
                'precio_regla_id' => 5,
                'precio' => '31.00',
                'created_at' => '2024-12-26 17:26:07',
                'updated_at' => '2024-12-26 17:26:07',
                'deleted_at' => NULL,
            ),
            20 => 
            array (
                'id' => 21,
                'producto_id' => 9,
                'precio_regla_id' => 6,
                'precio' => '36.00',
                'created_at' => '2024-12-26 17:26:07',
                'updated_at' => '2024-12-26 17:26:07',
                'deleted_at' => NULL,
            ),
            21 => 
            array (
                'id' => 22,
                'producto_id' => 10,
                'precio_regla_id' => 7,
                'precio' => '36.00',
                'created_at' => '2024-12-26 17:26:07',
                'updated_at' => '2024-12-26 17:26:07',
                'deleted_at' => NULL,
            ),
            22 => 
            array (
                'id' => 23,
                'producto_id' => 11,
                'precio_regla_id' => 1,
                'precio' => '39.00',
                'created_at' => '2024-12-26 17:26:16',
                'updated_at' => '2024-12-26 17:26:16',
                'deleted_at' => NULL,
            ),
            23 => 
            array (
                'id' => 24,
                'producto_id' => 11,
                'precio_regla_id' => 2,
                'precio' => '42.00',
                'created_at' => '2024-12-26 17:26:16',
                'updated_at' => '2024-12-26 17:26:16',
                'deleted_at' => NULL,
            ),
            24 => 
            array (
                'id' => 25,
                'producto_id' => 12,
                'precio_regla_id' => 1,
                'precio' => '26.50',
                'created_at' => '2024-12-26 17:26:27',
                'updated_at' => '2024-12-26 17:26:27',
                'deleted_at' => NULL,
            ),
            25 => 
            array (
                'id' => 26,
                'producto_id' => 12,
                'precio_regla_id' => 2,
                'precio' => '28.50',
                'created_at' => '2024-12-26 17:26:27',
                'updated_at' => '2024-12-26 17:26:27',
                'deleted_at' => NULL,
            ),
            26 => 
            array (
                'id' => 27,
                'producto_id' => 13,
                'precio_regla_id' => 1,
                'precio' => '27.00',
                'created_at' => '2024-12-26 23:07:53',
                'updated_at' => '2024-12-26 23:07:53',
                'deleted_at' => NULL,
            ),
            27 => 
            array (
                'id' => 28,
                'producto_id' => 13,
                'precio_regla_id' => 2,
                'precio' => '28.09',
                'created_at' => '2024-12-26 23:07:53',
                'updated_at' => '2024-12-26 23:07:53',
                'deleted_at' => NULL,
            ),
            28 => 
            array (
                'id' => 29,
                'producto_id' => 14,
                'precio_regla_id' => 1,
                'precio' => '29.50',
                'created_at' => '2024-12-26 23:08:29',
                'updated_at' => '2024-12-26 23:08:29',
                'deleted_at' => NULL,
            ),
            29 => 
            array (
                'id' => 30,
                'producto_id' => 14,
                'precio_regla_id' => 2,
                'precio' => '31.50',
                'created_at' => '2024-12-26 23:08:29',
                'updated_at' => '2024-12-26 23:08:29',
                'deleted_at' => NULL,
            ),
            30 => 
            array (
                'id' => 31,
                'producto_id' => 15,
                'precio_regla_id' => 1,
                'precio' => '29.00',
                'created_at' => '2024-12-26 23:08:50',
                'updated_at' => '2024-12-26 23:08:50',
                'deleted_at' => NULL,
            ),
            31 => 
            array (
                'id' => 32,
                'producto_id' => 15,
                'precio_regla_id' => 2,
                'precio' => '32.00',
                'created_at' => '2024-12-26 23:08:50',
                'updated_at' => '2024-12-26 23:08:50',
                'deleted_at' => NULL,
            ),
            32 => 
            array (
                'id' => 33,
                'producto_id' => 16,
                'precio_regla_id' => 3,
                'precio' => '33.00',
                'created_at' => '2024-12-26 23:08:50',
                'updated_at' => '2024-12-26 23:08:50',
                'deleted_at' => NULL,
            ),
            33 => 
            array (
                'id' => 34,
                'producto_id' => 16,
                'precio_regla_id' => 4,
                'precio' => '33.50',
                'created_at' => '2024-12-26 23:08:50',
                'updated_at' => '2024-12-26 23:08:50',
                'deleted_at' => NULL,
            ),
            34 => 
            array (
                'id' => 35,
                'producto_id' => 17,
                'precio_regla_id' => 5,
                'precio' => '34.75',
                'created_at' => '2024-12-26 23:08:50',
                'updated_at' => '2024-12-26 23:08:50',
                'deleted_at' => NULL,
            ),
            35 => 
            array (
                'id' => 36,
                'producto_id' => 16,
                'precio_regla_id' => 6,
                'precio' => '41.50',
                'created_at' => '2024-12-26 23:08:50',
                'updated_at' => '2024-12-26 23:08:50',
                'deleted_at' => NULL,
            ),
            36 => 
            array (
                'id' => 37,
                'producto_id' => 17,
                'precio_regla_id' => 7,
                'precio' => '41.50',
                'created_at' => '2024-12-26 23:08:50',
                'updated_at' => '2024-12-26 23:08:50',
                'deleted_at' => NULL,
            ),
            37 => 
            array (
                'id' => 38,
                'producto_id' => 18,
                'precio_regla_id' => 1,
                'precio' => '26.00',
                'created_at' => '2024-12-26 23:08:58',
                'updated_at' => '2024-12-26 23:08:58',
                'deleted_at' => NULL,
            ),
            38 => 
            array (
                'id' => 39,
                'producto_id' => 18,
                'precio_regla_id' => 2,
                'precio' => '27.50',
                'created_at' => '2024-12-26 23:08:58',
                'updated_at' => '2024-12-26 23:08:58',
                'deleted_at' => NULL,
            ),
            39 => 
            array (
                'id' => 40,
                'producto_id' => 19,
                'precio_regla_id' => 1,
                'precio' => '26.00',
                'created_at' => '2024-12-26 23:09:03',
                'updated_at' => '2024-12-26 23:09:03',
                'deleted_at' => NULL,
            ),
            40 => 
            array (
                'id' => 41,
                'producto_id' => 19,
                'precio_regla_id' => 2,
                'precio' => '27.50',
                'created_at' => '2024-12-26 23:09:03',
                'updated_at' => '2024-12-26 23:09:03',
                'deleted_at' => NULL,
            ),
            41 => 
            array (
                'id' => 42,
                'producto_id' => 20,
                'precio_regla_id' => 1,
                'precio' => '26.50',
                'created_at' => '2024-12-26 23:09:16',
                'updated_at' => '2024-12-26 23:09:16',
                'deleted_at' => NULL,
            ),
            42 => 
            array (
                'id' => 43,
                'producto_id' => 20,
                'precio_regla_id' => 2,
                'precio' => '28.25',
                'created_at' => '2024-12-26 23:09:16',
                'updated_at' => '2024-12-26 23:09:16',
                'deleted_at' => NULL,
            ),
            43 => 
            array (
                'id' => 44,
                'producto_id' => 21,
                'precio_regla_id' => 1,
                'precio' => '24.00',
                'created_at' => '2024-12-26 23:09:24',
                'updated_at' => '2024-12-26 23:09:24',
                'deleted_at' => NULL,
            ),
            44 => 
            array (
                'id' => 45,
                'producto_id' => 21,
                'precio_regla_id' => 2,
                'precio' => '25.60',
                'created_at' => '2024-12-26 23:09:24',
                'updated_at' => '2024-12-26 23:09:24',
                'deleted_at' => NULL,
            ),
            45 => 
            array (
                'id' => 46,
                'producto_id' => 22,
                'precio_regla_id' => 1,
                'precio' => '19.40',
                'created_at' => '2024-12-26 23:09:36',
                'updated_at' => '2024-12-26 23:09:36',
                'deleted_at' => NULL,
            ),
            46 => 
            array (
                'id' => 47,
                'producto_id' => 22,
                'precio_regla_id' => 2,
                'precio' => '20.60',
                'created_at' => '2024-12-26 23:09:36',
                'updated_at' => '2024-12-26 23:09:36',
                'deleted_at' => NULL,
            ),
            47 => 
            array (
                'id' => 48,
                'producto_id' => 23,
                'precio_regla_id' => 1,
                'precio' => '25.00',
                'created_at' => '2024-12-26 23:09:45',
                'updated_at' => '2024-12-26 23:09:45',
                'deleted_at' => NULL,
            ),
            48 => 
            array (
                'id' => 49,
                'producto_id' => 23,
                'precio_regla_id' => 2,
                'precio' => '26.50',
                'created_at' => '2024-12-26 23:09:45',
                'updated_at' => '2024-12-26 23:09:45',
                'deleted_at' => NULL,
            ),
            49 => 
            array (
                'id' => 50,
                'producto_id' => 24,
                'precio_regla_id' => 1,
                'precio' => '27.00',
                'created_at' => '2024-12-26 23:09:52',
                'updated_at' => '2024-12-26 23:09:52',
                'deleted_at' => NULL,
            ),
            50 => 
            array (
                'id' => 51,
                'producto_id' => 24,
                'precio_regla_id' => 2,
                'precio' => '28.00',
                'created_at' => '2024-12-26 23:09:52',
                'updated_at' => '2024-12-26 23:09:52',
                'deleted_at' => NULL,
            ),
            51 => 
            array (
                'id' => 52,
                'producto_id' => 25,
                'precio_regla_id' => 1,
                'precio' => '39.00',
                'created_at' => '2024-12-26 23:10:17',
                'updated_at' => '2024-12-26 23:10:17',
                'deleted_at' => NULL,
            ),
            52 => 
            array (
                'id' => 53,
                'producto_id' => 25,
                'precio_regla_id' => 2,
                'precio' => '41.00',
                'created_at' => '2024-12-26 23:10:17',
                'updated_at' => '2024-12-26 23:10:17',
                'deleted_at' => NULL,
            ),
            53 => 
            array (
                'id' => 54,
                'producto_id' => 26,
                'precio_regla_id' => 3,
                'precio' => '38.50',
                'created_at' => '2024-12-26 23:10:17',
                'updated_at' => '2024-12-26 23:10:17',
                'deleted_at' => NULL,
            ),
            54 => 
            array (
                'id' => 55,
                'producto_id' => 26,
                'precio_regla_id' => 4,
                'precio' => '40.50',
                'created_at' => '2024-12-26 23:10:17',
                'updated_at' => '2024-12-26 23:10:17',
                'deleted_at' => NULL,
            ),
            55 => 
            array (
                'id' => 56,
                'producto_id' => 27,
                'precio_regla_id' => 5,
                'precio' => '41.50',
                'created_at' => '2024-12-26 23:10:17',
                'updated_at' => '2024-12-26 23:10:17',
                'deleted_at' => NULL,
            ),
            56 => 
            array (
                'id' => 57,
                'producto_id' => 26,
                'precio_regla_id' => 6,
                'precio' => '44.50',
                'created_at' => '2024-12-26 23:10:17',
                'updated_at' => '2024-12-26 23:10:17',
                'deleted_at' => NULL,
            ),
            57 => 
            array (
                'id' => 58,
                'producto_id' => 27,
                'precio_regla_id' => 7,
                'precio' => '44.50',
                'created_at' => '2024-12-26 23:10:17',
                'updated_at' => '2024-12-26 23:10:17',
                'deleted_at' => NULL,
            ),
            58 => 
            array (
                'id' => 59,
                'producto_id' => 28,
                'precio_regla_id' => 1,
                'precio' => '39.00',
                'created_at' => '2024-12-26 23:10:32',
                'updated_at' => '2024-12-26 23:10:32',
                'deleted_at' => NULL,
            ),
            59 => 
            array (
                'id' => 60,
                'producto_id' => 28,
                'precio_regla_id' => 2,
                'precio' => '43.00',
                'created_at' => '2024-12-26 23:10:32',
                'updated_at' => '2024-12-26 23:10:32',
                'deleted_at' => NULL,
            ),
            60 => 
            array (
                'id' => 61,
                'producto_id' => 29,
                'precio_regla_id' => 3,
                'precio' => '42.00',
                'created_at' => '2024-12-26 23:10:32',
                'updated_at' => '2024-12-26 23:10:32',
                'deleted_at' => NULL,
            ),
            61 => 
            array (
                'id' => 62,
                'producto_id' => 29,
                'precio_regla_id' => 4,
                'precio' => '46.00',
                'created_at' => '2024-12-26 23:10:32',
                'updated_at' => '2024-12-26 23:10:32',
                'deleted_at' => NULL,
            ),
            62 => 
            array (
                'id' => 63,
                'producto_id' => 30,
                'precio_regla_id' => 5,
                'precio' => '49.00',
                'created_at' => '2024-12-26 23:10:32',
                'updated_at' => '2024-12-26 23:10:32',
                'deleted_at' => NULL,
            ),
            63 => 
            array (
                'id' => 64,
                'producto_id' => 29,
                'precio_regla_id' => 6,
                'precio' => '53.00',
                'created_at' => '2024-12-26 23:10:32',
                'updated_at' => '2024-12-26 23:10:32',
                'deleted_at' => NULL,
            ),
            64 => 
            array (
                'id' => 65,
                'producto_id' => 30,
                'precio_regla_id' => 7,
                'precio' => '53.00',
                'created_at' => '2024-12-26 23:10:32',
                'updated_at' => '2024-12-26 23:10:32',
                'deleted_at' => NULL,
            ),
            65 => 
            array (
                'id' => 66,
                'producto_id' => 31,
                'precio_regla_id' => 1,
                'precio' => '70.00',
                'created_at' => '2024-12-26 23:11:15',
                'updated_at' => '2024-12-26 23:11:15',
                'deleted_at' => NULL,
            ),
            66 => 
            array (
                'id' => 67,
                'producto_id' => 31,
                'precio_regla_id' => 2,
                'precio' => '74.00',
                'created_at' => '2024-12-26 23:11:15',
                'updated_at' => '2024-12-26 23:11:15',
                'deleted_at' => NULL,
            ),
            67 => 
            array (
                'id' => 68,
                'producto_id' => 32,
                'precio_regla_id' => 3,
                'precio' => '73.00',
                'created_at' => '2024-12-26 23:11:15',
                'updated_at' => '2024-12-26 23:11:15',
                'deleted_at' => NULL,
            ),
            68 => 
            array (
                'id' => 69,
                'producto_id' => 32,
                'precio_regla_id' => 4,
                'precio' => '74.00',
                'created_at' => '2024-12-26 23:11:15',
                'updated_at' => '2024-12-26 23:11:15',
                'deleted_at' => NULL,
            ),
            69 => 
            array (
                'id' => 70,
                'producto_id' => 33,
                'precio_regla_id' => 5,
                'precio' => '74.00',
                'created_at' => '2024-12-26 23:11:15',
                'updated_at' => '2024-12-26 23:11:15',
                'deleted_at' => NULL,
            ),
            70 => 
            array (
                'id' => 71,
                'producto_id' => 32,
                'precio_regla_id' => 6,
                'precio' => '77.00',
                'created_at' => '2024-12-26 23:11:15',
                'updated_at' => '2024-12-26 23:11:15',
                'deleted_at' => NULL,
            ),
            71 => 
            array (
                'id' => 72,
                'producto_id' => 33,
                'precio_regla_id' => 7,
                'precio' => '77.00',
                'created_at' => '2024-12-26 23:11:15',
                'updated_at' => '2024-12-26 23:11:15',
                'deleted_at' => NULL,
            ),
            72 => 
            array (
                'id' => 73,
                'producto_id' => 34,
                'precio_regla_id' => 1,
                'precio' => '41.00',
                'created_at' => '2024-12-26 23:12:06',
                'updated_at' => '2024-12-26 23:12:06',
                'deleted_at' => NULL,
            ),
            73 => 
            array (
                'id' => 74,
                'producto_id' => 34,
                'precio_regla_id' => 2,
                'precio' => '46.50',
                'created_at' => '2024-12-26 23:12:06',
                'updated_at' => '2024-12-26 23:12:06',
                'deleted_at' => NULL,
            ),
            74 => 
            array (
                'id' => 75,
                'producto_id' => 35,
                'precio_regla_id' => 3,
                'precio' => '43.50',
                'created_at' => '2024-12-26 23:12:06',
                'updated_at' => '2024-12-26 23:12:06',
                'deleted_at' => NULL,
            ),
            75 => 
            array (
                'id' => 76,
                'producto_id' => 35,
                'precio_regla_id' => 4,
                'precio' => '46.50',
                'created_at' => '2024-12-26 23:12:06',
                'updated_at' => '2024-12-26 23:12:06',
                'deleted_at' => NULL,
            ),
            76 => 
            array (
                'id' => 77,
                'producto_id' => 36,
                'precio_regla_id' => 5,
                'precio' => '48.50',
                'created_at' => '2024-12-26 23:12:06',
                'updated_at' => '2024-12-26 23:12:06',
                'deleted_at' => NULL,
            ),
            77 => 
            array (
                'id' => 78,
                'producto_id' => 35,
                'precio_regla_id' => 6,
                'precio' => '50.50',
                'created_at' => '2024-12-26 23:12:06',
                'updated_at' => '2024-12-26 23:12:06',
                'deleted_at' => NULL,
            ),
            78 => 
            array (
                'id' => 79,
                'producto_id' => 36,
                'precio_regla_id' => 7,
                'precio' => '50.50',
                'created_at' => '2024-12-26 23:12:06',
                'updated_at' => '2024-12-26 23:12:06',
                'deleted_at' => NULL,
            ),
            79 => 
            array (
                'id' => 80,
                'producto_id' => 37,
                'precio_regla_id' => 6,
                'precio' => '54.00',
                'created_at' => '2024-12-26 23:12:17',
                'updated_at' => '2024-12-26 23:12:17',
                'deleted_at' => NULL,
            ),
            80 => 
            array (
                'id' => 81,
                'producto_id' => 38,
                'precio_regla_id' => 7,
                'precio' => '54.00',
                'created_at' => '2024-12-26 23:12:17',
                'updated_at' => '2024-12-26 23:12:17',
                'deleted_at' => NULL,
            ),
            81 => 
            array (
                'id' => 82,
                'producto_id' => 39,
                'precio_regla_id' => 3,
                'precio' => '27.50',
                'created_at' => '2024-12-26 23:12:42',
                'updated_at' => '2024-12-26 23:12:42',
                'deleted_at' => NULL,
            ),
            82 => 
            array (
                'id' => 83,
                'producto_id' => 39,
                'precio_regla_id' => 4,
                'precio' => '29.50',
                'created_at' => '2024-12-26 23:12:42',
                'updated_at' => '2024-12-26 23:12:42',
                'deleted_at' => NULL,
            ),
            83 => 
            array (
                'id' => 84,
                'producto_id' => 40,
                'precio_regla_id' => 5,
                'precio' => '32.00',
                'created_at' => '2024-12-26 23:12:42',
                'updated_at' => '2024-12-26 23:12:42',
                'deleted_at' => NULL,
            ),
            84 => 
            array (
                'id' => 85,
                'producto_id' => 39,
                'precio_regla_id' => 6,
                'precio' => '37.00',
                'created_at' => '2024-12-26 23:12:42',
                'updated_at' => '2024-12-26 23:12:42',
                'deleted_at' => NULL,
            ),
            85 => 
            array (
                'id' => 86,
                'producto_id' => 40,
                'precio_regla_id' => 7,
                'precio' => '37.00',
                'created_at' => '2024-12-26 23:12:42',
                'updated_at' => '2024-12-26 23:12:42',
                'deleted_at' => NULL,
            ),
            86 => 
            array (
                'id' => 87,
                'producto_id' => 41,
                'precio_regla_id' => 3,
                'precio' => '26.50',
                'created_at' => '2024-12-26 23:12:55',
                'updated_at' => '2024-12-26 23:12:55',
                'deleted_at' => NULL,
            ),
            87 => 
            array (
                'id' => 88,
                'producto_id' => 41,
                'precio_regla_id' => 4,
                'precio' => '28.00',
                'created_at' => '2024-12-26 23:12:55',
                'updated_at' => '2024-12-26 23:12:55',
                'deleted_at' => NULL,
            ),
            88 => 
            array (
                'id' => 89,
                'producto_id' => 42,
                'precio_regla_id' => 3,
                'precio' => '43.00',
                'created_at' => '2024-12-26 23:13:04',
                'updated_at' => '2024-12-26 23:13:04',
                'deleted_at' => NULL,
            ),
            89 => 
            array (
                'id' => 90,
                'producto_id' => 42,
                'precio_regla_id' => 4,
                'precio' => '45.00',
                'created_at' => '2024-12-26 23:13:04',
                'updated_at' => '2024-12-26 23:13:04',
                'deleted_at' => NULL,
            ),
            90 => 
            array (
                'id' => 91,
                'producto_id' => 43,
                'precio_regla_id' => 3,
                'precio' => '43.00',
                'created_at' => '2024-12-26 23:13:08',
                'updated_at' => '2024-12-26 23:13:08',
                'deleted_at' => NULL,
            ),
            91 => 
            array (
                'id' => 92,
                'producto_id' => 43,
                'precio_regla_id' => 4,
                'precio' => '45.00',
                'created_at' => '2024-12-26 23:13:08',
                'updated_at' => '2024-12-26 23:13:08',
                'deleted_at' => NULL,
            ),
            92 => 
            array (
                'id' => 93,
                'producto_id' => 44,
                'precio_regla_id' => 3,
                'precio' => '27.50',
                'created_at' => '2024-12-26 23:13:30',
                'updated_at' => '2024-12-26 23:13:30',
                'deleted_at' => NULL,
            ),
            93 => 
            array (
                'id' => 94,
                'producto_id' => 44,
                'precio_regla_id' => 4,
                'precio' => '29.50',
                'created_at' => '2024-12-26 23:13:30',
                'updated_at' => '2024-12-26 23:13:30',
                'deleted_at' => NULL,
            ),
            94 => 
            array (
                'id' => 95,
                'producto_id' => 45,
                'precio_regla_id' => 5,
                'precio' => '27.50',
                'created_at' => '2024-12-26 23:13:30',
                'updated_at' => '2024-12-26 23:13:30',
                'deleted_at' => NULL,
            ),
            95 => 
            array (
                'id' => 96,
                'producto_id' => 44,
                'precio_regla_id' => 6,
                'precio' => '35.50',
                'created_at' => '2024-12-26 23:13:30',
                'updated_at' => '2024-12-26 23:13:30',
                'deleted_at' => NULL,
            ),
            96 => 
            array (
                'id' => 97,
                'producto_id' => 45,
                'precio_regla_id' => 7,
                'precio' => '35.50',
                'created_at' => '2024-12-26 23:13:30',
                'updated_at' => '2024-12-26 23:13:30',
                'deleted_at' => NULL,
            ),
            97 => 
            array (
                'id' => 98,
                'producto_id' => 46,
                'precio_regla_id' => 3,
                'precio' => '25.50',
                'created_at' => '2024-12-26 23:13:48',
                'updated_at' => '2024-12-26 23:13:48',
                'deleted_at' => NULL,
            ),
            98 => 
            array (
                'id' => 99,
                'producto_id' => 46,
                'precio_regla_id' => 4,
                'precio' => '27.40',
                'created_at' => '2024-12-26 23:13:48',
                'updated_at' => '2024-12-26 23:13:48',
                'deleted_at' => NULL,
            ),
            99 => 
            array (
                'id' => 100,
                'producto_id' => 47,
                'precio_regla_id' => 5,
                'precio' => '27.50',
                'created_at' => '2024-12-26 23:13:48',
                'updated_at' => '2024-12-26 23:13:48',
                'deleted_at' => NULL,
            ),
            100 => 
            array (
                'id' => 101,
                'producto_id' => 46,
                'precio_regla_id' => 6,
                'precio' => '35.00',
                'created_at' => '2024-12-26 23:13:48',
                'updated_at' => '2024-12-26 23:13:48',
                'deleted_at' => NULL,
            ),
            101 => 
            array (
                'id' => 102,
                'producto_id' => 47,
                'precio_regla_id' => 7,
                'precio' => '35.00',
                'created_at' => '2024-12-26 23:13:48',
                'updated_at' => '2024-12-26 23:13:48',
                'deleted_at' => NULL,
            ),
            102 => 
            array (
                'id' => 103,
                'producto_id' => 48,
                'precio_regla_id' => 3,
                'precio' => '26.50',
                'created_at' => '2024-12-26 23:14:11',
                'updated_at' => '2024-12-26 23:14:11',
                'deleted_at' => NULL,
            ),
            103 => 
            array (
                'id' => 104,
                'producto_id' => 48,
                'precio_regla_id' => 4,
                'precio' => '28.50',
                'created_at' => '2024-12-26 23:14:11',
                'updated_at' => '2024-12-26 23:14:11',
                'deleted_at' => NULL,
            ),
            104 => 
            array (
                'id' => 105,
                'producto_id' => 49,
                'precio_regla_id' => 5,
                'precio' => '29.50',
                'created_at' => '2024-12-26 23:14:11',
                'updated_at' => '2024-12-26 23:14:11',
                'deleted_at' => NULL,
            ),
            105 => 
            array (
                'id' => 106,
                'producto_id' => 48,
                'precio_regla_id' => 6,
                'precio' => '34.50',
                'created_at' => '2024-12-26 23:14:11',
                'updated_at' => '2024-12-26 23:14:11',
                'deleted_at' => NULL,
            ),
            106 => 
            array (
                'id' => 107,
                'producto_id' => 49,
                'precio_regla_id' => 7,
                'precio' => '34.50',
                'created_at' => '2024-12-26 23:14:11',
                'updated_at' => '2024-12-26 23:14:11',
                'deleted_at' => NULL,
            ),
            107 => 
            array (
                'id' => 108,
                'producto_id' => 50,
                'precio_regla_id' => 3,
                'precio' => '26.00',
                'created_at' => '2024-12-26 23:14:36',
                'updated_at' => '2024-12-26 23:14:36',
                'deleted_at' => NULL,
            ),
            108 => 
            array (
                'id' => 109,
                'producto_id' => 50,
                'precio_regla_id' => 4,
                'precio' => '28.50',
                'created_at' => '2024-12-26 23:14:36',
                'updated_at' => '2024-12-26 23:14:36',
                'deleted_at' => NULL,
            ),
            109 => 
            array (
                'id' => 110,
                'producto_id' => 51,
                'precio_regla_id' => 5,
                'precio' => '30.00',
                'created_at' => '2024-12-26 23:14:36',
                'updated_at' => '2024-12-26 23:14:36',
                'deleted_at' => NULL,
            ),
            110 => 
            array (
                'id' => 111,
                'producto_id' => 50,
                'precio_regla_id' => 6,
                'precio' => '35.00',
                'created_at' => '2024-12-26 23:14:36',
                'updated_at' => '2024-12-26 23:14:36',
                'deleted_at' => NULL,
            ),
            111 => 
            array (
                'id' => 112,
                'producto_id' => 51,
                'precio_regla_id' => 7,
                'precio' => '35.00',
                'created_at' => '2024-12-26 23:14:36',
                'updated_at' => '2024-12-26 23:14:36',
                'deleted_at' => NULL,
            ),
            112 => 
            array (
                'id' => 113,
                'producto_id' => 52,
                'precio_regla_id' => 3,
                'precio' => '25.50',
                'created_at' => '2024-12-26 23:15:02',
                'updated_at' => '2024-12-26 23:15:02',
                'deleted_at' => NULL,
            ),
            113 => 
            array (
                'id' => 114,
                'producto_id' => 52,
                'precio_regla_id' => 4,
                'precio' => '26.50',
                'created_at' => '2024-12-26 23:15:02',
                'updated_at' => '2024-12-26 23:15:02',
                'deleted_at' => NULL,
            ),
            114 => 
            array (
                'id' => 115,
                'producto_id' => 53,
                'precio_regla_id' => 5,
                'precio' => '27.50',
                'created_at' => '2024-12-26 23:15:02',
                'updated_at' => '2024-12-26 23:15:02',
                'deleted_at' => NULL,
            ),
            115 => 
            array (
                'id' => 116,
                'producto_id' => 52,
                'precio_regla_id' => 6,
                'precio' => '34.25',
                'created_at' => '2024-12-26 23:15:02',
                'updated_at' => '2024-12-26 23:15:02',
                'deleted_at' => NULL,
            ),
            116 => 
            array (
                'id' => 117,
                'producto_id' => 53,
                'precio_regla_id' => 7,
                'precio' => '34.25',
                'created_at' => '2024-12-26 23:15:02',
                'updated_at' => '2024-12-26 23:15:02',
                'deleted_at' => NULL,
            ),
            117 => 
            array (
                'id' => 118,
                'producto_id' => 54,
                'precio_regla_id' => 4,
                'precio' => '49.95',
                'created_at' => '2024-12-26 23:15:26',
                'updated_at' => '2024-12-26 23:15:26',
                'deleted_at' => NULL,
            ),
            118 => 
            array (
                'id' => 119,
                'producto_id' => 55,
                'precio_regla_id' => 5,
                'precio' => '52.50',
                'created_at' => '2024-12-26 23:15:26',
                'updated_at' => '2024-12-26 23:15:26',
                'deleted_at' => NULL,
            ),
            119 => 
            array (
                'id' => 120,
                'producto_id' => 54,
                'precio_regla_id' => 6,
                'precio' => '55.00',
                'created_at' => '2024-12-26 23:15:26',
                'updated_at' => '2024-12-26 23:15:26',
                'deleted_at' => NULL,
            ),
            120 => 
            array (
                'id' => 121,
                'producto_id' => 55,
                'precio_regla_id' => 7,
                'precio' => '55.00',
                'created_at' => '2024-12-26 23:15:26',
                'updated_at' => '2024-12-26 23:15:26',
                'deleted_at' => NULL,
            ),
            121 => 
            array (
                'id' => 122,
                'producto_id' => 56,
                'precio_regla_id' => 3,
                'precio' => '73.00',
                'created_at' => '2024-12-26 23:15:55',
                'updated_at' => '2024-12-26 23:15:55',
                'deleted_at' => NULL,
            ),
            122 => 
            array (
                'id' => 123,
                'producto_id' => 56,
                'precio_regla_id' => 4,
                'precio' => '74.00',
                'created_at' => '2024-12-26 23:15:55',
                'updated_at' => '2024-12-26 23:15:55',
                'deleted_at' => NULL,
            ),
            123 => 
            array (
                'id' => 124,
                'producto_id' => 57,
                'precio_regla_id' => 5,
                'precio' => '76.00',
                'created_at' => '2024-12-26 23:15:55',
                'updated_at' => '2024-12-26 23:15:55',
                'deleted_at' => NULL,
            ),
            124 => 
            array (
                'id' => 125,
                'producto_id' => 56,
                'precio_regla_id' => 6,
                'precio' => '79.00',
                'created_at' => '2024-12-26 23:15:55',
                'updated_at' => '2024-12-26 23:15:55',
                'deleted_at' => NULL,
            ),
            125 => 
            array (
                'id' => 126,
                'producto_id' => 57,
                'precio_regla_id' => 7,
                'precio' => '79.00',
                'created_at' => '2024-12-26 23:15:55',
                'updated_at' => '2024-12-26 23:15:55',
                'deleted_at' => NULL,
            ),
            126 => 
            array (
                'id' => 127,
                'producto_id' => 58,
                'precio_regla_id' => 3,
                'precio' => '29.00',
                'created_at' => '2024-12-26 23:16:08',
                'updated_at' => '2024-12-26 23:16:08',
                'deleted_at' => NULL,
            ),
            127 => 
            array (
                'id' => 128,
                'producto_id' => 58,
                'precio_regla_id' => 4,
                'precio' => '33.00',
                'created_at' => '2024-12-26 23:16:08',
                'updated_at' => '2024-12-26 23:16:08',
                'deleted_at' => NULL,
            ),
            128 => 
            array (
                'id' => 129,
                'producto_id' => 59,
                'precio_regla_id' => 5,
                'precio' => '34.50',
                'created_at' => '2024-12-26 23:16:08',
                'updated_at' => '2024-12-26 23:16:08',
                'deleted_at' => NULL,
            ),
            129 => 
            array (
                'id' => 130,
                'producto_id' => 58,
                'precio_regla_id' => 6,
                'precio' => '38.00',
                'created_at' => '2024-12-26 23:16:08',
                'updated_at' => '2024-12-26 23:16:08',
                'deleted_at' => NULL,
            ),
            130 => 
            array (
                'id' => 131,
                'producto_id' => 59,
                'precio_regla_id' => 7,
                'precio' => '38.00',
                'created_at' => '2024-12-26 23:16:08',
                'updated_at' => '2024-12-26 23:16:08',
                'deleted_at' => NULL,
            ),
            131 => 
            array (
                'id' => 132,
                'producto_id' => 60,
                'precio_regla_id' => 3,
                'precio' => '23.50',
                'created_at' => '2024-12-26 23:16:17',
                'updated_at' => '2024-12-26 23:16:17',
                'deleted_at' => NULL,
            ),
            132 => 
            array (
                'id' => 133,
                'producto_id' => 60,
                'precio_regla_id' => 4,
                'precio' => '25.00',
                'created_at' => '2024-12-26 23:16:17',
                'updated_at' => '2024-12-26 23:16:17',
                'deleted_at' => NULL,
            ),
            133 => 
            array (
                'id' => 134,
                'producto_id' => 61,
                'precio_regla_id' => 3,
                'precio' => '26.00',
                'created_at' => '2024-12-26 23:37:03',
                'updated_at' => '2024-12-26 23:37:03',
                'deleted_at' => NULL,
            ),
            134 => 
            array (
                'id' => 135,
                'producto_id' => 61,
                'precio_regla_id' => 4,
                'precio' => '27.25',
                'created_at' => '2024-12-26 23:37:03',
                'updated_at' => '2024-12-26 23:37:03',
                'deleted_at' => NULL,
            ),
            135 => 
            array (
                'id' => 136,
                'producto_id' => 62,
                'precio_regla_id' => 5,
                'precio' => '29.00',
                'created_at' => '2024-12-26 23:37:03',
                'updated_at' => '2024-12-26 23:37:03',
                'deleted_at' => NULL,
            ),
            136 => 
            array (
                'id' => 137,
                'producto_id' => 61,
                'precio_regla_id' => 6,
                'precio' => '33.00',
                'created_at' => '2024-12-26 23:37:03',
                'updated_at' => '2024-12-26 23:37:03',
                'deleted_at' => NULL,
            ),
            137 => 
            array (
                'id' => 138,
                'producto_id' => 62,
                'precio_regla_id' => 7,
                'precio' => '33.00',
                'created_at' => '2024-12-26 23:37:03',
                'updated_at' => '2024-12-26 23:37:03',
                'deleted_at' => NULL,
            ),
            138 => 
            array (
                'id' => 139,
                'producto_id' => 63,
                'precio_regla_id' => 3,
                'precio' => '32.00',
                'created_at' => '2024-12-26 23:37:16',
                'updated_at' => '2024-12-26 23:37:16',
                'deleted_at' => NULL,
            ),
            139 => 
            array (
                'id' => 140,
                'producto_id' => 63,
                'precio_regla_id' => 4,
                'precio' => '34.00',
                'created_at' => '2024-12-26 23:37:16',
                'updated_at' => '2024-12-26 23:37:16',
                'deleted_at' => NULL,
            ),
            140 => 
            array (
                'id' => 141,
                'producto_id' => 64,
                'precio_regla_id' => 5,
                'precio' => '35.00',
                'created_at' => '2024-12-26 23:37:16',
                'updated_at' => '2024-12-26 23:37:16',
                'deleted_at' => NULL,
            ),
            141 => 
            array (
                'id' => 142,
                'producto_id' => 63,
                'precio_regla_id' => 6,
                'precio' => '41.00',
                'created_at' => '2024-12-26 23:37:16',
                'updated_at' => '2024-12-26 23:37:16',
                'deleted_at' => NULL,
            ),
            142 => 
            array (
                'id' => 143,
                'producto_id' => 64,
                'precio_regla_id' => 7,
                'precio' => '41.00',
                'created_at' => '2024-12-26 23:37:16',
                'updated_at' => '2024-12-26 23:37:16',
                'deleted_at' => NULL,
            ),
            143 => 
            array (
                'id' => 144,
                'producto_id' => 65,
                'precio_regla_id' => 5,
                'precio' => '45.00',
                'created_at' => '2024-12-26 23:37:32',
                'updated_at' => '2024-12-26 23:37:32',
                'deleted_at' => NULL,
            ),
            144 => 
            array (
                'id' => 145,
                'producto_id' => 66,
                'precio_regla_id' => 6,
                'precio' => '48.00',
                'created_at' => '2024-12-26 23:37:32',
                'updated_at' => '2024-12-26 23:37:32',
                'deleted_at' => NULL,
            ),
            145 => 
            array (
                'id' => 146,
                'producto_id' => 65,
                'precio_regla_id' => 7,
                'precio' => '48.00',
                'created_at' => '2024-12-26 23:37:32',
                'updated_at' => '2024-12-26 23:37:32',
                'deleted_at' => NULL,
            ),
            146 => 
            array (
                'id' => 147,
                'producto_id' => 67,
                'precio_regla_id' => 3,
                'precio' => '26.50',
                'created_at' => '2024-12-26 23:37:39',
                'updated_at' => '2024-12-26 23:37:39',
                'deleted_at' => NULL,
            ),
            147 => 
            array (
                'id' => 148,
                'producto_id' => 67,
                'precio_regla_id' => 4,
                'precio' => '28.50',
                'created_at' => '2024-12-26 23:37:39',
                'updated_at' => '2024-12-26 23:37:39',
                'deleted_at' => NULL,
            ),
            148 => 
            array (
                'id' => 149,
                'producto_id' => 68,
                'precio_regla_id' => 3,
                'precio' => '26.00',
                'created_at' => '2024-12-26 23:37:58',
                'updated_at' => '2024-12-26 23:37:58',
                'deleted_at' => NULL,
            ),
            149 => 
            array (
                'id' => 150,
                'producto_id' => 68,
                'precio_regla_id' => 4,
                'precio' => '27.50',
                'created_at' => '2024-12-26 23:37:58',
                'updated_at' => '2024-12-26 23:37:58',
                'deleted_at' => NULL,
            ),
            150 => 
            array (
                'id' => 151,
                'producto_id' => 69,
                'precio_regla_id' => 5,
                'precio' => '28.50',
                'created_at' => '2024-12-26 23:37:58',
                'updated_at' => '2024-12-26 23:37:58',
                'deleted_at' => NULL,
            ),
            151 => 
            array (
                'id' => 152,
                'producto_id' => 68,
                'precio_regla_id' => 6,
                'precio' => '35.00',
                'created_at' => '2024-12-26 23:37:58',
                'updated_at' => '2024-12-26 23:37:58',
                'deleted_at' => NULL,
            ),
            152 => 
            array (
                'id' => 153,
                'producto_id' => 69,
                'precio_regla_id' => 7,
                'precio' => '35.00',
                'created_at' => '2024-12-26 23:37:58',
                'updated_at' => '2024-12-26 23:37:58',
                'deleted_at' => NULL,
            ),
            153 => 
            array (
                'id' => 154,
                'producto_id' => 70,
                'precio_regla_id' => 3,
                'precio' => '45.00',
                'created_at' => '2024-12-26 23:38:10',
                'updated_at' => '2024-12-26 23:38:10',
                'deleted_at' => NULL,
            ),
            154 => 
            array (
                'id' => 155,
                'producto_id' => 70,
                'precio_regla_id' => 4,
                'precio' => '48.00',
                'created_at' => '2024-12-26 23:38:10',
                'updated_at' => '2024-12-26 23:38:10',
                'deleted_at' => NULL,
            ),
            155 => 
            array (
                'id' => 156,
                'producto_id' => 70,
                'precio_regla_id' => 6,
                'precio' => '77.00',
                'created_at' => '2024-12-26 23:38:10',
                'updated_at' => '2024-12-26 23:38:10',
                'deleted_at' => NULL,
            ),
            156 => 
            array (
                'id' => 157,
                'producto_id' => 71,
                'precio_regla_id' => 7,
                'precio' => '77.00',
                'created_at' => '2024-12-26 23:38:10',
                'updated_at' => '2024-12-26 23:38:10',
                'deleted_at' => NULL,
            ),
            157 => 
            array (
                'id' => 158,
                'producto_id' => 72,
                'precio_regla_id' => 1,
                'precio' => '20.00',
                'created_at' => '2024-12-26 23:38:29',
                'updated_at' => '2024-12-26 23:38:29',
                'deleted_at' => NULL,
            ),
            158 => 
            array (
                'id' => 159,
                'producto_id' => 72,
                'precio_regla_id' => 2,
                'precio' => '22.00',
                'created_at' => '2024-12-26 23:38:29',
                'updated_at' => '2024-12-26 23:38:29',
                'deleted_at' => NULL,
            ),
            159 => 
            array (
                'id' => 160,
                'producto_id' => 73,
                'precio_regla_id' => 5,
                'precio' => '23.50',
                'created_at' => '2024-12-26 23:38:29',
                'updated_at' => '2024-12-26 23:38:29',
                'deleted_at' => NULL,
            ),
            160 => 
            array (
                'id' => 161,
                'producto_id' => 74,
                'precio_regla_id' => 6,
                'precio' => '24.25',
                'created_at' => '2024-12-26 23:38:29',
                'updated_at' => '2024-12-26 23:38:29',
                'deleted_at' => NULL,
            ),
            161 => 
            array (
                'id' => 162,
                'producto_id' => 73,
                'precio_regla_id' => 7,
                'precio' => '24.25',
                'created_at' => '2024-12-26 23:38:29',
                'updated_at' => '2024-12-26 23:38:29',
                'deleted_at' => NULL,
            ),
            162 => 
            array (
                'id' => 163,
                'producto_id' => 75,
                'precio_regla_id' => 1,
                'precio' => '4.50',
                'created_at' => '2024-12-26 23:38:51',
                'updated_at' => '2024-12-26 23:38:51',
                'deleted_at' => NULL,
            ),
            163 => 
            array (
                'id' => 164,
                'producto_id' => 75,
                'precio_regla_id' => 2,
                'precio' => '5.00',
                'created_at' => '2024-12-26 23:38:51',
                'updated_at' => '2024-12-26 23:38:51',
                'deleted_at' => NULL,
            ),
            164 => 
            array (
                'id' => 165,
                'producto_id' => 76,
                'precio_regla_id' => 5,
                'precio' => '7.00',
                'created_at' => '2024-12-26 23:38:51',
                'updated_at' => '2024-12-26 23:38:51',
                'deleted_at' => NULL,
            ),
            165 => 
            array (
                'id' => 166,
                'producto_id' => 77,
                'precio_regla_id' => 6,
                'precio' => '9.00',
                'created_at' => '2024-12-26 23:38:51',
                'updated_at' => '2024-12-26 23:38:51',
                'deleted_at' => NULL,
            ),
            166 => 
            array (
                'id' => 167,
                'producto_id' => 76,
                'precio_regla_id' => 7,
                'precio' => '9.00',
                'created_at' => '2024-12-26 23:38:51',
                'updated_at' => '2024-12-26 23:38:51',
                'deleted_at' => NULL,
            ),
            167 => 
            array (
                'id' => 168,
                'producto_id' => 78,
                'precio_regla_id' => 1,
                'precio' => '8.00',
                'created_at' => '2024-12-26 23:39:03',
                'updated_at' => '2024-12-26 23:39:03',
                'deleted_at' => NULL,
            ),
            168 => 
            array (
                'id' => 169,
                'producto_id' => 78,
                'precio_regla_id' => 2,
                'precio' => '10.00',
                'created_at' => '2024-12-26 23:39:03',
                'updated_at' => '2024-12-26 23:39:03',
                'deleted_at' => NULL,
            ),
            169 => 
            array (
                'id' => 170,
                'producto_id' => 79,
                'precio_regla_id' => 1,
                'precio' => '14.50',
                'created_at' => '2024-12-26 23:39:18',
                'updated_at' => '2024-12-26 23:39:18',
                'deleted_at' => NULL,
            ),
            170 => 
            array (
                'id' => 171,
                'producto_id' => 79,
                'precio_regla_id' => 2,
                'precio' => '16.00',
                'created_at' => '2024-12-26 23:39:18',
                'updated_at' => '2024-12-26 23:39:18',
                'deleted_at' => NULL,
            ),
            171 => 
            array (
                'id' => 172,
                'producto_id' => 80,
                'precio_regla_id' => 5,
                'precio' => '17.50',
                'created_at' => '2024-12-26 23:39:18',
                'updated_at' => '2024-12-26 23:39:18',
                'deleted_at' => NULL,
            ),
            172 => 
            array (
                'id' => 173,
                'producto_id' => 81,
                'precio_regla_id' => 6,
                'precio' => '18.50',
                'created_at' => '2024-12-26 23:39:18',
                'updated_at' => '2024-12-26 23:39:18',
                'deleted_at' => NULL,
            ),
            173 => 
            array (
                'id' => 174,
                'producto_id' => 80,
                'precio_regla_id' => 7,
                'precio' => '18.50',
                'created_at' => '2024-12-26 23:39:18',
                'updated_at' => '2024-12-26 23:39:18',
                'deleted_at' => NULL,
            ),
            174 => 
            array (
                'id' => 175,
                'producto_id' => 82,
                'precio_regla_id' => 1,
                'precio' => '8.00',
                'created_at' => '2024-12-26 23:39:26',
                'updated_at' => '2024-12-26 23:39:26',
                'deleted_at' => NULL,
            ),
            175 => 
            array (
                'id' => 176,
                'producto_id' => 82,
                'precio_regla_id' => 2,
                'precio' => '10.00',
                'created_at' => '2024-12-26 23:39:26',
                'updated_at' => '2024-12-26 23:39:26',
                'deleted_at' => NULL,
            ),
            176 => 
            array (
                'id' => 177,
                'producto_id' => 83,
                'precio_regla_id' => 1,
                'precio' => '12.00',
                'created_at' => '2024-12-26 23:39:45',
                'updated_at' => '2024-12-26 23:39:45',
                'deleted_at' => NULL,
            ),
            177 => 
            array (
                'id' => 178,
                'producto_id' => 83,
                'precio_regla_id' => 2,
                'precio' => '12.50',
                'created_at' => '2024-12-26 23:39:45',
                'updated_at' => '2024-12-26 23:39:45',
                'deleted_at' => NULL,
            ),
            178 => 
            array (
                'id' => 179,
                'producto_id' => 84,
                'precio_regla_id' => 4,
                'precio' => '13.50',
                'created_at' => '2024-12-26 23:39:45',
                'updated_at' => '2024-12-26 23:39:45',
                'deleted_at' => NULL,
            ),
            179 => 
            array (
                'id' => 180,
                'producto_id' => 84,
                'precio_regla_id' => 6,
                'precio' => '14.50',
                'created_at' => '2024-12-26 23:39:45',
                'updated_at' => '2024-12-26 23:39:45',
                'deleted_at' => NULL,
            ),
            180 => 
            array (
                'id' => 181,
                'producto_id' => 85,
                'precio_regla_id' => 7,
                'precio' => '14.50',
                'created_at' => '2024-12-26 23:39:45',
                'updated_at' => '2024-12-26 23:39:45',
                'deleted_at' => NULL,
            ),
            181 => 
            array (
                'id' => 182,
                'producto_id' => 86,
                'precio_regla_id' => 1,
                'precio' => '19.50',
                'created_at' => '2024-12-26 23:40:03',
                'updated_at' => '2024-12-26 23:40:03',
                'deleted_at' => NULL,
            ),
            182 => 
            array (
                'id' => 183,
                'producto_id' => 86,
                'precio_regla_id' => 2,
                'precio' => '21.00',
                'created_at' => '2024-12-26 23:40:03',
                'updated_at' => '2024-12-26 23:40:03',
                'deleted_at' => NULL,
            ),
            183 => 
            array (
                'id' => 184,
                'producto_id' => 87,
                'precio_regla_id' => 5,
                'precio' => '23.00',
                'created_at' => '2024-12-26 23:40:03',
                'updated_at' => '2024-12-26 23:40:03',
                'deleted_at' => NULL,
            ),
            184 => 
            array (
                'id' => 185,
                'producto_id' => 88,
                'precio_regla_id' => 6,
                'precio' => '24.95',
                'created_at' => '2024-12-26 23:40:03',
                'updated_at' => '2024-12-26 23:40:03',
                'deleted_at' => NULL,
            ),
            185 => 
            array (
                'id' => 186,
                'producto_id' => 87,
                'precio_regla_id' => 7,
                'precio' => '24.95',
                'created_at' => '2024-12-26 23:40:03',
                'updated_at' => '2024-12-26 23:40:03',
                'deleted_at' => NULL,
            ),
            186 => 
            array (
                'id' => 187,
                'producto_id' => 89,
                'precio_regla_id' => 1,
                'precio' => '8.00',
                'created_at' => '2024-12-26 23:40:17',
                'updated_at' => '2024-12-26 23:40:17',
                'deleted_at' => NULL,
            ),
            187 => 
            array (
                'id' => 188,
                'producto_id' => 89,
                'precio_regla_id' => 2,
                'precio' => '10.00',
                'created_at' => '2024-12-26 23:40:17',
                'updated_at' => '2024-12-26 23:40:17',
                'deleted_at' => NULL,
            ),
            188 => 
            array (
                'id' => 189,
                'producto_id' => 90,
                'precio_regla_id' => 5,
                'precio' => '12.00',
                'created_at' => '2024-12-26 23:40:17',
                'updated_at' => '2024-12-26 23:40:17',
                'deleted_at' => NULL,
            ),
            189 => 
            array (
                'id' => 190,
                'producto_id' => 91,
                'precio_regla_id' => 6,
                'precio' => '14.95',
                'created_at' => '2024-12-26 23:40:17',
                'updated_at' => '2024-12-26 23:40:17',
                'deleted_at' => NULL,
            ),
            190 => 
            array (
                'id' => 191,
                'producto_id' => 90,
                'precio_regla_id' => 7,
                'precio' => '14.95',
                'created_at' => '2024-12-26 23:40:17',
                'updated_at' => '2024-12-26 23:40:17',
                'deleted_at' => NULL,
            ),
            191 => 
            array (
                'id' => 192,
                'producto_id' => 92,
                'precio_regla_id' => 3,
                'precio' => '15.50',
                'created_at' => '2024-12-26 23:40:28',
                'updated_at' => '2024-12-26 23:40:28',
                'deleted_at' => NULL,
            ),
            192 => 
            array (
                'id' => 193,
                'producto_id' => 92,
                'precio_regla_id' => 6,
                'precio' => '20.00',
                'created_at' => '2024-12-26 23:40:28',
                'updated_at' => '2024-12-26 23:40:28',
                'deleted_at' => NULL,
            ),
            193 => 
            array (
                'id' => 194,
                'producto_id' => 93,
                'precio_regla_id' => 7,
                'precio' => '20.00',
                'created_at' => '2024-12-26 23:40:28',
                'updated_at' => '2024-12-26 23:40:28',
                'deleted_at' => NULL,
            ),
            194 => 
            array (
                'id' => 195,
                'producto_id' => 94,
                'precio_regla_id' => 1,
                'precio' => '5.50',
                'created_at' => '2024-12-26 23:40:55',
                'updated_at' => '2024-12-26 23:40:55',
                'deleted_at' => NULL,
            ),
            195 => 
            array (
                'id' => 196,
                'producto_id' => 95,
                'precio_regla_id' => 1,
                'precio' => '9.00',
                'created_at' => '2024-12-26 23:41:00',
                'updated_at' => '2024-12-26 23:41:00',
                'deleted_at' => NULL,
            ),
            196 => 
            array (
                'id' => 197,
                'producto_id' => 96,
                'precio_regla_id' => 1,
                'precio' => '9.00',
                'created_at' => '2024-12-26 23:41:05',
                'updated_at' => '2024-12-26 23:41:05',
                'deleted_at' => NULL,
            ),
            197 => 
            array (
                'id' => 198,
                'producto_id' => 97,
                'precio_regla_id' => 1,
                'precio' => '10.00',
                'created_at' => '2024-12-26 23:41:08',
                'updated_at' => '2024-12-26 23:41:08',
                'deleted_at' => NULL,
            ),
            198 => 
            array (
                'id' => 199,
                'producto_id' => 98,
                'precio_regla_id' => 3,
                'precio' => '15.00',
                'created_at' => '2024-12-26 23:41:15',
                'updated_at' => '2024-12-26 23:41:15',
                'deleted_at' => NULL,
            ),
            199 => 
            array (
                'id' => 200,
                'producto_id' => 98,
                'precio_regla_id' => 4,
                'precio' => '19.00',
                'created_at' => '2024-12-26 23:41:15',
                'updated_at' => '2024-12-26 23:41:15',
                'deleted_at' => NULL,
            ),
            200 => 
            array (
                'id' => 201,
                'producto_id' => 99,
                'precio_regla_id' => 3,
                'precio' => '27.00',
                'created_at' => '2024-12-26 23:41:28',
                'updated_at' => '2024-12-26 23:41:28',
                'deleted_at' => NULL,
            ),
            201 => 
            array (
                'id' => 202,
                'producto_id' => 99,
                'precio_regla_id' => 4,
                'precio' => '30.00',
                'created_at' => '2024-12-26 23:41:28',
                'updated_at' => '2024-12-26 23:41:28',
                'deleted_at' => NULL,
            ),
            202 => 
            array (
                'id' => 203,
                'producto_id' => 100,
                'precio_regla_id' => 5,
                'precio' => '32.00',
                'created_at' => '2024-12-26 23:41:28',
                'updated_at' => '2024-12-26 23:41:28',
                'deleted_at' => NULL,
            ),
            203 => 
            array (
                'id' => 204,
                'producto_id' => 99,
                'precio_regla_id' => 6,
                'precio' => '35.00',
                'created_at' => '2024-12-26 23:41:28',
                'updated_at' => '2024-12-26 23:41:28',
                'deleted_at' => NULL,
            ),
            204 => 
            array (
                'id' => 205,
                'producto_id' => 100,
                'precio_regla_id' => 7,
                'precio' => '35.00',
                'created_at' => '2024-12-26 23:41:28',
                'updated_at' => '2024-12-26 23:41:28',
                'deleted_at' => NULL,
            ),
            205 => 
            array (
                'id' => 206,
                'producto_id' => 101,
                'precio_regla_id' => 3,
                'precio' => '15.00',
                'created_at' => '2024-12-26 23:41:37',
                'updated_at' => '2024-12-26 23:41:37',
                'deleted_at' => NULL,
            ),
            206 => 
            array (
                'id' => 207,
                'producto_id' => 101,
                'precio_regla_id' => 4,
                'precio' => '19.00',
                'created_at' => '2024-12-26 23:41:37',
                'updated_at' => '2024-12-26 23:41:37',
                'deleted_at' => NULL,
            ),
            207 => 
            array (
                'id' => 208,
                'producto_id' => 102,
                'precio_regla_id' => 3,
                'precio' => '27.00',
                'created_at' => '2024-12-26 23:41:52',
                'updated_at' => '2024-12-26 23:41:52',
                'deleted_at' => NULL,
            ),
            208 => 
            array (
                'id' => 209,
                'producto_id' => 102,
                'precio_regla_id' => 4,
                'precio' => '29.00',
                'created_at' => '2024-12-26 23:41:52',
                'updated_at' => '2024-12-26 23:41:52',
                'deleted_at' => NULL,
            ),
            209 => 
            array (
                'id' => 210,
                'producto_id' => 103,
                'precio_regla_id' => 5,
                'precio' => '32.00',
                'created_at' => '2024-12-26 23:41:52',
                'updated_at' => '2024-12-26 23:41:52',
                'deleted_at' => NULL,
            ),
            210 => 
            array (
                'id' => 211,
                'producto_id' => 102,
                'precio_regla_id' => 6,
                'precio' => '35.00',
                'created_at' => '2024-12-26 23:41:52',
                'updated_at' => '2024-12-26 23:41:52',
                'deleted_at' => NULL,
            ),
            211 => 
            array (
                'id' => 212,
                'producto_id' => 103,
                'precio_regla_id' => 7,
                'precio' => '35.00',
                'created_at' => '2024-12-26 23:41:52',
                'updated_at' => '2024-12-26 23:41:52',
                'deleted_at' => NULL,
            ),
            212 => 
            array (
                'id' => 213,
                'producto_id' => 104,
                'precio_regla_id' => 1,
                'precio' => '11.00',
                'created_at' => '2024-12-26 23:42:14',
                'updated_at' => '2024-12-26 23:42:14',
                'deleted_at' => NULL,
            ),
            213 => 
            array (
                'id' => 214,
                'producto_id' => 105,
                'precio_regla_id' => 3,
                'precio' => '20.00',
                'created_at' => '2024-12-26 23:42:26',
                'updated_at' => '2024-12-26 23:42:26',
                'deleted_at' => NULL,
            ),
            214 => 
            array (
                'id' => 215,
                'producto_id' => 105,
                'precio_regla_id' => 4,
                'precio' => '22.50',
                'created_at' => '2024-12-26 23:42:26',
                'updated_at' => '2024-12-26 23:42:26',
                'deleted_at' => NULL,
            ),
            215 => 
            array (
                'id' => 216,
                'producto_id' => 106,
                'precio_regla_id' => 5,
                'precio' => '24.50',
                'created_at' => '2024-12-26 23:42:26',
                'updated_at' => '2024-12-26 23:42:26',
                'deleted_at' => NULL,
            ),
            216 => 
            array (
                'id' => 217,
                'producto_id' => 105,
                'precio_regla_id' => 6,
                'precio' => '24.50',
                'created_at' => '2024-12-26 23:42:26',
                'updated_at' => '2024-12-26 23:42:26',
                'deleted_at' => NULL,
            ),
            217 => 
            array (
                'id' => 218,
                'producto_id' => 106,
                'precio_regla_id' => 7,
                'precio' => '24.50',
                'created_at' => '2024-12-26 23:42:26',
                'updated_at' => '2024-12-26 23:42:26',
                'deleted_at' => NULL,
            ),
            218 => 
            array (
                'id' => 219,
                'producto_id' => 107,
                'precio_regla_id' => 3,
                'precio' => '20.00',
                'created_at' => '2024-12-26 23:42:44',
                'updated_at' => '2024-12-26 23:42:44',
                'deleted_at' => NULL,
            ),
            219 => 
            array (
                'id' => 220,
                'producto_id' => 107,
                'precio_regla_id' => 4,
                'precio' => '22.50',
                'created_at' => '2024-12-26 23:42:44',
                'updated_at' => '2024-12-26 23:42:44',
                'deleted_at' => NULL,
            ),
            220 => 
            array (
                'id' => 221,
                'producto_id' => 108,
                'precio_regla_id' => 5,
                'precio' => '24.50',
                'created_at' => '2024-12-26 23:42:44',
                'updated_at' => '2024-12-26 23:42:44',
                'deleted_at' => NULL,
            ),
            221 => 
            array (
                'id' => 222,
                'producto_id' => 107,
                'precio_regla_id' => 6,
                'precio' => '24.50',
                'created_at' => '2024-12-26 23:42:44',
                'updated_at' => '2024-12-26 23:42:44',
                'deleted_at' => NULL,
            ),
            222 => 
            array (
                'id' => 223,
                'producto_id' => 108,
                'precio_regla_id' => 7,
                'precio' => '24.50',
                'created_at' => '2024-12-26 23:42:44',
                'updated_at' => '2024-12-26 23:42:44',
                'deleted_at' => NULL,
            ),
            223 => 
            array (
                'id' => 224,
                'producto_id' => 109,
                'precio_regla_id' => 3,
                'precio' => '20.50',
                'created_at' => '2024-12-26 23:42:56',
                'updated_at' => '2024-12-26 23:42:56',
                'deleted_at' => NULL,
            ),
            224 => 
            array (
                'id' => 225,
                'producto_id' => 109,
                'precio_regla_id' => 4,
                'precio' => '22.00',
                'created_at' => '2024-12-26 23:42:56',
                'updated_at' => '2024-12-26 23:42:56',
                'deleted_at' => NULL,
            ),
            225 => 
            array (
                'id' => 226,
                'producto_id' => 110,
                'precio_regla_id' => 5,
                'precio' => '24.00',
                'created_at' => '2024-12-26 23:42:56',
                'updated_at' => '2024-12-26 23:42:56',
                'deleted_at' => NULL,
            ),
            226 => 
            array (
                'id' => 227,
                'producto_id' => 109,
                'precio_regla_id' => 6,
                'precio' => '24.00',
                'created_at' => '2024-12-26 23:42:56',
                'updated_at' => '2024-12-26 23:42:56',
                'deleted_at' => NULL,
            ),
            227 => 
            array (
                'id' => 228,
                'producto_id' => 110,
                'precio_regla_id' => 7,
                'precio' => '24.00',
                'created_at' => '2024-12-26 23:42:56',
                'updated_at' => '2024-12-26 23:42:56',
                'deleted_at' => NULL,
            ),
            228 => 
            array (
                'id' => 229,
                'producto_id' => 111,
                'precio_regla_id' => 3,
                'precio' => '21.00',
                'created_at' => '2024-12-26 23:43:09',
                'updated_at' => '2024-12-26 23:43:09',
                'deleted_at' => NULL,
            ),
            229 => 
            array (
                'id' => 230,
                'producto_id' => 111,
                'precio_regla_id' => 4,
                'precio' => '24.00',
                'created_at' => '2024-12-26 23:43:09',
                'updated_at' => '2024-12-26 23:43:09',
                'deleted_at' => NULL,
            ),
            230 => 
            array (
                'id' => 231,
                'producto_id' => 112,
                'precio_regla_id' => 5,
                'precio' => '25.50',
                'created_at' => '2024-12-26 23:43:09',
                'updated_at' => '2024-12-26 23:43:09',
                'deleted_at' => NULL,
            ),
            231 => 
            array (
                'id' => 232,
                'producto_id' => 111,
                'precio_regla_id' => 6,
                'precio' => '25.50',
                'created_at' => '2024-12-26 23:43:10',
                'updated_at' => '2024-12-26 23:43:10',
                'deleted_at' => NULL,
            ),
            232 => 
            array (
                'id' => 233,
                'producto_id' => 112,
                'precio_regla_id' => 7,
                'precio' => '25.50',
                'created_at' => '2024-12-26 23:43:10',
                'updated_at' => '2024-12-26 23:43:10',
                'deleted_at' => NULL,
            ),
            233 => 
            array (
                'id' => 234,
                'producto_id' => 113,
                'precio_regla_id' => 3,
                'precio' => '21.70',
                'created_at' => '2024-12-26 23:43:26',
                'updated_at' => '2024-12-26 23:43:26',
                'deleted_at' => NULL,
            ),
            234 => 
            array (
                'id' => 235,
                'producto_id' => 113,
                'precio_regla_id' => 4,
                'precio' => '24.20',
                'created_at' => '2024-12-26 23:43:26',
                'updated_at' => '2024-12-26 23:43:26',
                'deleted_at' => NULL,
            ),
            235 => 
            array (
                'id' => 236,
                'producto_id' => 114,
                'precio_regla_id' => 5,
                'precio' => '25.50',
                'created_at' => '2024-12-26 23:43:26',
                'updated_at' => '2024-12-26 23:43:26',
                'deleted_at' => NULL,
            ),
            236 => 
            array (
                'id' => 237,
                'producto_id' => 113,
                'precio_regla_id' => 6,
                'precio' => '27.00',
                'created_at' => '2024-12-26 23:43:26',
                'updated_at' => '2024-12-26 23:43:26',
                'deleted_at' => NULL,
            ),
            237 => 
            array (
                'id' => 238,
                'producto_id' => 114,
                'precio_regla_id' => 7,
                'precio' => '27.00',
                'created_at' => '2024-12-26 23:43:26',
                'updated_at' => '2024-12-26 23:43:26',
                'deleted_at' => NULL,
            ),
            238 => 
            array (
                'id' => 239,
                'producto_id' => 115,
                'precio_regla_id' => 3,
                'precio' => '25.00',
                'created_at' => '2024-12-26 23:43:38',
                'updated_at' => '2024-12-26 23:43:38',
                'deleted_at' => NULL,
            ),
            239 => 
            array (
                'id' => 240,
                'producto_id' => 115,
                'precio_regla_id' => 4,
                'precio' => '27.00',
                'created_at' => '2024-12-26 23:43:38',
                'updated_at' => '2024-12-26 23:43:38',
                'deleted_at' => NULL,
            ),
            240 => 
            array (
                'id' => 241,
                'producto_id' => 116,
                'precio_regla_id' => 5,
                'precio' => '28.00',
                'created_at' => '2024-12-26 23:43:38',
                'updated_at' => '2024-12-26 23:43:38',
                'deleted_at' => NULL,
            ),
            241 => 
            array (
                'id' => 242,
                'producto_id' => 115,
                'precio_regla_id' => 6,
                'precio' => '29.00',
                'created_at' => '2024-12-26 23:43:38',
                'updated_at' => '2024-12-26 23:43:38',
                'deleted_at' => NULL,
            ),
            242 => 
            array (
                'id' => 243,
                'producto_id' => 116,
                'precio_regla_id' => 7,
                'precio' => '29.00',
                'created_at' => '2024-12-26 23:43:38',
                'updated_at' => '2024-12-26 23:43:38',
                'deleted_at' => NULL,
            ),
            243 => 
            array (
                'id' => 244,
                'producto_id' => 117,
                'precio_regla_id' => 2,
                'precio' => '29.50',
                'created_at' => '2024-12-26 23:43:45',
                'updated_at' => '2024-12-26 23:43:45',
                'deleted_at' => NULL,
            ),
            244 => 
            array (
                'id' => 245,
                'producto_id' => 118,
                'precio_regla_id' => 6,
                'precio' => '32.50',
                'created_at' => '2024-12-26 23:43:52',
                'updated_at' => '2024-12-26 23:43:52',
                'deleted_at' => NULL,
            ),
            245 => 
            array (
                'id' => 246,
                'producto_id' => 119,
                'precio_regla_id' => 7,
                'precio' => '32.50',
                'created_at' => '2024-12-26 23:43:52',
                'updated_at' => '2024-12-26 23:43:52',
                'deleted_at' => NULL,
            ),
            246 => 
            array (
                'id' => 247,
                'producto_id' => 120,
                'precio_regla_id' => 6,
                'precio' => '21.95',
                'created_at' => '2024-12-26 23:44:05',
                'updated_at' => '2024-12-26 23:44:05',
                'deleted_at' => NULL,
            ),
            247 => 
            array (
                'id' => 248,
                'producto_id' => 121,
                'precio_regla_id' => 7,
                'precio' => '21.95',
                'created_at' => '2024-12-26 23:44:06',
                'updated_at' => '2024-12-26 23:44:06',
                'deleted_at' => NULL,
            ),
            248 => 
            array (
                'id' => 249,
                'producto_id' => 122,
                'precio_regla_id' => 6,
                'precio' => '12.95',
                'created_at' => '2024-12-26 23:44:12',
                'updated_at' => '2024-12-26 23:44:12',
                'deleted_at' => NULL,
            ),
            249 => 
            array (
                'id' => 250,
                'producto_id' => 123,
                'precio_regla_id' => 7,
                'precio' => '12.95',
                'created_at' => '2024-12-26 23:44:12',
                'updated_at' => '2024-12-26 23:44:12',
                'deleted_at' => NULL,
            ),
            250 => 
            array (
                'id' => 251,
                'producto_id' => 124,
                'precio_regla_id' => 6,
                'precio' => '17.50',
                'created_at' => '2024-12-26 23:44:18',
                'updated_at' => '2024-12-26 23:44:18',
                'deleted_at' => NULL,
            ),
            251 => 
            array (
                'id' => 252,
                'producto_id' => 125,
                'precio_regla_id' => 7,
                'precio' => '17.50',
                'created_at' => '2024-12-26 23:44:18',
                'updated_at' => '2024-12-26 23:44:18',
                'deleted_at' => NULL,
            ),
        ));
        
        
    }
}