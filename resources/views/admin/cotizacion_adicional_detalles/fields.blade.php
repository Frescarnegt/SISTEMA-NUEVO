

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('cotizacione', 'Cotizacione:') !!}
    @livewire('components.search.search',[
        'model_name' => 'cotizacione',
        'column' => 'name',
        'id_selected' => $cotizacionAdicionalDetalle->cotizacione->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('adicionalProducto', 'AdicionalProducto:') !!}
    @livewire('components.search.search',[
        'model_name' => 'adicionalProducto',
        'column' => 'name',
        'id_selected' => $cotizacionAdicionalDetalle->adicionalProducto->id ?? null,
    ])
</div>



<!-- Cantidad Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('cantidad', 'Cantidad:') !!}
    {!! Form::number('cantidad', null, ['x-model' => 'form.cantidad',  'class' => 'form-control', 'step' => 'any', 'required']) !!}
</div>

<!-- Precio Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('precio', 'Precio:') !!}
    {!! Form::number('precio', null, ['x-model' => 'form.precio',  'class' => 'form-control', 'step' => 'any', 'required']) !!}
</div>