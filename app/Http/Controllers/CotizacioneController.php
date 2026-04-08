<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Pago;
use App\Models\Cliente;
use App\Models\LogErrore;
use App\Fel\AgenciaVirtualApi;
use App\Models\Cotizacione;
use Laracasts\Flash\Flash;
use Illuminate\Http\Request;
use App\Models\AgenciaVirtuale;
use App\Models\CotizacionDetalle;
use Illuminate\Support\Facades\DB;
use Barryvdh\Snappy\Facades\SnappyPdf;
use App\Models\CotizacionAdicionalDetalle;
use App\Http\Controllers\AppBaseController;
use App\Http\Requests\UpdateCotizacioneRequest;

class CotizacioneController extends AppBaseController
{

    public function __construct(){
        $this->middleware('can:cotizaciones.show')->only(['index', 'show']);
        $this->middleware('can:cotizaciones.create')->only(['create', 'store']);
        $this->middleware('can:cotizaciones.edit')->only(['edit', 'update']);
        $this->middleware('can:cotizaciones.delete')->only('destroy');
        $this->middleware('can:cotizaciones.ventas')->only('ventaNueva');
    }

    /**
     * Display a listing of the Cotizacione.
     */
    public function index(Request $request){
        return view('admin.cotizaciones.index');
    }

    /**
     * Show the form for creating a new Cotizacione.
     */
    public function create(){
        return view('admin.cotizaciones.create');
    }

    /**
     * Store a newly created Cotizacione in storage.
     */
    public function store(Request $request){

        $inputs = $request->all();

        $cliente_selected = $inputs['cliente_selected'];
        $total = $inputs['total'];
        $total_otros = $inputs['total_otros'];
        $contado_credito = $inputs['contado_credito'];
        $direccion_selected = $inputs['direccion_selected'] ?? null;
        $sede_selected = $inputs['sede_selected'];
        $comentarios = $inputs['comentarios'];
        $despacho_en_local = $inputs['despacho_en_local'];
        $facturar = $inputs['facturar'];
        $dias_credito = $inputs['dias_credito'];
        $contado_metodo = $inputs['contado_metodo'];
        $nit_receptor = $inputs['nit_receptor'];
        $nombre_receptor = $inputs['nombre_receptor'];
        $nombre_a_facturar = $inputs['nombre_a_facturar'];
        $cotizacion_detalle = $inputs['cotizacion_detalle'];
        $cotizacion_otros_detalle = $inputs['cotizacion_otros_detalle'];
        $day_delivery_at = $inputs['day_delivery_at'] ?? null;
        $hour_delivery =  $inputs['hour_delivery'] ?? null;

        // devolver el dia de la semana en español
        Carbon::setLocale('es');
        $day_delivery = $inputs['day_delivery_at'] ? Carbon::parse($inputs['day_delivery_at'])->translatedFormat('l') : null;

        $cotizaciones = Cotizacione::where('cliente_id', $cliente_selected['id'])
        ->where('venta_statu_id', '>=', 5) // Cotizaciones Con peso REAL AGREGADO   
        ->where('venta_statu_id', '<=', 9) // Cotizaciones ENTREGADAS pendientes de pago
        ->get();

        $credito_cotizaciones = $cotizaciones->sum('total_real');

        $pagos = Pago::whereIn('cotizacione_id', $cotizaciones->pluck('id'))->sum('valor');

        $credito = $credito_cotizaciones - $pagos;

        $cliente = Cliente::find($cliente_selected['id']);

        if( ($credito + $total) >= $cliente->limite_credito AND $contado_credito == 1){

            return response()->json([
                'message' => 'El cliente ha superado su limite de credito',
            ]);
        }

        if($contado_credito == 1){
            $contado_metodo = null;
        }

        DB::beginTransaction();



        if($despacho_en_local == 'SI'){
            $direccion_entrega  = 'DESPACHO EN LOCAL';
        }else{
            $nombre = isset($direccion_selected['nombre']) ? $direccion_selected['nombre'] : '';

            if($nombre = ''){
                $direccion_entrega  =  $direccion_selected['direccion'] . ', ' . $direccion_selected['municipio'] . ', ' . $direccion_selected['departamento'];
            }else{
                $direccion_entrega  = $direccion_selected['nombre'] . ', ' . $direccion_selected['direccion'] . ', ' . $direccion_selected['municipio'] . ', ' . $direccion_selected['departamento'];
            }
        }

        try{
            $cotizacion = Cotizacione::create([
                'sede_id' => $sede_selected,
                'user_id' => auth()->user()->id,
                'cliente_id' => $cliente_selected['id'],
                'venta_tipo_id' => $contado_credito,
                'venta_statu_id' => $despacho_en_local ? 3 : 2,
                'total_solicitado' => $total + $total_otros,
                'comentarios' => $comentarios,
                'direccion_entrega' => $direccion_entrega,
                'dias_credito' => $dias_credito,
                'direccion_id' => $direccion_selected['id'] ?? null,
                'facturar' => $facturar ? 'SI' : 'NO',
                'nit' => $nit_receptor,
                'nombre_a_facturar' => $nombre_a_facturar,
                'nombre_receptor' => $nombre_receptor,
                'pago_tipo_id' => $contado_metodo,
                'despacho_en_local' => $despacho_en_local ? 'SI' : 'NO',
                'manual' => config('services.contizacion_manual'),
                'day_delivery_at' => $day_delivery_at,
                'day_delivery' => $day_delivery,
                'hour_delivery' => $hour_delivery .':00',
            ]);

            if(count($cotizacion_detalle) == 0){
                $cotizacion->venta_statu_id = 5; //CONFIRMADA
                $cotizacion->confirmated_at =  now();
                $cotizacion->completed_at =  now();
                $cotizacion->total_real =  $total_otros;
                $cotizacion->save();
            }
    
            foreach($cotizacion_detalle as $detalle){
                CotizacionDetalle::create([
                    'cotizacione_id' => $cotizacion->id,
                    'producto_id' => $detalle['id'],
                    'precio' => $detalle['precio'],
                    'peso_solicitado' => $detalle['peso'],
                    'subtotal_solicitado' => $detalle['precio'] * $detalle['peso'],
                ]);
            }

            foreach($cotizacion_otros_detalle as $detalle){
                if($detalle['cantidad'] > 0){
                    CotizacionAdicionalDetalle::create([
                        'cotizacione_id' => $cotizacion->id,
                        'adicional_producto_id' => $detalle['id'],
                        'precio' => $detalle['precio'],
                        'cantidad' => $detalle['cantidad'],
                    ]);
                }
            }
            
        }catch(\Exception $e){
            DB::rollBack();
            LogErrore::create([
                'sede_id' => $sede_selected,
                'punto_venta_id' => null,
                'user_id' => auth()->user()->id,
                'description' => $e->getMessage() . ' ' . $e->getLine() . ' ' . $e->getFile() ,
                'modelo' => 'Cotizacione',
            ]);

            return response()->json([
                'message' => 'Ocurrio un error al guardar la cotizacion',
            ]);
            
        }

        DB::commit();

        // return json
        return response()->json([
            'message' => 'success',
            'cotizacion_id' => $cotizacion->id
        ]);
    }

