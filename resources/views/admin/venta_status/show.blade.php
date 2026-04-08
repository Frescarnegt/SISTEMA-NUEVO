<x-admin-layout>
	<x-slot name="header">
        Venta Statu {{ __('Detail') }}
    </x-slot>

    <div class="row">
        <h4 class="pt-1 mb-4 col-12">
            <span class="text-muted fw-light">{{ __('Detail') }} Venta Statu</span> {{ $ventaStatu->name  }}
        </h4>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                @include('admin.venta_status.show_fields')
            </div>
        </div>
    </div>

    <!-- Insert hasMany -->

    @can("ventas.show")
        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Ventas</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.ventas-table", [
                    "id" => $ventaStatu->id,
                    "relation_name" => "venta_statu",
                    "type" => "HasMany",
                ])
            </div>
        </div>
    @endcan

    @can("cotizaciones.show")
        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Cotizaciones</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.cotizaciones-table", [
                    "id" => $ventaStatu->id,
                    "relation_name" => "venta_statu",
                    "type" => "HasMany",
                ])
            </div>
        </div>
    @endcan

    <div class="card mt-2">
        <div class="card-body">
            @can('ventaStatus.edit')
                <a href="{{ route('ventaStatus.edit', $ventaStatu->id) }}" class="btn btn-primary float-end me-2">
                    <span class="mx-2">{{ __('Edit') }}</span>
                    <i class="fal fa-edit"></i>
                </a> 
            @endcan
            <a href="{{ route('ventaStatus.index') }}" class="btn btn-danger float-end me-2" >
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