

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('ventaTipo', 'VentaTipo:') !!}
    @livewire('components.search.search',[
        'model_name' => 'ventaTipo',
        'column' => 'name',
        'id_selected' => $cotizacione->ventaTipo->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('ventaStatu', 'VentaStatu:') !!}
    @livewire('components.search.search',[
        'model_name' => 'ventaStatu',
        'column' => 'name',
        'id_selected' => $cotizacione->ventaStatu->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('user', 'User:') !!}
    @livewire('components.search.search',[
        'model_name' => 'user',
        'column' => 'name',
        'id_selected' => $cotizacione->user->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('sede', 'Sede:') !!}
    @livewire('components.search.search',[
        'model_name' => 'sede',
        'column' => 'name',
        'id_selected' => $cotizacione->sede->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('cliente', 'Cliente:') !!}
    @livewire('components.search.search',[
        'model_name' => 'cliente',
        'column' => 'name',
        'id_selected' => $cotizacione->cliente->id ?? null,
    ])
</div>









<!-- Direccion Entrega Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('direccion_entrega', 'Direccion Entrega:') !!}
    {!! Form::text('direccion_entrega', null, ['x-model' => 'form.direccion_entrega', 'class' => 'form-control', 'required', 'maxlength' => 250, 'maxlength' => 250]) !!}
</div>



<!-- Dias Credito Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('dias_credito', 'Dias Credito:') !!}
    {!! Form::number('dias_credito', null, ['x-model' => 'form.dias_credito',  'class' => 'form-control', 'step' => 'any', 'required']) !!}
</div>

<!-- Total Solicitado Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('total_solicitado', 'Total Solicitado:') !!}
    {!! Form::number('total_solicitado', null, ['x-model' => 'form.total_solicitado',  'class' => 'form-control', 'step' => 'any', 'required']) !!}
</div>

<!-- Total Real Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('total_real', 'Total Real:') !!}
    {!! Form::number('total_real', null, ['x-model' => 'form.total_real',  'class' => 'form-control', 'step' => 'any']) !!}
</div>

<!-- Comentarios Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('comentarios', 'Comentarios:') !!}
    {!! Form::text('comentarios', null, ['x-model' => 'form.comentarios', 'class' => 'form-control', 'maxlength' => 250, 'maxlength' => 250]) !!}
</div>

<!-- Facturar Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('facturar', 'Facturar:') !!}
    {!! Form::text('facturar', null, ['x-model' => 'form.facturar', 'class' => 'form-control', 'required', 'maxlength' => 2, 'maxlength' => 2]) !!}
</div>