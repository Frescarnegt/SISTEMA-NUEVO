

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('corteCategoria', 'CorteCategoria:') !!}
    @livewire('components.search.search',[
        'model_name' => 'corteCategoria',
        'column' => 'name',
        'id_selected' => $corte->corteCategoria->id ?? null,
    ])
</div>

<!-- Name Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('name', 'Name:') !!}
    {!! Form::text('name', null, ['class' => 'form-control', 'required', 'maxlength' => 60, 'maxlength' => 60]) !!}
</div>

<!-- Description Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('description', 'Description:') !!}
    {!! Form::text('description', null, ['class' => 'form-control', 'maxlength' => 350, 'maxlength' => 350]) !!}
</div>