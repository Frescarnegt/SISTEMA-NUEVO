<?php

namespace App\Livewire\Productos\PrecioProductos;

use Livewire\Component;
use App\Models\PrecioRegla;
use App\Models\CorteCategoria;
use App\Models\Producto;
use App\Models\ProductoPrecio;

class PrecioProductos extends Component
{

    public $corteCategorias;
    public $precioReglas;
    public $productoPrecios;
    public $productos;

    public function mount(){
        $this->getDatos();
    }

    public function getDatos(){

        $this->corteCategorias = CorteCategoria::with([
            'cortes',
            'cortes.productos',
            'cortes.productos.productoPrecios',
        ])->get()->toArray();

        $this->precioReglas = PrecioRegla::with([
            'productoEmpaque',
            'productoPresentacione',
        ])->get()->toArray();

        $this->productoPrecios = ProductoPrecio::get()->toArray();
    }

    public function actualizarDatos($productos){
        foreach ($productos as $p) {
            if($p != null){
                foreach($p as $producto){
                    // dd($producto);
                    if($producto['producto_id'] == null ){
                        if($producto['precio'] != ""){
                            $producto_selected = Producto::firstOrCreate([
                                'corte_id' => $producto['corte_id'],
                                'producto_empaque_id' => $producto['producto_empaque_id'],
                                'producto_presentacione_id' => $producto['producto_presentacione_id'],
                            ]);
                        }
                    }else{
                        $producto_selected = Producto::find($producto['producto_id']);
                    }
    
                    if($producto['precio'] != "" && $producto['precio'] !=  $producto['precio_actual'] ){
                        ProductoPrecio::updateOrCreate(
                            [
                                'producto_id' => $producto_selected->id,
                                'precio_regla_id' => $producto['precio_regla_id'],
                            ],
                            [
                                'precio' => $producto['precio'],
                            ]
                        );
                    }

                    if($producto['producto_id'] != null && $producto['precio'] == "" ){
                        ProductoPrecio::where('producto_id', $producto_selected->id)
                        ->where('precio_regla_id', $producto['precio_regla_id'])
                        ->delete();
                    }
                }
            }
        }

        $this->getDatos();
    }

    public function render()
    {
        return view('livewire.productos.precio-productos.precio-productos');
    }
}
