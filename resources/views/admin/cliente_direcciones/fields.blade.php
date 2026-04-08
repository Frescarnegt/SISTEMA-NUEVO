

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('cliente', 'Cliente:') !!}
    @livewire('components.search.search',[
        'model_name' => 'cliente',
        'column' => 'name',
        'id_selected' => $clienteDireccione->cliente->id ?? null,
    ])
</div>

<!-- Departamento Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('departamento', 'Departamento:') !!}
    {!! Form::text('departamento', null, ['x-model' => 'form.departamento', 'class' => 'form-control', 'required', 'maxlength' => 100, 'maxlength' => 100]) !!}
</div>

<!-- Municipio Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('municipio', 'Municipio:') !!}
    {!! Form::text('municipio', null, ['x-model' => 'form.municipio', 'class' => 'form-control', 'required', 'maxlength' => 100, 'maxlength' => 100]) !!}
</div>

<!-- Direccion Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('direccion', 'Direccion:') !!}
    {!! Form::text('direccion', null, ['x-model' => 'form.direccion', 'class' => 'form-control', 'required', 'maxlength' => 100, 'maxlength' => 100]) !!}
</div>

<!-- Principal Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('principal', 'Principal:') !!}
    {!! Form::text('principal', null, ['x-model' => 'form.principal', 'class' => 'form-control', 'maxlength' => 2, 'maxlength' => 2]) !!}
</div>

<!-- Lat Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('lat', 'Lat:') !!}
    {!! Form::number('lat', null, ['x-model' => 'form.lat',  'class' => 'form-control', 'step' => 'any']) !!}
</div>

<!-- Long Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('long', 'Long:') !!}
    {!! Form::number('long', null, ['x-model' => 'form.long',  'class' => 'form-control', 'step' => 'any']) !!}
</div>

<!-- Horarios Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('horarios', 'Horarios:') !!}
    {!! Form::text('horarios', null, ['x-model' => 'form.horarios', 'class' => 'form-control', 'maxlength' => 255, 'maxlength' => 255]) !!}
</div>