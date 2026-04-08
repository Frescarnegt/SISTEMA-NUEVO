<x-admin-layout>
	<x-slot name="header">
        Producto Presentacione {{ __('Detail') }}
    </x-slot>

    <div class="row">
        <h4 class="pt-1 mb-4 col-12">
            <span class="text-muted fw-light">{{ __('Detail') }} Producto Presentacione</span> {{ $productoPresentacione->name  }}
        </h4>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                @include('admin.producto_presentaciones.show_fields')
            </div>
        </div>
    </div>

    <!-- Insert hasMany -->

    @can("productos.show")
        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Productos</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.productos-table", [
                    "id" => $productoPresentacione->id,
                    "relation_name" => "producto_presentacione",
                    "type" => "HasMany",
                ])
            </div>
        </div>
    @endcan

    @can("productoEmpaques.show")
        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Producto Empaques</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.productoEmpaques-table", [
                    "id" => $productoPresentacione->id,
                    "relation_name" => "producto_presentacione",
                    "type" => "HasMany",
                ])
            </div>
        </div>
    @endcan

    <div class="card mt-2">
        <div class="card-body">
            @can('productoPresentaciones.edit')
                <a href="{{ route('productoPresentaciones.edit', $productoPresentacione->id) }}" class="btn btn-primary float-end me-2">
                    <span class="mx-2">{{ __('Edit') }}</span>
                    <i class="fal fa-edit"></i>
                </a> 
            @endcan
            <a href="{{ route('productoPresentaciones.index') }}" class="btn btn-danger float-end me-2" >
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