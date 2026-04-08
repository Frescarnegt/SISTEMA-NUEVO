<x-admin-layout>
	<x-slot name="header">
    Sede Precio Reglas
    </x-slot>
    <div class="row">
        <h4 class="pt-1 mb-4 col-6">
            <span class="text-muted fw-light">Sede Pesos Reglas</span>
        </h4>
        <div class="col-6">
            @hasrole('DEV')
                @livewire('make-seeder.make-seeder',[ 'table' => 'sede_precio_reglas',])
            @endcan

            @hasrole('DEV')
                @livewire('run-seeder.run-seeder',[ 'class' => 'SedePrecioReglasTableSeeder',])
            @endcan
        </div>
    </div>
        
    @if(auth()->user()->can('sedePrecioReglas.create') OR auth()->user()->can('sedePrecioReglas.update'))
        @livewire("sedes.sede-precios.sede-precios")
    @else
        <div class="card">
            @include('flash::message')
            <div class="card-body p-2">
                @livewire('DataTables.sede-precio-reglas-table', [])
            </div>
        </div>
    @endcan
        
	<x-slot name="styles">
        
    </x-slot>

    <x-slot name="scripts">
        
    </x-slot>
</x-admin-layout>