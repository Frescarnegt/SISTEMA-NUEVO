<div class='col-sm-3'>
    {!! Form::label('sede', 'Sede:') !!}
    <p>{{ $productoProduccione->sede->name }}</p>
</div>

<div class='col-sm-3'>
    {!! Form::label('producto', 'Producto:') !!}
    <p>{{ $productoProduccione->producto->name }}</p>
</div>





<!-- Codigo Barra Field -->
<div class="col-sm-3">
    {!! Form::label('codigo_barra', 'Codigo Barra:') !!}
    <p>{{ $productoProduccione->codigo_barra }}</p>
</div>

<!-- Plu Field -->
<div class="col-sm-3">
    {!! Form::label('plu', 'Plu:') !!}
    <p>{{ $productoProduccione->plu }}</p>
</div>

<!-- Fecha Field -->
<div class="col-sm-3">
    {!! Form::label('fecha', 'Fecha:') !!}
    <p>{{ $productoProduccione->fecha }}</p>
</div>

<!-- Secuencial Field -->
<div class="col-sm-3">
    {!! Form::label('secuencial', 'Secuencial:') !!}
    <p>{{ $productoProduccione->secuencial }}</p>
</div>

<!-- Peso Field -->
<div class="col-sm-3">
    {!! Form::label('peso', 'Peso:') !!}
    <p>{{ $productoProduccione->peso }}</p>
</div>

<!-- Usuario Empacador Field -->
<div class="col-sm-3">
    {!! Form::label('usuario_empacador', 'Usuario Empacador:') !!}
    <p>{{ $productoProduccione->usuario_empacador }}</p>
</div>

<!-- Vendido Field -->
<div class="col-sm-3">
    {!! Form::label('vendido', 'Vendido:') !!}
    <p>{{ $productoProduccione->vendido }}</p>
</div>

<!-- Reservado Field -->
<div class="col-sm-3">
    {!! Form::label('reservado', 'Reservado:') !!}
    <p>{{ $productoProduccione->reservado }}</p>
</div>

