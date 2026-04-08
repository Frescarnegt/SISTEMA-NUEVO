<div class='col-sm-3'>
    {!! Form::label('user', 'User:') !!}
    <p>{{ $notification->user->name }}</p>
</div>



<!-- Name Field -->
<div class="col-sm-3">
    {!! Form::label('name', 'Name:') !!}
    <p>{{ $notification->name }}</p>
</div>

<!-- Description Field -->
<div class="col-sm-3">
    {!! Form::label('description', 'Description:') !!}
    <p>{{ $notification->description }}</p>
</div>

<!-- Read Field -->
<div class="col-sm-3">
    {!! Form::label('read', 'Read:') !!}
    <p>{{ $notification->read }}</p>
</div>

