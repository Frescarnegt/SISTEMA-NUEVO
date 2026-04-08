<?php

namespace App\Livewire\Cotizaciones\CotizacionEdit;

use Carbon\Carbon;
use App\Models\Pago;
use App\Models\User;
use App\Models\Cliente;
use Livewire\Component;
use App\Models\PagoTipo;
use App\Models\Producto;
use App\Models\LogErrore;
use App\Models\Cotizacione;
use App\Fel\AgenciaVirtualApi;
use App\Models\AgenciaVirtuale;
use App\Models\ProductoEmpaque;
use App\Models\AdicionalProducto;
use App\Models\CotizacionDetalle;
use App\Models\FacturaElectronica;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use App\Models\CotizacionAdicionalDetalle;

class CotizacionEdit extends Component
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
    public $cotizacion;
    public $cotizacion_id;

    public function mount($cotizacion_id)
    {
        $this->cotizacion_id = $cotizacion_id;
        $this->getDatos($cotizacion_id);
    }

    public function getDatos($cotizacion_id)
    {
        $this->cotizacion = Cotizacione::with([
            'cliente',
            'cliente.clienteDirecciones',
            'cliente.clienteTelefonos',
            'cliente.productoPrecios',
            'sede',
            'pagoTipo',
            'cotizacionDetalles',
            'cotizacionDetalles.producto',
            'cotizacionDetalles.producto.corte',
            'cotizacionDetalles.producto.productoEmpaque',
            'cotizacionDetalles.producto.productoPresentacione',
            'cotizacionAdicionalDetalles',
            'cotizacionAdicionalDetalles.adicionalProducto',
        ])->find($cotizacion_id)->toArray();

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
            'productoEmpaque.precioReglas.sedePrecioReglas' => function ($query) {
                $query->whereIn('sede_id', $this->sedes);
            },
            'productoPresentacione',
            'productoPrecios',
        ])->get()->toArray();

        $this->clientes = Cliente::with([
            'clienteDirecciones',
            'clienteTelefonos',
            'productoPrecios',
        ])->get()->toArray();

        $this->otros_productos = AdicionalProducto::all()->toArray();

        $this->tipo_pagos = PagoTipo::all()->toArray();
    }

    public function confirmarCotizacion($form)
    {

        // dd($form);

        $cotizacion = $form['cotizacion'];
        $cotizacion_detalle = $form['cotizacion_detalle'];
        $cotizacion_otros_detalle = $form['cotizacion_otros_detalle'];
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
        $hour_delivery = $form['hour_delivery'] ?? null;
        $descuento = $form['descuento'] ??

        // devolver el dia de la semana en español
        Carbon::setLocale('es');

        $day_delivery = $form['day_delivery_at'] ? Carbon::parse($form['day_delivery_at'])->translatedFormat('l') : null;

        $cotizaciones = Cotizacione::where('cliente_id', $cliente_selected['id'])
        ->where('venta_statu_id', '>=', 5) // Cotizaciones Con peso REAL AGREGADO   
        ->where('venta_statu_id', '<=', 9) // Cotizaciones ENTREGADAS pendientes de pago
        ->get();

        $credito_cotizaciones = $cotizaciones->sum('total_real');

        $pagos = Pago::whereIn('cotizacione_id', $cotizaciones->pluck('id'))->sum('valor');

        $credito = $credito_cotizaciones - $pagos;

        $cliente = Cliente::find($cliente_selected['id']);

        if (($credito + $total) >= $cliente->limite_credito AND $contado_credito == 1) {

            return response()->json([
                'message' => 'El cliente ha superado su limite de credito',
            ]);
        }

        if ($contado_credito == 1) {
            $contado_metodo = null;
        }

        DB::beginTransaction();

        if (isset($direccion_selected['id'])) {
            $direccion_entrega = $direccion_selected['direccion'] . ', ' . $direccion_selected['municipio'] . ', ' . $direccion_selected['departamento'];
        } else {
            $direccion_entrega = $cotizacion['direccion_entrega'];
        }

        try {
            $cotizacion = Cotizacione::with(['cotizacionDetalles', 'cotizacionAdicionalDetalles'])->find($cotizacion['id']);

            if ($cotizacion->facturar == "SI" AND $cotizacion->url_fel != null) {
                $factura = $cotizacion->facturaElectronicas()->first();

                if ($factura != null) {
                    $numeroAutorizacion = $factura->numero_autorizacion ?? null;
                    $nitReceptor = $factura->nit_receptor;
                    $observacion = 'Anulación desde cotización';

                    $fel_respuesta = $this->eliminarFel($numeroAutorizacion, $nitReceptor, $observacion);

                    if ($fel_respuesta['success'] == true) {
                        $cotizacion->comentarios = $cotizacion->comentarios . ' - ANULACIÓN FEL CORRECTA';
                    } else {
                        throw new \Exception('Error al eliminar la factura electronica: ' . $fel_respuesta['message']);
                    }
                    $cotizacion->url_fel = null;
                    $cotizacion->save();
                    $factura->url_fel = null;
                    $factura->save();
                    $factura->delete();
                }
            }

            $cotizacion->venta_tipo_id = $contado_credito;
            $cotizacion->venta_statu_id = $despacho_en_local ? 3 : 2;
            $cotizacion->total_solicitado = $total;
            $cotizacion->comentarios = $comentarios;
            $cotizacion->direccion_entrega = $direccion_entrega;
            $cotizacion->dias_credito = $dias_credito;
            $cotizacion->direccion_id = $direccion_selected['id'] ?? null;
            $cotizacion->facturar = $facturar ? 'SI' : 'NO';
            $cotizacion->nit = $nit_receptor;
            $cotizacion->nombre_a_facturar = $nombre_a_facturar;
            $cotizacion->nombre_receptor = $nombre_receptor;
            $cotizacion->pago_tipo_id = $contado_metodo;
            $cotizacion->despacho_en_local = $despacho_en_local ? 'SI' : 'NO';
            $cotizacion->manual = config('services.contizacion_manual');
            $cotizacion->day_delivery_at = $day_delivery_at;
            $cotizacion->day_delivery = $day_delivery;
            $cotizacion->hour_delivery = $hour_delivery . ':00';
            $cotizacion->discount = $descuento;
            $cotizacion->save();

            // dd($cotizacion_detalle);
            foreach ($cotizacion_detalle as $detalle) {
                // agregar detalles nuevos a la cotizacion
                if (!array_key_exists('detalle_id', $detalle) AND CotizacionDetalle::where('cotizacione_id', $cotizacion->id)->where('producto_id', $detalle['id'])->count() == 0) {
                    CotizacionDetalle::create([
                        'cotizacione_id' => $cotizacion->id,
                        'producto_id' => $detalle['id'],
                        'discount' => $detalle['discount'],
                        'precio' => $detalle['precio'],
                        'peso_solicitado' => $detalle['peso'],
                        'subtotal_solicitado' => $detalle['precio'] * $detalle['peso'],
                    ]);

                    // dump('agregar detalle nuevo');
                }

                // actualizar detalles existentes
                if (
                    CotizacionDetalle::where('cotizacione_id', $cotizacion->id)
                        ->where('producto_id', $detalle['id'])
                        ->count() > 0
                ) {
                    CotizacionDetalle::where('cotizacione_id', $cotizacion->id)
                        ->where('producto_id', $detalle['id'])
                        ->first()
                        ->update([
                            'precio' => $detalle['precio'],
                            'peso_solicitado' => $detalle['peso'],
                            'subtotal_solicitado' => $detalle['precio'] * $detalle['peso'],
                            'discount' => $detalle['discount'],
                        ]);

                    // dump('actualizar detalle existente');
                }
            }

            // eliminar detalles que no se encuentran en la cotizacion
            foreach ($cotizacion_otros_detalle as $detalle) {
                // agregar detalles nuevos a la cotizacion
                if (!array_key_exists('detalle_id', $detalle) AND CotizacionAdicionalDetalle::where('cotizacione_id', $cotizacion->id)->where('adicional_producto_id', $detalle['id'])->count() == 0) {
                    CotizacionAdicionalDetalle::create([
                        'cotizacione_id' => $cotizacion->id,
                        'adicional_producto_id' => $detalle['id'],
                        'precio' => $detalle['precio'],
                        'cantidad' => $detalle['cantidad'],
                    ]);

                    // dump('agregar detalle nuevo');
                }

                // actualizar detalles existentes
                if (
                    CotizacionAdicionalDetalle::where('cotizacione_id', $cotizacion->id)
                        ->where('adicional_producto_id', $detalle['id'])
                        ->count() > 0
                ) {
                    CotizacionAdicionalDetalle::where('cotizacione_id', $cotizacion->id)
                        ->where('adicional_producto_id', $detalle['id'])
                        ->first()
                        ->update([
                            'precio' => $detalle['precio'],
                            'cantidad' => $detalle['cantidad'],
                        ]);

                    // dump('actualizar detalle existente');
                }
            }

            // eliminar detalles que no se encuentran en la cotizacion
            foreach ($cotizacion->cotizacionDetalles as $detalle) {

                // dump($detalle->id, array_column($cotizacion_detalle, 'detalle_id'), !in_array($detalle->id, array_column($cotizacion_detalle, 'detalle_id')));
                // info($detalle->id, array_column($cotizacion_detalle, 'detalle_id'), !in_array($detalle->id, array_column($cotizacion_detalle, 'detalle_id')));
                if (!in_array($detalle->id, array_column($cotizacion_detalle, 'detalle_id'))) {
                    CotizacionDetalle::find($detalle->id)
                        ->delete();

                    // info('eliminar detalle existente');
                }
            }

            // eliminar detalles que no se encuentran en la cotizacion
            foreach ($cotizacion->cotizacionAdicionalDetalles as $detalle) {

                // dump($detalle->id, array_column($cotizacion_detalle, 'detalle_id'), !in_array($detalle->id, array_column($cotizacion_detalle, 'detalle_id')));
                // info($detalle->id, array_column($cotizacion_detalle, 'detalle_id'), !in_array($detalle->id, array_column($cotizacion_detalle, 'detalle_id')));
                if (!in_array($detalle->id, array_column($cotizacion_otros_detalle, 'detalle_id'))) {
                    CotizacionAdicionalDetalle::find($detalle->id)
                        ->delete();

                    // info('eliminar detalle existente');
                }
            }

            $detalles = $cotizacion->cotizacionDetalles()->get();
            $total_real = 0;
            $descuento = 0;

            foreach ($detalles as $detalle) {
                $descuento += $detalle->discount;
                $total_real += $detalle->cotizacionDetalleProducciones->sum('peso') * $detalle->precio - $detalle->discount;
            }

            $otros = $cotizacion->cotizacionAdicionalDetalles()->get();

            $total_otros = 0;

            if ($otros != null) {
                foreach ($otros as $otro) {
                    $total_otros = $total_otros + ($otro->cantidad * $otro->precio);
                }
            }

            $cotizacion->total_real = $total_real + $total_otros;
            $cotizacion->discount = $descuento;
            $cotizacion->save();

            redirect()->route('cotizaciones.show', $cotizacion->id)->with('success', 'Cotizacion Actualizada correctamente');

        } catch (\Exception $e) {
            DB::rollBack();
            LogErrore::create([
                'sede_id' => $sede_selected,
                'punto_venta_id' => null,
                'user_id' => auth()->user()->id,
                'description' => $e->getMessage() . ' ' . $e->getLine() . ' ' . $e->getFile(),
                'modelo' => 'Cotizacione',
            ]);
            redirect()->route('cotizaciones.index')->with('error', 'Ocurrio un error al guardar la cotizacion');
        }

        DB::commit();
    }

    public function eliminarFel($numeroAutorizacion, $nitReceptor, $observacion)
    {

        $nit = config('services.fel.nit') ?? AgenciaVirtuale::get()->first()->nit;
        $pass = config('services.fel.password') ?? AgenciaVirtuale::get()->first()->password;
        $passFel = config('services.fel.password_fel') ?? AgenciaVirtuale::get()->first()->password_fel;

        $agencia_virtual = new AgenciaVirtualApi($nit, $pass, $passFel);

        $respuesta = $agencia_virtual->anularDte($numeroAutorizacion, $nitReceptor, $observacion);

        if ($respuesta['success'] == true) {
            return $respuesta;
        }

        throw new \Exception('Error al anular el DTE: ' . $respuesta['message']);

        return $respuesta;
    }

    public function consultarNombre($nit_receptor)
    {

        $nit = config('services.fel.nit') ?? AgenciaVirtuale::get()->first()->nit;
        $pass = config('services.fel.password') ?? AgenciaVirtuale::get()->first()->password;
        $passFel = config('services.fel.password_fel') ?? AgenciaVirtuale::get()->first()->password_fel;

        $this->agencia_virtual = new AgenciaVirtualApi($nit, $pass, $passFel);

        $nombre_receptor = $this->agencia_virtual->consultarReceptor($nit_receptor);

        // if(strlen($nombre_receptor['nombre']) == 0 || $nombre_receptor == null){
        //     $this->consultarNombre($nit_receptor);
        // }

        if ($nombre_receptor['success'] == false or $nombre_receptor['nombre'] == "El receptor no existe en el RTU") {
            throw new \Exception($nombre_receptor['message'] . ' - ' . json_encode($nombre_receptor['error']));
        }

        return $nombre_receptor;
    }

    public function validarNuevoNIT($nit_receptor)
    {
        $this->nuevoNombre = $this->consultarNombre($nit_receptor);
    }

    public function render()
    {
        return view('livewire.cotizaciones.cotizacion-edit.cotizacion-edit');
    }
}
