<div class='col-sm-3'>
    {!! Form::label('user', 'User:') !!}
    <p>{{ $logErrore->user->name }}</p>
</div>

<!-- Description Field -->
<div class="col-sm-3">
    {!! Form::label('description', 'Description:') !!}
    <p>{{ $logErrore->description }}</p>
</div>

<!-- Modelo Field -->
<div class="col-sm-3">
    {!! Form::label('modelo', 'Modelo:') !!}
    <p>{{ $logErrore->modelo }}</p>
</div>

