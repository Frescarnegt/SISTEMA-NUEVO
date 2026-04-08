<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\ClienteTelefono;
use Illuminate\Database\Seeder;
use App\Models\ClienteDireccione;
use App\Models\CotizacionDetalle;
use App\Models\Cotizacione;
use App\Models\ProductoProduccione;
use App\Models\Venta;
use App\Models\VentaDetalle;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void {
        
        $this->call(RolesTableSeeder::class);
        $this->call(UsersTableSeeder::class);
        $this->call(ModelHasRolesTableSeeder::class);
        $this->call(PermissionsTableSeeder::class);
        $this->call(MenuGroupsTableSeeder::class);
        $this->call(MenuItemsTableSeeder::class);
        $this->call(ClienteTiposTableSeeder::class);        
        $this->call(SedesTableSeeder::class);
        $this->call(CorteCategoriasTableSeeder::class);
        $this->call(ProductoPresentacionesTableSeeder::class);
        $this->call(ProductoEmpaquesTableSeeder::class);
        $this->call(VentaTiposTableSeeder::class);
        $this->call(VentaStatusTableSeeder::class);
        $this->call(PagoTiposTableSeeder::class);
        $this->call(CortesTableSeeder::class);
        $this->call(ProductosTableSeeder::class);
        $this->call(PrecioReglasTableSeeder::class);
        $this->call(ProductoPreciosTableSeeder::class);
        $this->call(SedePrecioReglasTableSeeder::class);
        $this->call(ProductoProduccionesTableSeeder::class);
        $this->otherfunction();
        
        $this->call(ClientesTableSeeder::class);
        $this->call(ClienteDireccionesTableSeeder::class);
        $this->call(ClienteTelefonosTableSeeder::class);
        $this->call(AgenciaVirtualesTableSeeder::class);
    }

    private function otherfunction (){

        $this->call(RoleHasPermissionsTableSeeder::class);
        // if(!strpos(env('URL'), 'local')) {
        //    $this->call(RoleHasPermissionsTableSeeder::class);
        // }else{
        //     $permissions = \Spatie\Permission\Models\Permission::get();
        //     $roles = \Spatie\Permission\Models\Role::whereIn('name', ['DEV'])->get();
            
        //     foreach ($roles as $role) {
        //         $role->syncPermissions($permissions);
        //     }
        // }
        
        \App\Models\User::factory(5)->create();
        // \App\Models\Cliente::factory(10)->create()->each(function ($cliente) {

        //     $rand = rand(1, 3);
        //     $ya = 0;
        //     for($i = 0; $i < $rand; $i++){
        //         if($rand == 1){
        //             $principal = 1;
        //         }else{
        //             $principal = rand(0, 1);

        //             if($principal == 1 && $ya == 0 ){
        //                 $principal = 1;
        //                 $ya = 1;
        //             }else{
        //                 $principal = 0;
        //             }
        //         }

        //         if($rand - 1 == $i && $ya == 0){
        //             $principal = 1;
        //         }

        //         ClienteDireccione::factory(1)->create([
        //             'cliente_id' => $cliente->id,
        //             'principal' => $principal,
        //         ]);
        //     }

        //     $rand = rand(1, 3);
        //     $ya = 0;
        //     for($i = 0; $i < $rand; $i++){
        //         if($rand == 1){
        //             $principal = 1;
        //         }else{
        //             $principal = rand(0, 1);

        //             if($principal == 1 && $ya == 0 ){
        //                 $principal = 1;
        //                 $ya = 1;
        //             }else{
        //                 $principal = 0;
        //             }
        //         }

        //         if($rand - 1 == $i && $ya == 0){
        //             $principal = 1;
        //         }

        //         ClienteTelefono::factory(1)->create([
        //             'cliente_id' => $cliente->id,
        //             'principal' => $principal,
        //             'whatsapp' => rand(0, 1) == 1 ? 'SI' : 'NO',
        //         ]);
        //     }
        // });

        // $pesadores = [
        //     0,2,3,4
        // ];

        // $productos = \App\Models\Producto::get();

        // $to = 9999;
        // for($i = 1; $i <= $to; $i++) {
        //     $producto = $productos->random();
        //     $producto_empaque_id = $productos->random()->producto_empaque_id;

        //     // completar con ceros tiene que tener 3 digitos
        //     $plu = str_pad($producto->id, 3, "0", STR_PAD_LEFT);

        //     // la fecha tiene que tener 6 digitos
        //     $fecha = date('ymd');

        //     $secuencial = str_pad($i, 4, "0", STR_PAD_LEFT);

        //     if($producto_empaque_id == 1){
        //         $peso = rand(1600, 3000);
        //     }
        //     if($producto_empaque_id == 2){
        //         $peso = rand(900, 1200);
        //     }
        //     if($producto_empaque_id == 3){
        //         $peso = rand(90, 125);
        //     }

        //     $peso = str_pad($peso, 4, "0", STR_PAD_LEFT);

        //     $pesador_id = $pesadores[array_rand($pesadores)];

        //     $codigo_barra = $plu.$fecha.$secuencial.$peso.$pesador_id;

        //     ProductoProduccione::create([
        //         'producto_id' => $producto->id,
        //         'sede_id' => 1,
        //         'plu' => $plu,
        //         'fecha' => $fecha,
        //         'secuencial' => $secuencial,
        //         'peso' => $peso,
        //         'usuario_empacador' => $pesador_id,
        //         'codigo_barra' => $codigo_barra,
        //     ]);
        // }

        // // cotizaciones
        // $clientes = \App\Models\Cliente::get();
        // $ventasTipos = \App\Models\VentaTipo::get();
        // $venta_status = \App\Models\VentaStatu::get();
        // $precio_reglas = \App\Models\PrecioRegla::get();
        // $producto_empaques = \App\Models\ProductoEmpaque::get();

        // $to = 100;
        // for($i=0;$i <= $to; $i++){
        //     $cliente = $clientes->random();
        //     $direccion = $cliente->clienteDirecciones->random();
        //     $facturar = rand(0, 1) == 1 ? 'SI' : 'NO';
        //     $cotizacion = Cotizacione::create([
        //         'facturar' => $facturar,
        //         'dias_credito' => $cliente->dias_credito,
        //         'sede_id' => 1,
        //         'user_id' => 1,
        //         'cliente_id' => $cliente->id,
        //         'venta_tipo_id' => $ventasTipos->random()->id,
        //         'venta_statu_id' => $venta_status->random()->id,
        //         'total_solicitado' => 0,
        //         'direccion_id' => $direccion->id,
        //         'direccion_entrega' => $direccion->direccion . ', ' . $direccion->municipio . ', ' . $direccion->departamento,
        //         'comentarios' => 'Cotizacion '.$i
        //     ]);

        //     $rand = rand(1, 20);

        //     $detalles = collect();
        //     $productos = ProductoProduccione::get();

        //     for($j=0;$j <= $rand; $j++){
        //         $producto = $productos->where('vendido', null)->where('resevado', null)->random();
        //         $detalles->push($producto);
        //     }

        //     $empaques_atcuales = collect();

        //     foreach($producto_empaques as $empaque){
        //         $item = new \stdClass();

        //         $peso = $detalles->where('producto.producto_empaque_id', $empaque->id)->sum('peso') / 100;
        //         $regla_id = $precio_reglas->where('producto_empaque_id', $empaque->id)->first()->id;

        //         foreach($precio_reglas->where('producto_empaque_id', $empaque->id) as $precio_regla){
        //             $regla_id = $peso >= $precio_regla->desde_libras && $peso <= $precio_regla->hasta_libras ? $precio_regla->id : $regla_id;
        //         }

        //         $item->empaque_id = $empaque->id;
        //         $item->peso = $peso;
        //         $item->regla_id = $regla_id;

        //         $empaques_atcuales->push($item);
        //     }

        //     foreach($detalles as $detalle){
        //         $producto = $detalle->producto;
        //         $regla_id = $empaques_atcuales->where('empaque_id', $producto->producto_empaque_id)->first()->regla_id;

        //         $precio = $producto->productoPrecios()->where('precio_regla_id', $regla_id)->first()->precio ?? $producto->productoPrecios()->first()->precio;

        //         CotizacionDetalle::create([
        //             'cotizacione_id' => $cotizacion->id,
        //             'producto_id' => $detalle->producto_id,
        //             'precio' => $precio,
        //             'peso_solicitado' => $detalle->peso / 100,
        //             'subtotal_solicitado' => $precio * ($detalle->peso / 100),
        //         ]);

        //         $detalle->update([
        //             'reservado' => now()
        //         ]);
        //     }

        //     $total = $cotizacion->cotizacionDetalles()->sum('subtotal_solicitado');
        //     $cotizacion->update([
        //         'total_solicitado' => $total
        //     ]);

        //     if($cotizacion->venta_tipo_id != 3){
        //         if($cotizacion->venta_tipo_id == 4 || $cotizacion->venta_tipo_id == 2){
        //             $venta = Venta::create([
        //                 'sede_id' => $cotizacion->sede_id,
        //                 'user_id' => $cotizacion->user_id,
        //                 'cotizacione_id' => $cotizacion->id,
        //                 'venta_tipo_id' =>  $cotizacion->venta_tipo_id,
        //                 'cliente_id' =>  $cotizacion->cliente_id,
        //                 'venta_statu_id' =>  $cotizacion->venta_statu_id,
        //                 'total' =>  $cotizacion->total_solicitado,
        //                 'cometarios' => $cotizacion->comentarios,
        //             ]);

        //             foreach($detalles as $detalle){
        //                 VentaDetalle::create([
        //                     'venta_id' => $venta->id,
        //                     'producto_id' => $detalle->producto_id,
        //                     'producto_produccione_id' => $detalle->id,
        //                     'precio' => $precio,
        //                     'peso' => $detalle->peso / 100,
        //                     'subtotal' => $precio * ($detalle->peso / 100),
        //                 ]);
        //             }
        //         }
        //     }
        // }
    }

    
}
