<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comanda</title>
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
                    COMANDA No. {{ $cotizacion->id }}
                </h2>
            </td>
        </tr>
    </table>
    
    {{-- datos del cliente --}}
    <table style="width: 100%; margin-bottom: 5px; font-size: {{ $font_size }}rem;">
        <tr>
            <td style="width: 20% ">
                FECHA DE ENTREGA:
            </td>
            <td style="width: 90%">
                {{ $cotizacion->day_delivery }} {{ $cotizacion->day_delivery_at ? $cotizacion->day_delivery_at->format('d/m/Y') : 'SIN FECHA' }}
            </td>
        </tr>

        <tr>
            <td style="width: 20% ">
                HORA ENTREGA:
            </td>
            <td style="width: 90%">
                {{ $cotizacion->hour_delivery }}
            </td>
        </tr>

        <tr>
            <td style="width: 20% ">
                COMENTARIOS:
            </td>
            <td style="width: 90%">
                {{ $cotizacion->comentarios }}
            </td>
        </tr>
    </table>

    {{-- detalle de la comanda --}}

    <table class="table table-bordered" style="width: 100%; margin-bottom: 5px; font-size: {{ $font_size }}rem;">
        <tr style="background-color: orangered; color: white;">
            <th style="width: 2%" class="text-center">No.</th>
            <th style="width: 3%" class="text-center">COD</th>
            <th style="width: 24%" class="text-center">PRODUCTO</th>
            <th style="width: 12%" class="text-center">PRESENTACIÓN</th>
            <td style="width: 20%" class="text-center">PESO SOLICITADO</td>
            <td style="width: 20%" class="text-center">PESO REAL</td>
        </tr>
        
        @foreach ($cotizacion->cotizacionDetalles as $item)
            <tr style=" @if($loop->iteration % 2 == 0) background-color: #f2f2f2; @endif ">
                <td class="text-center">{{ $loop->iteration }}</td>
                <td class="text-center">{{ str_pad($item->producto->id, 3, '0', STR_PAD_LEFT) }}</td>
                <td><b>{{ $item->producto->corte->name }}</b></td>
                <td >{{ $item->producto->productoPresentacione->abreviatura }}-{{ $item->producto->productoEmpaque->abreviatura }}</td>
                <td  class="text-center">{{ $item->peso_solicitado }}</td>
                <td  class="text-center"></td>
            </tr>
        @endforeach
    </table>

    <div class="footer">

        <div style="margin-top: 20px;">
            <label>Completa por:</label>
            <span>_______________________________________________________________</span>
        </div>
    </div>
</body>
</html>
