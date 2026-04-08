<table>
    <thead>
    <tr>
        <th>PLU No</th>
        <th>Código del Objeto</th>
        <th>Nombre1</th>
        <th>Precio unitario</th>
        <th>Grupo No</th>
        <th>Etiqueta No</th>
        <th>Código de barras No</th>
        <th>Departamento No</th>
    </tr>
    </thead>
    <tbody>
    @foreach($productos as $producto)
        <tr>
            <td>{{ $producto->id }}</td>
            <td>{{ $producto->id }}</td>  
            <td>{{ $producto->corte->name.'_'.$producto->productoPresentacione->abreviatura .'_'.$producto->productoEmpaque->abreviatura }}</td>
            <td>{{ $producto->productoPrecios->max('precio') }}</td>
            <td>1</td>
            <td>51</td>
            <td>5</td>
            <td>1</td>
        </tr>
    @endforeach
    </tbody>
    
</table>