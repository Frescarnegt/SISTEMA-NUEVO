<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cliente {{ $cotizaciones[0]['cliente_id'] }}</title>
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
                    ESTADO DE CUENTA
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
            <td style="width: 20% ">
                NOMBRE DE CLIENTE:
            </td>
            <td style="width: 80%">
                {{ \App\Models\Cliente::find($cotizaciones[0]['cliente_id'])->name }}
            </td>
        </tr>

        <tr>
            <td style="width: 20% ">
                NIT:
            </td>
            <td style="width: 80%">
                {{ \App\Models\Cliente::find($cotizaciones[0]['cliente_id'])->nit }}
            </td>
        </tr>
    </table>

    {{-- detalle de la comanda --}}

    <table class="table table-bordered" style="width: 100%; margin-bottom: 20px;">
        <tr style="background-color: rgb(132,183,3); color: white;">
            <th style="width: 2%" class="text-center"></th>
            <th style="width: 2%" class="text-center">FECHA</th>
            <th style="width: 3%" class="text-center">COTIZACIÓN</th>
            <th style="width: 24%" class="text-center">No. FEL</th>
            <th style="width: 12%" class="text-center">SERIE FEL</th>
            <th style="width: 14%" class="text-center">TOTAL</th>
            <th style="width: 14%" class="text-center">ABONOS</th>
            <th style="width: 14%" class="text-center">SALDO</th>
            <th style="width: 20%" class="text-center">DIAS DE CREDITO</th>
        </tr>

        @php
            $total = 0;
            $abonado = 0;
        @endphp

        @foreach ($cotizaciones as $item)
            <tr >
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">{{ $item['fecha'] }}</td>
                <td class="text-center">{{ $item['id'] }}</td>
                <td class="text-center">{{ $item['numero'] }}</td>
                <td class="text-center">{{ $item['serie'] }}</td>
                <td class="text-right">Q. {{ $item['total_real'] }}</td>
                <td class="text-right">Q. {{ $item['abonado'] }}</td>
                <td class="text-right">Q. {{ $item['saldo'] }}</td>
                <td class="text-center">{{ $item['dias_credito'] }}</td>
            </tr>

            @php
                $total = $total + floatval(str_replace(',', '', $item['total_real']));
                $abonado = $abonado + floatval(str_replace(',', '', $item['abonado']));
            @endphp
            
        @endforeach
        <tfoot>
            <tr>
                <th colspan="5" >Total</th>
                <th class="text-right ">Q. {{ number_format($total,2) }}</th>
                <th class="text-right ">Q. {{ number_format($abonado,2) }}</th>
                <th class="text-right">Q. {{ number_format($total - $abonado,2) }}</th>
                <th colspan=""></th>
            </tr>
        </tfoot>
    </table>


    <div class="footer">
        <div>
            <p>
                Gracias por su preferencia!
            </p>
        </div>
    </div>
</body>
</html>
