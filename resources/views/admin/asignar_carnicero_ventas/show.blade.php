<x-admin-layout>
	<x-slot name="header">
        Asignar Carnicero Venta {{ __('Detail') }}
    </x-slot>

    <div class="row">
        <h4 class="pt-1 mb-4 col-12">
            <span class="text-muted fw-light">{{ __('Detail') }} Asignar Carnicero Venta</span> {{ $asignarCarniceroVenta->name  }}
        </h4>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                @include('admin.asignar_carnicero_ventas.show_fields')
            </div>
        </div>
    </div>

    <!-- Insert hasMany -->

    <div class="card mt-2">
        <div class="card-body">
            @can('asignarCarniceroVentas.edit')
                <a href="{{ route('asignarCarniceroVentas.edit', $asignarCarniceroVenta->id) }}" class="btn btn-primary float-end me-2">
                    <span class="mx-2">{{ __('Edit') }}</span>
                    <i class="fal fa-edit"></i>
                </a> 
            @endcan
            <a href="{{ route('asignarCarniceroVentas.index') }}" class="btn btn-danger float-end me-2" >
                <span class="px-2">{{ __('Back') }}</span>
                <i class="fal fa-ban"></i>
            </a>
        </div>
    </div>
	<x-slot name="styles">
        
    </x-slot>

    <x-slot name="scripts">
        
    </x-slot>
</x-admin-layout>