

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('sede', 'Sede:') !!}
    @livewire('components.search.search',[
        'model_name' => 'sede',
        'column' => 'name',
        'id_selected' => $sedePrecioRegla->sede->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('precioRegla', 'PrecioRegla:') !!}
    @livewire('components.search.search',[
        'model_name' => 'precioRegla',
        'column' => 'id',
        'id_selected' => $sedePrecioRegla->precioRegla->id ?? null,
    ])
</div>



<!-- Desde Libras Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('desde_libras', 'Desde Libras:') !!}
    {!! Form::number('desde_libras', null, ['x-model' => 'form.desde_libras',  'class' => 'form-control', 'step' => 'any']) !!}
</div>

<!-- Hasta Libras Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('hasta_libras', 'Hasta Libras:') !!}
    {!! Form::number('hasta_libras', null, ['x-model' => 'form.hasta_libras',  'class' => 'form-control', 'step' => 'any']) !!}
</div>