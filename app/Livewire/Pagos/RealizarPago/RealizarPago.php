<?php

namespace App\Livewire\Pagos\RealizarPago;

use App\Models\Cotizacione;
use App\Models\LogErrore;
use App\Models\Pago;
use App\Models\PagoTipo;
use Flash;
use Illuminate\Support\Facades\DB;
use Livewire\Component;

class RealizarPago extends Component
{

    public $cotizacion;
    public $metodos_pago = [];
    public $ruta_retorno;

    public function mount($cotizacion_id){

        // ruta de donde viene
        $this->ruta_retorno = url()->previous();

        // dd(route('cotizaciones.show', $cotizacion_id), $this->ruta_retorno);

        if($this->ruta_retorno == route('pagos.pendientes') OR $this->ruta_retorno == route('cotizaciones.show', $cotizacion_id)){
            session(['ruta_retorno' => $this->ruta_retorno]);
        }

        if(auth()->user()->hasRole('DEV|SUPERADMIN|CONTABILIDAD')){
            $this->metodos_pago = PagoTipo::all()->toArray();
        }else{
            // tipo pago 4 TRANSFERENCIA, tipo_pago 5 DEPOSITO
            $this->metodos_pago = PagoTipo::whereNotIn('id', [4,5])->get()->toArray();
        }


        $this->cotizacion = Cotizacione::with(['pagos','cliente'])->find($cotizacion_id)->toArray();
    }

    public function registrarPago($cotizacion_selected_id, $valor, $metodo_id, $confirmacion_neolink, $confirmacion_transferencia, $numero_cheque, $nombre_banco, $numero_retencion){

        try{
            DB::beginTransaction();
            $cotizacion = Cotizacione::find($cotizacion_selected_id);
            $cotizacion->pagos()->create([
                'user_id' => auth()->user()->id,
                'cliente_id' => $cotizacion->cliente_id,
                'pago_tipo_id' => $metodo_id,
                'venta_id' => null,
                'valor' => $valor,
                'is_legacy' => 'NO',
                'confirmacion_neolink' => $confirmacion_neolink,
                'confirmacion_transferencia' => $confirmacion_transferencia,
                'numero_cheque' => $numero_cheque,
                'nombre_banco' => $nombre_banco,
                'numero_retencion' => $numero_retencion,
            ]);

            sleep(1); // Esperar 1 segundo para que se actualice la relación

            $valor_total_pagado = floatval(Pago::where('cotizacione_id', $cotizacion->id)->sum('valor'));
            $total_real = floatval($cotizacion->total_real);

            // redondear a 2 decimales para evitar problemas de comparación
            $valor_total_pagado = round($valor_total_pagado, 2);
            $total_real = round($total_real, 2);
            

            if($valor_total_pagado >= $total_real){
                $cotizacion->venta_statu_id = 10; // Cotización PAGADA
                $cotizacion->save();
            }
        }catch(\Exception $e){
            DB::rollBack();
            Flash::error('Error al registrar el pago: ' . $e->getMessage());

            LogErrore::create([
                'description' => $e->getMessage(). ' - ' . $e->getFile() . ' - ' . $e->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => Pago::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);
            return redirect(session('ruta_retorno'));
        }

        DB::commit();

        Flash::success('Pago registrado correctamente');
        return redirect(session('ruta_retorno'));
    }


    public function render()
    {
        return view('livewire.pagos.realizar-pago.realizar-pago');
    }
}
