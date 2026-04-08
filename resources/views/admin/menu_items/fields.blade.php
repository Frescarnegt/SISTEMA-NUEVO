

<div class='form-group col-sm-4 py-2'>
    @livewire('components.search.search',[
        'model_name' => 'menuGroup',
        'column' => 'name',
        'id_selected' => $menuItem->menuGroup->id ?? null,
    ])
</div>

<!-- Name Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('name', 'Name:') !!}
    {!! Form::text('name', null, ['class' => 'form-control', 'required', 'maxlength' => 100, 'maxlength' => 100]) !!}
</div>

<!-- Order Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('order', 'Order:') !!}
    {!! Form::number('order', null, ['x-model' => 'form.order',  'class' => 'form-control', 'step' => 'any', 'required']) !!}
</div>

<!-- Description Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('description', 'Description:') !!}
    {!! Form::text('description', null, ['class' => 'form-control', 'maxlength' => 100, 'maxlength' => 100]) !!}
</div>

<!-- Route Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('route', 'Route:') !!}
    {!! Form::text('route', null, ['class' => 'form-control', 'maxlength' => 100, 'maxlength' => 100]) !!}
</div>

<!-- Permission Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('permission', 'Permission:') !!}
    {!! Form::text('permission', null, ['class' => 'form-control', 'required', 'maxlength' => 100, 'maxlength' => 100]) !!}
</div>

<!-- Icon Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('icon', 'Icon:') !!}
    {!! Form::text('icon', null, ['class' => 'form-control', 'maxlength' => 100, 'maxlength' => 100]) !!}
</div>

<!-- Url Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('url', 'Url:') !!}
    {!! Form::text('url', null, ['class' => 'form-control', 'maxlength' => 200, 'maxlength' => 200]) !!}
</div>