<?php

namespace App\Livewire\Cotizaciones\CotizacionShow;

use Carbon\Carbon;
use App\Models\Pago;
use App\Models\User;
use Livewire\Component;
use App\Models\Producto;
use App\Models\LogErrore;
use App\Whatsapp\Whatsapp;
use App\Models\Cotizacione;
use Livewire\WithFileUploads;
use App\Fel\AgenciaVirtualApi;
use App\Models\AgenciaVirtuale;
use App\Models\ProductoEmpaque;
use App\Models\AsignarPilotoEnvio;
use App\Models\FacturaElectronica;
use Illuminate\Support\Facades\DB;
use App\Models\ProductoProduccione;
use Illuminate\Support\Facades\Storage;

class CotizacionShow extends Component
{

    use WithFileUploads;

    public $cotizacion = null;
    public $producto_empaques;
    public $repartidores;
    public $productos = [];
    public $sedes = [];
    public $photos=[];
    public $photo;
    public $photo_url = '';
    public $photo_filename;
    
    public function mount($cotizacion){
        $this->producto_empaques = ProductoEmpaque::get()->toArray();
        
        if($cotizacion != null){
            $this->getdata($cotizacion->id);
        }

        $this->repartidores = User::Role('REPARTIDOR')->get()->toArray();
    }

    public function getdata($cotizacion_id){
        $cotizacion = Cotizacione::with([
            'sede',
            'user',
            'cotizacionDetalles',
            'cotizacionAdicionalDetalles',
            'cotizacionAdicionalDetalles.adicionalProducto',
            'cotizacionDetalles.producto',
            'cotizacionDetalles.producto.corte',
            'cotizacionDetalles.producto.productoEmpaque',
            'cotizacionDetalles.producto.productoPresentacione',
            'cotizacionDetalles.cotizacionDetalleProducciones',
            'cliente',
            'cliente.clienteTelefonos',
            'cliente.clienteDirecciones',
            'cliente.ventas',
            'cliente.ventas.ventaDetalles',
            'pagos',
            'pagos.pagoTipo',
            'pagos.user',
            'ventas',
            'ventaStatu',
            'ventaTipo',
            'pagoTipo',
            'asignarPilotoEnvios',
            'asignarPilotoEnvios.user',
            'asignarCarniceroVentas',
            'asignarCarniceroVentas.user',
        ])->find($cotizacion_id);

        foreach($cotizacion->getMedia('COBROS') as $item){
            $this->photos[] = [
                'url' => $item->getUrl(),
                'name' => $item->file_name,
                'id' => $item->id,
            ];
        }

        $this->cotizacion = $cotizacion->toArray();
    }

    public function enviarCotizacion($numero, Cotizacione $cotizacion, $total){

        $body = "Hola ". $cotizacion->cliente->name . ", adjunto cotización número: " . $cotizacion->id . " por un total de: GTQ." . $total . ". \n \n Gracias por tu preferencia.";
        $urlMedia = route('cotizaciones.cotizacion.pdf',  $cotizacion->id);

        Whatsapp::SendMessage($numero, $body, $urlMedia);
    }

