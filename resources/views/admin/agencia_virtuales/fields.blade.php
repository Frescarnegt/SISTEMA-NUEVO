<!-- Nit Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('nit', 'Nit:') !!}
    {!! Form::text('nit', null, ['x-model' => 'form.nit', 'class' => 'form-control', 'required', 'maxlength' => 9, 'maxlength' => 9]) !!}
</div>

<!-- password Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('password', 'Password:') !!}
    {!! Form::password('password', ['x-model' => 'form.password',  'class' => 'form-control', 'required', 'maxlength' => 45]) !!}
</div>

<!-- Password Fel Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('password_fel', 'Password Fel:') !!}
    {!! Form::password('password_fel', ['x-model' => 'form.password_fel', 'class' => 'form-control', 'required', 'maxlength' => 45]) !!}
</div>

<!-- Endpoint Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('endpoint', 'Endpoint:') !!}
    {!! Form::text('endpoint', null, ['x-model' => 'form.endpoint', 'class' => 'form-control', 'maxlength' => 191]) !!}
</div>