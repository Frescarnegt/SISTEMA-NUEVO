<div class='col-sm-3'>
    {!! Form::label('user', 'User:') !!}
    <p>{{ $trasladoDetalle->user->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('sedeTraslado', 'SedeTraslado:') !!}
    <p>{{ $trasladoDetalle->sedeTraslado->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('productoProduccione', 'ProductoProduccione:') !!}
    <p>{{ $trasladoDetalle->productoProduccione->name }}</p>
</div>

<!-- Comentario Field -->
<div class="col-sm-3">
    {!! Form::label('comentario', 'Comentario:') !!}
    <p>{{ $trasladoDetalle->comentario }}</p>
</div>

<!-- Recibido Field -->
<div class="col-sm-3">
    {!! Form::label('recibido', 'Recibido:') !!}
    <p>{{ $trasladoDetalle->recibido }}</p>
</div>

