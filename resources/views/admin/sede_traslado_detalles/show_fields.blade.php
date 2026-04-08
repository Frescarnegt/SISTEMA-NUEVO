<div class='col-sm-3'>
    {!! Form::label('sedeTraslado', 'SedeTraslado:') !!}
    <p>{{ $sedeTrasladoDetalle->sedeTraslado->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('producto', 'Producto:') !!}
    <p>{{ $sedeTrasladoDetalle->producto->name }}</p>
</div>





<!-- Peso Field -->
<div class="col-sm-3">
    {!! Form::label('peso', 'Peso:') !!}
    <p>{{ $sedeTrasladoDetalle->peso }}</p>
</div>

<!-- Peso Real Field -->
<div class="col-sm-3">
    {!! Form::label('peso_real', 'Peso Real:') !!}
    <p>{{ $sedeTrasladoDetalle->peso_real }}</p>
</div>

<!-- Peso Recibido Field -->
<div class="col-sm-3">
    {!! Form::label('peso_recibido', 'Peso Recibido:') !!}
    <p>{{ $sedeTrasladoDetalle->peso_recibido }}</p>
</div>

<!-- Fecha Field -->
<div class="col-sm-3">
    {!! Form::label('fecha', 'Fecha:') !!}
    <p>{{ $sedeTrasladoDetalle->fecha }}</p>
</div>

<!-- Fecha Completado Field -->
<div class="col-sm-3">
    {!! Form::label('fecha_completado', 'Fecha Completado:') !!}
    <p>{{ $sedeTrasladoDetalle->fecha_completado }}</p>
</div>

<!-- Fecha Enviado Field -->
<div class="col-sm-3">
    {!! Form::label('fecha_enviado', 'Fecha Enviado:') !!}
    <p>{{ $sedeTrasladoDetalle->fecha_enviado }}</p>
</div>

<!-- Fecha Recibido Field -->
<div class="col-sm-3">
    {!! Form::label('fecha_recibido', 'Fecha Recibido:') !!}
    <p>{{ $sedeTrasladoDetalle->fecha_recibido }}</p>
</div>

