

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('producto', 'Producto:') !!}
    @livewire('components.search.search',[
        'model_name' => 'corte',
        'column' => 'name',
        'id_selected' => $productoPrecio->producto->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('precioRegla', 'PrecioRegla:') !!}
    @livewire('components.search.search',[
        'model_name' => 'precioRegla',
        'column' => 'desde_libras',
        'id_selected' => $productoPrecio->precioRegla->id ?? null,
    ])
</div>

<!-- Precio Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('precio', 'Precio:') !!}
    {!! Form::number('precio', null, ['x-model' => 'form.precio',  'class' => 'form-control', 'step' => 'any', 'required']) !!}
</div>