<?php

namespace App\Livewire\Cotizaciones\CotizacionDuplicar;

use App\Models\Pago;
use App\Models\Cliente;
use Livewire\Component;
use App\Models\Producto;
use App\Models\LogErrore;
use App\Models\Cotizacione;
use App\Models\CotizacionDetalle;
use Illuminate\Support\Facades\DB;
use Arcanedev\LogViewer\Entities\Log;
use App\Models\CotizacionAdicionalDetalle;

class CoticacionDuplicar extends Component
{

    public $cotizacion_id;

    public function mount($cotizacion_id){
        $this->cotizacion_id = $cotizacion_id;
    }


    public function duplicarCotizacion(){
        
        $cotizacion = Cotizacione::find($this->cotizacion_id);

        $cotizaciones = Cotizacione::where('cliente_id', $cotizacion->cliente_id)
        ->where('venta_statu_id', '>=', 5) // Cotizaciones Con peso REAL AGREGADO   
        ->where('venta_statu_id', '<=', 9) // Cotizaciones ENTREGADAS pendientes de pago
        ->get();

        $credito_cotizaciones = $cotizaciones->sum('total_real');

        $pagos = Pago::whereIn('cotizacione_id', $cotizaciones->pluck('id'))->sum('valor');

        $credito = $credito_cotizaciones - $pagos;

        $cliente = Cliente::find($cotizacion->cliente_id);

        if( ($credito + $cotizacion->total_solicitado) >= $cliente->limite_credito AND  $cotizacion->venta_tipo_id == 1){

            return response()->json([
                'message' => 'El cliente ha superado su limite de credito',
            ]);
        }

        try{
            DB::beginTransaction();
            $cotizacionDuplicada = Cotizacione::create([
                'sede_id' => $cotizacion->sede_id,
                'user_id' => auth()->user()->id,
                'cliente_id' => $cotizacion->cliente_id,
                'venta_tipo_id' => $cotizacion->venta_tipo_id,
                'venta_statu_id' => 2,
                'pago_tipo_id' => $cotizacion->pago_tipo_id,
                'direccion_entrega' => $cotizacion->direccion_entrega,
                'direccion_id' => $cotizacion->direccion_id,
                'dias_credito' => $cotizacion->dias_credito,
                'total_solicitado' => $cotizacion->total_solicitado,
                'total_real' => 0,
                'comentarios' => 'Cotización Clonada - ' .$cotizacion->comentarios,
                'facturar' => $cotizacion->facturar,
                'nit' => $cotizacion->nit,
                'nombre_a_facturar' => $cotizacion->nombre_a_facturar,
                'nombre_receptor' => $cotizacion->nombre_receptor,
                'confirmacion_neolink' => null,
                'confirmacion_transferencia' => null,
                'despacho_en_local' => $cotizacion->despacho_en_local,
                'url_fel' => null,
                'manual' => $cotizacion->manual,
                'is_legacy' => 0, // Cambia esto si es necesario
            ]);

            foreach ($cotizacion->cotizacionDetalles as $detalle) {

                $p = Producto::find($detalle->producto_id);
                if(!empty($p)){
                    if($p->deleted_at == null){
                        CotizacionDetalle::create([
                            'cotizacione_id' => $cotizacionDuplicada->id,
                            'producto_id' => $detalle->producto_id,
                            'precio' => $detalle->precio,
                            'peso_solicitado' => $detalle->peso_solicitado,
                            'peso_real' => 0,
                            'subtotal_solicitado' => $detalle->subtotal_solicitado,
                        ]);
                    }
                }
            }

            foreach ($cotizacion->cotizacionAdicionalDetalles as $detalleAdicional) {
                CotizacionAdicionalDetalle::create([
                    'cotizacione_id' => $cotizacionDuplicada->id,
                    'adicional_producto_id' => $detalleAdicional->adicional_producto_id,
                    'cantidad' => $detalleAdicional->cantidad,
                    'precio' => $detalleAdicional->precio,
                ]);
            }

        }catch (\Exception $e){
            DB::rollBack();

            LogErrore::create([
                'sede_id' => $cotizacion->sede_id,
                'punto_venta_id' => null,
                'user_id' => auth()->user()->id,
                'description' => $e->getMessage() . ' ' . $e->getLine() . ' ' . $e->getFile() ,
                'modelo' => 'Cotizacione',
            ]);

            session()->flash('error', 'Error al duplicar la cotización: ' . $e->getMessage());
            return redirect()->route('cotizaciones.index');
        }

        DB::commit();
        redirect()->route('cotizaciones.edit', $cotizacionDuplicada->id);

    }

    public function render(){
        return view('livewire.cotizaciones.cotizacion-duplicar.coticacion-duplicar');
    }
}
