<?php

namespace App\Livewire\Traslados\TrasladoAsignarPiloto;

use App\Models\Sede;
use App\Models\User;
use Livewire\Component;
use App\Models\SedeTraslado;
use Illuminate\Support\Facades\DB;

class TrasladosTrasladoAsignarPiloto extends Component
{

    public $pilotos;
    public $sedeTraslado;

    public function mount($sedeTraslado){
        $this->sedeTraslado = SedeTraslado::with([
            'sedeEnvia',
            'sedeRecibe',
            'sedeTrasladoDetalles', 
            'sedeTrasladoDetalles.producto', 
            'sedeTrasladoDetalles.producto.corte',
            'sedeTrasladoDetalles.producto.productoEmpaque',
            'sedeTrasladoDetalles.producto.productoPresentacione',
        ])->find($sedeTraslado->id)->toArray();

        if($this->sedeTraslado['user_repartidor_id'] != null){
            return redirect(route('sedeTraslados.index'))->with('error','Traslado ya asignado.');
        }

        $this->pilotos = User::role('REPARTIDOR')->get()->toArray();
    }

    public function confirmarAsignar($pilotoselected){

        try{
            DB::beginTransaction();
            $sedeTraslado = SedeTraslado::find($this->sedeTraslado['id']);
            $sedeTraslado->user_repartidor_id = $pilotoselected;
            $sedeTraslado->fecha_enviado = now();
            $sedeTraslado->status = 'ENVIADO';
            $sedeTraslado->save();
            
        }catch(\Exception $e){

            dd($e->getMessage());
            DB::rollBack();
            return redirect(route('sedeTraslados.index'))->with('error','Error al asignar piloto al traslado.');
        }
        DB::commit();
        return redirect(route('sedeTraslados.index'))->with('success','Piloto asignado al traslado correctamente.');
    }

    public function render()
    {
        return view('livewire.traslados.traslado-asignar-piloto.traslados-traslado-asignar-piloto');
    }
}
