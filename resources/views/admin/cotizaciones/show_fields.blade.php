<div class='col-sm-3'>
    {!! Form::label('ventaTipo', 'VentaTipo:') !!}
    <p>{{ $cotizacione->ventaTipo->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('ventaStatu', 'VentaStatu:') !!}
    <p>{{ $cotizacione->ventaStatu->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('user', 'User:') !!}
    <p>{{ $cotizacione->user->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('sede', 'Sede:') !!}
    <p>{{ $cotizacione->sede->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('cliente', 'Cliente:') !!}
    <p>{{ $cotizacione->cliente->name }}</p>
</div>











<!-- Direccion Entrega Field -->
<div class="col-sm-3">
    {!! Form::label('direccion_entrega', 'Direccion Entrega:') !!}
    <p>{{ $cotizacione->direccion_entrega }}</p>
</div>



<!-- Dias Credito Field -->
<div class="col-sm-3">
    {!! Form::label('dias_credito', 'Dias Credito:') !!}
    <p>{{ $cotizacione->dias_credito }}</p>
</div>

<!-- Total Solicitado Field -->
<div class="col-sm-3">
    {!! Form::label('total_solicitado', 'Total Solicitado:') !!}
    <p>{{ $cotizacione->total_solicitado }}</p>
</div>

<!-- Total Real Field -->
<div class="col-sm-3">
    {!! Form::label('total_real', 'Total Real:') !!}
    <p>{{ $cotizacione->total_real }}</p>
</div>

<!-- Comentarios Field -->
<div class="col-sm-3">
    {!! Form::label('comentarios', 'Comentarios:') !!}
    <p>{{ $cotizacione->comentarios }}</p>
</div>

<!-- Facturar Field -->
<div class="col-sm-3">
    {!! Form::label('facturar', 'Facturar:') !!}
    <p>{{ $cotizacione->facturar }}</p>
</div>

