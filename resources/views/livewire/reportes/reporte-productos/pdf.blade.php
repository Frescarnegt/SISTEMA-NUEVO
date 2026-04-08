<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Reporte de Productos</title>
    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .table th,
        .table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        .table th {
            background-color: #f2f2f2;
        }

        .text-end {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .title {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 5px;
        }

        .meta {
            font-size: 10px;
            color: #555;
        }

        .summary-text {
            margin-bottom: 10px;
            font-style: italic;
        }
    </style>
</head>

<body>
    <div class="header">
        <img src="{{ public_path('assets/img/logo_frescarne.png') }}" alt="Logo"
            style="max-height: 80px; margin-bottom: 10px;">
        <div class="title">RESUMEN DE VENTAS POR PROTEÍNA</div>
        <div class="meta">
            Desde: {{ \Carbon\Carbon::parse($fecha_inicio)->format('d/m/Y') }}
            Hasta: {{ \Carbon\Carbon::parse($fecha_fin)->format('d/m/Y') }} <br>
            Generado: {{ $fecha_reporte }}
        </div>
    </div>

    <p class="summary-text">Este reporte consolida las ventas totales clasificadas por tipo de proteína, incluyendo
        libras vendidas y monto facturado.</p>

    <!-- Resumen Table -->
    <table class="table">
        <thead>
            <tr>
                <th>Proteína</th>
                <th class="text-end">Libras Vendidas</th>
                <th class="text-end">Total Vendido (Q)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($resumen_proteinas as $r)
                <tr>
                    <td>{{ $r['categoria'] }}</td>
                    <td class="text-end">{{ number_format($r['libras_vendidas'], 2) }}</td>
                    <td class="text-end">Q {{ number_format($r['total_vendido'], 2) }}</td>
                </tr>
            @endforeach
            <tr style="font-weight: bold; background-color: #eee;">
                <td>TOTAL</td>
                <td class="text-end">{{ number_format(collect($resumen_proteinas)->sum('libras_vendidas'), 2) }}</td>
                <td class="text-end">Q {{ number_format(collect($resumen_proteinas)->sum('total_vendido'), 2) }}</td>
            </tr>
        </tbody>
    </table>

    <br>
    <br>

    <div class="header">
        <div class="title">REPORTE MEJORES PRODUCTOS</div>
    </div>

    <!-- Details Table -->
    <table class="table">
        <thead>
            <tr>
                <th>Id Producto</th>
                <th>Nombre Producto</th>
                <th>Nombre Empaque</th>
                <th class="text-end">LBs</th>
                <th class="text-end">VENDIDO</th>
            </tr>
        </thead>
        <tbody>
            @foreach($productos as $producto)
                <tr>
                    <td>{{ $producto['producto_id'] }}</td>
                    <td>{{ $producto['producto']['corte']['name'] }}</td>
                    <td>{{ $producto['producto']['producto_empaque']['name'] }}</td>
                    <td class="text-end">{{ number_format($producto['peso_total'], 2) }}</td>
                    <td class="text-end">Q {{ number_format($producto['total'], 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</body>

</html>