

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('productoPresentacione', 'ProductoPresentacione:') !!}
    @livewire('components.search.search',[
        'model_name' => 'productoPresentacione',
        'column' => 'name',
        'id_selected' => $productoEmpaque->productoPresentacione->id ?? null,
    ])
</div>

<!-- Name Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('name', 'Name:') !!}
    {!! Form::text('name', null, ['class' => 'form-control', 'required', 'maxlength' => 60, 'maxlength' => 60]) !!}
</div>

<!-- Abreviatura Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('abreviatura', 'Abreviatura:') !!}
    {!! Form::text('abreviatura', null, ['class' => 'form-control', 'maxlength' => 60, 'maxlength' => 60]) !!}
</div>