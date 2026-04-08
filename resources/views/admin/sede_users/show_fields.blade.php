<div class='col-sm-3'>
    {!! Form::label('user', 'User:') !!}
    <p>{{ $sedeUser->user->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('sede', 'Sede:') !!}
    <p>{{ $sedeUser->sede->name }}</p>
</div>





<!-- Fecha Inicio Field -->
<div class="col-sm-3">
    {!! Form::label('fecha_inicio', 'Fecha Inicio:') !!}
    <p>{{ $sedeUser->fecha_inicio }}</p>
</div>

<!-- Fecha Fin Field -->
<div class="col-sm-3">
    {!! Form::label('fecha_fin', 'Fecha Fin:') !!}
    <p>{{ $sedeUser->fecha_fin }}</p>
</div>

