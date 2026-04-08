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
                {{ today()->addDays(2)->format('d/m/Y') }}
            </td>
        </tr>

        <tr>
            <td style="width: 20% ">
                HORA ENTREGA:
            </td>
            <td style="width: 90%">
                {{ now()->format('H:i') }}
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
    @include('exports.XLSX.cierre_xlsx')

    <div class="footer">
        <div style="margin-top: 20px;">
            <label>Completa por:</label>
            <span>_______________________________________________________________</span>
        </div>
    </div>
</body>
</html>
