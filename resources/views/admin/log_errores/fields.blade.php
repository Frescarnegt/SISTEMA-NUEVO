

<div class='form-group col-sm-4 py-2'>
    @livewire('components.search.search',[
        'model_name' => 'user',
        'column' => 'name',
        'id_selected' => $logErrore->user->id ?? null,
        'title' => false,
    ])
</div>

<!-- Description Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('description', 'Description:') !!}
    {!! Form::text('description', null, ['class' => 'form-control', 'required', 'maxlength' => 1500, 'maxlength' => 1500]) !!}
</div>

<!-- Modelo Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('modelo', 'Modelo:') !!}
    {!! Form::text('modelo', null, ['class' => 'form-control', 'required', 'maxlength' => 100, 'maxlength' => 100]) !!}
</div>