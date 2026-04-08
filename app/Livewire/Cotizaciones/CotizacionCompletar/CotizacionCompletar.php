<?php

namespace App\Livewire\Cotizaciones\CotizacionCompletar;

use App\Models\CotizacionDetalle;
use Livewire\Component;
use App\Models\LogErrore;
use App\Models\Cotizacione;
use Illuminate\Support\Facades\DB;
use App\Models\ProductoProduccione;
use App\Models\CotizacionDetalleProduccione;

class CotizacionCompletar extends Component
{

    public $cotizacion;
    public $cotizacion_back;

    public function mount($cotizacion_id){
        $this->getDatos($cotizacion_id);
    }

    public function getDatos($cotizacion_id){
        $this->cotizacion_back = Cotizacione::with([
            'cliente',
            'cotizacionDetalles',
            'cotizacionDetalles.producto',
            'cotizacionDetalles.producto.corte',
            'cotizacionDetalles.producto.productoEmpaque',
            'cotizacionDetalles.producto.productoPresentacione',
            'cotizacionDetalles.cotizacionDetalleProducciones',
            'cotizacionDetalles.cotizacionDetalleProducciones.productoProduccione',
        ])->find($cotizacion_id);

        $this->cotizacion = $this->cotizacion_back->toArray();

    }