    public function asignarRepartidor($repartidor_id, $cotizacion_id){
        $cotizacion = Cotizacione::find($cotizacion_id);

        DB::beginTransaction();
        
        try{
            AsignarPilotoEnvio::create([
                'user_id' => $repartidor_id,
                'cotizacione_id' => $cotizacion_id
            ]);

            $cotizacion->venta_statu_id = 6;
            $cotizacion->save();

        }catch(\Exception $e){
            DB::rollBack();
            LogErrore::create([
                'description' => $e->getMessage(). ' - ' . $e->getFile() . ' - ' . $e->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => AsignarPilotoEnvio::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
        }

        DB::commit();

        $this->getData($cotizacion_id);
    }

    public function cancelarCotizacion($cotizacion_id){
        $cotizacion = Cotizacione::find($cotizacion_id);

        try{
            DB::beginTransaction();
            $cotizacion->cotizacionDetalleProducciones()->delete();
            $cotizacion->pagos()->delete();
            $cotizacion->cotizacionDetalles()->delete();
            
            
            if($cotizacion->facturar == "SI" AND $cotizacion->url_fel != null ){
                $factura = $cotizacion->facturaElectronicas()->first();

                if($factura != null){
                    $numeroAutorizacion = $factura->numero_autorizacion ?? null;
                    $nitReceptor = $factura->nit_receptor;
                    $observacion = 'Anulación desde cotización';

                    $fel_respuesta = $this->eliminarFel($numeroAutorizacion,$nitReceptor,$observacion);
        
                    if($fel_respuesta['success']){
                        $cotizacion->comentarios = $cotizacion->comentarios . ' - ANULACIÓN FEL CORRECTA' ;
                    }else{
                        $cotizacion->comentarios = $cotizacion->comentarios . ' - ERROR AL ANULAR FEL: ' . $fel_respuesta['message'];
                    }
                    
                    $cotizacion->save();
                    $factura->delete();
                }
            }
            
            
            $cotizacion->venta_statu_id = 1;    
            $cotizacion->save();

        }catch(\Exception $e){
            DB::rollBack();
            LogErrore::create([
                'description' => $e->getMessage(). ' - ' . $e->getFile() . ' - ' . $e->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Cotizacione::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
        }

        DB::commit();
        
        $this->getData($cotizacion_id);
    }

    public function preAprobarCotizacion($cotizacion_id){
        try{
            $cotizacion = Cotizacione::find($cotizacion_id);

            DB::beginTransaction();
            
            //3 preconfirmada, 4 seleccionada
            $cotizacion->cotizacionDetalles()->count() == 0 ? $cotizacion->venta_statu_id = 4 : $cotizacion->venta_statu_id = 3;

            $cotizacion->save();

        }catch(\Exception $e){
            DB::rollBack();
            LogErrore::create([
                'description' => $e->getMessage(). ' - ' . $e->getFile() . ' - ' . $e->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Cotizacione::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
        }

        DB::commit();
        
        $this->getData($cotizacion_id);
    }

    public function aprobarCotizacion($cotizacion_id){
        try{
            $cotizacion = Cotizacione::find($cotizacion_id);

            DB::beginTransaction();
            
            //confirmada
            $cotizacion->update([
                'venta_statu_id' => 5,
                'confirmated_at' => now(),
            ]);

            $cotizacion_detalle = $cotizacion->cotizacionDetalles;

            foreach($cotizacion_detalle as $detalle){
                foreach($detalle->cotizacionDetalleProducciones as $item){
                    $produccion = ProductoProduccione::find($item->producto_produccione_id);
                    $produccion->vendido = now();
                    $produccion->save();
                }
            }

            $cotizacion_detalle_adicional = $cotizacion->cotizacionAdicionalDetalles;
            $total_adicional = 0;

            foreach($cotizacion_detalle_adicional as $detalle){
                $total_adicional += $detalle->precio * $detalle->cantidad;
            }


            // pago_tipo_id = 1 (Efectivo)

            if($cotizacion->pago_tipo_id == 1 AND $cotizacion->despacho_en_local == 'NO'){
                Pago::create([
                    'user_id' => auth()->user()->id,
                    'cliente_id' => $cotizacion->cliente_id,
                    'pago_tipo_id' => 1,
                    'venta_id' => null,
                    'cotizacione_id' => $cotizacion_id,
                    'valor' => $cotizacion->total_real,
                    'is_legacy' => null,
                    'confirmacion_neolink' => null,
                    'confirmacion_transferencia' => null,
                    'numero_cheque' => null,
                ]);
            }

        }catch(\Exception $e){
            DB::rollBack();
            LogErrore::create([
                'description' => $e->getMessage(). ' - ' . $e->getFile() . ' - ' . $e->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Cotizacione::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);

            return [
                'icon' => 'danger',
                'message' => 'Error al aprobar cotización, ' . $e->getMessage(),
            ];
        }

        DB::commit();
        
        if($cotizacion->facturar == 'SI'){
            $fel =  $this->crearFactura($cotizacion);

            if($fel == false){
                info('Error al crear factura electronica');
                // $fel = $this->crearFactura($cotizacion);
                return [
                    'icon' => 'error',
                    'message' => 'Error de conexion al crear factura electronica, intente nuevamente',
                ];
            }
        }
        
        $this->getData($cotizacion_id);

        return [
            'icon' => 'success',
            'message' => 'Cotización aprobada',
        ];
    }

    public function crearFactura(Cotizacione $cotizacion){

        $nit = config('services.fel.nit') ?? AgenciaVirtuale::get()->first()->nit;
        $pass = config('services.fel.password') ?? AgenciaVirtuale::get()->first()->password;
        $passFel = config('services.fel.password_fel') ?? AgenciaVirtuale::get()->first()->password_fel;

        $agencia_virtual = new AgenciaVirtualApi($nit, $pass, $passFel);

        // mayusculas
        $nit_receptor = strtoupper($cotizacion->nit);
        $nombre_receptor = $cotizacion->nombre_receptor;
        $direccion_receptor = $cotizacion->direccion_entrega;

        if($cotizacion->facturaElectronicas()->count() == 0){

            try{
                if($nombre_receptor == null){
                    $nombre = $agencia_virtual->consultarReceptor($nit_receptor);

                    if($nombre['success'] == false or $nombre['nombre'] == "El receptor no existe en el RTU"){
                        new \Exception('Error al obtener el nombre del receptor: ' . $nombre['message']);
                    }

                    $nombre_receptor = $nombre['nombre'];
                }

                if($cotizacion->nombre_a_facturar == null){
                    $cotizacion->nombre_a_facturar = $nombre_receptor;
                    $cotizacion->save();
                }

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
                        'descripcion' => $nombre_producto,
                        'precio' => $detalle->precio,
                        'cantidad' => $cantidad,
                        'descuento' => $detalle->discount ?? 0,
                        'tipo' => 'B',
                    ];

                    $sub = $detalle->precio * $cantidad;
                    $total = $total + $sub;
                }

                if($cotizacion->cotizacionAdicionalDetalles->count() > 0){
                    foreach($cotizacion->cotizacionAdicionalDetalles as $detalle){
                        $nombre_producto = str_pad($detalle->adicionalProducto->id, 2, '0', STR_PAD_LEFT) . ' - ' . $detalle->adicionalProducto->name;
            
                        $items[] = [
                            'descripcion' => $nombre_producto,
                            'precio' => $detalle->precio,
                            'cantidad' => $detalle->cantidad,
                            'descuento' => 0,
                            'tipo' => 'B',
                        ];

                        $sub = $detalle->precio * $detalle->cantidad;
                        $total = $total + $sub;
                    }
                }

                $establecimiento = $cotizacion->sede->numero_de_establecimiento_sat;
                $municipio_receptor = $cotizacion->sede->municipio;
                $departamento_receptor = $cotizacion->sede->departamento;
                
                if($nit == '20150210'){
                    $establecimiento = 2;
                }

                // venta_tipo_id = 1 CRÉDITO
                if($cotizacion->venta_tipo_id == 1){

                    $periodos = 1;
                    $abono = 0;
                    $fecha_fin = Carbon::today()->addDays($cotizacion->dias_credito)->format('Y-m-d');

                    $res = $agencia_virtual->emitirDte($establecimiento, $nit_receptor, $nombre_receptor, $items, $direccion_receptor, $municipio_receptor, $departamento_receptor, $periodos, $abono, $fecha_fin );

                }else{
                    $res = $agencia_virtual->emitirDte($establecimiento, $nit_receptor, $nombre_receptor, $items, $direccion_receptor , $municipio_receptor, $departamento_receptor);
                }

                if($res['success'] == false){
                    new \Exception('Error al emitir DTE: ' . $res['message']);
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

            $res_documento = $res['documento']['numero_autorizacion'] ?? false;

            if($res_documento){
                try{
                    FacturaElectronica::create([
                        'cotizacione_id' => $cotizacion->id,
                        'sede_id' => $cotizacion->sede_id,
                        'user_id' => auth()->user()->id,
                        'xml' => $res['documento']['xml'],
                        'numero_autorizacion' => $res['documento']['numero_autorizacion'],
                        'serie' => $res['documento']['serie'],
                        'numero' => $res['documento']['numero'],
                        'nit_receptor' => $nit_receptor,
                        'nombre_receptor' => $nombre_receptor,
                        'fecha_emision' => $res['documento']['fecha_emision'],
                        'fecha_certificacion' => $res['documento']['fecha_certificacion'],
                        'numero_acceso' => $res['documento']['numero_acceso'],
                        'fase_id' => $res['documento']['fase_id'],
                        'uri_verificador_qr' => null,
                        'direccion_receptor' => $cotizacion->direccion_entrega,
                        'url_fel' => null,
                        'total' => $total,
                    ]);
                }catch(\Exception $e){
                    LogErrore::create([
                        'description' => $e->getMessage(). ' - ' . $e->getFile() . ' - ' . $e->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__  . ' - Cotizacion: ' . $cotizacion->id,
                        'modelo' => FacturaElectronica::class,
                        'user_id' => auth()->user()->id,
                        'sede_id' => session('sede_selected')[0] ?? null,
                        'punto_venta_id' => session('punto_venta_selected') ?? null,
                    ]);
                }
            }
        }else{
            $res['pdf'] = $agencia_virtual->obtenerPdfDte($nit_receptor, $cotizacion->facturaElectronicas()->first()->numero_autorizacion);
            $res['documento'] = [
                'numero_autorizacion' => $cotizacion->facturaElectronicas()->first()->numero_autorizacion,
            ];
        }

        $pdf_res = (isset($res['pdf']['data']) && isset($res['pdf']['success']) && $res['pdf']['success'] == true) ? true : false;

        if($pdf_res AND $cotizacion->url_fel == null AND $cotizacion->facturaElectronicas()->count() > 0){
            $pdf = base64_decode($res['pdf']['data'], true);
            if ($pdf === false) {
                LogErrore::create([
                    'description' => 'Error al decodificar el PDF de la factura electrónica - Cotizacion: ' . $cotizacion->id,
                    'modelo' => FacturaElectronica::class,
                    'user_id' => auth()->user()->id,
                    'sede_id' => session('sede_selected')[0] ?? null,
                    'punto_venta_id' => session('punto_venta_selected') ?? null,
                ]);
                return false;
            }

            $fileName = "{$res['documento']['numero_autorizacion']}.pdf";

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

            $factura = $cotizacion->facturaElectronicas()->first();
            $factura->url_fel = $url_fel;
            $factura->save();
            $cotizacion->save();

            // borrar archivo original
            Storage::disk('local')->delete($pdf_path);
        }

        return true;
    }

    public function pagoNeolink($cotizacion_id, $confirmacion_neolink){
        $cotizacion = Cotizacione::find($cotizacion_id);

        //dejar solo numeros a $confirmacion_neolink
        $confirmacion_neolink = preg_replace('/[^0-9]/', '', $confirmacion_neolink);

        $cotizacion->asignarPilotoEnvios()->count() == 0 ? $venta_statu_id = $cotizacion->venta_statu_id : $venta_statu_id = 8;

        if($cotizacion->despacho_en_local == 'SI'){
            $venta_statu_id = 10;
        }

        DB::beginTransaction();
        try{
            $cotizacion->update([
                'confirmacion_neolink' => $confirmacion_neolink,
                'venta_statu_id' => $venta_statu_id,
            ]);

            $cotizacion->pagos()->create([
                'pago_tipo_id' => 2,
                'valor' => $cotizacion->total_real,
                'user_id' => auth()->user()->id,
                'cliente_id' => $cotizacion->cliente_id,
                'confirmacion_neolink' => $confirmacion_neolink,
            ]);

        }catch(\Exception $e){
            DB::rollBack();
            LogErrore::create([
                'sede_id' => $cotizacion->sede_id,
                'punto_venta_id' => null,
                'user_id' => auth()->user()->id,
                'description' => $e->getMessage() . ' ' . $e->getLine() . ' ' . $e->getFile(),
                'modelo' => 'Cotizacione',
            ]);
            
        }

        DB::commit();

        $this->getData($cotizacion_id);
    }

    public function pagoTransferencia($cotizacion_id, $confirmacion_transferencia){
        $cotizacion = Cotizacione::find($cotizacion_id);

        //dejar solo numeros a $confirmacion_transferencia
        $confirmacion_transferencia = preg_replace('/[^0-9]/', '', $confirmacion_transferencia);

        DB::beginTransaction();
        try{
            $cotizacion->update([
                'confirmacion_transferencia' => $confirmacion_transferencia,
            ]);

            if($cotizacion->despacho_en_local == 'SI'){
                $cotizacion->venta_statu_id = 10;
                $cotizacion->save();
            }

            $cotizacion->pagos()->create([
                'pago_tipo_id' => 4,
                'valor' => $cotizacion->total_real,
                'user_id' => auth()->user()->id,
                'cliente_id' => $cotizacion->cliente_id,
                'confirmacion_transferencia' => $confirmacion_transferencia,
            ]);

        }catch(\Exception $e){
            DB::rollBack();
            LogErrore::create([
                'sede_id' => $cotizacion->sede_id,
                'punto_venta_id' => null,
                'user_id' => auth()->user()->id,
                'description' => $e->getMessage() . ' ' . $e->getLine() . ' ' . $e->getFile(),
                'modelo' => 'Cotizacione',
            ]);
            
        }

        DB::commit();

        $this->getData($cotizacion_id);
    }

    public function confirmarPagoEfectivo($cotizacion_id){
        $cotizacion = Cotizacione::find($cotizacion_id);
        DB::beginTransaction();

        try{
            $cotizacion->venta_statu_id = 10;
            $cotizacion->save();

            $cotizacion->pagos()->create([
                'user_id' => auth()->user()->id,
                'cliente_id' => $cotizacion->cliente_id,
                'pago_tipo_id' => 1,
                'valor' => $cotizacion->total_real,
            ]);
        }catch(\Exception $e){
            DB::rollBack();
            LogErrore::create([
                'description' => $e->getMessage(). ' - ' . $e->getFile() . ' - ' . $e->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Cotizacione::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
        }
        DB::commit();
    }

    public function confirmarEntregada($cotizacion_id){
        $cotizacion = Cotizacione::find($cotizacion_id);

        try{
            DB::beginTransaction();
            $cotizacion->venta_statu_id = 9;
            $cotizacion->save();

            DB::commit();
        }catch(\Exception $e){
            DB::rollBack();
            LogErrore::create([
                'description' => $e->getMessage(). ' - ' . $e->getFile() . ' - ' . $e->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Cotizacione::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
        }
        $this->getData($cotizacion_id);
    }

    public function modificarFacturacion($cotizacion_id){
        $cotizacion = Cotizacione::find($cotizacion_id);

        try{
            if($cotizacion->facturar == 'NO'){
                if($cotizacion->venta_statu_id >= 5){
                    $this->crearFactura($cotizacion);
                }
            }

            DB::beginTransaction();

            if($cotizacion->facturar == 'NO'){
                $cotizacion->facturar = 'SI';
                $cotizacion->save();
            }

            DB::commit();
        }catch(\Exception $e){
            DB::rollBack();
            LogErrore::create([
                'description' => $e->getMessage(). ' - ' . $e->getFile() . ' - ' . $e->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Cotizacione::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
        }

        $this->getData($cotizacion_id);

    }

    public function modificarDetalle(){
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
    }

    public function updatedPhoto(){
        $this->photo_url = $this->photo->getRealPath();
        $this->photo_filename = $this->photo->getFilename();
    }

    public function gurdarImagen($cotizacion_id, $tipo_pago){
        $cotizacion = Cotizacione::find($cotizacion_id);
        $status = 'Imagen guardada';

        // obtener los ultimos 6 caracteres del nombre de la imagen
        $this->photo_filename = substr($this->photo_filename, -6);

        // encontrar el punto y extraer la extension despues del punto del nombre de la imagen, puede ser .jpg, .png, .pdf, etc
        $punto = strrpos($this->photo_filename, '.');
        $extension = substr($this->photo_filename, $punto + 1);
        $photo_filename = $tipo_pago.'_COT_'.$cotizacion_id . '_' . now()->format('dmY_Hi') . '.' . $extension;

        try{
            DB::beginTransaction();
            $cotizacion
            ->addMedia($this->photo_url) // obtener ruta temporal
            ->usingFileName($photo_filename) // opcional: usar el nombre original
            ->toMediaCollection('COBROS'); // tu colección de media

        }catch(\Exception $e){
            DB::rollBack();
            LogErrore::create([
                'description' => $e->getMessage(). ' - ' . $e->getFile() . ' - ' . $e->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Cotizacione::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            $status = 'Error al subir imagen';
        }

        DB::commit();

        $this->getData($cotizacion_id);
        return $status;
    }

    public function borrarImagen($id){
        $cotizacion = Cotizacione::find($this->cotizacion['id']);
        $media = $cotizacion->getMedia('COBROS')->find($id);

        $this->photos = [];
        if($media != null){
            $media->delete();
            $this->getData($this->cotizacion['id']);
        }else{
            dd('No se encontro la imagen');
        }
    }

    public function eliminarFel($numeroAutorizacion,$nitReceptor,$observacion){

        $nit = config('services.fel.nit') ?? AgenciaVirtuale::get()->first()->nit;
        $pass = config('services.fel.password') ?? AgenciaVirtuale::get()->first()->password;
        $passFel = config('services.fel.password_fel') ?? AgenciaVirtuale::get()->first()->password_fel;

        $agencia_virtual = new AgenciaVirtualApi($nit, $pass, $passFel);

        $respuesta = $agencia_virtual->anularDte($numeroAutorizacion, $nitReceptor, $observacion);

        return $respuesta;
    }

    public function render(){
        return view('livewire.cotizaciones.cotizacion-show.cotizacion-show');
    }
}
