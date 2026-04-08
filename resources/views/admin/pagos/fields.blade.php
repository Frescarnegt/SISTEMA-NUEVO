<div class='form-group col-sm-4 py-2'>
    {!! Form::label('user', 'User:') !!}
    <div class="form-control">
        {{ $pago->user->name }}
    </div>
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('pagoTipo', 'PagoTipo:') !!}
    @livewire('components.search.search',[
        'model_name' => 'pagoTipo',
        'column' => 'name',
        'id_selected' => $pago->pagoTipo->id ?? null,
    ])
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('cotizacione', 'Cotizacione:') !!}
    <div class="form-control">
        {{ $pago->cotizacione_id }}
    </div>
</div>

<div class='form-group col-sm-4 py-2'>
    {!! Form::label('cliente', 'Cliente:') !!}
    <div class="form-control">
        {{ $pago->cliente->name }}
    </div>
</div>

@php
    $userHasRole = auth()->user()?->hasAnyRole(['DEV', 'SUPERADMIN']) ?? false;
    $pagoEsDeHoy = $pago?->created_at?->isToday() ?? false;
@endphp

<!-- Valor Field -->
@if ($userHasRole || $pagoEsDeHoy)
    <div class="form-group col-sm-4 py-2">
        {!! Form::label('valor', 'Valor:') !!}
        {!! Form::number('valor', null, ['x-model' => 'form.valor',  'class' => 'form-control', 'step' => 'any', 'required']) !!}
    </div>
@endif