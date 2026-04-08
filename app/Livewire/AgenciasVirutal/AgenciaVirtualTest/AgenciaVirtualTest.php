<?php

namespace App\Livewire\AgenciasVirutal\AgenciaVirtualTest;

use Livewire\Component;
use App\Fel\AgenciaVirtualApi;
use App\Models\AgenciaVirtuale;

class AgenciaVirtualTest extends Component
{

    public $emisor;

    public function mount(){

        
    }

    public function prueba(){
        $nit = config('services.fel.nit') ?? AgenciaVirtuale::get()->first()->nit;
        $pass = config('services.fel.password') ?? AgenciaVirtuale::get()->first()->password;
        $passFel = config('services.fel.password_fel') ?? AgenciaVirtuale::get()->first()->password_fel;

        $av =  new AgenciaVirtualApi($nit, $pass, $passFel);
        $emisor = $av->consultarReceptor('105275328');

        if($emisor['success'])
            $this->emisor = $emisor['nombre'];
        else
            $this->emisor = null;
    }

    public function render()
    {
        return view('livewire.agencias-virutal.agencia-virtual-test.agencia-virtual-test');
    }
}
