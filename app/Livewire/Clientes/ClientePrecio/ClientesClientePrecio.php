<?php

namespace App\Livewire\Clientes\ClientePrecio;

use App\Models\Corte;
use Livewire\Component;
use App\Models\Producto;
use App\Models\CorteCategoria;
use App\Models\ProductoEmpaque;
use App\Models\ClienteProductoPrecio;
use App\Models\ProductoPresentacione;

class ClientesClientePrecio extends Component
{

    public $productos;
    public $cliente_precios;
    public $cliente_id;

    public function mount($cliente_id = null){

        $this->cliente_id = $cliente_id;
        if($cliente_id == null){
            $this->cliente_id = 1399;
        }

        $this->getDatos();
    }

    public function getDatos(){
 
        $this->productos = Producto::with([
            'corte',
            'corte.corteCategoria',
            'productoEmpaque',
            'productoPresentacione',
            'productoPrecios'
        ])
        ->has('productoPrecios')
        ->withMin('productoPrecios', 'precio')
        ->withMax('productoPrecios', 'precio')
        ->get()
        ->toArray();

        $this->cliente_precios = ClienteProductoPrecio::where('cliente_id', $this->cliente_id)->get()->toArray();
    }

    public function storage($datos){
        foreach ($datos as $key => $dato) {

            if($dato == null){
                continue;
            }

            ClienteProductoPrecio::updateOrCreate(
                [
                    'cliente_id' => $this->cliente_id,
                    'producto_id' => $key,
                ], 
                [
                    // 'cliente_id' => $this->cliente_id,
                    // 'producto_id' => $key,
                    'price' => $dato,
                ]
            );
        }
        $this->getDatos();
    }

    public function delete($producto_id){
        ClienteProductoPrecio::where('cliente_id',$this->cliente_id)->where('producto_id', $producto_id)->delete();
        $this->getDatos();
    }

    public function render()
    {
        return view('livewire.clientes.cliente-precio.clientes-cliente-precio');
    }
}
