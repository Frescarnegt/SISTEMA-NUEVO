<!-- Name Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('name', 'Name:') !!}
    {!! Form::text('name', null, ['x-model' => 'form.name', 'class' => 'form-control', 'required', 'maxlength' => 45, 'maxlength' => 45]) !!}
</div>

<!-- Precio Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('precio', 'Precio:') !!}
    {!! Form::text('precio', null, ['x-model' => 'form.precio', 'class' => 'form-control', 'required', 'maxlength' => 45, 'maxlength' => 45]) !!}
</div>