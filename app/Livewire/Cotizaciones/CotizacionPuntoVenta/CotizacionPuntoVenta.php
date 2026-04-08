<?php

namespace App\Livewire\Cotizaciones\CotizacionPuntoVenta;

use Carbon\Carbon;
use App\Models\Pago;
use App\Models\Sede;
use App\Models\User;
use App\Models\Cliente;
use Livewire\Component;
use App\Models\PagoTipo;
use App\Models\Producto;
use App\Models\LogErrore;
use App\Models\Cotizacione;
use App\Fel\AgenciaVirtualApi;
use App\Models\AgenciaVirtuale;
use App\Models\CotizacionDetalle;
use App\Models\FacturaElectronica;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class CotizacionPuntoVenta extends Component
{

    public $producto_empaques;
    public $productos;
    public $otros_productos;
    public $precio_reglas;
    public $sedes;
    public $clientes;
    public $tipo_pagos;
    protected $agencia_virtual = null;
    public $nuevoNombre;
    public $venta_realizada = false;
    public $cotizacion_id = null;

    public function mount(){
        $this->getDatos();
    }

    public function getDatos(){
        $user = User::find(auth()->user()->id);
        $this->sedes = $user->sedes()->pluck('sede_id')->toArray();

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

        $this->clientes = Cliente::get()->toArray();

        $this->tipo_pagos = PagoTipo::all()->toArray();
    }

    public function confirmarVenta($form){

        $cotizacion_detalle = $form['cotizacion_detalle'];
        $facturar = $form['facturar'];
        $sede_selected = $form['sede_selected'];
        $contado_credito = $form['contado_credito'];
        $total = $form['total'];
        $dias_credito = 0;
        $contado_metodo = $form['contado_metodo'];
        $nit_receptor = $form['nit_receptor'];
        $nombre_receptor = $form['nombre_receptor'];
        $nombre_a_facturar = $form['nombre_a_facturar'];
        $despacho_en_local = $form['despacho_en_local'];
        $confirmacion_neolink = $form['confirmacion_neolink'];
        $confirmacion_transferencia = $form['confirmacion_transferencia'];

        $cliente = Cliente::where('nit', $nit_receptor)->first();

        DB::beginTransaction();

        try{
            $cotizacion = Cotizacione::create([
                'sede_id' => $sede_selected,
                'user_id' => auth()->user()->id,
                'cliente_id' => $cliente->id,
                'venta_tipo_id' => $contado_credito,
                'venta_statu_id' => 10, //Finalizada
                'pago_tipo_id' => $contado_metodo,
                'direccion_entrega' => null,
                'direccion_id' => null,
                'dias_credito' => $dias_credito,
                'total_solicitado' => $total,
                'discount' => 0,
                'total_real' => $total,
                'comentarios' => null,
                'facturar' => $facturar ? 'SI' : 'NO',
                'nit' => $nit_receptor,
                'nombre_a_facturar' => $nombre_a_facturar,
                'nombre_receptor' => $nombre_receptor,
                'url_fel' => null,
                'confirmacion_neolink' => $confirmacion_neolink,
                'confirmacion_transferencia' => $confirmacion_transferencia,
                'despacho_en_local' => $despacho_en_local ? 'SI' : 'NO',
                'manual' => config('services.contizacion_manual'),
                'is_legacy' => 'NO',
                'day_delivery' => null,
                'hour_delivery' => null,
                'completed_at' => Carbon::now(),
                'day_delivery_at' => null,
                'delivered_at' => null,
                'invoice_at' => null,
                'create_invoiced_at' => $facturar ? Carbon::now() : null,
            ]);
    
            foreach($cotizacion_detalle as $detalle){
                CotizacionDetalle::create([
                    'cotizacione_id' => $cotizacion->id,
                    'producto_id' => $detalle['id'],
                    'precio' => $detalle['precio'],
                    'peso_solicitado' => $detalle['peso'],
                    'subtotal_solicitado' => $detalle['precio'] * $detalle['peso'],
                    'peso_real' => $detalle['peso'],
                    'discount' => 0,
                ]);
            }

            Pago::create([
                'user_id' => auth()->user()->id,
                'cliente_id' => $cliente->id,
                'pago_tipo_id' => $contado_metodo,
                'venta_id' => null,
                'cotizacione_id' => $cotizacion->id,
                'valor' => $total,
                'is_legacy' => false,
                'confirmacion_neolink' => $confirmacion_neolink,
                'confirmacion_transferencia' => $confirmacion_transferencia,
                'numero_cheque' => null
            ]);


            if($cotizacion->facturar == "SI" ){
                
                if($this->agencia_virtual == null){
                    $this->loginAgenciaVirtual();
                }

                $sede =  Sede::find($cotizacion->sede_id);

                $nit_receptor = $cotizacion->nit;
                $nombre_receptor = $cotizacion->nombre_receptor;
                $direccion_receptor = $cotizacion->direccion_entrega == null ? 'Ciudad' : $cotizacion->direccion_entrega;
                $municipio_receptor = $sede->municipio;
                $departamento_receptor = $sede->departamento;

                $items = [];
                $total = 0;

                foreach($cotizacion->cotizacionDetalles as $detalle){
                    $nombre_producto = str_pad($detalle->producto->id, 3, '0', STR_PAD_LEFT) . ' - ' . $detalle->producto->corte->name . ' - ' . $detalle->producto->productoPresentacione->abreviatura . ' - ' . $detalle->producto->productoEmpaque->abreviatura;

                    if(config('services.contizacion_manual') == 'NO'){
                        $cantidad = $detalle->cotizacionDetalleProducciones()->sum('peso') ;
                    }else{
                        $cantidad = $detalle->peso_real;
                    }

                    $items[] = [
                        'cantidad' => $cantidad,
                        'descripcion' => $nombre_producto,
                        'precio' => $detalle->precio,
                        'tipo' => 'B',
                        'descuento' => $detalle->discount
                    ];

                    $sub = $detalle->precio * $cantidad;
                    $total = $total + $sub;
                }

                try{
                    $establecimiento = $cotizacion->sede->numero_de_establecimiento_sat;

                    $nit = config('services.fel.nit') ?? AgenciaVirtuale::get()->first()->nit;
                    
                    if($nit == '20150210'){
                        $establecimiento = 2;
                    }

                    $res = $this->agencia_virtual->emitirDte($establecimiento, $nit_receptor, $nombre_receptor, $items, $direccion_receptor, $municipio_receptor, $departamento_receptor);

                    if($res['success'] == false){
                        throw new \Exception( $res['message'] . ' - ' . json_encode( $res['error'] ) );
                    }

                }catch(\Exception $e){
                    LogErrore::create([
                        'description' => $e->getMessage(). ' - ' . $e->getFile() . ' - ' . $e->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__  . ' - Cotizacion: ' . $cotizacion->id,
                        'modelo' => FacturaElectronica::class,
                        'user_id' => auth()->user()->id,
                        'sede_id' => session('sede_selected')[0] ?? null,
                        'punto_venta_id' => session('punto_venta_selected') ?? null,
                    ]);

                    return false;
                }

                $fase_id = $res['documento']['fase_id'] ?? null;

                if($fase_id != null){
                    $autorizacion = $res['documento']['numero_autorizacion'];

                    $pdf = base64_decode($res['pdf']['data'], true);
                    if ($pdf === false) {
                        die('Base64 inválido');
                    }

                    $fileName = "{$autorizacion}.pdf";

                    // Guardar el PDF en el sistema de archivos
                    Storage::disk('local')->put($fileName, $pdf);

                    // Retornar la ruta del archivo guardado
                    $pdf_path = Storage::path($fileName);

                    $cotizacion
                    ->addMedia($pdf_path) // opcional: usar el nombre original
                    ->toMediaCollection('DTE'); // tu colección de media

                    $media = $cotizacion->getMedia("*");

                    $url_fel = $media->where('collection_name', 'DTE')->first()->getUrl();
                    $cotizacion->url_fel = $url_fel;
                    $cotizacion->invoiced_at = now();
                    $cotizacion->save();

                    // borrar archivo original
                    Storage::disk('local')->delete($pdf_path);

                    FacturaElectronica::create([
                        'cotizacione_id' => $cotizacion->id,
                        'sede_id' => $cotizacion->sede_id,
                        'user_id' => auth()->user()->id,
                        'xml' => $res['documento']['xml'],
                        'numero_autorizacion' => $autorizacion,
                        'serie' => $res['documento']['serie'],
                        'numero' => $res['documento']['numero'],
                        'nit_receptor' => $nit_receptor,
                        'nombre_receptor' => $nombre_receptor,
                        'fecha_emision' => $res['documento']['fecha_emision'],
                        'fecha_certificacion' => $res['documento']['fecha_certificacion'],
                        'numero_acceso' => $res['documento']['numero_acceso'],
                        'fase_id' => $fase_id,
                        'uri_verificador_qr' => null,
                        'direccion_receptor' => $cotizacion->direccion_entrega,
                        'url_fel' => $url_fel,
                        'total' => $total,
                    ]);
                }
            }

            flash('Venta realizada con exito')->success();
            
        }catch(\Exception $e){
            DB::rollBack();
            LogErrore::create([
                'sede_id' => $sede_selected,
                'punto_venta_id' => null,
                'user_id' => auth()->user()->id,
                'description' => $e->getMessage() . ' ' . $e->getLine() . ' ' . $e->getFile() ,
                'modelo' => 'Cotizacione',
            ]);

            flash('Error al procesar la venta')->error();

            return false;
        }

        DB::commit();

        $this->venta_realizada = true;
        $this->cotizacion_id = $cotizacion->id;

        return true;
    }

    public function consultarNombre($nit_receptor){

        $cliente = Cliente::where('nit', $nit_receptor)->first();

        if( $cliente != null AND $cliente->nombre_receptor != null){
            return $cliente->nombre_receptor;
        }
        
        try{
            $this->loginAgenciaVirtual();
            $nombre_receptor = $this->agencia_virtual->consultarReceptor($nit_receptor);
            if($nombre_receptor['success'] == false or $nombre_receptor['nombre'] == "El receptor no existe en el RTU"){
                throw new \Exception( $nombre_receptor['message'] . ' - ' . json_encode( $nombre_receptor['error'] ) );
            }
        }catch(\Exception $e){
            LogErrore::create([
                'description' => $e->getMessage(). ' - ' . $e->getFile() . ' - ' . $e->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Cliente::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
        }

        $form['nit_receptor'] = $nit_receptor;
        $form['nombre_receptor'] = $nombre_receptor['nombre'];
        $form['nombre_a_facturar'] = $nombre_receptor['nombre'];

        if($nombre_receptor['nombre'] == "El receptor no existe en el RTU"){
            $form['nombre_receptor'] = "CONSUMIDOR FINAL";
            $form['nombre_a_facturar'] = "CONSUMIDOR FINAL";
            $form['nit_receptor'] = "CF";
            $nombre_receptor['nombre'] = "CONSUMIDOR FINAL";
        }else{
            $this->crearCliente($form);
        }

        return $nombre_receptor;
    }

    public function loginAgenciaVirtual(){
        $nit = config('services.fel.nit') ?? AgenciaVirtuale::get()->first()->nit;
        $password = config('services.fel.password') ?? AgenciaVirtuale::get()->first()->password;
        $password_fel = config('services.fel.password_fel') ?? AgenciaVirtuale::get()->first()->password_fel;

        $this->agencia_virtual = new AgenciaVirtualApi($nit, $password, $password_fel); 

    }

    public function crearCliente($form){
        try{
            DB::beginTransaction();
            Cliente::create([
                'nit' => $form['nit_receptor'],
                'name' => $form['nombre_receptor'],
                'nombre_a_facturar' => $form['nombre_a_facturar'],
                'nombre_receptor' => $form['nombre_receptor'],
                'cliente_tipo_id' => 2, //Minorista
                'email' => null,
                'dpi' => null,
                'limite_credito' => 0,
                'dias_credito' => 0,
                'facturas_permitidas' => 0,
            ]);
        }catch(\Exception $e){
            DB::rollBack();
            LogErrore::create([
                'sede_id' => 1,
                'punto_venta_id' => null,
                'user_id' => auth()->user()->id,
                'description' => $e->getMessage() . ' ' . $e->getLine() . ' ' . $e->getFile() ,
                'modelo' => 'Cliente',
            ]);
        }

        DB::commit();

    }

    public function render()
    {
        return view('livewire.cotizaciones.cotizacion-punto-venta.cotizacion-punto-venta');
    }
}
