

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('sedeTraslado', 'SedeTraslado:') !!}
    @livewire('components.search.search',[
        'model_name' => 'sedeTraslado',
        'column' => 'name',
        'id_selected' => $sedeTrasladoDetalle->sedeTraslado->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('producto', 'Producto:') !!}
    @livewire('components.search.search',[
        'model_name' => 'producto',
        'column' => 'name',
        'id_selected' => $sedeTrasladoDetalle->producto->id ?? null,
    ])
</div>



<!-- Peso Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('peso', 'Peso:') !!}
    {!! Form::number('peso', null, ['x-model' => 'form.peso',  'class' => 'form-control', 'step' => 'any', 'required']) !!}
</div>

<!-- Peso Real Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('peso_real', 'Peso Real:') !!}
    {!! Form::number('peso_real', null, ['x-model' => 'form.peso_real',  'class' => 'form-control', 'step' => 'any']) !!}
</div>

<!-- Peso Recibido Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('peso_recibido', 'Peso Recibido:') !!}
    {!! Form::number('peso_recibido', null, ['x-model' => 'form.peso_recibido',  'class' => 'form-control', 'step' => 'any']) !!}
</div>

<!-- Fecha Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('fecha', 'Fecha:') !!}
    {!! Form::date('fecha', $sedeTrasladoDetalle->fecha ?? today(), ['x-model' => 'form.fecha', 'class' => 'form-control','id'=>'fecha']) !!}
</div>

<!-- Fecha Completado Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('fecha_completado', 'Fecha Completado:') !!}
    {!! Form::date('fecha_completado', $sedeTrasladoDetalle->fecha_completado ?? today(), ['x-model' => 'form.fecha_completado', 'class' => 'form-control','id'=>'fecha_completado']) !!}
</div>

<!-- Fecha Enviado Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('fecha_enviado', 'Fecha Enviado:') !!}
    {!! Form::date('fecha_enviado', $sedeTrasladoDetalle->fecha_enviado ?? today(), ['x-model' => 'form.fecha_enviado', 'class' => 'form-control','id'=>'fecha_enviado']) !!}
</div>

<!-- Fecha Recibido Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('fecha_recibido', 'Fecha Recibido:') !!}
    {!! Form::date('fecha_recibido', $sedeTrasladoDetalle->fecha_recibido ?? today(), ['x-model' => 'form.fecha_recibido', 'class' => 'form-control','id'=>'fecha_recibido']) !!}
</div>