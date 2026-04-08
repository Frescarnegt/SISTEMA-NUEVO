

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('productoPresentacione', 'ProductoPresentacione:') !!}
    @livewire('components.search.search',[
        'model_name' => 'productoPresentacione',
        'column' => 'name',
        'id_selected' => $precioRegla->productoPresentacione->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('productoEmpaque', 'ProductoEmpaque:') !!}
    @livewire('components.search.search',[
        'model_name' => 'productoEmpaque',
        'column' => 'name',
        'id_selected' => $precioRegla->productoEmpaque->id ?? null,
    ])
</div>



<!-- Desde Libras Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('desde_libras', 'Desde Libras:') !!}
    {!! Form::number('desde_libras', null, ['x-model' => 'form.desde_libras',  'class' => 'form-control', 'step' => 'any', 'required']) !!}
</div>

<!-- Hasta Libras Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('hasta_libras', 'Hasta Libras:') !!}
    {!! Form::number('hasta_libras', null, ['x-model' => 'form.hasta_libras',  'class' => 'form-control', 'step' => 'any', 'required']) !!}
</div>

<!-- Comentarios Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('comentarios', 'Comentarios:') !!}
    {!! Form::text('comentarios', null, ['class' => 'form-control', 'maxlength' => 200, 'maxlength' => 200]) !!}
</div>