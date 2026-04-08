

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('venta', 'Venta:') !!}
    @livewire('components.search.search',[
        'model_name' => 'venta',
        'column' => 'name',
        'id_selected' => $asignarCarniceroVenta->venta->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('user', 'User:') !!}
    @livewire('components.search.search',[
        'model_name' => 'user',
        'column' => 'name',
        'id_selected' => $asignarCarniceroVenta->user->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('cotizacione', 'Cotizacione:') !!}
    @livewire('components.search.search',[
        'model_name' => 'cotizacione',
        'column' => 'name',
        'id_selected' => $asignarCarniceroVenta->cotizacione->id ?? null,
    ])
</div>



