

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('ventaTipo', 'VentaTipo:') !!}
    @livewire('components.search.search',[
        'model_name' => 'ventaTipo',
        'column' => 'name',
        'id_selected' => $venta->ventaTipo->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('ventaStatu', 'VentaStatu:') !!}
    @livewire('components.search.search',[
        'model_name' => 'ventaStatu',
        'column' => 'name',
        'id_selected' => $venta->ventaStatu->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('user', 'User:') !!}
    @livewire('components.search.search',[
        'model_name' => 'user',
        'column' => 'name',
        'id_selected' => $venta->user->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('sede', 'Sede:') !!}
    @livewire('components.search.search',[
        'model_name' => 'sede',
        'column' => 'name',
        'id_selected' => $venta->sede->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('cotizacione', 'Cotizacione:') !!}
    @livewire('components.search.search',[
        'model_name' => 'cotizacione',
        'column' => 'id',
        'id_selected' => $venta->cotizacione->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('cliente', 'Cliente:') !!}
    @livewire('components.search.search',[
        'model_name' => 'cliente',
        'column' => 'name',
        'id_selected' => $venta->cliente->id ?? null,
    ])
</div>











<!-- Total Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('total', 'Total:') !!}
    {!! Form::number('total', null, ['x-model' => 'form.total',  'class' => 'form-control', 'step' => 'any', 'required']) !!}
</div>

<!-- Cometarios Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('cometarios', 'Cometarios:') !!}
    {!! Form::text('cometarios', null, ['class' => 'form-control', 'maxlength' => 600, 'maxlength' => 600]) !!}
</div>