<x-admin-layout>
	<x-slot name="header">
        {{ __('Edit') }} Traslado Detalle
    </x-slot>
    <div class="row">
        <h4 class="pt-1 mb-4 col-12">
            <span class="text-muted fw-light">{{ __('Edit record') }} Traslado Detalle</span> {{ $trasladoDetalle->name }}
        </h4>
    </div>
    
    {!! Form::model($trasladoDetalle, ['route' => ['trasladoDetalles.update', $trasladoDetalle->id], 'method' => 'patch', 'files' => true]) !!}
    <div class="card" >
        <div class="">
            @include('adminlte-templates::common.errors')
            
            <div class="card-body">
                <div class="row">
                    @include('admin.traslado_detalles.fields')
                </div>
            </div>
        </div>
    </div>

    <div class="card mt-2" x-data="{ button: true }">
        <div class="card-body">
            <button id="send" type="submit" class="btn btn-primary float-end" :class="!button ? 'disabled' : '' " x-on:click="button=false; " onclick="loader(true)">
                <span class="px-2">{{ __('Save') }}</span>
                <i class="fal fa-save"></i>
            </button>
            <a href="{{ route('trasladoDetalles.index') }}" class="btn btn-danger float-end me-2" >
                <span class="px-2">{{ __('Cancel') }}</span>
                <i class="fal fa-ban"></i>
            </a>
        </div>
    </div>
    {!! Form::close() !!}

	<x-slot name="styles">
        
    </x-slot>

    <x-slot name="scripts">
        
    </x-slot>
</x-admin-layout>