    public function reservarProduccion($codigo){

        $registro = ProductoProduccione::where('codigo_barra', $codigo)->first();
        
        if($registro == null){
            return [
                'mensaje' => 'PRODUCTO NO ENCONTRADO O MAL ESCANEADO',
                'icon' => 'error'
            ];
        }

        if($registro->vendido != null){
            return [
                'mensaje' => 'EL PRODUCTO YA FUE VENDIDO',
                'icon' => 'info'
            ];
        }
        
        DB::beginTransaction();

        try{
            $producto = $registro;
            $detalle = $this->cotizacion_back->cotizacionDetalles()->where('producto_id', $producto->producto_id)->first();

            $peso_real = CotizacionDetalleProduccione::where('cotizacion_detalle_id', $detalle->id)
            ->where('producto_produccione_id', $producto->producto_id)
            ->sum('peso');
            
            if($peso_real < $detalle->peso_solicitado){
                $producto->reservado = now();
                $producto->save();

                $ya_registrado =  CotizacionDetalleProduccione::where('producto_produccione_id', $producto->id)->first();

                if($ya_registrado != null){
                    return [
                        'mensaje' => 'PRODUCTO YA AGREGADO A LA COTIZACIÓN',
                        'icon' => 'info'
                    ];
                }

                CotizacionDetalleProduccione::create([
                    'cotizacione_id' => $this->cotizacion_back->id,
                    'cotizacion_detalle_id' => $detalle->id,
                    'producto_produccione_id' => $producto->id,
                    'peso' => $producto->peso / 100,
                    'precio' => $detalle->precio,
                    'subtotal' => ($producto->peso / 100) * $detalle->precio
                ]);

                $this->getDatos($this->cotizacion_back->id);

                DB::commit();

                return [
                    'mensaje' => 'Producto Reservado y Agregado a la Cotización',
                    'icon' => 'success'
                ];
            }

        }catch(\Exception $e){
            DB::rollBack();

            LogErrore::create([
                'description' => $e->getMessage(). ' - ' . $e->getFile() . ' - ' . $e->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => 'Completar Cotizacion',
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);

            return [
                'mensaje' => 'ERROR AL reservar el producto',
                'icon' => 'error'
            ];
        }
    }

    public function eliminarCodigo($codigo){
        DB::beginTransaction();
        try{
            $producto = ProductoProduccione::where('codigo_barra', $codigo)->first();
            $producto->reservado = null;
            $producto->save();

            CotizacionDetalleProduccione::where('producto_produccione_id', $producto->id)->delete();

            $this->cotizacion_back->venta_statu_id = 3;
            $this->cotizacion_back->save();

            $this->getDatos($this->cotizacion_back->id);

            DB::commit();

            return [
                'mensaje' => 'Producto Eliminado del Detalle de la Cotización',
                'icon' => 'success'
            ];
            

        }catch(\Exception $e){
            DB::rollBack();

            LogErrore::create([
                'description' => $e->getMessage(). ' - ' . $e->getFile() . ' - ' . $e->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => 'Completar Cotizacion',
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);

            return [
                'mensaje' => 'ERROR AL Eliminar el producto',
                'icon' => 'error'
            ];
        }
    }

    public function completarCotizacion($cotizacion_id){

        $cotizacion = Cotizacione::find($cotizacion_id);

        DB::beginTransaction();
        try{
            $cotizacion->venta_statu_id = 4;

            $detalles = $cotizacion->cotizacionDetalles()->get();
            $total_real = 0;
            $descuento = 0;

            foreach($detalles as $detalle){
                $descuento += $detalle->discount;
                $total_real += $detalle->cotizacionDetalleProducciones->sum('peso') * $detalle->precio - $detalle->discount;
            }

            $otros = $cotizacion->cotizacionAdicionalDetalles;

            $total_otros = 0;

            foreach($otros as $otro){
                $total_otros += $otro->cantidad * $otro->precio;
            }

            $cotizacion->total_real = $total_real  + $total_otros;
            $cotizacion->discount = $descuento;
            $cotizacion->completed_at = now();
            $cotizacion->save();

            DB::commit();

            $this->getDatos($cotizacion_id);

            return [
                'mensaje' => 'ERROR AL GUARDAR',
                'icon' => 'error'
            ];

        }catch(\Exception $e){
            DB::rollBack();

            LogErrore::create([
                'description' => $e->getMessage(). ' - ' . $e->getFile() . ' - ' . $e->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => 'Completar Cotizacion',
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);

            return [
                'mensaje' => 'GUARDO CORRECTAMENTE',
                'icon' => 'success'
            ];
        } 

        DB::commit();

    }

    public function completarManual($cotizacion_id, $detalles){
        $cotizacion = Cotizacione::find($cotizacion_id);

        DB::beginTransaction();

        try{
            $cotizacion->venta_statu_id = 4;

            $total_real = 0;
            $discount = 0;

            foreach($detalles as $detalle){
                $item = CotizacionDetalle::find($detalle['id']);
                $item->peso_real = $detalle['peso_real'];
                $item->save();

                $total_real += $detalle['peso_real'] * $detalle['precio'] - $detalle['discount'];
                $discount += $detalle['discount'];
            }

            $adicionales = $cotizacion->cotizacionAdicionalDetalles()->get();

            $total_adicionales = 0;

            foreach($adicionales as $adicional){
                $total_adicionales += $adicional->cantidad * $adicional->precio;
            }

            $cotizacion->total_real = $total_real + $total_adicionales;
            $cotizacion->discount = $discount;
            $cotizacion->completed_at = now();
            $cotizacion->save();

            DB::commit();

            $this->getDatos($cotizacion_id);

            return [
                'mensaje' => 'GUARDO CORRECTAMENTE',
                'icon' => 'success'
            ];


        }catch(\Exception $e){
            DB::rollBack();

            LogErrore::create([
                'description' => $e->getMessage(). ' - ' . $e->getFile() . ' - ' . $e->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => 'Completar Cotizacion',
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);

            return [
                'mensaje' => 'ERROR AL GUARDAR',
                'icon' => 'error'
            ];
        } 

        DB::commit();

    }

    public function render(){

        if(config('services.contizacion_manual') == 'NO'){
            return view('livewire.cotizaciones.cotizacion-completar.cotizacion-completar');
        }

        return view('livewire.cotizaciones.cotizacion-completar.cotizacion-completar-manual');
    }
}
