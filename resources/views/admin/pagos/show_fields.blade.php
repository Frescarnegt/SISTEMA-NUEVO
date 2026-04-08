<div class='col-sm-3'>
    {!! Form::label('user', 'User:') !!}
    <p>{{ $pago->user->name ?? '' }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('pagoTipo', 'PagoTipo:') !!}
    <p>{{ $pago->pagoTipo->name ?? '' }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('cotizacione', 'Cotizacione:') !!}
    <p>{{ $pago->cotizacion->id  }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('cliente', 'Cliente:') !!}
    <p>{{ $pago->cliente->name }}</p>
</div>

<!-- Valor Field -->
<div class="col-sm-3">
    {!! Form::label('valor', 'Valor:') !!}
    <p>{{ $pago->valor }}</p>
</div>

