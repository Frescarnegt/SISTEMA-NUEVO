<x-admin-layout>
	<x-slot name="header">
        Sede {{ __('Detail') }}
    </x-slot>

    <div class="row">
        <h4 class="pt-1 mb-4 col-12">
            <span class="text-muted fw-light">{{ __('Detail') }} Sede</span> {{ $sede->name  }}
        </h4>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                @include('admin.sedes.show_fields')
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
                    "id" => $sede->id,
                    "relation_name" => "sede",
                    "type" => "HasMany",
                ])
            </div>
        </div>
    @endcan

    @can("sedeUsers.show")
        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Sede Users</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.sedeUsers-table", [
                    "id" => $sede->id,
                    "relation_name" => "sede",
                    "type" => "HasMany",
                ])
            </div>
        </div>
    @endcan

    @can("sedeTraslado1s.show")
        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Sede Traslado1s</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.sedeTraslado1s-table", [
                    "id" => $sede->id,
                    "relation_name" => "sede",
                    "type" => "HasMany",
                ])
            </div>
        </div>
    @endcan

    @can("sedeTraslados.show")
        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Sede Traslados</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.sedeTraslados-table", [
                    "id" => $sede->id,
                    "relation_name" => "sede",
                    "type" => "HasMany",
                ])
            </div>
        </div>
    @endcan

    @can("sedePrecioReglas.show")
        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Sede Precio Reglas</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.sedePrecioReglas-table", [
                    "id" => $sede->id,
                    "relation_name" => "sede",
                    "type" => "HasMany",
                ])
            </div>
        </div>
    @endcan

    @can("productoProducciones.show")
        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Producto Producciones</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.productoProducciones-table", [
                    "id" => $sede->id,
                    "relation_name" => "sede",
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
                    "id" => $sede->id,
                    "relation_name" => "sede",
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
                    "id" => $sede->id,
                    "relation_name" => "sede",
                    "type" => "HasMany",
                ])
            </div>
        </div>
    @endcan

    <div class="card mt-2">
        <div class="card-body">
            @can('sedes.edit')
                <a href="{{ route('sedes.edit', $sede->id) }}" class="btn btn-primary float-end me-2">
                    <span class="mx-2">{{ __('Edit') }}</span>
                    <i class="fal fa-edit"></i>
                </a> 
            @endcan
            <a href="{{ route('sedes.index') }}" class="btn btn-danger float-end me-2" >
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