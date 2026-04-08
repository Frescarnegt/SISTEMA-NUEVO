<div class='col-sm-3'>
    {!! Form::label('venta', 'Venta:') !!}
    <p>{{ $ventaDetalle->venta->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('productoProduccione', 'ProductoProduccione:') !!}
    <p>{{ $ventaDetalle->productoProduccione->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('producto', 'Producto:') !!}
    <p>{{ $ventaDetalle->producto->name }}</p>
</div>







<!-- Precio Field -->
<div class="col-sm-3">
    {!! Form::label('precio', 'Precio:') !!}
    <p>{{ $ventaDetalle->precio }}</p>
</div>

<!-- Peso Field -->
<div class="col-sm-3">
    {!! Form::label('peso', 'Peso:') !!}
    <p>{{ $ventaDetalle->peso }}</p>
</div>

<!-- Subtotal Field -->
<div class="col-sm-3">
    {!! Form::label('subtotal', 'Subtotal:') !!}
    <p>{{ $ventaDetalle->subtotal }}</p>
</div>

