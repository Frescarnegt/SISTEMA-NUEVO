<div class='col-sm-3'>
    {!! Form::label('userRepartidor', 'UserRepartidor:') !!}
    <p>{{ $sedeTraslado->userRepartidor->name ?? '' }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('userRecibe', 'UserRecibe:') !!}
    <p>{{ $sedeTraslado->userRecibe->name ?? '' }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('userEnvia', 'UserEnvia:') !!}
    <p>{{ $sedeTraslado->userEnvia->name ?? '' }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('sedeRecibe', 'SedeRecibe:') !!}
    <p>{{ $sedeTraslado->sedeRecibe->name ?? '' }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('sedeEnvia', 'SedeEnvia:') !!}
    <p>{{ $sedeTraslado->sedeEnvia->name ?? '' }}</p>
</div>

<!-- Fecha Field -->
<div class="col-sm-3">
    {!! Form::label('fecha', 'Fecha:') !!}
    <p>{{ $sedeTraslado->fecha }}</p>
</div>

<!-- Status Field -->
<div class="col-sm-3">
    {!! Form::label('status', 'Status:') !!}
    <p>{{ $sedeTraslado->status }}</p>
</div>

<!-- Comentario Envia Field -->
<div class="col-sm-3">
    {!! Form::label('comentario_envia', 'Comentario Envia:') !!}
    <p>{{ $sedeTraslado->comentario_envia }}</p>
</div>

<!-- Comentario Recibe Field -->
<div class="col-sm-3">
    {!! Form::label('comentario_recibe', 'Comentario Recibe:') !!}
    <p>{{ $sedeTraslado->comentario_recibe }}</p>
</div>

<!-- Comentario Repartidor Field -->
<div class="col-sm-3">
    {!! Form::label('comentario_repartidor', 'Comentario Repartidor:') !!}
    <p>{{ $sedeTraslado->comentario_repartidor }}</p>
</div>

<!-- Enviado At Field -->
<div class="col-sm-3">
    {!! Form::label('enviado_at', 'Enviado At:') !!}
    <p>{{ $sedeTraslado->enviado_at }}</p>
</div>

<!-- Recibido At Field -->
<div class="col-sm-3">
    {!! Form::label('recibido_at', 'Recibido At:') !!}
    <p>{{ $sedeTraslado->recibido_at }}</p>
</div>

