<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CIERRE DIARIO</title>
    @include('exports.PDF.styles')
</head>
<body>

    {{-- logo y titulo --}}
    <table style="width: 100%; margin-bottom: 5px;">
        <tr>
            <td style="width: 5%;">
                <div class="navbar-brand">
                    <img src="{{ asset('assets/img/logo_frescarne.png') }}" alt="Logo Frescarne" >
                </div>
            </td>
            <td style="width: 50%;">
                <h2 class="text-center">
                    CIERRE DIARIO {{ Carbon\Carbon::parse($fecha)->format('d/m/Y') }}
                </h2>
            </td>
        </tr>
    </table>
    
    <div style="text-align: center; margin-top: 10px;">
        <h3>RESUMEN</h3>
    </div>

    <div style="text-align: center; margin-top: 10px;">
        <h4>COBROS DE CUENTA POR COBRAR</h4>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr style="background-color:orange ">
                <th>TIPO PAGO</th>
                <th>TOTAL</th>
            </tr>
        </thead>
        <tbody>
            @php
                $i = 0;
            @endphp
            @foreach ($pago_tipos as $tipo_pago)
                @if(collect($pagos_credito)->where('pago_tipo_id', $tipo_pago['id'])->count() == 0)
                    @continue
                @endif
                @php
                    $i++;
                @endphp
                <tr class="{{ $i % 2 != 0 ? 'bg-light' : '' }}">
                    <td> {{ $tipo_pago['name'] }} </td>
                    <td style="text-align: end;">Q. {{ number_format(collect($pagos_credito)->where('pago_tipo_id', $tipo_pago['id'])->sum('valor'),2) }}</td>
                </tr>
            @endforeach
            <tr style="background-color: lightsalmon">
                <th style="text-align: end"> TOTAL </th>
                <th style="text-align: end;">Q. {{ number_format(collect($pagos_credito)->sum('valor'),2) }}</th>
            </tr>
        </tbody>
    </table>

    @foreach ($pago_tipos as $tipo_pago)
        @if(collect($pagos_credito)->where('pago_tipo_id', $tipo_pago['id'])->count() == 0)
            @continue
        @endif

        <div style="text-align: center; margin-top: 10px;">
            <h4>{{ $tipo_pago['name'] }}</h4>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr style="background-color:orange ">
                    <th>CLIENTE</th>
                    <th>User</th>
                    <th>NO. COT</th>
                    <th>FEL</th>
                    <th>Fecha FEL</th>
                    <th>MONTO</th>
                    @if($tipo_pago['id'] > 1)
                        <th>CONFIRMACIÓN</th>
                    @endif
                    @if ($tipo_pago['id'] > 2 && $tipo_pago['id'] < 6   )
                        <th>BANCO</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @php
                    $i = 0;
                @endphp
                @foreach (collect($pagos_credito)->where('pago_tipo_id', $tipo_pago['id']) as $pago)
                    @php
                        $i++;
                    @endphp
                    <tr class="{{ $i % 2 != 0 ? 'bg-light' : '' }}">
                        <td> {{ $pago['cliente']['name'] ?? 'N/A' }} </td>
                        <td> {{ $pago['user']['name'] ?? 'N/A' }} </td>
                        <td style="text-align: center"> {{ $pago['cotizacione_id'] }} </td>
                        <td style="text-align: center"> {{ count($pago['cotizacion']['factura_electronicas']) > 0 ? $pago['cotizacion']['factura_electronicas'][0]['numero'] . ' - ' .  $pago['cotizacion']['factura_electronicas'][0]['serie'] : 'SIN FEL' }} </td>
                        <td style="text-align: center"> {{ count($pago['cotizacion']['factura_electronicas']) > 0 ? Carbon\Carbon::parse($pago['cotizacion']['factura_electronicas'][0]['created_at'])->format('d/m/Y') : '-' }} </td>
                        <td style="text-align: end;">Q. {{ number_format($pago['valor'],2) }}</td>
                        @if($tipo_pago['id'] > 1)
                            <td style="text-align: end;"> {{ $pago['confirmacion_neolink'] ?? $pago['confirmacion_transferencia'] ?? $pago['numero_cheque'] ?? $pago['numero_retencion'] ?? '' }} </td>
                        @endif
                        @if ($tipo_pago['id'] > 2 && $tipo_pago['id'] < 6   )
                            <td style="text-align: end;"> {{ $pago['nombre_banco'] ?? '' }} </td>
                        @endif
                    </tr>
                @endforeach
                 <tr style="background-color: lightsalmon">
                    <th colspan="5" style="text-align: end"> TOTAL </th>
                    <th colspan="3" style="text-align: end;">Q. {{ number_format(collect($pagos_credito)->where('pago_tipo_id', $tipo_pago['id'])->sum('valor'),2) }}</th>
                </tr>
            </tbody>
        </table>
    @endforeach

    <div style="text-align: center; margin-top: 50px;">
        <h4>COBROS DEL DÍA</h4>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr style="background-color:orange ">
                <th>TIPO PAGO</th>
                <th>TOTAL</th>
            </tr>
        </thead>
        <tbody>
            @php
                $i = 0;
            @endphp
            @foreach ($pago_tipos as $tipo_pago)
                @if(collect($pagos)->where('pago_tipo_id', $tipo_pago['id'])->count() == 0)
                    @continue
                @endif
                @php
                    $i++;
                @endphp
                <tr class="{{ $i % 2 != 0 ? 'bg-light' : '' }}">
                    <td> {{ $tipo_pago['name'] }} </td>
                    <td style="text-align: end;">Q. {{ number_format(collect($pagos)->where('pago_tipo_id', $tipo_pago['id'])->sum('valor'),2) }}</td>
                </tr>
            @endforeach
            <tr style="background-color: lightsalmon">
                <th style="text-align: end"> TOTAL </th>
                <th style="text-align: end;">Q. {{ number_format(collect($pagos)->sum('valor'),2) }}</th>
            </tr>
        </tbody>
    </table>

    <div class="page-break"></div> <!-- Salto de página -->

    @foreach ($sedes as $sede)

        {{-- logo y titulo --}}
        <table style="width: 100%; margin-bottom: 5px;">
            <tr>
                <td style="width: 5%;">
                    <div class="navbar-brand">
                        <img src="{{ asset('assets/img/logo_frescarne.png') }}" alt="Logo Frescarne" >
                    </div>
                </td>
                <td style="width: 50%;">
                    <h2 class="text-center">
                        CIERRE DIARIO {{ Carbon\Carbon::parse($fecha)->format('d/m/Y') }}
                    </h2>
                </td>
            </tr>
        </table>
        
        <div style="text-align: center; margin-top: 10px;">
            <h3>{{ $sede['name'] }}</h3>
        </div>

        @foreach ($pago_tipos as $tipo_pago)

            @if(collect($pagos)->where('pago_tipo_id', $tipo_pago['id'])->where('sede_id',$sede['id'])->count() == 0)
                @continue
            @endif

            <div style="text-align: center; margin-top: 10px;">
                <h4>{{ $tipo_pago['name'] }}</h4>
            </div>
            <table class="table table-bordered">
                <thead>
                    <tr style="background-color:orange ">
                        <th>CLIENTE</th>
                        <th>User</th>
                        <th>NO. COT</th>
                        <th>FEL</th>
                        <th>Fecha FEL</th>
                        <th>MONTO</th>
                        @if($tipo_pago['id'] > 1)
                            <th>CONFIRMACIÓN</th>
                        @endif
                        @if ($tipo_pago['id'] > 2 && $tipo_pago['id'] < 6   )
                            <th>BANCO</th>
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @php
                        $i = 0;
                    @endphp
                    @foreach (collect($pagos)->where('pago_tipo_id', $tipo_pago['id'])->where('sede_id',$sede['id']) as $pago)
                        @php
                            $i++;
                        @endphp
                        <tr class="{{ $i % 2 != 0 ? 'bg-light' : '' }}">
                            <td> {{ $pago['cliente']['name'] }} </td>
                            <td> {{ $pago['user']['name'] }} </td>
                            <td style="text-align: center"> {{ $pago['cotizacione_id'] }} </td>
                            <td style="text-align: center"> 
                                {{ count($pago['cotizacion']['factura_electronicas']) > 0 ? $pago['cotizacion']['factura_electronicas'][0]['numero'] . ' - ' .  $pago['cotizacion']['factura_electronicas'][0]['serie'] : 'SIN FEL' }} </td>
                            <td>
                                {{ count($pago['cotizacion']['factura_electronicas']) > 0 ? Carbon\Carbon::parse($pago['cotizacion']['factura_electronicas'][0]['created_at'])->format('d/m/Y') : '-' }}
                            </td>
                            <td style="text-align: end;">Q. {{ number_format($pago['valor'],2) }}</td>
                            @if($tipo_pago['id'] > 1)
                                <td style="text-align: end;"> {{ $pago['confirmacion_neolink'] ?? $pago['confirmacion_transferencia'] ?? $pago['numero_cheque'] ?? $pago['numero_retencion'] ?? '' }} </td>
                            @endif
                            @if ($tipo_pago['id'] > 2 && $tipo_pago['id'] < 6   )
                                <td style="text-align: end;"> {{ $pago['nombre_banco'] ?? '' }} </td>
                            @endif
                        </tr>
                    @endforeach
                    <tr style="background-color: lightsalmon">
                        <th colspan="5" style="text-align: end"> TOTAL </th>
                        <th colspan="3" style="text-align: end;">Q. {{ number_format(collect($pagos)->where('pago_tipo_id', $tipo_pago['id'])->where('sede_id',$sede['id'])->sum('valor'),2) }}</th>
                    </tr>
                </tbody>
            </table>
        @endforeach

        <div style="text-align: center; margin-top: 10px;">
            <h5>RESUMEN</h5>
        </div>
        
        <table class="table table-bordered">
            <thead>
                <tr style="background-color:orange ">
                    <th>TIPO PAGO</th>
                    <th>TOTAL</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $i=0;
                @endphp
                @foreach ($pago_tipos as $tipo_pago)
                    @php
                        $i++;
                    @endphp
                    <tr class="{{ $i % 2 != 0 ? 'bg-light' : '' }}">
                        <td >{{ $tipo_pago['name'] }}</td>
                        <td style="text-align: end;">Q. {{ number_format(collect($pagos)->where('pago_tipo_id',$tipo_pago['id'])->where('sede_id',$sede['id'])->sum('valor'),2 )}}</td>
                    </tr>
                @endforeach
                <tr style="background-color: lightsalmon">
                    <th style="text-align: end"> TOTAL </th>
                    <th style="text-align: end;">Q. {{ number_format(collect($pagos)->where('sede_id',$sede['id'])->sum('valor'),2) }}</th>
                </tr>
            </tbody>
        </table>

        {{-- <div style="width: 100%; border-top: 1px solid black; margin-top: 10px;"></div> --}}
        @if(!$loop->last)
            <div class="page-break"></div> <!-- Salto de página -->
        @endif
    @endforeach
</body>
</html>
