<div class='col-sm-3'>
    {!! Form::label('producto', 'Producto:') !!}
    <p>{{ $productoPrecio->producto->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('precioRegla', 'PrecioRegla:') !!}
    <p>{{ $productoPrecio->precioRegla->name }}</p>
</div>





<!-- Precio Field -->
<div class="col-sm-3">
    {!! Form::label('precio', 'Precio:') !!}
    <p>{{ $productoPrecio->precio }}</p>
</div>

