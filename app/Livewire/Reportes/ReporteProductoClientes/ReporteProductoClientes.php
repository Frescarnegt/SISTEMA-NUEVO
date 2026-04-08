<?php

namespace App\Livewire\Reportes\ReporteProductoClientes;

use App\Models\CotizacionDetalle;
use App\Models\Producto;
use Livewire\Component;

class ReporteProductoClientes extends Component
{

    public $productos;
    public $clientes_resultado = [];

    public function mount(){
        $this->productos = Producto::with([
            'corte',
            'productoEmpaque',
        ])->get()->toArray();
    }

    function buscarClientes($dias, $producto_id){

        $start = now()->subDays($dias)->startOfDay();
        
        $this->clientes_resultado = CotizacionDetalle::where('producto_id', $producto_id)
        ->where('created_at', '>=', $start)
        ->where('peso_real', '!=', null)
        ->with([
            'cotizacione.cliente',
        ])->get()->toArray();
    }

    public function render()
    {
        return view('livewire.reportes.reporte-producto-clientes.reporte-producto-clientes');
    }
}
