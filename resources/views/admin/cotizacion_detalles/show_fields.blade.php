<div class='col-sm-3'>
    {!! Form::label('productoProduccione', 'ProductoProduccione:') !!}
    <p>{{ $cotizacionDetalle->productoProduccione->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('producto', 'Producto:') !!}
    <p>{{ $cotizacionDetalle->producto->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('cotizacione', 'Cotizacione:') !!}
    <p>{{ $cotizacionDetalle->cotizacione->name }}</p>
</div>







<!-- Precio Field -->
<div class="col-sm-3">
    {!! Form::label('precio', 'Precio:') !!}
    <p>{{ $cotizacionDetalle->precio }}</p>
</div>

<!-- Peso Solicitado Field -->
<div class="col-sm-3">
    {!! Form::label('peso_solicitado', 'Peso Solicitado:') !!}
    <p>{{ $cotizacionDetalle->peso_solicitado }}</p>
</div>

<!-- Subtotal Solicitado Field -->
<div class="col-sm-3">
    {!! Form::label('subtotal_solicitado', 'Subtotal Solicitado:') !!}
    <p>{{ $cotizacionDetalle->subtotal_solicitado }}</p>
</div>

