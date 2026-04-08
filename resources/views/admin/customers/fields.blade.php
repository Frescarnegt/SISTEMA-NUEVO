<!-- Name Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('name', 'Name:') !!}
    {!! Form::text('name', null, ['class' => 'form-control', 'required', 'maxlength' => 200, 'x-model' => 'form.name']) !!}
</div>