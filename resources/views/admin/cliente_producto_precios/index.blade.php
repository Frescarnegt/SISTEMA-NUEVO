<x-admin-layout>
	<x-slot name="header">
    Cliente Producto Precios
    </x-slot>
    <div class="row">
        <h4 class="pt-1 mb-4 col-6">
            <span class="text-muted fw-light">Cliente Producto Precios</span>
        </h4>
        <div class="col-6">
            @can('clienteProductoPrecios.create')
                <a href="{{ route('clienteProductoPrecios.create') }}" class="btn btn-primary float-end">
                    <span class="ms-2">
                        <i class="fa-light fa-circle-plus"></i>
                    </span>
                    <span class="mx-2">{{ __('Create') }}</span>
                </a>
            @endcan

            @hasrole('DEV')
                @livewire('make-seeder.make-seeder',[ 'table' => 'cliente_producto_precios',])
            @endcan

            @hasrole('DEV')
                @livewire('run-seeder.run-seeder',[ 'class' => 'ClienteProductoPreciosTableSeeder',])
            @endcan
        </div>
    </div>
    <div class="card">
        @include('flash::message')
        <div class="card-body p-2">
            @livewire('DataTables.cliente-producto-precios-table', [])
        </div>
    </div>
	<x-slot name="styles">
        
    </x-slot>

    <x-slot name="scripts">
        
    </x-slot>
</x-admin-layout>