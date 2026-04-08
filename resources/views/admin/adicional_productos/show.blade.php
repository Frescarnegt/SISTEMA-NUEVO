<x-admin-layout>
	<x-slot name="header">
        Adicional Producto {{ __('Detail') }}
    </x-slot>

    <div class="row">
        <h4 class="pt-1 mb-4 col-12">
            <span class="text-muted fw-light">{{ __('Detail') }} Adicional Producto</span> {{ $adicionalProducto->name  }}
        </h4>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                @include('admin.adicional_productos.show_fields')
            </div>
        </div>
    </div>

    <!-- Insert hasMany -->

    @can("cotizacionAdicionalDetalles.show")
        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Cotizacion Adicional Detalles</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.cotizacionAdicionalDetalles-table", [
                    "id" => $adicionalProducto->id,
                    "relation_name" => "adicional_producto",
                    "type" => "HasMany",
                ])
            </div>
        </div>
    @endcan

    <div class="card mt-2">
        <div class="card-body">
            @can('adicionalProductos.edit')
                <a href="{{ route('adicionalProductos.edit', $adicionalProducto->id) }}" class="btn btn-primary float-end me-2">
                    <span class="mx-2">{{ __('Edit') }}</span>
                    <i class="fal fa-edit"></i>
                </a> 
            @endcan
            <a href="{{ route('adicionalProductos.index') }}" class="btn btn-danger float-end me-2" >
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