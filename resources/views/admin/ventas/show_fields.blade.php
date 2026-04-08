<div class='col-sm-3'>
    {!! Form::label('ventaTipo', 'VentaTipo:') !!}
    <p>{{ $venta->ventaTipo->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('ventaStatu', 'VentaStatu:') !!}
    <p>{{ $venta->ventaStatu->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('user', 'User:') !!}
    <p>{{ $venta->user->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('sede', 'Sede:') !!}
    <p>{{ $venta->sede->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('cotizacione', 'Cotizacione:') !!}
    <p>{{ $venta->cotizacione->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('cliente', 'Cliente:') !!}
    <p>{{ $venta->cliente->name }}</p>
</div>













<!-- Total Field -->
<div class="col-sm-3">
    {!! Form::label('total', 'Total:') !!}
    <p>{{ $venta->total }}</p>
</div>

<!-- Cometarios Field -->
<div class="col-sm-3">
    {!! Form::label('cometarios', 'Cometarios:') !!}
    <p>{{ $venta->cometarios }}</p>
</div>

