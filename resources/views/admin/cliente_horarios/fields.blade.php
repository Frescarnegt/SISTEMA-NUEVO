

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('cliente', 'Cliente:') !!}
    @livewire('components.search.search',[
        'model_name' => 'cliente',
        'column' => 'name',
        'id_selected' => $clienteHorario->cliente->id ?? null,
    ])
</div>

<!-- Dia Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('dia', 'Dia:') !!}
    {!! Form::text('dia', null, ['x-model' => 'form.dia', 'class' => 'form-control', 'required', 'maxlength' => 7, 'maxlength' => 7]) !!}
</div>

<!-- Hora Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('hora', 'Hora:') !!}
    {!! Form::text('hora', null, ['x-model' => 'form.hora', 'class' => 'form-control', 'required']) !!}
</div>