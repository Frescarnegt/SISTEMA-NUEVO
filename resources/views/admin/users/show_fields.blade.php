<!-- Name Field -->
<div class="col-sm-3">
    {!! Form::label('name', 'Name:') !!}
    <p>{{ $user->name }}</p>
</div>

<!-- Username Field -->
<div class="col-sm-3">
    {!! Form::label('username', 'Username:') !!}
    <p>{{ $user->username }}</p>
</div>

<!-- Email Field -->
<div class="col-sm-3">
    {!! Form::label('email', 'Email:') !!}
    <p>{{ $user->email }}</p>
</div>

<!-- Iniciales Field -->
<div class="col-sm-3">
    {!! Form::label('iniciales', 'Iniciales:') !!}
    <p>{{ $user->iniciales }}</p>
</div>

<!-- Sueldo Diario Field -->
<div class="col-sm-3">
    {!! Form::label('sueldo_diario', 'Sueldo Diario:') !!}
    <p>{{ $user->sueldo_diario }}</p>
</div>