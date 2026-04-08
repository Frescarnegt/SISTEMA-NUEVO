<!DOCTYPE html>
<html>

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10px;
        }

        th,
        td {
            border: 1px solid black;
            padding: 4px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
    <h2>Reporte de Pagos</h2>
    <p>Fecha de generación: {{ date('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>Id</th>
                <th>Cotización</th>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Valor</th>
                <th>Tipo Pago</th>
                <th>Neolink</th>
                <th>Transferencia</th>
                <th>Cheque</th>
                <th>Banco</th>
                <th>No. Retención</th>
                <th>Usuario</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pagos as $pago)
                <tr>
                    <td>{{ $pago->id }}</td>
                    <td>{{ $pago->cotizacion->id ?? '' }}</td>
                    <td>{{ $pago->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $pago->cliente->name ?? '' }}</td>
                    <td>{{ $pago->valor }}</td>
                    <td>{{ $pago->pagoTipo->name ?? '' }}</td>
                    <td>{{ $pago->confirmacion_neolink }}</td>
                    <td>{{ $pago->confirmacion_transferencia }}</td>
                    <td>{{ $pago->numero_cheque }}</td>
                    <td>{{ $pago->nombre_banco }}</td>
                    <td>{{ $pago->numero_retencion }}</td>
                    <td>{{ $pago->user->name ?? '' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>

</html>