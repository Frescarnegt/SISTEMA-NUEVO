<?php

namespace App\Livewire\Reportes\ReporteClientes;

use App\Models\Sede;
use Livewire\Component;
use App\Models\Cotizacione;

class ReportesReporteClientes extends Component
{

    public $sedes;
    public $clientes;

    public function mount(){
        $fecha_inicio = today()->startOfMonth();
        $fecha_fin = now();
        $this->getDatos($fecha_inicio, $fecha_fin);
    }

    public function getDatos($fecha_inicio, $fecha_fin, $sede_id = null, $n_clientes = 10){
        $this->sedes = Sede::get()->toArray();

        if($sede_id == null){
            $sedes = Sede::get()->pluck('id')->toArray();
        }else{
            $sedes = [$sede_id];
        }

        $this->clientes = Cotizacione::
        where('venta_statu_id', '>=', 5)
        ->whereBetween('completed_at', [$fecha_inicio, $fecha_fin])
        ->whereIn('sede_id', $sedes)
        ->groupBy('cliente_id', 'sede_id')
        ->selectRaw(
            'sede_id,
            cliente_id,
            sum(total_real) as total'
        )
        ->orderBy('total', 'DESC')
        ->with(['cliente', 'sede'])
        ->limit($n_clientes)
        ->get()
        ->toArray();

        // dd($this->clientes);
    }

    public function render()
    {
        return view('livewire.reportes.reporte-clientes.reportes-reporte-clientes');
    }
}
