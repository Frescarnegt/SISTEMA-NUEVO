<!DOCTYPE html>
<html lang="es">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">
        <title>Document</title>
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
                <td style="width: 50%;" class="text-center">
                    <h2 class="">
                        <p style="text-align: center;">{{ $titulo }} Entre Sedes  {{ $sedeTraslado->id }}</p>    
                    </h2>
                </td>
            </tr>
        </table>
        
        <p><strong>Sede envía:</strong> {{ $sedeTraslado->sedeEnvia->name }}</p>
        <p><strong>Sede recibe:</strong> {{ $sedeTraslado->sedeRecibe->name }}</p>
        <p><strong>Piloto Asignado:</strong> {{ $sedeTraslado->user_repartidor_id ? $sedeTraslado->userRepartidor->name : 'No Asignado' }}</p>

        <table style="width: 100%; border-collapse: collapse;" border="1">
            <thead>
                @php
                    $color = 'rgb(27, 112, 248)';

                    if($titulo == 'Comanda'){
                        $color = 'rgb(248, 27, 27)';
                    }
                @endphp
                <tr style="background-color: {{ $color }}; color: white;">
                    <th style="padding: 8px; text-align: center;">No.</th>
                    <th style="padding: 8px; text-align: center;">Producto</th>
                    <th style="padding: 8px; text-align: center;">Libras</th>
                    @if($titulo === 'Comanda')
                        <th style="padding: 8px; text-align: center;">Libras Reales</th>
                    @else
                        <th style="padding: 8px; text-align: center;">Libras Recibidas</th>
                    @endif
                </tr>
            </thead>
            <tbody>
                @foreach($sedeTraslado->sedeTrasladoDetalles as $detalle)
                    <tr>
                        <td style="padding: 8px; text-align: center;">{{ $loop->iteration }}</td>
                        <td style="padding: 8px;">
                            {{ $detalle->producto->id }} - {{ $detalle->producto->corte->name }} - {{ $detalle->producto->productoPresentacione->name }} - {{ $detalle->producto->productoEmpaque->name }}
                        </td>
                        @if($titulo === 'Comanda')
                            <td style="padding: 8px; text-align: center;">{{ number_format($detalle->peso, 2) }}</td>
                        @else
                            <td style="padding: 8px; text-align: center;">{{ number_format($detalle->peso_real, 2) }}</td>
                        @endif
                        <td style="padding: 8px; text-align: center;"> {{ $detalle->peso_recibido != null ?number_format( $detalle->peso_recibido , 2) : '               ' }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="2" style="padding: 8px; text-align: right;">Total Libras:</th>
                    <th style="padding: 8px; text-align: center;">
                        @if($titulo === 'Comanda')
                            {{ number_format($sedeTraslado->sedeTrasladoDetalles->sum('peso'), 2) }}
                        @else
                            {{ number_format($sedeTraslado->sedeTrasladoDetalles->sum('peso_real'), 2) }}
                        @endif
                    </th>
                    <th>
                        {{ $sedeTraslado->fecha_recibido != null ? number_format($sedeTraslado->sedeTrasladoDetalles->sum('peso_recibido'), 2) : '     ' }}
                    </th>
                </tr>
            </tfoot>
        </table>
        
        <br><br><br><br><br><br>

        <table style="width: 100%; border-collapse: collapse;">
            <tr>
                <td style="width: 50%; padding-top: 40px; text-align: center;">
                    ____________________________________________________<br>
                    Fecha
                </td>
                <td style="width: 50%; padding-top: 40px; text-align: center;">
                    ____________________________________________________<br>
                    @if($titulo === 'Comanda')
                        Firma Carnicero
                    @else
                        Firma Receptor
                    @endif
                </td>
            </tr>
        </table>


    </body>
</html>