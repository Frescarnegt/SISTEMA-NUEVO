<?php

namespace App\Livewire\Reportes\ReporteProductos;

use App\Models\CotizacionDetalle;
use App\Models\Sede;
use Livewire\Component;
use App\Models\Cotizacione;

class ReportesReporteProductos extends Component
{

    public $sedes;
    public $productos;
    public $resumen_proteinas;
    public $fecha_inicio;
    public $fecha_fin;
    public $sede_id;

    public function mount()
    {
        $this->fecha_inicio = today()->startOfMonth()->format('Y-m-d');
        $this->fecha_fin = now()->format('Y-m-d');
        $this->getDatos($this->fecha_inicio, $this->fecha_fin);

    }

    public function getDatos($fecha_inicio, $fecha_fin, $sede_id = null, $n_productos = 10, $order_by = 'peso_total')
    {
        $this->sedes = Sede::get()->toArray();

        if ($sede_id == null) {
            $sedes = Sede::get()->pluck('id')->toArray();
        } else {
            $sedes = [$sede_id];
        }

        $cotizaciones_id = Cotizacione::
        where('venta_statu_id', '>=', 5)
        ->where('facturar', 'NO')
        ->whereBetween('confirmated_at', [$fecha_inicio, $fecha_fin])
        ->whereIn('sede_id', $sedes)
        ->get()
        ->pluck('id')
        ->toArray();

        $cotizaciones_facturadas_id = Cotizacione::
        where('venta_statu_id', '>=', 5)
        ->where('facturar', 'SI')
        ->whereBetween('invoiced_at', [$fecha_inicio, $fecha_fin])
        ->whereIn('sede_id', $sedes)
        ->get()
        ->pluck('id')
        ->toArray();

        // unir los dos arrays de cotizaciones
        $cotizaciones_id = array_merge($cotizaciones_id, $cotizaciones_facturadas_id);

        $this->productos = CotizacionDetalle::
            whereIn('cotizacione_id', $cotizaciones_id)
            ->groupBy('producto_id')
            ->selectRaw(
                'producto_id,
            sum(peso_real) as peso_total,
            sum(peso_real * precio) as total'
            )
            ->orderBy($order_by, 'DESC')
            ->with(['producto', 'producto.corte', 'producto.productoEmpaque', 'producto.productoPresentacione'])
            ->limit($n_productos)
            ->get()
            ->toArray();

        // Resumen por Proteína (Categoría de Corte)
        $this->resumen_proteinas = CotizacionDetalle::query()
            ->join('productos', 'cotizacion_detalles.producto_id', '=', 'productos.id')
            ->join('cortes', 'productos.corte_id', '=', 'cortes.id')
            ->join('corte_categorias', 'cortes.corte_categoria_id', '=', 'corte_categorias.id')
            ->whereIn('cotizacion_detalles.cotizacione_id', $cotizaciones_id)
            ->groupBy('corte_categorias.name')
            ->selectRaw('
                corte_categorias.name as categoria,
                sum(cotizacion_detalles.peso_real) as libras_vendidas,
                sum(cotizacion_detalles.peso_real * cotizacion_detalles.precio) as total_vendido
            ')
            ->get()
            ->toArray();
    }

    public function exportPdf()
    {
        $fecha_reporte = now()->format('d/m/Y H:i');

        $pdf = \Barryvdh\Snappy\Facades\SnappyPdf::loadView('livewire.reportes.reporte-productos.pdf', [
            'productos' => $this->productos,
            'resumen_proteinas' => $this->resumen_proteinas,
            'fecha_inicio' => $this->fecha_inicio,
            'fecha_fin' => $this->fecha_fin,
            'fecha_reporte' => $fecha_reporte
        ])
        // ->setPaper('carta')
        // ->setOrientation('portrait')
        ->setOption('enable-local-file-access', true)
        ->setOption('footer-right', 'Page [page] of [toPage]')
        ->setOption('footer-font-size', 8);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'reporte_productos_' . now()->format('YmdHis') . '.pdf');
    }

    public function render()
    {
        return view('livewire.reportes.reporte-productos.reportes-reporte-productos');
    }
}
