<div class='col-sm-3'>
    {!! Form::label('productoProduccione', 'ProductoProduccione:') !!}
    <p>{{ $cotizacionDetalleProduccione->productoProduccione->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('cotizacionDetalle', 'CotizacionDetalle:') !!}
    <p>{{ $cotizacionDetalleProduccione->cotizacionDetalle->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('cotizacione', 'Cotizacione:') !!}
    <p>{{ $cotizacionDetalleProduccione->cotizacione->name }}</p>
</div>







<!-- Peso Field -->
<div class="col-sm-3">
    {!! Form::label('peso', 'Peso:') !!}
    <p>{{ $cotizacionDetalleProduccione->peso }}</p>
</div>

<!-- Precio Field -->
<div class="col-sm-3">
    {!! Form::label('precio', 'Precio:') !!}
    <p>{{ $cotizacionDetalleProduccione->precio }}</p>
</div>

<!-- Subtotal Field -->
<div class="col-sm-3">
    {!! Form::label('subtotal', 'Subtotal:') !!}
    <p>{{ $cotizacionDetalleProduccione->subtotal }}</p>
</div>

