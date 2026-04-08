<x-admin-layout>
	<x-slot name="header">
        Venta {{ __('Detail') }}
    </x-slot>

    <div class="row">
        <h4 class="pt-1 mb-4 col-12">
            <span class="text-muted fw-light">{{ __('Detail') }} Venta</span> {{ $venta->name  }}
        </h4>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                @include('admin.ventas.show_fields')
            </div>
        </div>
    </div>

    <!-- Insert hasMany -->

    @can("ventaDetalles.show")
        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Venta Detalles</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.ventaDetalles-table", [
                    "id" => $venta->id,
                    "relation_name" => "venta",
                    "type" => "HasMany",
                ])
            </div>
        </div>
    @endcan

    @can("pagos.show")
        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Pagos</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.pagos-table", [
                    "id" => $venta->id,
                    "relation_name" => "venta",
                    "type" => "HasMany",
                ])
            </div>
        </div>
    @endcan

    @can("facturas.show")
        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Facturas</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.facturas-table", [
                    "id" => $venta->id,
                    "relation_name" => "venta",
                    "type" => "HasMany",
                ])
            </div>
        </div>
    @endcan

    @can("asignarPilotoEnvios.show")
        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Asignar Piloto Envios</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.asignarPilotoEnvios-table", [
                    "id" => $venta->id,
                    "relation_name" => "venta",
                    "type" => "HasMany",
                ])
            </div>
        </div>
    @endcan

    @can("asignarCarniceroVentas.show")
        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Asignar Carnicero Ventas</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.asignarCarniceroVentas-table", [
                    "id" => $venta->id,
                    "relation_name" => "venta",
                    "type" => "HasMany",
                ])
            </div>
        </div>
    @endcan

    <div class="card mt-2">
        <div class="card-body">
            @can('ventas.edit')
                <a href="{{ route('ventas.edit', $venta->id) }}" class="btn btn-primary float-end me-2">
                    <span class="mx-2">{{ __('Edit') }}</span>
                    <i class="fal fa-edit"></i>
                </a> 
            @endcan
            <a href="{{ route('ventas.index') }}" class="btn btn-danger float-end me-2" >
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