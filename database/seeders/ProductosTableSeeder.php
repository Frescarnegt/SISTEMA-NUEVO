<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class ProductosTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('productos')->delete();
        
        \DB::table('productos')->insert(array (
            0 => 
            array (
                'id' => 1,
                'corte_id' => 1,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 17:10:56',
                'updated_at' => '2024-12-26 17:10:56',
                'deleted_at' => NULL,
            ),
            1 => 
            array (
                'id' => 2,
                'corte_id' => 2,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 17:11:05',
                'updated_at' => '2024-12-26 17:11:05',
                'deleted_at' => NULL,
            ),
            2 => 
            array (
                'id' => 3,
                'corte_id' => 3,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 17:11:26',
                'updated_at' => '2024-12-26 17:11:26',
                'deleted_at' => NULL,
            ),
            3 => 
            array (
                'id' => 4,
                'corte_id' => 3,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 17:11:26',
                'updated_at' => '2024-12-26 17:11:26',
                'deleted_at' => NULL,
            ),
            4 => 
            array (
                'id' => 5,
                'corte_id' => 3,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 17:11:26',
                'updated_at' => '2024-12-26 17:11:26',
                'deleted_at' => NULL,
            ),
            5 => 
            array (
                'id' => 6,
                'corte_id' => 4,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 17:25:44',
                'updated_at' => '2024-12-26 17:25:44',
                'deleted_at' => NULL,
            ),
            6 => 
            array (
                'id' => 7,
                'corte_id' => 5,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 17:25:50',
                'updated_at' => '2024-12-26 17:25:50',
                'deleted_at' => NULL,
            ),
            7 => 
            array (
                'id' => 8,
                'corte_id' => 6,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 17:26:07',
                'updated_at' => '2024-12-26 17:26:07',
                'deleted_at' => NULL,
            ),
            8 => 
            array (
                'id' => 9,
                'corte_id' => 6,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 17:26:07',
                'updated_at' => '2024-12-26 17:26:07',
                'deleted_at' => NULL,
            ),
            9 => 
            array (
                'id' => 10,
                'corte_id' => 6,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 17:26:07',
                'updated_at' => '2024-12-26 17:26:07',
                'deleted_at' => NULL,
            ),
            10 => 
            array (
                'id' => 11,
                'corte_id' => 7,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 17:26:16',
                'updated_at' => '2024-12-26 17:26:16',
                'deleted_at' => NULL,
            ),
            11 => 
            array (
                'id' => 12,
                'corte_id' => 8,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 17:26:27',
                'updated_at' => '2024-12-26 17:26:27',
                'deleted_at' => NULL,
            ),
            12 => 
            array (
                'id' => 13,
                'corte_id' => 9,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:07:53',
                'updated_at' => '2024-12-26 23:07:53',
                'deleted_at' => NULL,
            ),
            13 => 
            array (
                'id' => 14,
                'corte_id' => 10,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:08:29',
                'updated_at' => '2024-12-26 23:08:29',
                'deleted_at' => NULL,
            ),
            14 => 
            array (
                'id' => 15,
                'corte_id' => 11,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:08:50',
                'updated_at' => '2024-12-26 23:08:50',
                'deleted_at' => NULL,
            ),
            15 => 
            array (
                'id' => 16,
                'corte_id' => 11,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:08:50',
                'updated_at' => '2024-12-26 23:08:50',
                'deleted_at' => NULL,
            ),
            16 => 
            array (
                'id' => 17,
                'corte_id' => 11,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:08:50',
                'updated_at' => '2024-12-26 23:08:50',
                'deleted_at' => NULL,
            ),
            17 => 
            array (
                'id' => 18,
                'corte_id' => 12,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:08:58',
                'updated_at' => '2024-12-26 23:08:58',
                'deleted_at' => NULL,
            ),
            18 => 
            array (
                'id' => 19,
                'corte_id' => 13,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:09:03',
                'updated_at' => '2024-12-26 23:09:03',
                'deleted_at' => NULL,
            ),
            19 => 
            array (
                'id' => 20,
                'corte_id' => 14,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:09:16',
                'updated_at' => '2024-12-26 23:09:16',
                'deleted_at' => NULL,
            ),
            20 => 
            array (
                'id' => 21,
                'corte_id' => 15,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:09:24',
                'updated_at' => '2024-12-26 23:09:24',
                'deleted_at' => NULL,
            ),
            21 => 
            array (
                'id' => 22,
                'corte_id' => 16,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:09:36',
                'updated_at' => '2024-12-26 23:09:36',
                'deleted_at' => NULL,
            ),
            22 => 
            array (
                'id' => 23,
                'corte_id' => 17,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:09:45',
                'updated_at' => '2024-12-26 23:09:45',
                'deleted_at' => NULL,
            ),
            23 => 
            array (
                'id' => 24,
                'corte_id' => 18,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:09:52',
                'updated_at' => '2024-12-26 23:09:52',
                'deleted_at' => NULL,
            ),
            24 => 
            array (
                'id' => 25,
                'corte_id' => 19,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:10:17',
                'updated_at' => '2024-12-26 23:10:17',
                'deleted_at' => NULL,
            ),
            25 => 
            array (
                'id' => 26,
                'corte_id' => 19,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:10:17',
                'updated_at' => '2024-12-26 23:10:17',
                'deleted_at' => NULL,
            ),
            26 => 
            array (
                'id' => 27,
                'corte_id' => 19,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:10:17',
                'updated_at' => '2024-12-26 23:10:17',
                'deleted_at' => NULL,
            ),
            27 => 
            array (
                'id' => 28,
                'corte_id' => 20,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:10:32',
                'updated_at' => '2024-12-26 23:10:32',
                'deleted_at' => NULL,
            ),
            28 => 
            array (
                'id' => 29,
                'corte_id' => 20,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:10:32',
                'updated_at' => '2024-12-26 23:10:32',
                'deleted_at' => NULL,
            ),
            29 => 
            array (
                'id' => 30,
                'corte_id' => 20,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:10:32',
                'updated_at' => '2024-12-26 23:10:32',
                'deleted_at' => NULL,
            ),
            30 => 
            array (
                'id' => 31,
                'corte_id' => 21,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:11:15',
                'updated_at' => '2024-12-26 23:11:15',
                'deleted_at' => NULL,
            ),
            31 => 
            array (
                'id' => 32,
                'corte_id' => 21,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:11:15',
                'updated_at' => '2024-12-26 23:11:15',
                'deleted_at' => NULL,
            ),
            32 => 
            array (
                'id' => 33,
                'corte_id' => 21,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:11:15',
                'updated_at' => '2024-12-26 23:11:15',
                'deleted_at' => NULL,
            ),
            33 => 
            array (
                'id' => 34,
                'corte_id' => 22,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:12:06',
                'updated_at' => '2024-12-26 23:12:06',
                'deleted_at' => NULL,
            ),
            34 => 
            array (
                'id' => 35,
                'corte_id' => 22,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:12:06',
                'updated_at' => '2024-12-26 23:12:06',
                'deleted_at' => NULL,
            ),
            35 => 
            array (
                'id' => 36,
                'corte_id' => 22,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:12:06',
                'updated_at' => '2024-12-26 23:12:06',
                'deleted_at' => NULL,
            ),
            36 => 
            array (
                'id' => 37,
                'corte_id' => 23,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:12:17',
                'updated_at' => '2024-12-26 23:12:17',
                'deleted_at' => NULL,
            ),
            37 => 
            array (
                'id' => 38,
                'corte_id' => 23,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:12:17',
                'updated_at' => '2024-12-26 23:12:17',
                'deleted_at' => NULL,
            ),
            38 => 
            array (
                'id' => 39,
                'corte_id' => 24,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:12:42',
                'updated_at' => '2024-12-26 23:12:42',
                'deleted_at' => NULL,
            ),
            39 => 
            array (
                'id' => 40,
                'corte_id' => 24,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:12:42',
                'updated_at' => '2024-12-26 23:12:42',
                'deleted_at' => NULL,
            ),
            40 => 
            array (
                'id' => 41,
                'corte_id' => 25,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:12:55',
                'updated_at' => '2024-12-26 23:12:55',
                'deleted_at' => NULL,
            ),
            41 => 
            array (
                'id' => 42,
                'corte_id' => 26,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:13:04',
                'updated_at' => '2024-12-26 23:13:04',
                'deleted_at' => NULL,
            ),
            42 => 
            array (
                'id' => 43,
                'corte_id' => 27,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:13:08',
                'updated_at' => '2024-12-26 23:13:08',
                'deleted_at' => NULL,
            ),
            43 => 
            array (
                'id' => 44,
                'corte_id' => 28,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:13:30',
                'updated_at' => '2024-12-26 23:13:30',
                'deleted_at' => NULL,
            ),
            44 => 
            array (
                'id' => 45,
                'corte_id' => 28,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:13:30',
                'updated_at' => '2024-12-26 23:13:30',
                'deleted_at' => NULL,
            ),
            45 => 
            array (
                'id' => 46,
                'corte_id' => 29,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:13:48',
                'updated_at' => '2024-12-26 23:13:48',
                'deleted_at' => NULL,
            ),
            46 => 
            array (
                'id' => 47,
                'corte_id' => 29,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:13:48',
                'updated_at' => '2024-12-26 23:13:48',
                'deleted_at' => NULL,
            ),
            47 => 
            array (
                'id' => 48,
                'corte_id' => 30,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:14:11',
                'updated_at' => '2024-12-26 23:14:11',
                'deleted_at' => NULL,
            ),
            48 => 
            array (
                'id' => 49,
                'corte_id' => 30,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:14:11',
                'updated_at' => '2024-12-26 23:14:11',
                'deleted_at' => NULL,
            ),
            49 => 
            array (
                'id' => 50,
                'corte_id' => 31,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:14:36',
                'updated_at' => '2024-12-26 23:14:36',
                'deleted_at' => NULL,
            ),
            50 => 
            array (
                'id' => 51,
                'corte_id' => 31,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:14:36',
                'updated_at' => '2024-12-26 23:14:36',
                'deleted_at' => NULL,
            ),
            51 => 
            array (
                'id' => 52,
                'corte_id' => 32,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:15:02',
                'updated_at' => '2024-12-26 23:15:02',
                'deleted_at' => NULL,
            ),
            52 => 
            array (
                'id' => 53,
                'corte_id' => 32,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:15:02',
                'updated_at' => '2024-12-26 23:15:02',
                'deleted_at' => NULL,
            ),
            53 => 
            array (
                'id' => 54,
                'corte_id' => 33,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:15:26',
                'updated_at' => '2024-12-26 23:15:26',
                'deleted_at' => NULL,
            ),
            54 => 
            array (
                'id' => 55,
                'corte_id' => 33,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:15:26',
                'updated_at' => '2024-12-26 23:15:26',
                'deleted_at' => NULL,
            ),
            55 => 
            array (
                'id' => 56,
                'corte_id' => 34,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:15:55',
                'updated_at' => '2024-12-26 23:15:55',
                'deleted_at' => NULL,
            ),
            56 => 
            array (
                'id' => 57,
                'corte_id' => 34,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:15:55',
                'updated_at' => '2024-12-26 23:15:55',
                'deleted_at' => NULL,
            ),
            57 => 
            array (
                'id' => 58,
                'corte_id' => 35,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:16:08',
                'updated_at' => '2024-12-26 23:16:08',
                'deleted_at' => NULL,
            ),
            58 => 
            array (
                'id' => 59,
                'corte_id' => 35,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:16:08',
                'updated_at' => '2024-12-26 23:16:08',
                'deleted_at' => NULL,
            ),
            59 => 
            array (
                'id' => 60,
                'corte_id' => 36,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:16:17',
                'updated_at' => '2024-12-26 23:16:17',
                'deleted_at' => NULL,
            ),
            60 => 
            array (
                'id' => 61,
                'corte_id' => 37,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:37:03',
                'updated_at' => '2024-12-26 23:37:03',
                'deleted_at' => NULL,
            ),
            61 => 
            array (
                'id' => 62,
                'corte_id' => 37,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:37:03',
                'updated_at' => '2024-12-26 23:37:03',
                'deleted_at' => NULL,
            ),
            62 => 
            array (
                'id' => 63,
                'corte_id' => 38,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:37:16',
                'updated_at' => '2024-12-26 23:37:16',
                'deleted_at' => NULL,
            ),
            63 => 
            array (
                'id' => 64,
                'corte_id' => 38,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:37:16',
                'updated_at' => '2024-12-26 23:37:16',
                'deleted_at' => NULL,
            ),
            64 => 
            array (
                'id' => 65,
                'corte_id' => 39,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:37:32',
                'updated_at' => '2024-12-26 23:37:32',
                'deleted_at' => NULL,
            ),
            65 => 
            array (
                'id' => 66,
                'corte_id' => 39,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:37:32',
                'updated_at' => '2024-12-26 23:37:32',
                'deleted_at' => NULL,
            ),
            66 => 
            array (
                'id' => 67,
                'corte_id' => 40,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:37:39',
                'updated_at' => '2024-12-26 23:37:39',
                'deleted_at' => NULL,
            ),
            67 => 
            array (
                'id' => 68,
                'corte_id' => 41,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:37:58',
                'updated_at' => '2024-12-26 23:37:58',
                'deleted_at' => NULL,
            ),
            68 => 
            array (
                'id' => 69,
                'corte_id' => 41,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:37:58',
                'updated_at' => '2024-12-26 23:37:58',
                'deleted_at' => NULL,
            ),
            69 => 
            array (
                'id' => 70,
                'corte_id' => 42,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:38:10',
                'updated_at' => '2024-12-26 23:38:10',
                'deleted_at' => NULL,
            ),
            70 => 
            array (
                'id' => 71,
                'corte_id' => 42,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:38:10',
                'updated_at' => '2024-12-26 23:38:10',
                'deleted_at' => NULL,
            ),
            71 => 
            array (
                'id' => 72,
                'corte_id' => 43,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:38:29',
                'updated_at' => '2024-12-26 23:38:29',
                'deleted_at' => NULL,
            ),
            72 => 
            array (
                'id' => 73,
                'corte_id' => 43,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:38:29',
                'updated_at' => '2024-12-26 23:38:29',
                'deleted_at' => NULL,
            ),
            73 => 
            array (
                'id' => 74,
                'corte_id' => 43,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:38:29',
                'updated_at' => '2024-12-26 23:38:29',
                'deleted_at' => NULL,
            ),
            74 => 
            array (
                'id' => 75,
                'corte_id' => 44,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:38:51',
                'updated_at' => '2024-12-26 23:38:51',
                'deleted_at' => NULL,
            ),
            75 => 
            array (
                'id' => 76,
                'corte_id' => 44,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:38:51',
                'updated_at' => '2024-12-26 23:38:51',
                'deleted_at' => NULL,
            ),
            76 => 
            array (
                'id' => 77,
                'corte_id' => 44,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:38:51',
                'updated_at' => '2024-12-26 23:38:51',
                'deleted_at' => NULL,
            ),
            77 => 
            array (
                'id' => 78,
                'corte_id' => 45,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:39:03',
                'updated_at' => '2024-12-26 23:39:03',
                'deleted_at' => NULL,
            ),
            78 => 
            array (
                'id' => 79,
                'corte_id' => 46,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:39:18',
                'updated_at' => '2024-12-26 23:39:18',
                'deleted_at' => NULL,
            ),
            79 => 
            array (
                'id' => 80,
                'corte_id' => 46,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:39:18',
                'updated_at' => '2024-12-26 23:39:18',
                'deleted_at' => NULL,
            ),
            80 => 
            array (
                'id' => 81,
                'corte_id' => 46,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:39:18',
                'updated_at' => '2024-12-26 23:39:18',
                'deleted_at' => NULL,
            ),
            81 => 
            array (
                'id' => 82,
                'corte_id' => 47,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:39:26',
                'updated_at' => '2024-12-26 23:39:26',
                'deleted_at' => NULL,
            ),
            82 => 
            array (
                'id' => 83,
                'corte_id' => 48,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:39:45',
                'updated_at' => '2024-12-26 23:39:45',
                'deleted_at' => NULL,
            ),
            83 => 
            array (
                'id' => 84,
                'corte_id' => 48,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:39:45',
                'updated_at' => '2024-12-26 23:39:45',
                'deleted_at' => NULL,
            ),
            84 => 
            array (
                'id' => 85,
                'corte_id' => 48,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:39:45',
                'updated_at' => '2024-12-26 23:39:45',
                'deleted_at' => NULL,
            ),
            85 => 
            array (
                'id' => 86,
                'corte_id' => 49,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:40:03',
                'updated_at' => '2024-12-26 23:40:03',
                'deleted_at' => NULL,
            ),
            86 => 
            array (
                'id' => 87,
                'corte_id' => 49,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:40:03',
                'updated_at' => '2024-12-26 23:40:03',
                'deleted_at' => NULL,
            ),
            87 => 
            array (
                'id' => 88,
                'corte_id' => 49,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:40:03',
                'updated_at' => '2024-12-26 23:40:03',
                'deleted_at' => NULL,
            ),
            88 => 
            array (
                'id' => 89,
                'corte_id' => 50,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:40:17',
                'updated_at' => '2024-12-26 23:40:17',
                'deleted_at' => NULL,
            ),
            89 => 
            array (
                'id' => 90,
                'corte_id' => 50,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:40:17',
                'updated_at' => '2024-12-26 23:40:17',
                'deleted_at' => NULL,
            ),
            90 => 
            array (
                'id' => 91,
                'corte_id' => 50,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:40:17',
                'updated_at' => '2024-12-26 23:40:17',
                'deleted_at' => NULL,
            ),
            91 => 
            array (
                'id' => 92,
                'corte_id' => 51,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:40:28',
                'updated_at' => '2024-12-26 23:40:28',
                'deleted_at' => NULL,
            ),
            92 => 
            array (
                'id' => 93,
                'corte_id' => 51,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:40:28',
                'updated_at' => '2024-12-26 23:40:28',
                'deleted_at' => NULL,
            ),
            93 => 
            array (
                'id' => 94,
                'corte_id' => 52,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:40:55',
                'updated_at' => '2024-12-26 23:40:55',
                'deleted_at' => NULL,
            ),
            94 => 
            array (
                'id' => 95,
                'corte_id' => 53,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:41:00',
                'updated_at' => '2024-12-26 23:41:00',
                'deleted_at' => NULL,
            ),
            95 => 
            array (
                'id' => 96,
                'corte_id' => 54,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:41:05',
                'updated_at' => '2024-12-26 23:41:05',
                'deleted_at' => NULL,
            ),
            96 => 
            array (
                'id' => 97,
                'corte_id' => 55,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:41:08',
                'updated_at' => '2024-12-26 23:41:08',
                'deleted_at' => NULL,
            ),
            97 => 
            array (
                'id' => 98,
                'corte_id' => 56,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:41:15',
                'updated_at' => '2024-12-26 23:41:15',
                'deleted_at' => NULL,
            ),
            98 => 
            array (
                'id' => 99,
                'corte_id' => 57,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:41:28',
                'updated_at' => '2024-12-26 23:41:28',
                'deleted_at' => NULL,
            ),
            99 => 
            array (
                'id' => 100,
                'corte_id' => 57,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:41:28',
                'updated_at' => '2024-12-26 23:41:28',
                'deleted_at' => NULL,
            ),
            100 => 
            array (
                'id' => 101,
                'corte_id' => 58,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:41:37',
                'updated_at' => '2024-12-26 23:41:37',
                'deleted_at' => NULL,
            ),
            101 => 
            array (
                'id' => 102,
                'corte_id' => 59,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:41:52',
                'updated_at' => '2024-12-26 23:41:52',
                'deleted_at' => NULL,
            ),
            102 => 
            array (
                'id' => 103,
                'corte_id' => 59,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:41:52',
                'updated_at' => '2024-12-26 23:41:52',
                'deleted_at' => NULL,
            ),
            103 => 
            array (
                'id' => 104,
                'corte_id' => 60,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:42:14',
                'updated_at' => '2024-12-26 23:42:14',
                'deleted_at' => NULL,
            ),
            104 => 
            array (
                'id' => 105,
                'corte_id' => 61,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:42:26',
                'updated_at' => '2024-12-26 23:42:26',
                'deleted_at' => NULL,
            ),
            105 => 
            array (
                'id' => 106,
                'corte_id' => 61,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:42:26',
                'updated_at' => '2024-12-26 23:42:26',
                'deleted_at' => NULL,
            ),
            106 => 
            array (
                'id' => 107,
                'corte_id' => 62,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:42:44',
                'updated_at' => '2024-12-26 23:42:44',
                'deleted_at' => NULL,
            ),
            107 => 
            array (
                'id' => 108,
                'corte_id' => 62,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:42:44',
                'updated_at' => '2024-12-26 23:42:44',
                'deleted_at' => NULL,
            ),
            108 => 
            array (
                'id' => 109,
                'corte_id' => 63,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:42:56',
                'updated_at' => '2024-12-26 23:42:56',
                'deleted_at' => NULL,
            ),
            109 => 
            array (
                'id' => 110,
                'corte_id' => 63,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:42:56',
                'updated_at' => '2024-12-26 23:42:56',
                'deleted_at' => NULL,
            ),
            110 => 
            array (
                'id' => 111,
                'corte_id' => 64,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:43:09',
                'updated_at' => '2024-12-26 23:43:09',
                'deleted_at' => NULL,
            ),
            111 => 
            array (
                'id' => 112,
                'corte_id' => 64,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:43:09',
                'updated_at' => '2024-12-26 23:43:09',
                'deleted_at' => NULL,
            ),
            112 => 
            array (
                'id' => 113,
                'corte_id' => 65,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:43:26',
                'updated_at' => '2024-12-26 23:43:26',
                'deleted_at' => NULL,
            ),
            113 => 
            array (
                'id' => 114,
                'corte_id' => 65,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:43:26',
                'updated_at' => '2024-12-26 23:43:26',
                'deleted_at' => NULL,
            ),
            114 => 
            array (
                'id' => 115,
                'corte_id' => 66,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:43:38',
                'updated_at' => '2024-12-26 23:43:38',
                'deleted_at' => NULL,
            ),
            115 => 
            array (
                'id' => 116,
                'corte_id' => 66,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:43:38',
                'updated_at' => '2024-12-26 23:43:38',
                'deleted_at' => NULL,
            ),
            116 => 
            array (
                'id' => 117,
                'corte_id' => 67,
                'producto_empaque_id' => 1,
                'producto_presentacione_id' => 1,
                'created_at' => '2024-12-26 23:43:45',
                'updated_at' => '2024-12-26 23:43:45',
                'deleted_at' => NULL,
            ),
            117 => 
            array (
                'id' => 118,
                'corte_id' => 67,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:43:52',
                'updated_at' => '2024-12-26 23:43:52',
                'deleted_at' => NULL,
            ),
            118 => 
            array (
                'id' => 119,
                'corte_id' => 67,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:43:52',
                'updated_at' => '2024-12-26 23:43:52',
                'deleted_at' => NULL,
            ),
            119 => 
            array (
                'id' => 120,
                'corte_id' => 68,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:44:05',
                'updated_at' => '2024-12-26 23:44:05',
                'deleted_at' => NULL,
            ),
            120 => 
            array (
                'id' => 121,
                'corte_id' => 68,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:44:06',
                'updated_at' => '2024-12-26 23:44:06',
                'deleted_at' => NULL,
            ),
            121 => 
            array (
                'id' => 122,
                'corte_id' => 69,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:44:12',
                'updated_at' => '2024-12-26 23:44:12',
                'deleted_at' => NULL,
            ),
            122 => 
            array (
                'id' => 123,
                'corte_id' => 69,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:44:12',
                'updated_at' => '2024-12-26 23:44:12',
                'deleted_at' => NULL,
            ),
            123 => 
            array (
                'id' => 124,
                'corte_id' => 70,
                'producto_empaque_id' => 2,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:44:18',
                'updated_at' => '2024-12-26 23:44:18',
                'deleted_at' => NULL,
            ),
            124 => 
            array (
                'id' => 125,
                'corte_id' => 70,
                'producto_empaque_id' => 3,
                'producto_presentacione_id' => 2,
                'created_at' => '2024-12-26 23:44:18',
                'updated_at' => '2024-12-26 23:44:18',
                'deleted_at' => NULL,
            ),
        ));
        
        
    }
}