<?php

namespace App\Livewire\Traslados\TrasladoRecibir;

use Livewire\Component;
use App\Models\SedeTraslado;
use Illuminate\Support\Facades\DB;
use App\Models\SedeTrasladoDetalle;

class TrasladosTrasladoRecibir extends Component
{

    public $SedeTraslado;

    public function mount($sedeTraslado){
        $this->SedeTraslado = SedeTraslado::with([
            'sedeEnvia',
            'sedeRecibe',
            'sedeTrasladoDetalles', 
            'sedeTrasladoDetalles.producto', 
            'sedeTrasladoDetalles.producto.corte',
            'sedeTrasladoDetalles.producto.productoEmpaque',
            'sedeTrasladoDetalles.producto.productoPresentacione',
        ])->find($sedeTraslado->id)->toArray();
        
    }

    public function confirmarRecepcion($detalles, $comentario_recibe){
        
         try{
            DB::beginTransaction();
            foreach($detalles as $detalle){
                SedeTrasladoDetalle::where('id',$detalle['id'])->update([
                    'peso_recibido' => $detalle['peso_recibido'],
                    'fecha_recibido' => now(),
                ]);
            }

            SedeTraslado::where('id', $this->SedeTraslado['id'])->update([
                'fecha_recibido' => now(),
                'user_recibe_id' => auth()->user()->id,
                'comentario_recibe' => $comentario_recibe,
                'status' => 'RECIBIDO',
            ]);
        }catch(\Exception $e){

            dd($e->getMessage());
            DB::rollBack();
            return redirect(route('sedeTraslados.recepciones'))->with('error','Error al completar la recepción: '.$e->getMessage());
        }
        DB::commit();
        return redirect(route('sedeTraslados.recepciones'))->with('success','Recepción completada exitosamente.');
    }

    public function render()
    {
        return view('livewire.traslados.traslado-recibir.traslados-traslado-recibir');
    }
}
