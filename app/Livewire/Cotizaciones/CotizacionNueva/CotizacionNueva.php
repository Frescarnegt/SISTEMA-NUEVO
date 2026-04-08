<?php

namespace App\Livewire\Cotizaciones\CotizacionNueva;

use App\Models\User;
use App\Models\Cliente;
use Livewire\Component;
use App\Models\PagoTipo;
use App\Models\Producto;
use App\Models\LogErrore;
use Laracasts\Flash\Flash;
use App\Fel\AgenciaVirtualApi;
use App\Models\Cotizacione;
use App\Models\AdicionalProducto;
use App\Models\AgenciaVirtuale;
use App\Models\ClienteTelefono;
use App\Models\ProductoEmpaque;
use App\Models\ClienteDireccione;
use App\Models\CotizacionDetalle;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class CotizacionNueva extends Component
{

    public $producto_empaques;
    public $productos;
    public $otros_productos;
    public $precio_reglas;
    public $sedes;
    public $clientes;
    public $tipo_pagos;
    protected $agencia_virtual;
    public $nuevoNombre;

    public function mount(){
        $this->getDatos();
    }

    public function getDatos(){
        $user = User::find(auth()->user()->id);
        $this->sedes = $user->sedes()->pluck('sede_id')->toArray();

        $this->producto_empaques = ProductoEmpaque::with([
            'precioReglas',
            'precioReglas.sedePrecioReglas',
        ])->get()->toArray();

        $this->productos = Producto::with([
            'corte',
            'productoEmpaque',
            'productoEmpaque.precioReglas',
            'productoEmpaque.precioReglas.sedePrecioReglas' => function($query){
                $query->whereIn('sede_id', $this->sedes);
            },
            'productoPresentacione',
            'productoPrecios',
        ])->get()->toArray();

        $this->clientes = Cliente::with([
            'clienteDirecciones',
            'clienteTelefonos',
            'productoPrecios'
        ])->get()->toArray();

        $this->otros_productos = AdicionalProducto::all()->toArray();

        $this->tipo_pagos = PagoTipo::all()->toArray();
    }

    public function confirmarCotizacion($form){

        $cotizacion_detalle = $form['cotizacion_detalle'];
        $cliente_selected = $form['cliente_selected'];
        $direccion_selected = $form['direccion_selected'];
        $facturar = $form['facturar'];
        $sede_selected = $form['sede_selected'];
        $contado_credito = $form['contado_credito'];
        $comentarios = $form['comentarios'];
        $total = $form['total'];
        $dias_credito = $form['dias_credito'];
        $contado_metodo = $form['contado_metodo'];
        $nit_receptor = $form['nit_receptor'];
        $nombre_receptor = $form['nombre_receptor'];
        $nombre_a_facturar = $form['nombre_a_facturar'];
        $despacho_en_local = $form['despacho_en_local'];
        $day_delivery_at = $form['day_delivery_at'] ?? null;
        $hour_delivery =  $form['hour_delivery'] ?? null;

        // devolver el dia de la semana en español
        $day_delivery = $form['day_delivery_at'] ? Carbon::parse($form['day_delivery_at'])->format('l') : null;

        $credito = Cotizacione::join('pagos',
        'pagos.cotizacione_id', '=', 'cotizaciones.id')
        ->where('cotizaciones.cliente_id', $cliente_selected['id'])
        ->whereIn('venta_statu_id', [6, 7, 8, 9])
        ->sum('valor');

        $cliente = Cliente::find($cliente_selected['id']);

        if($cliente->limite_credito >= $credito + $total){

            Flash::error('El cliente ha superado su limite de credito');
            return redirect()->route('cotizaciones.index');
        }

        if($contado_credito == 1){
            $contado_metodo = null;
        }

        DB::beginTransaction();

        $nombre = isset($direccion_selected['nombre']) ? $direccion_selected['nombre'] : '';

        if($nombre =    ''){
            $direccion_entrega  =  $direccion_selected['direccion'] . ', ' . $direccion_selected['municipio'] . ', ' . $direccion_selected['departamento'];
        }else{
            $direccion_entrega  = $direccion_selected['nombre'] . ', ' . $direccion_selected['direccion'] . ', ' . $direccion_selected['municipio'] . ', ' . $direccion_selected['departamento'];
        }

        try{
            $cotizacion = Cotizacione::create([
                'sede_id' => $sede_selected,
                'user_id' => auth()->user()->id,
                'cliente_id' => $cliente_selected['id'],
                'venta_tipo_id' => $contado_credito,
                'venta_statu_id' => $despacho_en_local ? 3 : 2,
                'total_solicitado' => $total,
                'comentarios' => $comentarios,
                'direccion_entrega' => $direccion_entrega,
                'dias_credito' => $dias_credito,
                'direccion_id' => $direccion_selected['id'],
                'facturar' => $facturar ? 'SI' : 'NO',
                'nit' => $nit_receptor,
                'nombre_a_facturar' => $nombre_a_facturar,
                'nombre_receptor' => $nombre_receptor,
                'pago_tipo_id' => $contado_metodo,
                'despacho_en_local' => $despacho_en_local ? 'SI' : 'NO',
                'manual' => config('services.contizacion_manual'),
                'day_delivery' => $day_delivery,
                'day_delivery_at' => $day_delivery_at,
                'hour_delivery' => $hour_delivery,
            ]);
    
            foreach($cotizacion_detalle as $detalle){
                CotizacionDetalle::create([
                    'cotizacione_id' => $cotizacion->id,
                    'producto_id' => $detalle['id'],
                    'precio' => $detalle['precio'],
                    'peso_solicitado' => $detalle['peso'],
                    'subtotal_solicitado' => $detalle['precio'] * $detalle['peso'],
                ]);
            }

            redirect()->route('cotizaciones.show',$cotizacion->id)->with('success', 'Cotizacion guardada correctamente');
            
        }catch(\Exception $e){
            DB::rollBack();
            LogErrore::create([
                'sede_id' => $sede_selected,
                'punto_venta_id' => null,
                'user_id' => auth()->user()->id,
                'description' => $e->getMessage() . ' ' . $e->getLine() . ' ' . $e->getFile() ,
                'modelo' => 'Cotizacione',
            ]);
            redirect()->route('cotizaciones.index')->with('error', 'Ocurrio un error al guardar la cotizacion');
        }

        DB::commit();
    }

    public function consultarNombre($nit_receptor){
        
        $nit = config('services.fel.nit') ?? AgenciaVirtuale::get()->first()->nit;
        $pass = config('services.fel.password') ?? AgenciaVirtuale::get()->first()->password;
        $passFel = config('services.fel.password_fel') ?? AgenciaVirtuale::get()->first()->password_fel;

        $this->agencia_virtual = new AgenciaVirtualApi($nit, $pass, $passFel); 
        
        $nombre_receptor = $this->agencia_virtual->consultarReceptor($nit_receptor);

        // if(strlen($nombre_receptor['nombre']) == 0 || $nombre_receptor == null){
        //     $this->consultarNombre($nit_receptor);
        // }

        if($nombre_receptor['success'] == false or $nombre_receptor['nombre'] == "El receptor no existe en el RTU"){
            throw new \Exception( $nombre_receptor['message'] . ' - ' . json_encode( $nombre_receptor['error'] ) );
        }

        return $nombre_receptor;
    }

    public function validarNuevoNIT($nit_receptor){
        $this->nuevoNombre = $this->consultarNombre($nit_receptor);
    }

    public function crearCliente($form){

        try{
            $cliente = Cliente::create([
                'cliente_tipo_id' => null,
                'name' => $form['cliente']['name'],
                'email' => $form['cliente']['email'] ?? null,
                'nit' => $form['cliente']['cf'] ? strtoupper($form['cliente']['nit_cf']) : strtoupper($form['cliente']['nit']),
                'dpi' => $form['cliente']['dpi'],
                'nombre_a_facturar' => $form['cliente']['name'],
                'nombre_receptor' => $form['cliente']['cf'] ? $form['cliente']['name_cf'] : $form['cliente']['name'],
                'limite_credito' => 0,
                'dias_credito' => 0,
                'facturas_permitidas' => 0,
            ]);

            ClienteDireccione::create([
                'cliente_id' => $cliente->id,
                'nombre' => '',
                'departamento' => $form['direccion']['departamento'],
                'municipio' => $form['direccion']['municipio'],
                'direccion' => $form['direccion']['direccion'],
                'principal' => 'SI',
                'lat' => null,
                'long' => null,
                'horarios' => null,
            ]);

            ClienteTelefono::create([
                'cliente_id' => $cliente->id,
                'numero' => $form['telefono']['numero'],
                'principal' => 'SI',
                'whatsapp' => $form['telefono']['whatsapp'] ? 'SI' : 'NO',
            ]);

        }catch(\Exception $e){
            LogErrore::create([
                'sede_id' => null,
                'punto_venta_id' => null,
                'user_id' => auth()->user()->id,
                'description' => $e->getMessage() . ' ' . $e->getLine() . ' ' . $e->getFile() ,
                'modelo' => 'Cliente',
            ]);
            Flash::error('Ocurrio un error al crear el cliente');
            return redirect()->route('cotizaciones.create');
        }

        $this->getDatos();

        return $cliente->id;
    }

    public function render(){
        return view('livewire.cotizaciones.cotizacion-nueva.cotizacion-nueva');
    }
}