    /**
     * Display the specified Cotizacione.
     */
    public function show($id){
        /** @var Cotizacione $cotizacione */
        $cotizacione = Cotizacione::with([
            'sede',
            'user',
            'cotizacionDetalles',
            'cotizacionDetalles.producto',
            'cotizacionDetalles.producto.corte',
            'cotizacionDetalles.producto.productoEmpaque',
            'cotizacionDetalles.producto.productoPresentacione',
            'cotizacionDetalles.cotizacionDetalleProducciones',
            'cliente',
            'cliente.clienteTelefonos',
            'cliente.clienteDirecciones',
            'cliente.cotizaciones' => function($query){
                $query->where('venta_statu_id', 10);
            },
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
        ])->find($id);

        if (empty($cotizacione)) {
            Flash::error('Cotizacione not found');

            return redirect(route('cotizaciones.index'));
        }

        return view('admin.cotizaciones.show')->with('cotizacione', $cotizacione);
    }

    /**
     * Show the form for editing the specified Cotizacione.
     */
    public function edit($id){
        /** @var Cotizacione $cotizacione */
        $cotizacione = Cotizacione::find($id);

        if (empty($cotizacione)) {
            Flash::error('Cotizacione not found');

            return redirect(route('cotizaciones.index'));
        }

        return view('admin.cotizaciones.edit')->with('cotizacione', $cotizacione);
    }

