<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Reporte de Ventas del Mes</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: right;
        }

        th {
            background-color: #f2f2f2;
            text-align: center;
        }

        .text-left {
            text-align: left;
        }

        .text-center {
            text-align: center;
        }

        h2,
        h4 {
            text-align: center;
            margin: 5px 0;
        }

        .header {
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <div class="header">
        <div style="text-align: center; margin-bottom: 10px;">
            @if($logoBase64)
                <img src="{{ $logoBase64 }}" alt="Logo" style="max-height: 80px;">
            @endif
        </div>
        <h2>Reporte de Ventas del Mes</h2>
        <h4>Sede: {{ $sede }}</h4>
        <h4>Fecha: {{ $rango }}</h4>
    </div>

    <table>
        <thead>
            <tr>
                <th>Fecha</th>
                <th>Ventas SIN FACTURA</th>
                <th>Ventas CON FACTURA</th>
                <th>Ventas TOTALES</th>
            </tr>
        </thead>
        <tbody>
            @php
                $totalSinFactura = 0;
                $totalConFactura = 0;
                $granTotal = 0;
            @endphp
            @foreach($dates as $date)
                @php
                    // Find totals for this date
                    $diaSinFactura = $sin_factura->firstWhere('fecha', $date)['total'] ?? 0;
                    $diaConFactura = $facturado->firstWhere('fecha', $date)['total'] ?? 0;
                    $diaTotal = $diaSinFactura + $diaConFactura;

                    $totalSinFactura += $diaSinFactura;
                    $totalConFactura += $diaConFactura;
                    $granTotal += $diaTotal;
                @endphp
                <tr>
                    <td class="text-center">{{ \Carbon\Carbon::parse($date)->format('d/m/Y') }}</td>
                    <td>Q.{{ number_format($diaSinFactura, 2) }}</td>
                    <td>Q.{{ number_format($diaConFactura, 2) }}</td>
                    <td>Q.{{ number_format($diaTotal, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <th>Total</th>
                <th>Q.{{ number_format($totalSinFactura, 2) }}</th>
                <th>Q.{{ number_format($totalConFactura, 2) }}</th>
                <th>Q.{{ number_format($granTotal, 2) }}</th>
            </tr>
        </tfoot>
    </table>
</body>

</html>