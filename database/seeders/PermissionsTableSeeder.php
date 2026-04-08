<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class PermissionsTableSeeder extends Seeder
{

    /**
     * Auto generated seed file
     *
     * @return void
     */
    public function run()
    {
        

        \DB::table('permissions')->delete();
        
        \DB::table('permissions')->insert(array (
            0 => 
            array (
                'id' => 1,
                'name' => 'users.show',
                'description' => 'See all records of users',
                'guard_name' => 'web',
                'created_at' => '2024-05-22 23:13:40',
                'updated_at' => '2024-05-22 23:13:40',
            ),
            1 => 
            array (
                'id' => 2,
                'name' => 'users.create',
                'description' => 'Create a record of users',
                'guard_name' => 'web',
                'created_at' => '2024-05-22 23:13:40',
                'updated_at' => '2024-05-22 23:13:40',
            ),
            2 => 
            array (
                'id' => 3,
                'name' => 'users.edit',
                'description' => 'Edit a record of users',
                'guard_name' => 'web',
                'created_at' => '2024-05-22 23:13:40',
                'updated_at' => '2024-05-22 23:13:40',
            ),
            3 => 
            array (
                'id' => 4,
                'name' => 'users.delete',
                'description' => 'Delete a record of users',
                'guard_name' => 'web',
                'created_at' => '2024-05-22 23:13:40',
                'updated_at' => '2024-05-22 23:13:40',
            ),
            4 => 
            array (
                'id' => 5,
                'name' => 'roles.show',
                'description' => 'See all records of roles',
                'guard_name' => 'web',
                'created_at' => '2024-05-24 15:59:34',
                'updated_at' => '2024-05-24 15:59:34',
            ),
            5 => 
            array (
                'id' => 6,
                'name' => 'roles.create',
                'description' => 'Create a record of roles',
                'guard_name' => 'web',
                'created_at' => '2024-05-24 15:59:34',
                'updated_at' => '2024-05-24 15:59:34',
            ),
            6 => 
            array (
                'id' => 7,
                'name' => 'roles.edit',
                'description' => 'Edit a record of roles',
                'guard_name' => 'web',
                'created_at' => '2024-05-24 15:59:34',
                'updated_at' => '2024-05-24 15:59:34',
            ),
            7 => 
            array (
                'id' => 8,
                'name' => 'roles.delete',
                'description' => 'Delete a record of roles',
                'guard_name' => 'web',
                'created_at' => '2024-05-24 15:59:34',
                'updated_at' => '2024-05-24 15:59:34',
            ),
            8 => 
            array (
                'id' => 9,
                'name' => 'permissions.show',
                'description' => 'See all records of permissions',
                'guard_name' => 'web',
                'created_at' => '2024-05-24 16:01:31',
                'updated_at' => '2024-05-24 16:01:31',
            ),
            9 => 
            array (
                'id' => 10,
                'name' => 'permissions.create',
                'description' => 'Create a record of permissions',
                'guard_name' => 'web',
                'created_at' => '2024-05-24 16:01:31',
                'updated_at' => '2024-05-24 16:01:31',
            ),
            10 => 
            array (
                'id' => 11,
                'name' => 'permissions.edit',
                'description' => 'Edit a record of permissions',
                'guard_name' => 'web',
                'created_at' => '2024-05-24 16:01:31',
                'updated_at' => '2024-05-24 16:01:31',
            ),
            11 => 
            array (
                'id' => 12,
                'name' => 'permissions.delete',
                'description' => 'Delete a record of permissions',
                'guard_name' => 'web',
                'created_at' => '2024-05-24 16:01:31',
                'updated_at' => '2024-05-24 16:01:31',
            ),
            12 => 
            array (
                'id' => 13,
                'name' => 'logErrores.show',
                'description' => 'See all records of log Errores',
                'guard_name' => 'web',
                'created_at' => '2024-05-27 15:20:16',
                'updated_at' => '2024-05-27 15:20:16',
            ),
            13 => 
            array (
                'id' => 14,
                'name' => 'logErrores.create',
                'description' => 'Create a record of log Errores',
                'guard_name' => 'web',
                'created_at' => '2024-05-27 15:20:16',
                'updated_at' => '2024-05-27 15:20:16',
            ),
            14 => 
            array (
                'id' => 15,
                'name' => 'logErrores.edit',
                'description' => 'Edit a record of log Errores',
                'guard_name' => 'web',
                'created_at' => '2024-05-27 15:20:16',
                'updated_at' => '2024-05-27 15:20:16',
            ),
            15 => 
            array (
                'id' => 16,
                'name' => 'logErrores.delete',
                'description' => 'Delete a record of log Errores',
                'guard_name' => 'web',
                'created_at' => '2024-05-27 15:20:16',
                'updated_at' => '2024-05-27 15:20:16',
            ),
            16 => 
            array (
                'id' => 17,
                'name' => 'menuGroups.show',
                'description' => 'See all records of menu Groups',
                'guard_name' => 'web',
                'created_at' => '2024-05-27 17:56:50',
                'updated_at' => '2024-05-27 17:56:50',
            ),
            17 => 
            array (
                'id' => 18,
                'name' => 'menuGroups.create',
                'description' => 'Create a record of menu Groups',
                'guard_name' => 'web',
                'created_at' => '2024-05-27 17:56:50',
                'updated_at' => '2024-05-27 17:56:50',
            ),
            18 => 
            array (
                'id' => 19,
                'name' => 'menuGroups.edit',
                'description' => 'Edit a record of menu Groups',
                'guard_name' => 'web',
                'created_at' => '2024-05-27 17:56:50',
                'updated_at' => '2024-05-27 17:56:50',
            ),
            19 => 
            array (
                'id' => 20,
                'name' => 'menuGroups.delete',
                'description' => 'Delete a record of menu Groups',
                'guard_name' => 'web',
                'created_at' => '2024-05-27 17:56:50',
                'updated_at' => '2024-05-27 17:56:50',
            ),
            20 => 
            array (
                'id' => 21,
                'name' => 'menuItems.show',
                'description' => 'See all records of menu Items',
                'guard_name' => 'web',
                'created_at' => '2024-05-27 17:59:34',
                'updated_at' => '2024-05-27 17:59:34',
            ),
            21 => 
            array (
                'id' => 22,
                'name' => 'menuItems.create',
                'description' => 'Create a record of menu Items',
                'guard_name' => 'web',
                'created_at' => '2024-05-27 17:59:34',
                'updated_at' => '2024-05-27 17:59:34',
            ),
            22 => 
            array (
                'id' => 23,
                'name' => 'menuItems.edit',
                'description' => 'Edit a record of menu Items',
                'guard_name' => 'web',
                'created_at' => '2024-05-27 17:59:34',
                'updated_at' => '2024-05-27 17:59:34',
            ),
            23 => 
            array (
                'id' => 24,
                'name' => 'menuItems.delete',
                'description' => 'Delete a record of menu Items',
                'guard_name' => 'web',
                'created_at' => '2024-05-27 17:59:34',
                'updated_at' => '2024-05-27 17:59:34',
            ),
            24 => 
            array (
                'id' => 25,
                'name' => 'notifications.show',
                'description' => 'See all records of notifications',
                'guard_name' => 'web',
                'created_at' => '2024-05-28 12:20:54',
                'updated_at' => '2024-05-28 12:20:54',
            ),
            25 => 
            array (
                'id' => 26,
                'name' => 'notifications.create',
                'description' => 'Create a record of notifications',
                'guard_name' => 'web',
                'created_at' => '2024-05-28 12:20:54',
                'updated_at' => '2024-05-28 12:20:54',
            ),
            26 => 
            array (
                'id' => 27,
                'name' => 'notifications.edit',
                'description' => 'Edit a record of notifications',
                'guard_name' => 'web',
                'created_at' => '2024-05-28 12:20:54',
                'updated_at' => '2024-05-28 12:20:54',
            ),
            27 => 
            array (
                'id' => 28,
                'name' => 'notifications.delete',
                'description' => 'Delete a record of notifications',
                'guard_name' => 'web',
                'created_at' => '2024-05-28 12:20:54',
                'updated_at' => '2024-05-28 12:20:54',
            ),
            28 => 
            array (
                'id' => 29,
                'name' => 'sedes.show',
                'description' => 'See all records of sedes',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 06:50:49',
                'updated_at' => '2024-11-12 06:50:49',
            ),
            29 => 
            array (
                'id' => 30,
                'name' => 'sedes.create',
                'description' => 'Create a record of sedes',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 06:50:49',
                'updated_at' => '2024-11-12 06:50:49',
            ),
            30 => 
            array (
                'id' => 31,
                'name' => 'sedes.edit',
                'description' => 'Edit a record of sedes',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 06:50:49',
                'updated_at' => '2024-11-12 06:50:49',
            ),
            31 => 
            array (
                'id' => 32,
                'name' => 'sedes.delete',
                'description' => 'Delete a record of sedes',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 06:50:49',
                'updated_at' => '2024-11-12 06:50:49',
            ),
            32 => 
            array (
                'id' => 33,
                'name' => 'sedeUsers.show',
                'description' => 'See all records of sede Users',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:11:03',
                'updated_at' => '2024-11-12 07:11:03',
            ),
            33 => 
            array (
                'id' => 34,
                'name' => 'sedeUsers.create',
                'description' => 'Create a record of sede Users',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:11:03',
                'updated_at' => '2024-11-12 07:11:03',
            ),
            34 => 
            array (
                'id' => 35,
                'name' => 'sedeUsers.edit',
                'description' => 'Edit a record of sede Users',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:11:03',
                'updated_at' => '2024-11-12 07:11:03',
            ),
            35 => 
            array (
                'id' => 36,
                'name' => 'sedeUsers.delete',
                'description' => 'Delete a record of sede Users',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:11:03',
                'updated_at' => '2024-11-12 07:11:03',
            ),
            36 => 
            array (
                'id' => 37,
                'name' => 'clienteTipos.show',
                'description' => 'See all records of cliente Tipos',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:12:09',
                'updated_at' => '2024-11-12 07:12:09',
            ),
            37 => 
            array (
                'id' => 38,
                'name' => 'clienteTipos.create',
                'description' => 'Create a record of cliente Tipos',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:12:09',
                'updated_at' => '2024-11-12 07:12:09',
            ),
            38 => 
            array (
                'id' => 39,
                'name' => 'clienteTipos.edit',
                'description' => 'Edit a record of cliente Tipos',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:12:09',
                'updated_at' => '2024-11-12 07:12:09',
            ),
            39 => 
            array (
                'id' => 40,
                'name' => 'clienteTipos.delete',
                'description' => 'Delete a record of cliente Tipos',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:12:09',
                'updated_at' => '2024-11-12 07:12:09',
            ),
            40 => 
            array (
                'id' => 41,
                'name' => 'clientes.show',
                'description' => 'See all records of clientes',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:12:56',
                'updated_at' => '2024-11-12 07:12:56',
            ),
            41 => 
            array (
                'id' => 42,
                'name' => 'clientes.create',
                'description' => 'Create a record of clientes',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:12:56',
                'updated_at' => '2024-11-12 07:12:56',
            ),
            42 => 
            array (
                'id' => 43,
                'name' => 'clientes.edit',
                'description' => 'Edit a record of clientes',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:12:56',
                'updated_at' => '2024-11-12 07:12:56',
            ),
            43 => 
            array (
                'id' => 44,
                'name' => 'clientes.delete',
                'description' => 'Delete a record of clientes',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:12:56',
                'updated_at' => '2024-11-12 07:12:56',
            ),
            44 => 
            array (
                'id' => 45,
                'name' => 'clienteDirecciones.show',
                'description' => 'See all records of cliente Direcciones',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:13:49',
                'updated_at' => '2024-11-12 07:13:49',
            ),
            45 => 
            array (
                'id' => 46,
                'name' => 'clienteDirecciones.create',
                'description' => 'Create a record of cliente Direcciones',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:13:49',
                'updated_at' => '2024-11-12 07:13:49',
            ),
            46 => 
            array (
                'id' => 47,
                'name' => 'clienteDirecciones.edit',
                'description' => 'Edit a record of cliente Direcciones',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:13:49',
                'updated_at' => '2024-11-12 07:13:49',
            ),
            47 => 
            array (
                'id' => 48,
                'name' => 'clienteDirecciones.delete',
                'description' => 'Delete a record of cliente Direcciones',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:13:49',
                'updated_at' => '2024-11-12 07:13:49',
            ),
            48 => 
            array (
                'id' => 49,
                'name' => 'clienteTelefonos.show',
                'description' => 'See all records of cliente Telefonos',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:14:42',
                'updated_at' => '2024-11-12 07:14:42',
            ),
            49 => 
            array (
                'id' => 50,
                'name' => 'clienteTelefonos.create',
                'description' => 'Create a record of cliente Telefonos',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:14:42',
                'updated_at' => '2024-11-12 07:14:42',
            ),
            50 => 
            array (
                'id' => 51,
                'name' => 'clienteTelefonos.edit',
                'description' => 'Edit a record of cliente Telefonos',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:14:42',
                'updated_at' => '2024-11-12 07:14:42',
            ),
            51 => 
            array (
                'id' => 52,
                'name' => 'clienteTelefonos.delete',
                'description' => 'Delete a record of cliente Telefonos',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:14:42',
                'updated_at' => '2024-11-12 07:14:42',
            ),
            52 => 
            array (
                'id' => 53,
                'name' => 'productoCategorias.show',
                'description' => 'See all records of producto Categorias',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:15:58',
                'updated_at' => '2024-11-12 07:15:58',
            ),
            53 => 
            array (
                'id' => 54,
                'name' => 'productoCategorias.create',
                'description' => 'Create a record of producto Categorias',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:15:58',
                'updated_at' => '2024-11-12 07:15:58',
            ),
            54 => 
            array (
                'id' => 55,
                'name' => 'productoCategorias.edit',
                'description' => 'Edit a record of producto Categorias',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:15:58',
                'updated_at' => '2024-11-12 07:15:58',
            ),
            55 => 
            array (
                'id' => 56,
                'name' => 'productoCategorias.delete',
                'description' => 'Delete a record of producto Categorias',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:15:58',
                'updated_at' => '2024-11-12 07:15:58',
            ),
            56 => 
            array (
                'id' => 57,
                'name' => 'productos.show',
                'description' => 'See all records of productos',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:17:07',
                'updated_at' => '2024-11-12 07:17:07',
            ),
            57 => 
            array (
                'id' => 58,
                'name' => 'productos.create',
                'description' => 'Create a record of productos',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:17:07',
                'updated_at' => '2024-11-12 07:17:07',
            ),
            58 => 
            array (
                'id' => 59,
                'name' => 'productos.edit',
                'description' => 'Edit a record of productos',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:17:07',
                'updated_at' => '2024-11-12 07:17:07',
            ),
            59 => 
            array (
                'id' => 60,
                'name' => 'productos.delete',
                'description' => 'Delete a record of productos',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:17:07',
                'updated_at' => '2024-11-12 07:17:07',
            ),
            60 => 
            array (
                'id' => 61,
                'name' => 'productoPrecios.show',
                'description' => 'See all records of producto Precios',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:19:10',
                'updated_at' => '2024-11-12 07:19:10',
            ),
            61 => 
            array (
                'id' => 62,
                'name' => 'productoPrecios.create',
                'description' => 'Create a record of producto Precios',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:19:10',
                'updated_at' => '2024-11-12 07:19:10',
            ),
            62 => 
            array (
                'id' => 63,
                'name' => 'productoPrecios.edit',
                'description' => 'Edit a record of producto Precios',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:19:10',
                'updated_at' => '2024-11-12 07:19:10',
            ),
            63 => 
            array (
                'id' => 64,
                'name' => 'productoPrecios.delete',
                'description' => 'Delete a record of producto Precios',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 07:19:10',
                'updated_at' => '2024-11-12 07:19:10',
            ),
            64 => 
            array (
                'id' => 65,
                'name' => 'productoPresentaciones.show',
                'description' => 'See all records of producto Presentaciones',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 08:35:53',
                'updated_at' => '2024-11-12 08:35:53',
            ),
            65 => 
            array (
                'id' => 66,
                'name' => 'productoPresentaciones.create',
                'description' => 'Create a record of producto Presentaciones',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 08:35:53',
                'updated_at' => '2024-11-12 08:35:53',
            ),
            66 => 
            array (
                'id' => 67,
                'name' => 'productoPresentaciones.edit',
                'description' => 'Edit a record of producto Presentaciones',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 08:35:53',
                'updated_at' => '2024-11-12 08:35:53',
            ),
            67 => 
            array (
                'id' => 68,
                'name' => 'productoPresentaciones.delete',
                'description' => 'Delete a record of producto Presentaciones',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 08:35:53',
                'updated_at' => '2024-11-12 08:35:53',
            ),
            68 => 
            array (
                'id' => 69,
                'name' => 'precioPresentaciones.show',
                'description' => 'See all records of precio Presentaciones',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 08:38:27',
                'updated_at' => '2024-11-12 08:38:27',
            ),
            69 => 
            array (
                'id' => 70,
                'name' => 'precioPresentaciones.create',
                'description' => 'Create a record of precio Presentaciones',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 08:38:27',
                'updated_at' => '2024-11-12 08:38:27',
            ),
            70 => 
            array (
                'id' => 71,
                'name' => 'precioPresentaciones.edit',
                'description' => 'Edit a record of precio Presentaciones',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 08:38:27',
                'updated_at' => '2024-11-12 08:38:27',
            ),
            71 => 
            array (
                'id' => 72,
                'name' => 'precioPresentaciones.delete',
                'description' => 'Delete a record of precio Presentaciones',
                'guard_name' => 'web',
                'created_at' => '2024-11-12 08:38:27',
                'updated_at' => '2024-11-12 08:38:27',
            ),
            72 => 
            array (
                'id' => 73,
                'name' => 'corteCategorias.show',
                'description' => 'See all records of corte Categorias',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 10:59:43',
                'updated_at' => '2024-11-28 10:59:43',
            ),
            73 => 
            array (
                'id' => 74,
                'name' => 'corteCategorias.create',
                'description' => 'Create a record of corte Categorias',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 10:59:43',
                'updated_at' => '2024-11-28 10:59:43',
            ),
            74 => 
            array (
                'id' => 75,
                'name' => 'corteCategorias.edit',
                'description' => 'Edit a record of corte Categorias',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 10:59:43',
                'updated_at' => '2024-11-28 10:59:43',
            ),
            75 => 
            array (
                'id' => 76,
                'name' => 'corteCategorias.delete',
                'description' => 'Delete a record of corte Categorias',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 10:59:43',
                'updated_at' => '2024-11-28 10:59:43',
            ),
            76 => 
            array (
                'id' => 77,
                'name' => 'cortes.show',
                'description' => 'See all records of cortes',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:06:28',
                'updated_at' => '2024-11-28 11:06:28',
            ),
            77 => 
            array (
                'id' => 78,
                'name' => 'cortes.create',
                'description' => 'Create a record of cortes',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:06:28',
                'updated_at' => '2024-11-28 11:06:28',
            ),
            78 => 
            array (
                'id' => 79,
                'name' => 'cortes.edit',
                'description' => 'Edit a record of cortes',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:06:28',
                'updated_at' => '2024-11-28 11:06:28',
            ),
            79 => 
            array (
                'id' => 80,
                'name' => 'cortes.delete',
                'description' => 'Delete a record of cortes',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:06:28',
                'updated_at' => '2024-11-28 11:06:28',
            ),
            80 => 
            array (
                'id' => 81,
                'name' => 'productoEmpaques.show',
                'description' => 'See all records of producto Empaques',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:08:52',
                'updated_at' => '2024-11-28 11:08:52',
            ),
            81 => 
            array (
                'id' => 82,
                'name' => 'productoEmpaques.create',
                'description' => 'Create a record of producto Empaques',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:08:52',
                'updated_at' => '2024-11-28 11:08:52',
            ),
            82 => 
            array (
                'id' => 83,
                'name' => 'productoEmpaques.edit',
                'description' => 'Edit a record of producto Empaques',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:08:52',
                'updated_at' => '2024-11-28 11:08:52',
            ),
            83 => 
            array (
                'id' => 84,
                'name' => 'productoEmpaques.delete',
                'description' => 'Delete a record of producto Empaques',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:08:52',
                'updated_at' => '2024-11-28 11:08:52',
            ),
            84 => 
            array (
                'id' => 85,
                'name' => 'ventaTipos.show',
                'description' => 'See all records of venta Tipos',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:12:46',
                'updated_at' => '2024-11-28 11:12:46',
            ),
            85 => 
            array (
                'id' => 86,
                'name' => 'ventaTipos.create',
                'description' => 'Create a record of venta Tipos',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:12:46',
                'updated_at' => '2024-11-28 11:12:46',
            ),
            86 => 
            array (
                'id' => 87,
                'name' => 'ventaTipos.edit',
                'description' => 'Edit a record of venta Tipos',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:12:46',
                'updated_at' => '2024-11-28 11:12:46',
            ),
            87 => 
            array (
                'id' => 88,
                'name' => 'ventaTipos.delete',
                'description' => 'Delete a record of venta Tipos',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:12:46',
                'updated_at' => '2024-11-28 11:12:46',
            ),
            88 => 
            array (
                'id' => 89,
                'name' => 'sedeTraslados.show',
                'description' => 'See all records of sede Traslados',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:15:23',
                'updated_at' => '2024-11-28 11:15:23',
            ),
            89 => 
            array (
                'id' => 90,
                'name' => 'sedeTraslados.create',
                'description' => 'Create a record of sede Traslados',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:15:23',
                'updated_at' => '2024-11-28 11:15:23',
            ),
            90 => 
            array (
                'id' => 91,
                'name' => 'sedeTraslados.edit',
                'description' => 'Edit a record of sede Traslados',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:15:23',
                'updated_at' => '2024-11-28 11:15:23',
            ),
            91 => 
            array (
                'id' => 92,
                'name' => 'sedeTraslados.delete',
                'description' => 'Delete a record of sede Traslados',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:15:23',
                'updated_at' => '2024-11-28 11:15:23',
            ),
            92 => 
            array (
                'id' => 93,
                'name' => 'ventaStatus.show',
                'description' => 'See all records of venta Status',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:17:11',
                'updated_at' => '2024-11-28 11:17:11',
            ),
            93 => 
            array (
                'id' => 94,
                'name' => 'ventaStatus.create',
                'description' => 'Create a record of venta Status',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:17:11',
                'updated_at' => '2024-11-28 11:17:11',
            ),
            94 => 
            array (
                'id' => 95,
                'name' => 'ventaStatus.edit',
                'description' => 'Edit a record of venta Status',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:17:11',
                'updated_at' => '2024-11-28 11:17:11',
            ),
            95 => 
            array (
                'id' => 96,
                'name' => 'ventaStatus.delete',
                'description' => 'Delete a record of venta Status',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:17:11',
                'updated_at' => '2024-11-28 11:17:11',
            ),
            96 => 
            array (
                'id' => 97,
                'name' => 'cotizaciones.show',
                'description' => 'See all records of cotizaciones',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:35:54',
                'updated_at' => '2024-11-28 11:35:54',
            ),
            97 => 
            array (
                'id' => 98,
                'name' => 'cotizaciones.create',
                'description' => 'Create a record of cotizaciones',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:35:54',
                'updated_at' => '2024-11-28 11:35:54',
            ),
            98 => 
            array (
                'id' => 99,
                'name' => 'cotizaciones.edit',
                'description' => 'Edit a record of cotizaciones',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:35:54',
                'updated_at' => '2024-11-28 11:35:54',
            ),
            99 => 
            array (
                'id' => 100,
                'name' => 'cotizaciones.delete',
                'description' => 'Delete a record of cotizaciones',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:35:54',
                'updated_at' => '2024-11-28 11:35:54',
            ),
            100 => 
            array (
                'id' => 101,
                'name' => 'productoProducciones.show',
                'description' => 'See all records of producto Producciones',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:36:55',
                'updated_at' => '2024-11-28 11:36:55',
            ),
            101 => 
            array (
                'id' => 102,
                'name' => 'productoProducciones.create',
                'description' => 'Create a record of producto Producciones',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:36:55',
                'updated_at' => '2024-11-28 11:36:55',
            ),
            102 => 
            array (
                'id' => 103,
                'name' => 'productoProducciones.edit',
                'description' => 'Edit a record of producto Producciones',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:36:55',
                'updated_at' => '2024-11-28 11:36:55',
            ),
            103 => 
            array (
                'id' => 104,
                'name' => 'productoProducciones.delete',
                'description' => 'Delete a record of producto Producciones',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:36:55',
                'updated_at' => '2024-11-28 11:36:55',
            ),
            104 => 
            array (
                'id' => 105,
                'name' => 'cotizacionDetalles.show',
                'description' => 'See all records of cotizacion Detalles',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:40:58',
                'updated_at' => '2024-11-28 11:40:58',
            ),
            105 => 
            array (
                'id' => 106,
                'name' => 'cotizacionDetalles.create',
                'description' => 'Create a record of cotizacion Detalles',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:40:58',
                'updated_at' => '2024-11-28 11:40:58',
            ),
            106 => 
            array (
                'id' => 107,
                'name' => 'cotizacionDetalles.edit',
                'description' => 'Edit a record of cotizacion Detalles',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:40:58',
                'updated_at' => '2024-11-28 11:40:58',
            ),
            107 => 
            array (
                'id' => 108,
                'name' => 'cotizacionDetalles.delete',
                'description' => 'Delete a record of cotizacion Detalles',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:40:58',
                'updated_at' => '2024-11-28 11:40:58',
            ),
            108 => 
            array (
                'id' => 109,
                'name' => 'trasladoDetalles.show',
                'description' => 'See all records of traslado Detalles',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:46:36',
                'updated_at' => '2024-11-28 11:46:36',
            ),
            109 => 
            array (
                'id' => 110,
                'name' => 'trasladoDetalles.create',
                'description' => 'Create a record of traslado Detalles',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:46:36',
                'updated_at' => '2024-11-28 11:46:36',
            ),
            110 => 
            array (
                'id' => 111,
                'name' => 'trasladoDetalles.edit',
                'description' => 'Edit a record of traslado Detalles',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:46:36',
                'updated_at' => '2024-11-28 11:46:36',
            ),
            111 => 
            array (
                'id' => 112,
                'name' => 'trasladoDetalles.delete',
                'description' => 'Delete a record of traslado Detalles',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:46:36',
                'updated_at' => '2024-11-28 11:46:36',
            ),
            112 => 
            array (
                'id' => 113,
                'name' => 'ventas.show',
                'description' => 'See all records of ventas',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:56:37',
                'updated_at' => '2024-11-28 11:56:37',
            ),
            113 => 
            array (
                'id' => 114,
                'name' => 'ventas.create',
                'description' => 'Create a record of ventas',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:56:37',
                'updated_at' => '2024-11-28 11:56:37',
            ),
            114 => 
            array (
                'id' => 115,
                'name' => 'ventas.edit',
                'description' => 'Edit a record of ventas',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:56:37',
                'updated_at' => '2024-11-28 11:56:37',
            ),
            115 => 
            array (
                'id' => 116,
                'name' => 'ventas.delete',
                'description' => 'Delete a record of ventas',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:56:38',
                'updated_at' => '2024-11-28 11:56:38',
            ),
            116 => 
            array (
                'id' => 117,
                'name' => 'ventaDetalles.show',
                'description' => 'See all records of venta Detalles',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:59:24',
                'updated_at' => '2024-11-28 11:59:24',
            ),
            117 => 
            array (
                'id' => 118,
                'name' => 'ventaDetalles.create',
                'description' => 'Create a record of venta Detalles',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:59:24',
                'updated_at' => '2024-11-28 11:59:24',
            ),
            118 => 
            array (
                'id' => 119,
                'name' => 'ventaDetalles.edit',
                'description' => 'Edit a record of venta Detalles',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:59:24',
                'updated_at' => '2024-11-28 11:59:24',
            ),
            119 => 
            array (
                'id' => 120,
                'name' => 'ventaDetalles.delete',
                'description' => 'Delete a record of venta Detalles',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 11:59:24',
                'updated_at' => '2024-11-28 11:59:24',
            ),
            120 => 
            array (
                'id' => 121,
                'name' => 'pagoTipos.show',
                'description' => 'See all records of pago Tipos',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 12:00:57',
                'updated_at' => '2024-11-28 12:00:57',
            ),
            121 => 
            array (
                'id' => 122,
                'name' => 'pagoTipos.create',
                'description' => 'Create a record of pago Tipos',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 12:00:57',
                'updated_at' => '2024-11-28 12:00:57',
            ),
            122 => 
            array (
                'id' => 123,
                'name' => 'pagoTipos.edit',
                'description' => 'Edit a record of pago Tipos',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 12:00:57',
                'updated_at' => '2024-11-28 12:00:57',
            ),
            123 => 
            array (
                'id' => 124,
                'name' => 'pagoTipos.delete',
                'description' => 'Delete a record of pago Tipos',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 12:00:57',
                'updated_at' => '2024-11-28 12:00:57',
            ),
            124 => 
            array (
                'id' => 125,
                'name' => 'pagos.show',
                'description' => 'See all records of pagos',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 12:19:28',
                'updated_at' => '2024-11-28 12:19:28',
            ),
            125 => 
            array (
                'id' => 126,
                'name' => 'pagos.create',
                'description' => 'Create a record of pagos',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 12:19:28',
                'updated_at' => '2024-11-28 12:19:28',
            ),
            126 => 
            array (
                'id' => 127,
                'name' => 'pagos.edit',
                'description' => 'Edit a record of pagos',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 12:19:28',
                'updated_at' => '2024-11-28 12:19:28',
            ),
            127 => 
            array (
                'id' => 128,
                'name' => 'pagos.delete',
                'description' => 'Delete a record of pagos',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 12:19:28',
                'updated_at' => '2024-11-28 12:19:28',
            ),
            128 => 
            array (
                'id' => 129,
                'name' => 'facturaElectronicas.show',
                'description' => 'See all records of facturas',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 12:50:37',
                'updated_at' => '2024-11-28 12:50:37',
            ),
            129 => 
            array (
                'id' => 130,
                'name' => 'facturaElectronicas.create',
                'description' => 'Create a record of facturas',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 12:50:37',
                'updated_at' => '2024-11-28 12:50:37',
            ),
            130 => 
            array (
                'id' => 131,
                'name' => 'facturaElectronicas.edit',
                'description' => 'Edit a record of facturas',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 12:50:37',
                'updated_at' => '2024-11-28 12:50:37',
            ),
            131 => 
            array (
                'id' => 132,
                'name' => 'facturaElectronicas.delete',
                'description' => 'Delete a record of facturas',
                'guard_name' => 'web',
                'created_at' => '2024-11-28 12:50:37',
                'updated_at' => '2024-11-28 12:50:37',
            ),
            132 => 
            array (
                'id' => 133,
                'name' => 'productos.precio',
                'description' => 'Modificar todos los precios de los productos, en una tabla',
                'guard_name' => 'web',
                'created_at' => '2024-11-29 03:53:19',
                'updated_at' => '2024-11-29 03:54:59',
            ),
            133 => 
            array (
                'id' => 134,
                'name' => 'precioReglas.show',
                'description' => 'See all records of precio Reglas',
                'guard_name' => 'web',
                'created_at' => '2024-11-29 09:06:35',
                'updated_at' => '2024-11-29 09:06:35',
            ),
            134 => 
            array (
                'id' => 135,
                'name' => 'precioReglas.create',
                'description' => 'Create a record of precio Reglas',
                'guard_name' => 'web',
                'created_at' => '2024-11-29 09:06:35',
                'updated_at' => '2024-11-29 09:06:35',
            ),
            135 => 
            array (
                'id' => 136,
                'name' => 'precioReglas.edit',
                'description' => 'Edit a record of precio Reglas',
                'guard_name' => 'web',
                'created_at' => '2024-11-29 09:06:35',
                'updated_at' => '2024-11-29 09:06:35',
            ),
            136 => 
            array (
                'id' => 137,
                'name' => 'precioReglas.delete',
                'description' => 'Delete a record of precio Reglas',
                'guard_name' => 'web',
                'created_at' => '2024-11-29 09:06:36',
                'updated_at' => '2024-11-29 09:06:36',
            ),
            137 => 
            array (
                'id' => 138,
                'name' => 'productos.productoPesaje',
                'description' => 'Ingresar los productos pesados',
                'guard_name' => 'web',
                'created_at' => '2024-12-02 04:51:57',
                'updated_at' => '2024-12-02 04:54:19',
            ),
            138 => 
            array (
                'id' => 139,
                'name' => 'sedePrecioReglas.show',
                'description' => 'See all records of sede Precio Reglas',
                'guard_name' => 'web',
                'created_at' => '2024-12-13 03:16:41',
                'updated_at' => '2024-12-13 03:16:41',
            ),
            139 => 
            array (
                'id' => 140,
                'name' => 'sedePrecioReglas.create',
                'description' => 'Create a record of sede Precio Reglas',
                'guard_name' => 'web',
                'created_at' => '2024-12-13 03:16:41',
                'updated_at' => '2024-12-13 03:16:41',
            ),
            140 => 
            array (
                'id' => 141,
                'name' => 'sedePrecioReglas.edit',
                'description' => 'Edit a record of sede Precio Reglas',
                'guard_name' => 'web',
                'created_at' => '2024-12-13 03:16:41',
                'updated_at' => '2024-12-13 03:16:41',
            ),
            141 => 
            array (
                'id' => 142,
                'name' => 'sedePrecioReglas.delete',
                'description' => 'Delete a record of sede Precio Reglas',
                'guard_name' => 'web',
                'created_at' => '2024-12-13 03:16:41',
                'updated_at' => '2024-12-13 03:16:41',
            ),
            142 => 
            array (
                'id' => 143,
                'name' => 'cotizacionDetalleProducciones.show',
                'description' => 'See all records of cotizacion Detalle Producciones',
                'guard_name' => 'web',
                'created_at' => '2025-01-03 04:14:29',
                'updated_at' => '2025-01-03 04:14:29',
            ),
            143 => 
            array (
                'id' => 144,
                'name' => 'cotizacionDetalleProducciones.create',
                'description' => 'Create a record of cotizacion Detalle Producciones',
                'guard_name' => 'web',
                'created_at' => '2025-01-03 04:14:29',
                'updated_at' => '2025-01-03 04:14:29',
            ),
            144 => 
            array (
                'id' => 145,
                'name' => 'cotizacionDetalleProducciones.edit',
                'description' => 'Edit a record of cotizacion Detalle Producciones',
                'guard_name' => 'web',
                'created_at' => '2025-01-03 04:14:29',
                'updated_at' => '2025-01-03 04:14:29',
            ),
            145 => 
            array (
                'id' => 146,
                'name' => 'cotizacionDetalleProducciones.delete',
                'description' => 'Delete a record of cotizacion Detalle Producciones',
                'guard_name' => 'web',
                'created_at' => '2025-01-03 04:14:29',
                'updated_at' => '2025-01-03 04:14:29',
            ),
            146 => 
            array (
                'id' => 147,
                'name' => 'asignarPilotoEnvios.show',
                'description' => 'See all records of asignar Piloto Envios',
                'guard_name' => 'web',
                'created_at' => '2025-01-06 04:50:55',
                'updated_at' => '2025-01-06 04:50:55',
            ),
            147 => 
            array (
                'id' => 148,
                'name' => 'asignarPilotoEnvios.create',
                'description' => 'Create a record of asignar Piloto Envios',
                'guard_name' => 'web',
                'created_at' => '2025-01-06 04:50:55',
                'updated_at' => '2025-01-06 04:50:55',
            ),
            148 => 
            array (
                'id' => 149,
                'name' => 'asignarPilotoEnvios.edit',
                'description' => 'Edit a record of asignar Piloto Envios',
                'guard_name' => 'web',
                'created_at' => '2025-01-06 04:50:55',
                'updated_at' => '2025-01-06 04:50:55',
            ),
            149 => 
            array (
                'id' => 150,
                'name' => 'asignarPilotoEnvios.delete',
                'description' => 'Delete a record of asignar Piloto Envios',
                'guard_name' => 'web',
                'created_at' => '2025-01-06 04:50:55',
                'updated_at' => '2025-01-06 04:50:55',
            ),
            150 => 
            array (
                'id' => 151,
                'name' => 'asignarCarniceroVentas.show',
                'description' => 'See all records of asignar Carnicero Ventas',
                'guard_name' => 'web',
                'created_at' => '2025-01-06 06:18:02',
                'updated_at' => '2025-01-06 06:18:02',
            ),
            151 => 
            array (
                'id' => 152,
                'name' => 'asignarCarniceroVentas.create',
                'description' => 'Create a record of asignar Carnicero Ventas',
                'guard_name' => 'web',
                'created_at' => '2025-01-06 06:18:02',
                'updated_at' => '2025-01-06 06:18:02',
            ),
            152 => 
            array (
                'id' => 153,
                'name' => 'asignarCarniceroVentas.edit',
                'description' => 'Edit a record of asignar Carnicero Ventas',
                'guard_name' => 'web',
                'created_at' => '2025-01-06 06:18:02',
                'updated_at' => '2025-01-06 06:18:02',
            ),
            153 => 
            array (
                'id' => 154,
                'name' => 'asignarCarniceroVentas.delete',
                'description' => 'Delete a record of asignar Carnicero Ventas',
                'guard_name' => 'web',
                'created_at' => '2025-01-06 06:18:02',
                'updated_at' => '2025-01-06 06:18:02',
            ),
            154 => 
            array (
                'id' => 155,
                'name' => 'clienteHorarios.show',
                'description' => 'See all records of cliente Horarios',
                'guard_name' => 'web',
                'created_at' => '2025-01-06 07:32:46',
                'updated_at' => '2025-01-06 07:32:46',
            ),
            155 => 
            array (
                'id' => 156,
                'name' => 'clienteHorarios.create',
                'description' => 'Create a record of cliente Horarios',
                'guard_name' => 'web',
                'created_at' => '2025-01-06 07:32:46',
                'updated_at' => '2025-01-06 07:32:46',
            ),
            156 => 
            array (
                'id' => 157,
                'name' => 'clienteHorarios.edit',
                'description' => 'Edit a record of cliente Horarios',
                'guard_name' => 'web',
                'created_at' => '2025-01-06 07:32:46',
                'updated_at' => '2025-01-06 07:32:46',
            ),
            157 => 
            array (
                'id' => 158,
                'name' => 'clienteHorarios.delete',
                'description' => 'Delete a record of cliente Horarios',
                'guard_name' => 'web',
                'created_at' => '2025-01-06 07:32:46',
                'updated_at' => '2025-01-06 07:32:46',
            ),
            158 => 
            array (
                'id' => 159,
                'name' => 'cotizaciones.transferencia',
                'description' => 'Liberar la Cotizacion al CONTADO / POR TRANSFERENCIA',
                'guard_name' => 'web',
                'created_at' => '2025-01-10 13:03:32',
                'updated_at' => '2025-01-16 08:42:58',
            ),
            159 => 
            array (
                'id' => 160,
                'name' => 'cotizaciones.completar',
                'description' => 'Completar la cotización con los productos para ser despachada',
                'guard_name' => 'web',
                'created_at' => '2025-01-10 13:24:49',
                'updated_at' => '2025-01-10 13:24:49',
            ),
            160 => 
            array (
                'id' => 161,
                'name' => 'cotizaciones.neolink',
                'description' => 'Liberar la Cotizacion al CONTADO / POR NEOLINK',
                'guard_name' => 'web',
                'created_at' => '2025-01-16 08:42:45',
                'updated_at' => '2025-01-16 08:42:45',
            ),
            161 => 
            array (
                'id' => 162,
                'name' => 'delivery.entregas',
                'description' => 'Entregar pedidos',
                'guard_name' => 'web',
                'created_at' => '2025-01-18 02:55:38',
                'updated_at' => '2025-01-18 02:55:38',
            ),
            162 => 
            array (
                'id' => 163,
                'name' => 'agenciaVirtuales.show',
                'description' => 'See all records of agencia Virtuales',
                'guard_name' => 'web',
                'created_at' => '2025-01-20 07:51:38',
                'updated_at' => '2025-01-20 07:51:38',
            ),
            163 => 
            array (
                'id' => 164,
                'name' => 'agenciaVirtuales.create',
                'description' => 'Create a record of agencia Virtuales',
                'guard_name' => 'web',
                'created_at' => '2025-01-20 07:51:38',
                'updated_at' => '2025-01-20 07:51:38',
            ),
            164 => 
            array (
                'id' => 165,
                'name' => 'agenciaVirtuales.edit',
                'description' => 'Edit a record of agencia Virtuales',
                'guard_name' => 'web',
                'created_at' => '2025-01-20 07:51:38',
                'updated_at' => '2025-01-20 07:51:38',
            ),
            165 => 
            array (
                'id' => 166,
                'name' => 'agenciaVirtuales.delete',
                'description' => 'Delete a record of agencia Virtuales',
                'guard_name' => 'web',
                'created_at' => '2025-01-20 07:51:38',
                'updated_at' => '2025-01-20 07:51:38',
            ),
            166 => 
            array (
                'id' => 167,
                'name' => 'dashboard',
                'description' => 'Ver el Dashboard Principal',
                'guard_name' => 'web',
                'created_at' => '2025-01-20 14:56:44',
                'updated_at' => '2025-01-20 14:57:43',
            ),
            167 => 
            array (
                'id' => 168,
                'name' => 'pagos.pendientes',
                'description' => 'Ver los Pagos Pendientes',
                'guard_name' => 'web',
                'created_at' => '2025-01-21 06:32:34',
                'updated_at' => '2025-01-21 06:32:34',
            ),
            168 => 
            array (
                'id' => 169,
                'name' => 'pagos.reporteDiario',
                'description' => 'Reporte de pagos diarios',
                'guard_name' => 'web',
                'created_at' => '2025-01-24 09:36:56',
                'updated_at' => '2025-01-24 09:41:47',
            ),
            169 => 
            array (
                'id' => 170,
                'name' => 'cotizaciones.ventas',
                'description' => 'COTIZACIONES QUE SE TRANSFORMAN EN VENTAS DIRECTAMENTE',
                'guard_name' => 'web',
                'created_at' => '2025-01-25 06:55:52',
                'updated_at' => '2025-01-25 06:55:52',
            ),
            170 => 
            array (
                'id' => 171,
                'name' => 'adicionalProductos.show',
                'description' => 'Productos Adicionales para vender',
                'guard_name' => 'web',
                'created_at' => '2025-01-31 10:15:38',
                'updated_at' => '2025-01-31 10:15:38',
            ),
            171 => 
            array (
                'id' => 172,
                'name' => 'adicionalProductos.create',
                'description' => 'Crear Productos Adicionales',
                'guard_name' => 'web',
                'created_at' => '2025-01-31 10:16:23',
                'updated_at' => '2025-01-31 10:16:23',
            ),
            172 => 
            array (
                'id' => 173,
                'name' => 'adicionalProductos.edit',
                'description' => 'Editar un Producto Adicional',
                'guard_name' => 'web',
                'created_at' => '2025-01-31 10:16:41',
                'updated_at' => '2025-01-31 10:16:41',
            ),
            173 => 
            array (
                'id' => 174,
                'name' => 'adicionalProductos.delete',
                'description' => 'Borrar un Producto Adicional',
                'guard_name' => 'web',
                'created_at' => '2025-01-31 10:17:01',
                'updated_at' => '2025-01-31 10:17:01',
            ),
            174 => 
            array (
                'id' => 175,
                'name' => 'reportes.ventas-mes',
                'description' => 'Ver el reporte de ventas del MES',
                'guard_name' => 'web',
                'created_at' => '2025-03-05 18:55:01',
                'updated_at' => '2025-03-05 18:55:14',
            ),
            175 => 
            array (
                'id' => 176,
                'name' => 'pagos.pendientes_pdf',
                'description' => 'Descargar cuentas por cobrar en PDF',
                'guard_name' => 'web',
                'created_at' => '2025-04-30 09:46:41',
                'updated_at' => '2025-04-30 09:46:41',
            ),
            176 => 
            array (
                'id' => 177,
                'name' => 'sedeTraslados.recepcion',
                'description' => 'Recepciones de Envios desde sedes',
                'guard_name' => 'web',
                'created_at' => '2025-10-24 07:02:42',
                'updated_at' => '2025-10-24 07:02:42',
            ),
            177 => 
            array (
                'id' => 178,
                'name' => 'sedeTraslados.completar',
                'description' => 'completar traslados',
                'guard_name' => 'web',
                'created_at' => '2025-10-24 07:45:41',
                'updated_at' => '2025-10-24 07:45:41',
            ),
            178 => 
            array (
                'id' => 179,
                'name' => 'sedeTraslados.delivery',
                'description' => 'delivery de los traslados entre sedes',
                'guard_name' => 'web',
                'created_at' => '2025-10-24 07:46:19',
                'updated_at' => '2025-10-24 07:46:19',
            ),
            179 => 
            array (
                'id' => 181,
                'name' => 'sedeTrasladoDetalles.show',
                'description' => 'See all records of sede Traslado Detalles',
                'guard_name' => 'web',
                'created_at' => '2025-10-24 10:09:22',
                'updated_at' => '2025-10-24 10:09:22',
            ),
            180 => 
            array (
                'id' => 182,
                'name' => 'sedeTrasladoDetalles.create',
                'description' => 'Create a record of sede Traslado Detalles',
                'guard_name' => 'web',
                'created_at' => '2025-10-24 10:09:22',
                'updated_at' => '2025-10-24 10:09:22',
            ),
            181 => 
            array (
                'id' => 183,
                'name' => 'sedeTrasladoDetalles.edit',
                'description' => 'Edit a record of sede Traslado Detalles',
                'guard_name' => 'web',
                'created_at' => '2025-10-24 10:09:22',
                'updated_at' => '2025-10-24 10:09:22',
            ),
            182 => 
            array (
                'id' => 184,
                'name' => 'sedeTrasladoDetalles.delete',
                'description' => 'Delete a record of sede Traslado Detalles',
                'guard_name' => 'web',
                'created_at' => '2025-10-24 10:09:22',
                'updated_at' => '2025-10-24 10:09:22',
            ),
        ));
        
        
    }
}