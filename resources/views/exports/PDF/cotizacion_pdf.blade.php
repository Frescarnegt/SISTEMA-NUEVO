<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cotización {{ $cotizacion->id }}</title>
    @include('exports.PDF.styles')
</head>
<body>
    
    {{-- logo y titulo --}}
    <table style="width: 100%; margin-bottom: 20px;">
        <tr>
            <td style="width: 5%;" >
                <div class="navbar-brand">
                    <img src="{{ asset('assets/img/logo_frescarne.png') }}" alt="Logo Frescarne" >
                </div>
            </td>
            <td style="width: 50%;">
                <h2 class="text-center">
                    COTIZACIÓN No. {{ $cotizacion->id }}
                </h2>
            </td>
        </tr>
    </table>
    
    {{-- datos del cliente --}}
    <table style="width: 100%; margin-bottom: 20px;">
        <tr>
            <td style="width: 20% ">
                NOMBRE DE CLIENTE:
            </td>
            <td style="width: 80%">
                {{ $cotizacion->cliente->name }}
            </td>
        </tr>

        <tr>
            <td style="width: 20% ">
                DIRECCIÓN DE ENTREGA:
            </td>
            <td style="width: 80%">
                {{ $cotizacion->direccion_entrega }}
            </td>
        </tr>

        <tr>
            <td style="width: 20% ">
                FECHA DE ENTREGA: 
            </td>
            <td style="width: 80%">
                {{-- español date format --}}
                {{ $cotizacion->day_delivery_at->locale('es-ES')->isoFormat('dddd D/M/YYYY') }}
            </td>
        </tr>

        <tr>
            <td style="width: 20% ">
                HORA ENTREGA:
            </td>
            <td style="width: 80%">
                {{ $cotizacion->hour_delivery }}
            </td>
        </tr>

        <tr>
            <td style="width: 20% ">
                FORMA DE PAGO:
            </td>
            <td style="width: 80%">
                {{ $cotizacion->forma_pago }}
            </td>
        </tr>

        @if($cotizacion->facturar == 'SI')
            <tr>
                <td style="width: 20% ">
                    FACTURAR A: 
                </td>
                <td style="width: 80%">
                    {{ $cotizacion->cliente->nombre_a_facturar }}
                </td>
            </tr>

            <tr>
                <td style="width: 20% ">
                    NIT: 
                </td>
                <td style="width: 80%">
                    {{ $cotizacion->cliente->nit }}
                </td>
            </tr>
        @endif
        
        <tr>
            <td style="width: 20% ">
                TELÉFONO: 
            </td>
            <td style="width: 80%">
                {{ $cotizacion->cliente->clienteTelefonos->first()->numero ?? 'No tiene' }}
            </td>
        </tr>
        

    </table>

    @php
        $total_real = 0;
    @endphp

    @if($cotizacion->cotizacionDetalles->count() > 0)
        {{-- detalle de la comanda --}}
        <table class="table table-bordered" style="width: 100%; margin-bottom: 20px;">
            <tr style="background-color: rgb(132,183,3); color: white;">
                <th style="width: 2%" class="text-center">No.</th>
                <th style="width: 3%" class="text-center">COD</th>
                <th style="width: 24%" class="text-center">Producto</th>
                <th style="width: 12%" class="text-center">Presentación</th>
                <th style="width: 14%" class="text-center">Lbs Solicitadas</th>
                <th style="width: 14%" class="text-center">Lbs Reales</th>
                <th style="width: 14%" class="text-center">Precio / Lb.</th>
                <th style="width: 20%" class="text-center">SUBTOTAL</th>
            </tr>
        
            @foreach ($cotizacion->cotizacionDetalles as $item)
                <tr >
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ str_pad($item->producto->id, 3, '0', STR_PAD_LEFT) }}</td>
                    <td><b>{{ $item->producto->corte->name }}</b></td>
                    <td >{{ $item->producto->productoPresentacione->abreviatura }}-{{ $item->producto->productoEmpaque->abreviatura }}</td>
                    <td class="text-right">{{ $item->peso_solicitado }}</td>
                    <td class="text-right">
                        @if(config('services.contizacion_manual') == 'NO')
                            {{ $item->cotizacionDetalleProducciones->sum('peso') }}
                        @else
                            {{ $item->peso_real}}
                        @endif
                    </td>

                    <td class="text-right">{{ $item->precio }}</td>
                    <td class="text-right" >
                        <b>
                            @if(config('services.contizacion_manual') == 'NO')
                                {{ number_format($item->precio * ($item->cotizacionDetalleProducciones->sum('peso') == 0 ? $item->peso_solicitado : $item->cotizacionDetalleProducciones->sum('peso')), 2) }}
                            @else                        
                                {{ number_format($item->precio * ($item->peso_real == 0 ? $item->peso_solicitado : $item->peso_real), 2) }}
                            @endif
                        </b>
                    </td>
                </tr>

                @php
                    if(config('services.contizacion_manual') == 'NO'){
                        $total_real += $item->precio * ($item->cotizacionDetalleProducciones->sum('peso') == 0 ? $item->peso_solicitado : $item->cotizacionDetalleProducciones->sum('peso'));
                    }else{
                        $total_real += $item->precio * ($item->peso_real == 0 ? $item->peso_solicitado : $item->peso_real);
                    }
                @endphp
            @endforeach

        
        
            @if($total_real > 0)
                <tr style="background-color: rgb(132,183,3); color: white;">
                    <th colspan="7" style="padding-top: 0px !important; padding-bottom: 0px; !important">
                        <h5  class="text-right">
                            TOTAL REAL
                        </h5>
                    </th>
                    <th style="padding-top: 0px !important; padding-bottom: 0px; !important">
                        <h5 class="text-right">
                            GTQ. {{ number_format($total_real, 2) }}
                        </h5>
                    </th>
                </tr>
            @else
                <tr style="background-color: rgb(132,183,3); color: white;">
                    <th colspan="7" style="padding-top: 0px !important; padding-bottom: 0px; !important">
                        <h5  class="text-right">
                            TOTAL SOLICITADO
                        </h5>
                    </th>
                    <th style="padding-top: 0px !important; padding-bottom: 0px; !important">
                        <h5 class="text-right">
                            GTQ. {{ number_format($cotizacion->total_solicitado, 2) }}
                        </h5>
                    </th>
                </tr>
            @endif
        </table>
    @endif

    @php
        $total_real2 = 0;
    @endphp

    @if($cotizacion->cotizacionAdicionalDetalles->count() > 0)
        {{-- detalle Adicionales --}}
        <table class="table table-bordered" style="width: 100%; margin-bottom: 20px;">
            <tr style="background-color: rgb(132,183,3); color: white;">
                <th style="width: 2%" class="text-center">No.</th>
                <th style="width: 3%" class="text-center">COD</th>
                <th style="width: 24%" class="text-center">Producto</th>
                <th style="width: 12%" class="text-center">cantidad</th>
                <th style="width: 14%" class="text-center">Precio</th>
                <th style="width: 20%" class="text-center">SUBTOTAL</th>
            </tr>
            

            @foreach ($cotizacion->cotizacionAdicionalDetalles as $item)
                <tr >
                    <td class="text-center">{{ $loop->iteration }}</td>
                    <td class="text-center">{{ str_pad($item->adicionalProducto->id, 2, '0', STR_PAD_LEFT) }}</td>
                    <td><b>{{ $item->adicionalProducto->name }}</b></td>
                    <td class="text-right">{{ $item->cantidad }}</td>
                    <td class="text-right">{{ $item->precio }}</td>
                    <td class="text-right" >
                        <b>
                            {{ number_format($item->precio * $item->cantidad, 2) }}
                        </b>
                    </td>
                </tr>

                @php
                    $total_real2 += $item->precio * $item->cantidad;
                @endphp
            @endforeach
            
            @if($total_real2 > 0)
                <tr style="background-color: rgb(132,183,3); color: white;">
                    <th colspan="5" style="padding-top: 0px !important; padding-bottom: 0px; !important">
                        <h5  class="text-right">
                            TOTAL
                        </h5>
                    </th>
                    <th style="padding-top: 0px !important; padding-bottom: 0px; !important">
                        <h5 class="text-right">
                            GTQ. {{ number_format($total_real2, 2) }}
                        </h5>
                    </th>
                </tr>
            @endif
            
        </table>
    @endif

    <div>
        <h2>
            TOTAL COTIZACIÓN: Q. {{ number_format($total_real + $total_real2,2) }}
        </h2>
    </div>

    <div class="comments " style="margin-bottom: 20px;">
        <div class="field">
            <label>COMENTARIOS:</label>
            <span style=" display: block; height: 100px; " class="p-2">
                {{ $cotizacion->comentarios }}
            </span>
        </div>
    </div>
    
    <div class="footer">
        <div>
            <p>
                Cotización válida por 24 horas, precio y stock pueden variar. <br>
                Posterior a la confirmación de la presente cotización, los pedidos son elaborados en un lapso de 24 a 36 horas. <br>
                Adicional Tiempo de Envio.
            </p>
        </div>
    </div>
</body>
</html>
