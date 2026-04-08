

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('user', 'User:') !!}
    @livewire('components.search.search',[
        'model_name' => 'user',
        'column' => 'name',
        'id_selected' => $sedeUser->user->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('sede', 'Sede:') !!}
    @livewire('components.search.search',[
        'model_name' => 'sede',
        'column' => 'name',
        'id_selected' => $sedeUser->sede->id ?? null,
    ])
</div>



<!-- Fecha Inicio Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('fecha_inicio', 'Fecha Inicio:') !!}
    {!! Form::date('fecha_inicio', $sedeUser->fecha_inicio ?? today(), ['class' => 'form-control','id'=>'fecha_inicio']) !!}
</div>

<!-- Fecha Fin Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('fecha_fin', 'Fecha Fin:') !!}
    {!! Form::date('fecha_fin', $sedeUser->fecha_fin ?? null, ['class' => 'form-control','id'=>'fecha_fin']) !!}
</div>