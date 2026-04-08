<!-- Name Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('name', 'Name:') !!}
    {!! Form::text('name', null, ['class' => 'form-control', 'required', 'maxlength' => 255, 'maxlength' => 255]) !!}
</div>

<!-- Username Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('username', 'Username:') !!}
    {!! Form::text('username', null, ['class' => 'form-control', 'required', 'maxlength' => 255, 'maxlength' => 255]) !!}
</div>

<!-- Email Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('email', 'Email:') !!}
    {!! Form::email('email', null, ['class' => 'form-control', 'required', 'maxlength' => 255, 'maxlength' => 255]) !!}
</div>

<!-- Email Verified At Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('email_verified_at', 'Email Verified At:') !!}
    {!! Form::date('email_verified_at', $user->email_verified_at ?? today(), ['class' => 'form-control','id'=>'email_verified_at']) !!}
</div>

<!-- password Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('password', 'Password:') !!}
    {!! Form::password('password', ['class' => 'form-control', 'required', 'maxlength' => 255, 'maxlength' => 255]) !!}
</div>

<!-- Iniciales Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('iniciales', 'Iniciales:') !!}
    {!! Form::text('iniciales', null, ['class' => 'form-control', 'maxlength' => 40, 'maxlength' => 40]) !!}
</div>

<!-- View Dashboard Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('view_dashboard', 'View Dashboard:') !!}
    {!! Form::text('view_dashboard', null, ['class' => 'form-control', 'maxlength' => 40, 'maxlength' => 40]) !!}
</div>

<!-- Sueldo Diario Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('sueldo_diario', 'Sueldo Diario:') !!}
    {!! Form::number('sueldo_diario', null, ['x-model' => 'form.sueldo_diario',  'class' => 'form-control', 'step' => 'any']) !!}
</div>