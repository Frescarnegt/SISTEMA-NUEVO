<div class='col-sm-3'>
    {!! Form::label('clienteTipo', 'ClienteTipo:') !!}
    <p>{{ $cliente->clienteTipo->name }}</p>
</div>

<!-- Name Field -->
<div class="col-sm-3">
    {!! Form::label('name', 'Name:') !!}
    <p>{{ $cliente->name }}</p>
</div>

<!-- Email Field -->
<div class="col-sm-3">
    {!! Form::label('email', 'Email:') !!}
    <p>{{ $cliente->email }}</p>
</div>

<!-- Nit Field -->
<div class="col-sm-3">
    {!! Form::label('nit', 'Nit:') !!}
    <p>{{ $cliente->nit }}</p>
</div>

<!-- Dpi Field -->
<div class="col-sm-3">
    {!! Form::label('dpi', 'Dpi:') !!}
    <p>{{ $cliente->dpi }}</p>
</div>

<!-- Nombre A Facturar Field -->
<div class="col-sm-3">
    {!! Form::label('nombre_a_facturar', 'Nombre A Facturar:') !!}
    <p>{{ $cliente->nombre_a_facturar }}</p>
</div>

<!-- Limite Credito Field -->
<div class="col-sm-3">
    {!! Form::label('limite_credito', 'Limite Credito:') !!}
    <p>{{ $cliente->limite_credito }}</p>
</div>

<!-- Dias Credito Field -->
<div class="col-sm-3">
    {!! Form::label('dias_credito', 'Dias Credito:') !!}
    <p>{{ $cliente->dias_credito }}</p>
</div>

<!-- Facturas Permitidas Field -->
<div class="col-sm-3">
    {!! Form::label('facturas_permitidas', 'Facturas Permitidas:') !!}
    <p>{{ $cliente->facturas_permitidas }}</p>
</div>

