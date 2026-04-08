

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('producto', 'Producto:') !!}
    @livewire('components.search.search',[
        'model_name' => 'producto',
        'column' => 'name',
        'id_selected' => $clienteProductoPrecio->producto->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('cliente', 'Cliente:') !!}
    @livewire('components.search.search',[
        'model_name' => 'cliente',
        'column' => 'name',
        'id_selected' => $clienteProductoPrecio->cliente->id ?? null,
    ])
</div>



<!-- Price Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('price', 'Price:') !!}
    {!! Form::number('price', null, ['x-model' => 'form.price',  'class' => 'form-control', 'step' => 'any', 'required']) !!}
</div>