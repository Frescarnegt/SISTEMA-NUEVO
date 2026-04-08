<?php

namespace App\Livewire\Traslados\TrasladoNuevo; 

use App\Models\Sede;
use App\Models\User;
use Livewire\Component;
use App\Models\Producto;
use App\Models\SedeTraslado;
use Illuminate\Support\Facades\DB;
use App\Models\ProductoProduccione;
use App\Models\SedeTrasladoDetalle;

class TrasladoNuevo extends Component
{

    public $productos = [];
    public $sedes_reciben = [];
    public $sedes_envian = [];
    public $sede_envia = null;
    public $sede_recibe;
    

    public function mount(){
        $this->getDatos();
    }

    public function getDatos(){
        $user = User::find(auth()->user()->id);

        $this->productos = Producto::with([
            'corte',
            'productoEmpaque',
            'productoPresentacione',
        ])
        ->get()
        ->toArray();

        $this->sedes_reciben = Sede::get()->toArray();

        if($user->sedes()->pluck('sede_id')->count() == 1){
            $this->sede_envia = Sede::whereIn('id', $user->sedes()->pluck('sede_id'))->first()->id;
            $this->sedes_reciben = Sede::whereNotIn('id', $user->sedes()->pluck('sede_id'))->get()->toArray();
        }

        if($user->sedes()->pluck('sede_id')->count() > 1){
            $this->sedes_envian = Sede::whereIn('id', $user->sedes()->pluck('sede_id'))->get()->toArray();
        }
    }

    public function confirmarTaslado($sede_envia_id, $sede_recibe_id, $comentario_envio, $detalles){

        try{
            DB::beginTransaction();

            $traslado = SedeTraslado::create([
                'sede_envia_id' => $sede_envia_id,
                'sede_recibe_id' => $sede_recibe_id,
                'user_envia_id' => auth()->user()->id,
                'fecha' => today(),
                'status' => "CREADO",
                'comentario_envia' => $comentario_envio,
            ]);

            foreach($detalles as $detalle){
                SedeTrasladoDetalle::create([
                    'sede_traslado_id' => $traslado->id,
                    'producto_id' => $detalle['id'],
                    'peso' => $detalle['peso'],
                    'fecha' => today(),
                ]);
            }
        }catch(\Exception $e){
            DB::rollBack();
            return redirect()->route('sedeTraslados.index')->with('error', 'Error al crear el traslado: ' . $e->getMessage());
        }finally{
            DB::commit();
            return redirect()->route('sedeTraslados.index')->with('success', 'Traslado Creado Correctamente.');
        }
    }

    public function recibirTraslado(){
        
    }
    
    public function render()
    {
        return view('livewire.traslados.traslado-nuevo.traslado-nuevo');
    }
}