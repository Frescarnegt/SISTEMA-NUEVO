<!-- Name Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('name', 'Name:') !!}
    {!! Form::text('name', null, ['class' => 'form-control', 'required', 'maxlength' => 100, 'maxlength' => 100]) !!}
</div>

<!-- Order Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('order', 'Order', ['class' => 'form-check-label']) !!}
    {!! Form::number('order', null, ['class' => 'form-control', 'step' => 'any']) !!}
</div>