<!-- Name Field -->
<div class="col-sm-3">
    {!! Form::label('name', 'Name:') !!}
    <p>{{ $sede->name }}</p>
</div>

<!-- Numero De Establecimiento Sat Field -->
<div class="col-sm-3">
    {!! Form::label('numero_de_establecimiento_sat', 'Numero De Establecimiento Sat:') !!}
    <p>{{ $sede->numero_de_establecimiento_sat }}</p>
</div>

<!-- Direccion Field -->
<div class="col-sm-3">
    {!! Form::label('direccion', 'Direccion:') !!}
    <p>{{ $sede->direccion }}</p>
</div>

<!-- Lat Field -->
<div class="col-sm-3">
    {!! Form::label('lat', 'Lat:') !!}
    <p>{{ $sede->lat }}</p>
</div>

<!-- Lon Field -->
<div class="col-sm-3">
    {!! Form::label('lon', 'Lon:') !!}
    <p>{{ $sede->lon }}</p>
</div>

