

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('venta', 'Venta:') !!}
    @livewire('components.search.search',[
        'model_name' => 'venta',
        'column' => 'name',
        'id_selected' => $ventaDetalle->venta->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('productoProduccione', 'ProductoProduccione:') !!}
    @livewire('components.search.search',[
        'model_name' => 'productoProduccione',
        'column' => 'name',
        'id_selected' => $ventaDetalle->productoProduccione->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('producto', 'Producto:') !!}
    @livewire('components.search.search',[
        'model_name' => 'producto',
        'column' => 'name',
        'id_selected' => $ventaDetalle->producto->id ?? null,
    ])
</div>





<!-- Precio Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('precio', 'Precio:') !!}
    {!! Form::number('precio', null, ['x-model' => 'form.precio',  'class' => 'form-control', 'step' => 'any', 'required']) !!}
</div>

<!-- Peso Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('peso', 'Peso:') !!}
    {!! Form::number('peso', null, ['x-model' => 'form.peso',  'class' => 'form-control', 'step' => 'any', 'required']) !!}
</div>

<!-- Subtotal Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('subtotal', 'Subtotal:') !!}
    {!! Form::number('subtotal', null, ['x-model' => 'form.subtotal',  'class' => 'form-control', 'step' => 'any', 'required']) !!}
</div>