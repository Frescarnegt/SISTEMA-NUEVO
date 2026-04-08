<x-admin-layout>
	<x-slot name="header">
        Cliente Tipo {{ __('Detail') }}
    </x-slot>

    <div class="row">
        <h4 class="pt-1 mb-4 col-12">
            <span class="text-muted fw-light">{{ __('Detail') }} Cliente Tipo</span> {{ $clienteTipo->name  }}
        </h4>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                @include('admin.cliente_tipos.show_fields')
            </div>
        </div>
    </div>

    <!-- Insert hasMany -->

    @can("productoPrecios.show")
        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Producto Precios</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.productoPrecios-table", [
                    "id" => $clienteTipo->id,
                    "relation_name" => "cliente_tipo",
                    "type" => "HasMany",
                ])
            </div>
        </div>
    @endcan

    @can("clientes.show")
        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Clientes</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.clientes-table", [
                    "id" => $clienteTipo->id,
                    "relation_name" => "cliente_tipo",
                    "type" => "HasMany",
                ])
            </div>
        </div>
    @endcan

    <div class="card mt-2">
        <div class="card-body">
            @can('clienteTipos.edit')
                <a href="{{ route('clienteTipos.edit', $clienteTipo->id) }}" class="btn btn-primary float-end me-2">
                    <span class="mx-2">{{ __('Edit') }}</span>
                    <i class="fal fa-edit"></i>
                </a> 
            @endcan
            <a href="{{ route('clienteTipos.index') }}" class="btn btn-danger float-end me-2" >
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