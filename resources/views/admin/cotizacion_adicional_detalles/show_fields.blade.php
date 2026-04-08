<div class='col-sm-3'>
    {!! Form::label('cotizacione', 'Cotizacione:') !!}
    <p>{{ $cotizacionAdicionalDetalle->cotizacione->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('adicionalProducto', 'AdicionalProducto:') !!}
    <p>{{ $cotizacionAdicionalDetalle->adicionalProducto->name }}</p>
</div>





<!-- Cantidad Field -->
<div class="col-sm-3">
    {!! Form::label('cantidad', 'Cantidad:') !!}
    <p>{{ $cotizacionAdicionalDetalle->cantidad }}</p>
</div>

<!-- Precio Field -->
<div class="col-sm-3">
    {!! Form::label('precio', 'Precio:') !!}
    <p>{{ $cotizacionAdicionalDetalle->precio }}</p>
</div>

