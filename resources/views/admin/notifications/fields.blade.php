

<div class='form-group col-sm-4 py-2'>
    @livewire('components.search.search',[
        'model_name' => 'user',
        'column' => 'name',
        'id_selected' => $notification->user->id ?? null,
        'title' => false,
    ])
</div>

<!-- Name Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('name', 'Name:') !!}
    {!! Form::text('name', null, ['class' => 'form-control', 'required', 'maxlength' => 125, 'maxlength' => 125]) !!}
</div>

<!-- Description Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('description', 'Description:') !!}
    {!! Form::text('description', null, ['class' => 'form-control', 'required', 'maxlength' => 250, 'maxlength' => 250]) !!}
</div>

<!-- Read Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('read', 'Read:') !!}
    {!! Form::text('read', null, ['class' => 'form-control', 'maxlength' => 1, 'maxlength' => 1]) !!}
</div>