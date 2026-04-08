<?php

namespace App\Livewire\User\AsignarCliente;

use App\Models\User;
use App\Models\Cliente;
use Livewire\Component;

class AsignarCliente extends Component
{

    public $user_id;

    public function mount($user_id = null)
    {
        if($user_id != null){
            $this->user_id = $user_id;
        }
    }

    public function asignarCliente(){
        $user = User::find($this->user_id);

        Cliente::create([
            'cliente_tipo_id' => null,
            'name' => $user->name . '[EMPLEADO]',
            'email' => $user->email,
            'nit' => 'CF',
            'dpi' => null,
            'nombre_a_facturar' => 'CONSUMIDOR FINAL',
            'nombre_receptor' => 'CONSUMIDOR FINAL',
            'user_id' => $user->id,
            'limite_credito' => 1000,
            'dias_credito' => 15,
            'facturas_permitidas' => 1,
        ]);

        redirect()->route('users.index')->with('success', 'Cliente asignado correctamente');

    }

    public function render()
    {
        return view('livewire.user.asignar-cliente.asignar-cliente');
    }
}
