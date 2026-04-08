<?php

namespace App\Livewire\Sedes\SedePrecios;

use App\Models\Sede;
use Livewire\Component;
use App\Models\PrecioRegla;
use App\Models\SedePrecioRegla;
use DB;

class SedePrecios extends Component
{

    public $sedes;
    public $precio_reglas;
    public $sede_precio_reglas;

    public function mount(){
        $this->getDatos();
    }

    public function getDatos(){
        $this->sedes = Sede::get()->toArray();
        $this->precio_reglas = PrecioRegla::with([
            'productoEmpaque',
        ])->get()->toArray();
        $this->sede_precio_reglas = SedePrecioRegla::get()->toArray();
    }

    public function actualizarSedePrecioReglas($datos){
        foreach($datos as $sedes){
            if($sedes != null){
                foreach ($sedes as $sede) {
                    if($sede['seleccionado']){
                        SedePrecioRegla::updateOrCreate([
                            'sede_id' => $sede['sede_id'],
                            'precio_regla_id' => $sede['precio_regla_id'],
                        ],[
                            'desde_libras' => $sede['desde'],
                            'hasta_libras' => $sede['hasta'],
                        ]);
                    }else{
                        DB::table('sede_precio_reglas')
                        ->where('sede_id', $sede['sede_id'])
                        ->where('precio_regla_id', $sede['precio_regla_id'])
                        ->delete(); 
                    }
                }
            }
        }

        $this->getDatos();
    }

    public function render()
    {
        return view('livewire.sedes.sede-precios.sede-precios');
    }
}
