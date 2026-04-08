<?php

namespace App\Livewire\Reportes\ReporteVentasMes;

use Livewire\Component;
use App\Models\Cotizacione;
use App\Models\FacturaElectronica;
use App\Models\Pago;
use App\Models\Sede;

class ReportesVentasMes extends Component
{

    public $sin_factura;
    public $cobros;
    public $facturado;
    public $sedes;

    public function mount()
    {
        $fecha_inicio = today()->startOfMonth();
        $fecha_fin = now();
        $this->getDatos($fecha_inicio, $fecha_fin);
    }

    public function getDatos($fecha_inicio, $fecha_fin, $sede_id = null)
    {

        $this->sedes = Sede::get()->toArray();

        if ($sede_id == null) {
            $sedes = Sede::get()->pluck('id')->toArray();
        } else {
            $sedes = [$sede_id];
        }

        $this->sin_factura = Cotizacione::
            where('venta_statu_id', '>=', 5)
            ->where('facturar', 'NO')
            ->whereBetween('confirmated_at', [$fecha_inicio, $fecha_fin])
            ->whereIn('sede_id', $sedes)
            ->groupBy('fecha')
            ->selectRaw(
                'DATE(confirmated_at) as fecha,
            sum(total_real) as total'
            )
            ->get()
            ->toArray();

        // $cotizaciones =Cotizacione::
        // where('venta_statu_id', '>=', 5)
        // ->whereBetween('created_at', [$fecha_inicio, $fecha_fin])
        // ->whereIn('sede_id', $sedes)->pluck('id')->toArray();

        // $this->cobros = Pago::
        // whereIn('cotizacione_id', $cotizaciones )
        // ->groupBy('fecha')
        // ->selectRaw(
        //     'DATE(created_at) as fecha,
        //     sum(valor) as total'
        // )
        // ->get()
        // ->toArray();

        // $this->facturado = Cotizacione::
        // where('venta_statu_id', '>=', 5)
        // ->whereIn('sede_id', $sedes)
        // ->where('facturar', 'SI')
        // ->whereBetween('created_at', [$fecha_inicio, $fecha_fin])
        // ->groupBy('fecha')
        // ->selectRaw(
        //     'DATE(created_at) as fecha,
        //     sum(total_real) as total'
        // )
        // ->get()
        // ->toArray();

        $this->facturado = Cotizacione::
        where('facturar', 'SI')
        // ->where('venta_statu_id', '>=', 5)
        ->whereBetween('invoiced_at', [$fecha_inicio, $fecha_fin])
        ->whereIn('sede_id', $sedes)
        ->groupBy('fecha')
        ->selectRaw(
            'DATE(invoiced_at) as fecha,
        sum(total_real) as total'
        )
        ->get()
        ->toArray();
}

    public function exportarReporte($fecha_inicio, $fecha_fin, $sede_id = null)
    {
        $fecha_fin_query = \Carbon\Carbon::parse($fecha_fin)->addDay()->format('Y-m-d');

        $this->getDatos($fecha_inicio, $fecha_fin_query, $sede_id);

        $dates = [];
        $start = \Carbon\Carbon::parse($fecha_inicio);
        $end = \Carbon\Carbon::parse($fecha_fin);

        for ($date = $start; $date->lte($end); $date->addDay()) {
            $dates[] = $date->format('Y-m-d');
        }

        $sedeName = $sede_id ? Sede::find($sede_id)->name ?? 'Sede Eliminada' : 'TODAS LAS SEDES';

        $logoPath = public_path('assets/img/logo_frescarne.png');
        $logoBase64 = '';
        if (file_exists($logoPath)) {
            $logoData = file_get_contents($logoPath);
            $logoBase64 = 'data:image/png;base64,' . base64_encode($logoData);
        }

        $data = [
            'sin_factura' => collect($this->sin_factura),
            'facturado' => collect($this->facturado),
            'dates' => $dates,
            'sede' => $sedeName,
            'logoBase64' => $logoBase64,
            'rango' => \Carbon\Carbon::parse($fecha_inicio)->format('d/m/Y') . ' al ' . \Carbon\Carbon::parse($fecha_fin)->format('d/m/Y')
        ];

        $pdf = \PDF::loadView('livewire.reportes.reporte-ventas-mes.pdf', $data);
        $pdf->setOption('enable-local-file-access', true);
        // $pdf->setOrientation('landscape');

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'Reporte-Ventas-Mes.pdf');
    }

    public function render()
    {
        return view('livewire.reportes.reporte-ventas-mes.reportes-ventas-mes');
    }
}
