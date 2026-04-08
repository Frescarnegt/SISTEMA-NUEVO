

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('cliente', 'Cliente:') !!}
    @livewire('components.search.search',[
        'model_name' => 'cliente',
        'column' => 'name',
        'id_selected' => $clienteTelefono->cliente->id ?? null,
    ])
</div>

<!-- Numero Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('numero', 'Numero:') !!}
    {!! Form::text('numero', null, ['x-model' => 'form.numero', 'class' => 'form-control', 'required', 'maxlength' => 12, 'maxlength' => 12]) !!}
</div>

<!-- Principal Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('principal', 'Principal:') !!}
    {!! Form::text('principal', null, ['x-model' => 'form.principal', 'class' => 'form-control', 'maxlength' => 2, 'maxlength' => 2]) !!}
</div>

<!-- Whatsapp Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('whatsapp', 'Whatsapp:') !!}
    {!! Form::text('whatsapp', null, ['x-model' => 'form.whatsapp', 'class' => 'form-control', 'maxlength' => 2, 'maxlength' => 2]) !!}
</div>