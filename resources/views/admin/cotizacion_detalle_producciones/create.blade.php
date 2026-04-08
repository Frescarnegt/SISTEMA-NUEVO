<x-admin-layout>
	<x-slot name="header">
{{ __('Create') }} Cotizacion Detalle Produccione
    </x-slot>
    <div class="row">
        <h4 class="pt-1 mb-4 col-12">
            <span class="text-muted fw-light">{{ __('New record Fields') }} Cotizacion Detalle Produccione</span>
        </h4>
    </div>
    {!! Form::open(['route' => 'cotizacionDetalleProducciones.store', 'files' => true]) !!}
    <div class="card" >
        @include('adminlte-templates::common.errors')
        <div class="card-body">
            <div class="row">
                @include('admin.cotizacion_detalle_producciones.fields')
            </div>
        </div>
    </div>

    <div class="card mt-2" x-data="{ button: true}">
        <div class="card-body" >
            <button id="send" type="submit" class="btn btn-primary float-end" :class="!button ? 'disabled' : '' " x-on:click="button=false; " onclick="loader(true)">
                <span class="px-2">{{ __('Save') }}</span>
                <i class="fal fa-save"></i>
            </button>
            
            <a href="{{ route('cotizacionDetalleProducciones.index') }}" class="btn btn-danger float-end me-2" >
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