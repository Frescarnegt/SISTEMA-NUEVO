<div class='col-sm-3'>
    {!! Form::label('venta', 'Venta:') !!}
    <p>{{ $asignarCarniceroVenta->venta->id ?? '' }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('user', 'User:') !!}
    <p>{{ $asignarCarniceroVenta->user->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('cotizacione', 'Cotizacione:') !!}
    <p>{{ $asignarCarniceroVenta->cotizacione->id ?? '' }}</p>
</div>







