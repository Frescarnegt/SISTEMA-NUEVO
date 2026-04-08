

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('sede', 'Sede:') !!}
    @livewire('components.search.search',[
        'model_name' => 'sede',
        'column' => 'name',
        'id_selected' => $productoProduccione->sede->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('producto', 'Producto:') !!}
    @livewire('components.search.search',[
        'model_name' => 'corte',
        'column' => 'name',
        'id_selected' => $productoProduccione->producto->corte->id ?? null,
    ])
</div>



<!-- Codigo Barra Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('codigo_barra', 'Codigo Barra:') !!}
    {!! Form::text('codigo_barra', null, ['x-model' => 'form.codigo_barra', 'class' => 'form-control', 'required', 'maxlength' => 18, 'maxlength' => 18]) !!}
</div>

<!-- Plu Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('plu', 'Plu:') !!}
    {!! Form::text('plu', null, ['x-model' => 'form.plu', 'class' => 'form-control', 'required', 'maxlength' => 3, 'maxlength' => 3]) !!}
</div>

<!-- Fecha Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('fecha', 'Fecha:') !!}
    {!! Form::text('fecha', null, ['x-model' => 'form.fecha', 'class' => 'form-control', 'required', 'maxlength' => 6, 'maxlength' => 6]) !!}
</div>

<!-- Secuencial Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('secuencial', 'Secuencial:') !!}
    {!! Form::text('secuencial', null, ['x-model' => 'form.secuencial', 'class' => 'form-control', 'required', 'maxlength' => 4, 'maxlength' => 4]) !!}
</div>

<!-- Peso Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('peso', 'Peso:') !!}
    {!! Form::text('peso', null, ['x-model' => 'form.peso', 'class' => 'form-control', 'required', 'maxlength' => 4, 'maxlength' => 4]) !!}
</div>

<!-- Usuario Empacador Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('usuario_empacador', 'Usuario Empacador:') !!}
    {!! Form::text('usuario_empacador', null, ['x-model' => 'form.usuario_empacador', 'class' => 'form-control', 'required', 'maxlength' => 1, 'maxlength' => 1]) !!}
</div>

<!-- Vendido Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('vendido', 'Vendido:') !!}
    {!! Form::date('vendido', $productoProduccione->vendido ?? today(), ['x-model' => 'form.vendido', 'class' => 'form-control','id'=>'vendido']) !!}
</div>

<!-- Reservado Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('reservado', 'Reservado:') !!}
    {!! Form::date('reservado', $productoProduccione->reservado ?? today(), ['x-model' => 'form.reservado', 'class' => 'form-control','id'=>'reservado']) !!}
</div>