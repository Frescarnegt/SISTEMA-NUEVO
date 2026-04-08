<?php

namespace App\Livewire\Cotizaciones\CotizacionPago;

use Livewire\Component;
use App\Models\PagoTipo;
use App\Models\Cotizacione;

class CotizacionPago extends Component
{

    public $cotizaciones;
    public $metodos;

    public function mount()
    {
        $this->getDatos();
    }

    public function getDatos()
    {
        $this->cotizaciones = Cotizacione::with([
            'sede',
            'user',
            'cotizacionDetalles',
            'cotizacionDetalles.producto',
            'cotizacionDetalles.producto.corte',
            'cotizacionDetalles.producto.productoEmpaque',
            'cotizacionDetalles.producto.productoPresentacione',
            'cotizacionDetalles.cotizacionDetalleProducciones',
            'cliente',
            'cliente.clienteTelefonos',
            'cliente.clienteDirecciones',
            'ventaStatu',
            'ventaTipo',
            'pagos',
            'pagos.pagoTipo',
            'facturaElectronicas',
        ])
            ->where('venta_statu_id', '>=', 5) // Cotizaciones Con peso REAL AGREGADO   
            ->where('venta_statu_id', '<=', 9) // Cotizaciones ENTREGADAS pendientes de pago
            // ->where('deleted_at', null) // Cotizaciones NO eliminadas
            ->get()
            ->toArray();

        $this->metodos = PagoTipo::get()->toArray();
    }

    public function registrarPago($cotizacion_selected_id, $valor, $metodo_id, $confirmacion_neolink, $confirmacion_transferencia, $numero_cheque)
    {
        $cotizacion = Cotizacione::find($cotizacion_selected_id);
        $cotizacion->pagos()->create([
            'user_id' => auth()->user()->id,
            'cliente_id' => $cotizacion->cliente_id,
            'pago_tipo_id' => $metodo_id,
            'venta_id' => null,
            'valor' => $valor,
            'is_legacy' => 'NO',
            'confirmacion_neolink' => $confirmacion_neolink,
            'confirmacion_transferencia' => $confirmacion_transferencia,
            'numero_cheque' => $numero_cheque,
        ]);

        if (round($cotizacion->pagos()->sum('valor'), 2) >= round($cotizacion->total_real, 2)) {
            $cotizacion->venta_statu_id = 10; // Cotización PAGADA
            $cotizacion->save();
        }

        $this->getDatos();
    }

    public function render()
    {
        return view('livewire.cotizaciones.cotizacion-pago.cotizacion-pago');
    }
}
