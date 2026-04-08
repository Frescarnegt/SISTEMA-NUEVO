<div class='form-group col-sm-4 py-2'>
    {!! Form::label('corte', 'Corte:') !!}
    @livewire('components.search.search',[
        'model_name' => 'corte',
        'column' => 'name',
        'id_selected' => $producto->corte->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('productoPresentacione', 'ProductoPresentacione:') !!}
    @livewire('components.search.search',[
        'model_name' => 'productoPresentacione',
        'column' => 'name',
        'id_selected' => $producto->productoPresentacione->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('productoEmpaque', 'ProductoEmpaque:') !!}
    @livewire('components.search.search',[
        'model_name' => 'productoEmpaque',
        'column' => 'name',
        'id_selected' => $producto->productoEmpaque->id ?? null,
    ])
</div>





