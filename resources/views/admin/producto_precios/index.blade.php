<x-admin-layout>
	<x-slot name="header">
        Producto Precios
    </x-slot>
    <div class="row">
        <h4 class="pt-1 mb-4 col-6">
            <span class="text-muted fw-light">Producto Precios</span>
        </h4>
        <div class="col-6">

            @hasrole('DEV')
                @livewire('make-seeder.make-seeder',[ 'table' => 'producto_precios',])
            @endcan

            @hasrole('DEV')
                @livewire('run-seeder.run-seeder',[ 'class' => 'ProductoPreciosTableSeeder',])
            @endcan
        </div>
    </div>

    @if(auth()->user()->can('productoPrecios.create') OR auth()->user()->can('productoPrecios.update'))
        @livewire("productos.precio-productos.precio-productos")
    @else
        <div class="card">
            @include('flash::message')
            <div class="card-body p-2">
                @livewire('DataTables.producto-precios-table', [])
            </div>
        </div>
    @endcan

	<x-slot name="styles">
        
    </x-slot>

    <x-slot name="scripts">
        
    </x-slot>
</x-admin-layout>