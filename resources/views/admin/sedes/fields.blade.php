<!-- Name Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('name', 'Name:') !!}
    {!! Form::text('name', null, ['x-model' => 'form.name', 'class' => 'form-control', 'required', 'maxlength' => 70, 'maxlength' => 70]) !!}
</div>

<!-- Numero De Establecimiento Sat Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('numero_de_establecimiento_sat', 'Numero De Establecimiento Sat:') !!}
    {!! Form::number('numero_de_establecimiento_sat', null, ['x-model' => 'form.numero_de_establecimiento_sat',  'class' => 'form-control', 'step' => 'any']) !!}
</div>

<!-- Direccion Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('direccion', 'Direccion:') !!}
    {!! Form::text('direccion', null, ['x-model' => 'form.direccion', 'class' => 'form-control', 'maxlength' => 200, 'maxlength' => 200]) !!}
</div>

<!-- Lat Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('lat', 'Lat:') !!}
    {!! Form::number('lat', null, ['x-model' => 'form.lat',  'class' => 'form-control', 'step' => 'any']) !!}
</div>

<!-- Lon Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('lon', 'Lon:') !!}
    {!! Form::number('lon', null, ['x-model' => 'form.lon',  'class' => 'form-control', 'step' => 'any']) !!}
</div>