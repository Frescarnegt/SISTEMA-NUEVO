

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('userRepartidor', 'UserRepartidor:') !!}
    @livewire('components.search.search',[
        'model_name' => 'user',
        'column' => 'name',
        'id_selected' => $sedeTraslado->userRepartidor->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('userRecibe', 'UserRecibe:') !!}
    @livewire('components.search.search',[
        'model_name' => 'user',
        'column' => 'name',
        'id_selected' => $sedeTraslado->userRecibe->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('userEnvia', 'UserEnvia:') !!}
    @livewire('components.search.search',[
        'model_name' => 'user',
        'column' => 'name',
        'id_selected' => $sedeTraslado->userEnvia->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('sedeRecibe', 'SedeRecibe:') !!}
    @livewire('components.search.search',[
        'model_name' => 'sede',
        'column' => 'name',
        'id_selected' => $sedeTraslado->sedeRecibe->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('sedeEnvia', 'SedeEnvia:') !!}
    @livewire('components.search.search',[
        'model_name' => 'sede',
        'column' => 'name',
        'id_selected' => $sedeTraslado->sedeEnvia->id ?? null,
    ])
</div>







<!-- Fecha Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('fecha', 'Fecha:') !!}
    {!! Form::date('fecha', $sedeTraslado->fecha ?? today(), ['x-model' => 'form.fecha', 'class' => 'form-control','id'=>'fecha']) !!}
</div>

<!-- Status Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('status', 'Status:') !!}
    {!! Form::text('status', null, ['x-model' => 'form.status', 'class' => 'form-control', 'required', 'maxlength' => 45, 'maxlength' => 45]) !!}
</div>

<!-- Comentario Envia Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('comentario_envia', 'Comentario Envia:') !!}
    {!! Form::text('comentario_envia', null, ['x-model' => 'form.comentario_envia', 'class' => 'form-control', 'maxlength' => 500, 'maxlength' => 500]) !!}
</div>

<!-- Comentario Recibe Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('comentario_recibe', 'Comentario Recibe:') !!}
    {!! Form::text('comentario_recibe', null, ['x-model' => 'form.comentario_recibe', 'class' => 'form-control', 'maxlength' => 500, 'maxlength' => 500]) !!}
</div>

<!-- Comentario Repartidor Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('comentario_repartidor', 'Comentario Repartidor:') !!}
    {!! Form::text('comentario_repartidor', null, ['x-model' => 'form.comentario_repartidor', 'class' => 'form-control', 'maxlength' => 500, 'maxlength' => 500]) !!}
</div>

<!-- Enviado At Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('enviado_at', 'Enviado At:') !!}
    {!! Form::date('enviado_at', $sedeTraslado->enviado_at ?? today(), ['x-model' => 'form.enviado_at', 'class' => 'form-control','id'=>'enviado_at']) !!}
</div>

<!-- Recibido At Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('recibido_at', 'Recibido At:') !!}
    {!! Form::date('recibido_at', $sedeTraslado->recibido_at ?? today(), ['x-model' => 'form.recibido_at', 'class' => 'form-control','id'=>'recibido_at']) !!}
</div>