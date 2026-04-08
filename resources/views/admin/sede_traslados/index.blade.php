<x-admin-layout>
	<x-slot name="header">
    Sede Traslados
    </x-slot>
    <div class="row">
        <h4 class="pt-1 mb-4 col-4">
            <span class="text-muted fw-light">Sede Traslados</span>
        </h4>
        <div class="col-8">
            @can('sedeTraslados.create')
                <a href="{{ route('sedeTraslados.create') }}" class="btn btn-primary float-end">
                    <span class="ms-2">
                        <i class="fa-light fa-circle-plus"></i>
                    </span>
                    <span class="mx-2">Nuevo Traslado</span>
                </a>

                <a href="{{ route('sedeTraslados.recepciones') }}" class="btn btn-info float-end me-2">
                    <span class="ms-2">
                        <i class="fa-light fa-boxes-packing"></i>
                    </span>
                    <span class="mx-2">Recepciones</span>
                </a>
            @endcan

            @hasrole('DEV')
                @livewire('make-seeder.make-seeder',[ 'table' => 'sede_traslados',])
            @endcan

            @hasrole('DEV')
                @livewire('run-seeder.run-seeder',[ 'class' => 'SedeTrasladosTableSeeder',])
            @endcan
        </div>
    </div>
    <div class="card">
        @include('flash::message')
        <div class="card-body p-2">
            @livewire('DataTables.sede-traslados-table', [])
        </div>
    </div>
	<x-slot name="styles">
        
    </x-slot>

    <x-slot name="scripts">
        
    </x-slot>
</x-admin-layout>