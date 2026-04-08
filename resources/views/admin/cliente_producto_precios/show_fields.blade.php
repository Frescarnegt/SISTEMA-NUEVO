<div class='col-sm-3'>
    {!! Form::label('producto', 'Producto:') !!}
    <p>{{ $clienteProductoPrecio->producto->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('cliente', 'Cliente:') !!}
    <p>{{ $clienteProductoPrecio->cliente->name }}</p>
</div>





<!-- Price Field -->
<div class="col-sm-3">
    {!! Form::label('price', 'Price:') !!}
    <p>{{ $clienteProductoPrecio->price }}</p>
</div>

