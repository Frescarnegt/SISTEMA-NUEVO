

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('user', 'User:') !!}
    @livewire('components.search.search',[
        'model_name' => 'user',
        'column' => 'name',
        'id_selected' => $trasladoDetalle->user->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('sedeTraslado', 'SedeTraslado:') !!}
    @livewire('components.search.search',[
        'model_name' => 'sedeTraslado',
        'column' => 'name',
        'id_selected' => $trasladoDetalle->sedeTraslado->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('productoProduccione', 'ProductoProduccione:') !!}
    @livewire('components.search.search',[
        'model_name' => 'productoProduccione',
        'column' => 'name',
        'id_selected' => $trasladoDetalle->productoProduccione->id ?? null,
    ])
</div>





<!-- Comentario Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('comentario', 'Comentario:') !!}
    {!! Form::text('comentario', null, ['class' => 'form-control', 'maxlength' => 250, 'maxlength' => 250]) !!}
</div>

<!-- Recibido Field -->
<div class="form-group col-sm-4 py-2">
    {!! Form::label('recibido', 'Recibido:') !!}
    {!! Form::date('recibido', $trasladoDetalle->recibido ?? today(), ['class' => 'form-control','id'=>'recibido']) !!}
</div>