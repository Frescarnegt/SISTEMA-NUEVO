<table>
    <thead>
    <tr>
        <th>ID</th>
        <th>NAME</th>
        <th>NIT</th>
        <th>DPI</th>
        <th>NOMBRE A FACTURAR</th>
        <th>LIMITE CREDITO</th>
        <th>DIAS CREDITO</th>
    </tr>
    </thead>
    <tbody>
    @foreach($clientes as $cliente)
        <tr>
            <td>{{ $cliente->id }}</td>
            <td>{{ $cliente->name }}</td>
            <td>{{ $cliente->nit }}</td>
            <td>{{ $cliente->dpi }}</td>
            <td>{{ $cliente->nombre_a_facturar }}</td>
            <td>{{ $cliente->limite_credito }}</td>
            <td>{{ $cliente->dias_credito }}</td>
        </tr>
    @endforeach
    </tbody>
    {{-- <tfoot>
        
    </tfoot> --}}
</table>