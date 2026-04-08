<?php

namespace App\Livewire\Traslados\TrasladoCompletar;

use Livewire\Component;
use App\Models\SedeTraslado;
use Illuminate\Support\Facades\DB;
use App\Models\SedeTrasladoDetalle;

class TrasladosTrasladoCompletar extends Component
{
    public $traslado;

    public function mount($sedeTraslado){
        $this->traslado = SedeTraslado::with([
            'sedeEnvia',
            'sedeRecibe',
            'sedeTrasladoDetalles', 
            'sedeTrasladoDetalles.producto', 
            'sedeTrasladoDetalles.producto.corte',
            'sedeTrasladoDetalles.producto.productoEmpaque',
            'sedeTrasladoDetalles.producto.productoPresentacione',
        ])->find($sedeTraslado->id)->toArray();
    }

    public function confirmarCompletar($detalles){

        try{
            DB::beginTransaction();
            foreach($detalles as $detalle){
                SedeTrasladoDetalle::where('id',$detalle['id'])->update([
                    'peso_real' => $detalle['peso_real'],
                    'fecha_completado' => now(),
                ]);
            }

            SedeTraslado::where('id',$this->traslado['id'])->update([
                'fecha_completado' => now(),
                'user_completa_id' => auth()->user()->id,
                'status' => 'COMPLETADO',
            ]);
        }catch(\Exception $e){
            DB::rollBack();
            return redirect(route('sedeTraslados.index'))->with('error','Error al completar el traslado: '.$e->getMessage());
        }
        DB::commit();
        return redirect(route('sedeTraslados.index'))->with('success','Traslado completado exitosamente.');


    }

    public function render()
    {
        return view('livewire.traslados.traslado-completar.traslados-traslado-completar');
    }
}
