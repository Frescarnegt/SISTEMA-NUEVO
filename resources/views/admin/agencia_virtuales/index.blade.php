<x-admin-layout>
	<x-slot name="header">
    Agencia Virtuales
    </x-slot>
    <div class="row">
        <h4 class="pt-1 mb-4 col-6">
            <span class="text-muted fw-light">Agencia Virtuales</span>
        </h4>
        <div class="col-6">

            @if(App\Models\AgenciaVirtuale::count() == 0)
                @can('agenciaVirtuales.create')
                    <a href="{{ route('agenciaVirtuales.create') }}" class="btn btn-primary float-end">
                        <span class="ms-2">
                            <i class="fa-light fa-circle-plus"></i>
                        </span>
                        <span class="mx-2">{{ __('Create') }}</span>
                    </a>
                @endcan
            @endif

            @if(App\Models\AgenciaVirtuale::count() > 0)
                @can('agenciaVirtuales.create')
                    @livewire('agencias-virutal.agencia-virtual-test.agencia-virtual-test')
                @endcan
            @endif
            
            @hasrole('DEV')
                @livewire('make-seeder.make-seeder',[ 'table' => 'agencia_virtuales',])
            @endcan

            @hasrole('DEV')
                @livewire('run-seeder.run-seeder',[ 'class' => 'AgenciaVirtualesTableSeeder',])
            @endcan
        </div>
    </div>
    <div class="card">
        @include('flash::message')
        <div class="card-body p-2">
            @livewire('DataTables.agencia-virtuales-table', [])
        </div>
    </div>
	<x-slot name="styles">
        
    </x-slot>

    <x-slot name="scripts">
        
    </x-slot>
</x-admin-layout>