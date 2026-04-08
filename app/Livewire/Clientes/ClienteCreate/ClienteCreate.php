<?php

namespace App\Livewire\Clientes\ClienteCreate;

use Livewire\Component;
use App\Fel\AgenciaVirtualApi;
use App\Models\AgenciaVirtuale;

class ClienteCreate extends Component
{

    public $cliente;

    public function mount($cliente = null)
    {
        $this->cliente = $cliente;
        
    }

    public function consultarNombre($nit_receptor){


        $nombre_receptor['nombre'] = '';


        if($nombre_receptor['nombre'] != 'Nit no valido' AND $nombre_receptor['nombre'] != ''){
            return $nombre_receptor['nombre'];
        }

        $nit = config('services.fel.nit') ?? AgenciaVirtuale::get()->first()->nit;
        $pass = config('services.fel.password') ?? AgenciaVirtuale::get()->first()->password;
        $passFel = config('services.fel.password_fel') ?? AgenciaVirtuale::get()->first()->password_fel;

        $agencia_virtual = new AgenciaVirtualApi($nit, $pass, $passFel); 
        
        $nombre_receptor = $agencia_virtual->consultarReceptor($nit_receptor);

        return $nombre_receptor['nombre'];
    }

    public function render()
    {
        return view('livewire.clientes.cliente-create.cliente-create');
    }
}
