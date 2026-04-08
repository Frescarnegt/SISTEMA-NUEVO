<div class='col-sm-3'>
    {!! Form::label('cliente', 'Cliente:') !!}
    <p>{{ $clienteHorario->cliente->name }}</p>
</div>



<!-- Dia Field -->
<div class="col-sm-3">
    {!! Form::label('dia', 'Dia:') !!}
    <p>{{ $clienteHorario->dia }}</p>
</div>

<!-- Hora Field -->
<div class="col-sm-3">
    {!! Form::label('hora', 'Hora:') !!}
    <p>{{ $clienteHorario->hora }}</p>
</div>

