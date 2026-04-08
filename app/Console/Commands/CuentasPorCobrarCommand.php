<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use App\Models\Cotizacione;
use GuzzleHttp\Client;
use Illuminate\Console\Command;

class CuentasPorCobrarCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'cuentas:por_cobrar';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Envia por correo las cuentas por cobrar el primero de cada mes a las 05:00 AM';

    /**
     * Execute the console command.
     */
    public function handle(){
         $cotizaciones = Cotizacione::with([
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
        ->get();

        $cotiOrdenadas = $this->ordenarCotizaciones($cotizaciones);

        $client = new Client();

        $response = $client->post(route('todas.cotizaciones.pendientes.pdf'), [
            'json' => [
                'cotizaciones' => $cotiOrdenadas,
                'guardar' => true,
            ]
        ]);
        
        

        $url = json_decode($response->getBody()->getContents())->url;

    }

    function ordenarCotizaciones($cotizaciones){

        // Recorremos cada cotización
        $cotizaciones = $cotizaciones->map(function ($cotizacion) {
            // Fecha de referencia
            $fecha_cotizacion = $cotizacion->completed_at ?? $cotizacion->updated_at;

            // Inicializaciones
            $cotizacion->selected = false;
            $cotizacion->pagado = collect($cotizacion->pagos)->reduce(function ($acc, $pago) {
                return $acc + floatval($pago->valor);
            }, 0);

            $cotizacion->saldo1 = floatval($cotizacion->total_real) - $cotizacion->pagado;
            $cotizacion->dias_cotizacion = Carbon::now()->diffInDays(Carbon::parse($fecha_cotizacion));

            // Orden por rango
            $ratio = $cotizacion->dias_credito > 0 
                ? $cotizacion->dias_cotizacion / $cotizacion->dias_credito 
                : 0;

            if ($ratio >= 1) {
                $cotizacion->orden = 1;
            } elseif ($ratio >= 0.5) {
                $cotizacion->orden = 2;
            } else {
                $cotizacion->orden = 3;
            }

            // Colores
            $cotizacion->bg_color = match ($cotizacion->orden) {
                1 => 'bg-danger text-black',
                2 => 'bg-warning text-black',
                default => 'bg-success text-black',
            };

            // Factura electrónica

            $facturas_electronicas =  $cotizacion->facturaElectronicas()->get();
            
            $cotizacion->numero = $facturas_electronicas->count() > 0
                ? $facturas_electronicas->first()->numero
                : 'NA';

            $cotizacion->serie = $facturas_electronicas->count() > 0
                ? $facturas_electronicas->first()->serie
                : 'NA';

            // Totales
            $pagos = collect($cotizacion->pagos)->reduce(function ($a, $p) {
                return $a + floatval($p->valor);
            }, 0);

            $cotizacion->fecha = Carbon::parse($cotizacion->created_at)->format('d/m/Y');
            $cotizacion->abonado = number_format($pagos, 2);
            $cotizacion->saldo = number_format(floatval($cotizacion->total_real) - $pagos, 2);
            $cotizacion->total_real = number_format(floatval($cotizacion->total_real), 2);

            return $cotizacion;
        });

        // Filtrar saldo1 > 0
        $cotizaciones = $cotizaciones->filter(fn($c) => $c->saldo1 > 0);

        // Ordenar
        $cotizaciones = $cotizaciones->sort(function ($a, $b) {
            // Primero por orden
            if ($a->orden !== $b->orden) {
                return $a->orden <=> $b->orden;
            }
            // Luego por dias_cotizacion (descendente)
            return $b->dias_cotizacion <=> $a->dias_cotizacion;
        })->values();

        return $cotizaciones;
    }
}
