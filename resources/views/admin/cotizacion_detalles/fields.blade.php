

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('productoProduccione', 'ProductoProduccione:') !!}
    @livewire('components.search.search',[
        'model_name' => 'productoProduccione',
        'column' => 'name',
        'id_selected' => $cotizacionDetalle->productoProduccione->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('producto', 'Producto:') !!}
    @livewire('components.search.search',[
        'model_name' => 'producto',
        'column' => 'name',
        'id_selected' => $cotizacionDetalle->producto->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('cotizacione', 'Cotizacione:') !!}
    @livewire('components.search.search',[
        'model_name' => 'cotizacione',
        'column' => 'name',
        'id_selected' => $cotizacionDetalle->cotizacione->id ?? null,
    ])
</div>





<!-- Precio Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('precio', 'Precio:') !!}
    {!! Form::number('precio', null, ['x-model' => 'form.precio',  'class' => 'form-control', 'step' => 'any', 'required']) !!}
</div>

<!-- Peso Solicitado Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('peso_solicitado', 'Peso Solicitado:') !!}
    {!! Form::number('peso_solicitado', null, ['x-model' => 'form.peso_solicitado',  'class' => 'form-control', 'step' => 'any', 'required']) !!}
</div>

<!-- Subtotal Solicitado Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('subtotal_solicitado', 'Subtotal Solicitado:') !!}
    {!! Form::number('subtotal_solicitado', null, ['x-model' => 'form.subtotal_solicitado',  'class' => 'form-control', 'step' => 'any', 'required']) !!}
</div>