<?php

namespace App\Livewire\Productos\ProductoPesaje;

use App\Models\LogErrore;
use App\Models\Producto;
use App\Models\ProductoProduccione;
use Livewire\Component;

class ProductoPesaje extends Component
{
    public $productos = [];

    public function mount(){ 

        $this->productos = Producto::with([
            'corte',
            'productoEmpaque',
            'productoPresentacione',
        ])->get()->toArray();
        
    }

    public function guardarPesaje($producto_completo_id, $code, $producto, $fecha, $secuencial, $peso, $usuario){

        // $peso = intval($peso)/100;

        $registro = ProductoProduccione::where('codigo_barra', $code)->first();

        if($registro){
            return [
                'mensaje' => 'EL PRODUCTO YA FUE REGISTRADO',
                'color' => 'error'
            ];
        }

        try{
            $registro = ProductoProduccione::Create([
                'producto_id' => $producto_completo_id,
                'sede_id' => 1,
                'codigo_barra' => $code,
                'fecha' => $fecha,
                'plu' => $producto,
                'secuencial' => $secuencial,
                'peso' => $peso,
                'usuario_empacador' => $usuario,
            ]);
        }catch(\Exception $e){

            LogErrore::create([
                'description' => $e->getMessage(). ' - ' . $e->getFile() . ' - ' . $e->getLine() . ', Inicia en: ' . __FILE__ . '  Linea: ' . __LINE__,
                'modelo' => ProductoProduccione::class,
                'user_id' => auth()->user()->id,
                'sede_id' => session('sede_selected')[0] ?? null,
                'punto_venta_id' => session('punto_venta_selected') ?? null,
            ]);

            return [
                'mensaje' => 'ERROR AL REGISTRAR EL EMPAQUE',
                'color' => 'error'
            ];
        }

        return [
            'mensaje' => 'Empaque registrado correctamente',
            'color' => 'success'
        ];
    }

    public function render()
    {
        return view('livewire.productos.producto-pesaje.producto-pesaje');
    }
}
