<?php

namespace App\Livewire\Clientes\Cliente;

use App\Models\Cliente;
use Livewire\Component;

class Show extends Component
{
    public $cliente;

    public function mount($cliente)
    {

        $cliente = Cliente::with([
            'clienteTipo',
            'clienteDirecciones',
            'clienteTelefonos',
            'cotizaciones' => function ($query) {
                $query
                    ->where('venta_statu_id', '<', 10)
                    ->where('venta_statu_id', '>=', 5)
                    ->where('venta_tipo_id', 1);
            },
            'cotizaciones.cotizacionDetalles',
            'cotizaciones.pagos',
            'cotizaciones.ventaStatu',
            'cotizaciones.facturaElectronicas',
            'productoPrecios',
            'productoPrecios.producto',
            'productoPrecios.producto.corte',
            'productoPrecios.producto.productoEmpaque',
        ])
            ->find($cliente->id);

        $compras = $cliente->cotizaciones()
            ->where('venta_statu_id', '>=', 5)
            ->get();

        $this->cliente = $cliente->toArray();
        $this->cliente['total_compras_count'] = $compras->count();
        $this->cliente['total_comprado_amount'] = $compras->sum('total_real');
    }

    public function render()
    {
        return view('livewire.clientes.cliente.show');
    }
}
