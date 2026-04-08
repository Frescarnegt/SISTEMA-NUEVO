<?php

namespace App\Livewire\Delivery\DeliveryEntrega;

use App\Events\CotizacionEvent;
use App\Models\ClienteDireccione;
use Livewire\Component;
use App\Models\Cotizacione;
use App\Models\LogErrore;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DeliveryEntrega extends Component
{

    public $entregas;

    public function mount(){
        $this->getData();
    }

    public function getData(){
        $user = User::find(auth()->user()->id);

        $min_role = $user->getMinRole();

        if($min_role <= 2){
            $this->entregas = Cotizacione::with([
                'ventaStatu',
                'pagoTipo',
                'pagos',
                'ventaTipo',
                'cliente',
            ])
            ->where('venta_statu_id', '>=', 6)
            ->where('venta_statu_id', '<=', 8)
            ->get()
            ->toArray();
        }else{

            $this->entregas = Cotizacione::whereHas('asignarPilotoEnvios', function($query) use($user){
                $query->where('user_id', $user->id);
            })
            ->with([
                'ventaStatu',
                'pagoTipo',
                'pagos',
                'ventaTipo',
            ])
            ->where('venta_statu_id', '>=', 6)
            ->where('venta_statu_id', '<=', 8)
            ->get()
            ->toArray();
        }

    }

    public function cobrar($id){
        $cotizacion = Cotizacione::find($id);
        DB::beginTransaction();

        try{
            $cotizacion->venta_statu_id = 8;
            $cotizacion->save();

            // $cotizacion->pagos()->create([
            //     'user_id' => auth()->user()->id,
            //     'cliente_id' => $cotizacion->cliente_id,
            //     'pago_tipo_id' => 1,
            //     'valor' => $cotizacion->total_real,
            // ]);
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

        event(new CotizacionEvent($cotizacion->id, 'Cotización entregada'));

        $this->getData();
    }

    public function finalizar($id, $posicion_gps){
        $cotizacion = Cotizacione::find($id);

        $cobrado = $cotizacion->pagos->sum('valor');

        if($cobrado < ($cotizacion->total_real - $cotizacion->discount) AND $cotizacion->venta_tipo_id == 2){

            event(new CotizacionEvent($cotizacion->id, 'No se puede finalizar la entrega, AÚN TIENE SALDO PENDIENTE QUE PAGAR!'));

            return [
                'icon' => 'error',
                'message' => 'No se puede finalizar la entrega, AÚN TIENE SALDO PENDIENTE QUE PAGAR!'
            ];
        }else{

            $venta_status_id = 10;
            if($cotizacion->venta_tipo_id == 1){
                $venta_status_id = 9;
            }

            try{
                DB::beginTransaction();
                $cotizacion->venta_statu_id = $venta_status_id;
                $cotizacion->delivered_at = now();
                $cotizacion->save();

                // if($cotizacion->tipo_pago_id == 2 OR $cotizacion->tipo_pago_id == 4 ){
                //     $cotizacion->pagos()->create([
                //         'user_id' => auth()->user()->id,
                //         'cliente_id' => $cotizacion->cliente_id,
                //         'pago_tipo_id' => $cotizacion->tipo_pago_id,
                //         'valor' => $cobrado,
                //     ]);
                // }else{

                // }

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

            event(new CotizacionEvent($cotizacion->id, 'Cotización finalizada'));

            try{
                $user = User::find(auth()->user()->id);

                if( !$user->hasRole('SUPERADMIN') ){
                    DB::beginTransaction();

                    $lat = floatval($posicion_gps['latitud']);
                    $long = floatval($posicion_gps['longitud']);

                    $direccion = ClienteDireccione::find($cotizacion->direccion_id);
                    $direccion->lat = $lat;
                    $direccion->long = $long;
                    $direccion->save();
                }

                DB::commit();
            }catch(\Exception $e){
                DB::rollBack();
                LogErrore::create([
                    'description' => $e->getMessage(). ' - ' . $e->getFile() . ' - ' . $e->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                    'modelo' => ClienteDireccione::class,
                    'user_id' => auth()->user()->id,
                    'sede_id' => session('sede_selected')[0] ?? null,
                    'punto_venta_id' => session('punto_venta_selected') ?? null,
                ]);
            }
            
            $this->getData();
        }
    }

    public function render(){
        return view('livewire.delivery.delivery-entrega.delivery-entrega');
    }
}
