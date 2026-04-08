<div class='col-sm-3'>
    {!! Form::label('cliente', 'Cliente:') !!}
    <p>{{ $clienteDireccione->cliente->name }}</p>
</div>



<!-- Departamento Field -->
<div class="col-sm-3">
    {!! Form::label('departamento', 'Departamento:') !!}
    <p>{{ $clienteDireccione->departamento }}</p>
</div>

<!-- Municipio Field -->
<div class="col-sm-3">
    {!! Form::label('municipio', 'Municipio:') !!}
    <p>{{ $clienteDireccione->municipio }}</p>
</div>

<!-- Direccion Field -->
<div class="col-sm-3">
    {!! Form::label('direccion', 'Direccion:') !!}
    <p>{{ $clienteDireccione->direccion }}</p>
</div>

<!-- Principal Field -->
<div class="col-sm-3">
    {!! Form::label('principal', 'Principal:') !!}
    <p>{{ $clienteDireccione->principal }}</p>
</div>

<!-- Lat Field -->
<div class="col-sm-3">
    {!! Form::label('lat', 'Lat:') !!}
    <p>{{ $clienteDireccione->lat }}</p>
</div>

<!-- Long Field -->
<div class="col-sm-3">
    {!! Form::label('long', 'Long:') !!}
    <p>{{ $clienteDireccione->long }}</p>
</div>

<!-- Horarios Field -->
<div class="col-sm-3">
    {!! Form::label('horarios', 'Horarios:') !!}
    <p>{{ $clienteDireccione->horarios }}</p>
</div>