    /**
     * Update the specified Cotizacione in storage.
     */
    public function update($id, UpdateCotizacioneRequest $request){
        try {
            DB::beginTransaction();
            /** @var Cotizacione $cotizacione */
            $cotizacione = Cotizacione::find($id);

            if($cotizacione->venta_statu_id > 8){
                Flash::error('No se puede editar una cotización que ya ha sido entregada');

                return redirect(route('cotizaciones.index'));
            }

            if (empty($cotizacione)) {
            Flash::error('Cotizacione not found');

            return redirect(route('cotizaciones.index'));
        }

            $cotizacione->fill($request->all());
            $cotizacione->save();

        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Cotizacione::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Cotizacione updated successfully.');

        return redirect(route('cotizaciones.index'));
    }

    /**
     * Remove the specified Cotizacione from storage.
     *
     * @throws \Exception
     */
    public function destroy($id){

        /** @var Cotizacione $cotizacione */
        $cotizacione = Cotizacione::find($id);

        if($cotizacione->venta_statu_id > 8){
            Flash::error('No se puede editar una cotización que ya ha sido entregada');
            return redirect(route('cotizaciones.index'));
        }

        if($cotizacione->pagos()->count() > 0){
            Flash::error('No se puede eliminar una cotización que ya ha sido pagada');
            return redirect(route('cotizaciones.index'));
        }

        try {
            DB::beginTransaction();

            if (empty($cotizacione)) {
                Flash::error('Cotizacione not found');
                return redirect(route('cotizaciones.index'));
            }

            if($cotizacione->facturar == "SI" AND $cotizacione->venta_statu_id >= 5 AND $cotizacione->venta_statu_id <= 8){
                $factura = $cotizacione->facturaElectronicas()->first();
                $numeroAutorizacion = $factura->numero_autorizacion;
                $nitReceptor = $factura->nit_receptor;
                $observacion = 'Anulación desde cotización';
                $fel_respuesta = $this->eliminarFel($numeroAutorizacion,$nitReceptor,$observacion);
                if($fel_respuesta == "El documento no se puede anular porque no esta vigente"){
                    $cotizacione->comentarios = $cotizacione->comentarios . ' - ANULACIÓN FEL CORRECTA' ;
                }

                if(isset($fel_respuesta->faseId)){
                    $cotizacione->comentarios = $cotizacione->comentarios . ' - ANULACIÓN FEL CORRECTA - FACEID: ' + $fel_respuesta->faseId ;
                }
                
                $cotizacione->save();
                $factura->delete();
            }

            $cotizacione->cotizacionDetalles()->delete();
            $cotizacione->delete();
            
        } catch (\Exception $exception) {
            DB::rollBack();
            LogErrore::create([
                'description' => $exception->getMessage(). ' - ' . $exception->getFile() . ' - ' . $exception->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Cotizacione::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            Flash::success('[ERROR] Ocurrio un error al realizar la transaccion');
        }
        DB::commit();

        Flash::success('Cotizacione deleted successfully.');

        return redirect(route('cotizaciones.index'));
    }

    public function eliminarFel($numeroAutorizacion,$nitReceptor,$observacion){

        $nit = config('services.fel.nit') ?? AgenciaVirtuale::get()->first()->nit;
        $pass = config('services.fel.password') ?? AgenciaVirtuale::get()->first()->password;
        $passFel = config('services.fel.password_fel') ?? AgenciaVirtuale::get()->first()->password_fel;

        $agencia_virtual = new AgenciaVirtualApi($nit, $pass, $passFel);

        $respuesta = $agencia_virtual->anularDte($numeroAutorizacion, $nitReceptor, $observacion);

        return $respuesta;

    }

    public function comanda_pdf($cotizacion_id){

        $cotizacion = Cotizacione::with([
            'sede',
            'user',
            'cotizacionDetalles',
            'cotizacionDetalles.producto',
            'cotizacionDetalles.producto.corte',
            'cotizacionDetalles.producto.productoEmpaque',
            'cliente',
        ])->find($cotizacion_id);

        if (empty($cotizacion)) {
            Flash::error('Cotización No Encontrada');

            return redirect(route('cotizaciones.index'));
        }

        $count = $cotizacion->cotizacionDetalles()->count();

        $rest = (0.13/20) * $count;

        $font_size = 1 - $rest;

        // dd($rest);

        $html = view('exports.PDF.comanda_pdf',[
            'cotizacion' => $cotizacion,
            'font_size' => $font_size,
        ])->render();

        
        $html = "<div style='height: 49%; border-bottom: 1px solid gray;'>{$html}</div>
        <div style='height: 49%; margin-top: 10px;'>{$html}</div>";
        

        $page_height = 279;

        // if($cotizacion->cotizacionDetalles()->count() <= 11){
        //     $page_height = 140;
        // }

        $pdf = SnappyPdf::loadHtml($html)
        ->setOption('enable-local-file-access', true)
        ->setOption('page-width', 216)       // Tamaño de la página: ancho en mm
        ->setOption('page-height', $page_height)      // Tamaño de la página: alto en mm
        ->setOption('encoding', 'UTF-8')
        ->setOption('margin-bottom', 1)
        ->setOption('margin-top', 5)
        ->setOption('margin-right', 10)
        ->setOption('margin-left', 10);
        ;

        $numero = str_pad($cotizacion->id, 8, '0', STR_PAD_LEFT);

        $filename = 'COMANDA-'. $numero . '.pdf';

        return $pdf->inline($filename);
    }

    public function cotizacion_pdf($cotizacion_id){

        $cotizacion = Cotizacione::with([
            'sede',
            'user',
            'cotizacionDetalles',
            'cotizacionDetalles.producto',
            'cotizacionDetalles.producto.corte',
            'cotizacionDetalles.producto.productoEmpaque',
            'cotizacionDetalles.cotizacionDetalleProducciones',
            'cliente',
            'cliente.clienteTelefonos',
            'cliente.clienteDirecciones',
            'ventaStatu',
            'ventaTipo',
            
        ])->find($cotizacion_id);

        if (empty($cotizacion)) {
            Flash::error('Cotización No Encontrada');

            return redirect(route('cotizaciones.index'));
        }

        $html = view('exports.PDF.cotizacion_pdf',[
            'cotizacion' => $cotizacion    
        ])->render();

        $numero = str_pad($cotizacion->id, 8, '0', STR_PAD_LEFT);
        $filename = 'COT'. $numero . '.pdf';

        $pdf = SnappyPdf::loadHtml($html)
        ->setOption('enable-local-file-access', true)
        ->setOption('page-width', 216)       // Tamaño de la página: ancho en mm
        ->setOption('page-height', 279)      // Tamaño de la página: alto en mm
        ->setOption('encoding', 'UTF-8')
        ->setOption('margin-bottom', 1)
        ->setOption('margin-top', 5)
        ->setOption('margin-right', 10)
        ->setOption('margin-left', 18)
        ;

        return $pdf->inline($filename);
        
    }

    public function envio_pdf($cotizacion_id){

        $cotizacion = Cotizacione::with([
            'sede',
            'user',
            'cotizacionDetalles',
            'cotizacionDetalles.producto',
            'cotizacionDetalles.producto.corte',
            'cotizacionDetalles.producto.productoEmpaque',
            'cliente',
            'cliente.clienteTelefonos',
            'cliente.clienteDirecciones',
            'ventaStatu',
            'ventaTipo',
            
        ])->find($cotizacion_id);


        if (empty($cotizacion)) {
            Flash::error('Cotización No Encontrada');

            return redirect(route('cotizaciones.index'));
        }

        $html = view('exports.PDF.envio_pdf',[
            'cotizacion' => $cotizacion    
        ])->render();

        $numero = str_pad($cotizacion->id, 8, '0', STR_PAD_LEFT);
        $filename = 'ENV'. $numero . '.pdf';

        $pdf = SnappyPdf::loadHtml($html)
        ->setOption('enable-local-file-access', true)
        ->setOption('page-width', 216)       // Tamaño de la página: ancho en mm
        ->setOption('page-height', 279)      // Tamaño de la página: alto en mm
        ->setOption('encoding', 'UTF-8')
        ->setOption('margin-bottom', 1)
        ->setOption('margin-top', 5)
        ->setOption('margin-right', 10)
        ->setOption('margin-left', 18)
        ;

        return $pdf->inline($filename);
        
    }

    public function cotizacionCompletar($cotizacion_id){

        $cotizacion = Cotizacione::find($cotizacion_id);

        if (empty($cotizacion)) {
            Flash::error('Cotización No Encontrada');

            return redirect(route('cotizaciones.index'));
        }

        return view('authCustoms.cotizacion-completar',[
            'cotizacion_id' => $cotizacion_id
        ]);
    }

    public function ventaNueva(){

        return view('admin.cotizaciones.venta-nueva');
    }
}
