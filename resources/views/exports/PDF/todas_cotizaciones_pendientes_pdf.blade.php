<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cliente {{ $title }}</title>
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
                    CUENTAS POR COBRAR
                </h2>
                <h4 class="text-center">
                    {{ config('app.name') }}
                </h4>   
            </td>
        </tr>
    </table>
    
    {{-- datos del cliente --}}
    <table style="width: 100%; margin-bottom: 20px;">
        <tr>
            <td style="width: 80%">
                AL {{ \Carbon\Carbon::now()->format('d/m/Y') }}
            </td>
        </tr>
    </table>

    {{-- detalle de la comanda --}}

    <table class="table table-bordered" style="width: 100%; margin-bottom: 20px;">
        <tr style="background-color: rgb(132,183,3); color: white;">
            <th  class="px-1 text-center"></th>
            <th  class="px-1 text-center">Cliente</th>
            <th  class="px-1 text-center">COT</th>
            <th  class="px-1 text-center">Fecha</th>
            <th  class="px-1 text-center">Dias de Crédito</th>
            <th  class="px-1 text-center">Transcurridos</th>
            <th  class="px-1 text-center">Vencimiento</th>
            <th  class="px-1 text-center">Factura / Serie</th>
            <th  class="px-1 text-center">Total</th>
            <th  class="px-1 text-center">Pagado</th>
            <th  class="px-1 text-center">Detalle</th>
            <th  class="px-1 text-center">Saldo</th>
        </tr>

        @php
            $total = 0;
            $abonado = 0;
        @endphp

        @foreach ($cotizaciones as $item)
            <tr class=" {{ $loop->iteration % 2 == 0 ? 'bg-light' : '' }}">
                <td>
                    {{ $loop->iteration }}
                </td>
                <td  class="" >
                    <span >{{ $item['cliente']['name'] }}</span>
                </td>
                <td  class=" text-center "  >
                    <span >{{ $item['id'] }}</span>
                </td>
                <td  class=""  >
                    <span >
                        {{ \Carbon\Carbon::parse($item['completed_at'] ?? $item['updated_at'])->format('d/m/Y') }}
                    </span>
                </td>
                <td  class=" text-center" >
                    <span >{{ $item['dias_credito'] }}</span>
                </td>
                <td  class=" text-center" >
                    <span >{{ $item['dias_cotizacion'] }}</span>
                </td>
                <td  class="" >
                    <span >{{ \Carbon\Carbon::parse($item['created_at'])->addDays($item['dias_credito'])->format('d/m/Y') }}</span>
                </td>
                <td  class="" >
                    @if($item['facturar'] == 'SI')
                        <span >{{ $item['numero'] ?? 'NA'  }}</span>
                        <span >{{ $item['serie'] ?? 'NA' }}</span>
                    @else
                        <span >Sin factura</span>
                    @endif
                </td>
                <td  class=" text-end" >
                    <span >Q.{{$item['total_real'] }}</span>
                </td>
                <td class=" text-end"  >
                    <span >Q.{{ $item['pagado'] }}</span>
                </td>
                <td  class="" >
                    @foreach ($item['pagos'] as $pago)
                        <div class="border-bottom">
                            <span >Q.{{ $pago['valor'] }}</span>
                            <span >{{ $pago['pago_tipo']['name'] }}</span>
                        </div>
                    @endforeach
                </td>
                <td class=" text-end" >
                    <span >Q.{{ number_format($item['saldo1'],2) }}</span>
                </td>
            </tr>

            @php
                $total = $total + floatval(str_replace(',', '', $item['total_real']));
                $abonado = $abonado + floatval(str_replace(',', '', $item['abonado']));
            @endphp
            
        @endforeach
        <tfoot>
            <tr>
                <th colspan="8" >Total</th>
                <th class="text-right ">Q. {{ number_format($total,2) }}</th>
                <th class="text-right ">Q. {{ number_format($abonado,2) }}</th>
                <th colspan=""></th>
                <th class="text-right">Q. {{ number_format($total - $abonado,2) }}</th>
            </tr>
        </tfoot>
    </table>


    <div class="footer">
        <div>
            <p>
                Excelencia en el servicio al cliente
            </p>
        </div>
    </div>
</body>
</html>
