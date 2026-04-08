<x-admin-layout>
	<x-slot name="header">
    Sede Recepciones
    </x-slot>
    <div class="row">
        <h4 class="pt-1 mb-4 col-6">
            <span class="text-muted fw-light">Sede Recepciones</span>
        </h4>
        <div class="col-6">
            @can('sedeTraslados.show')
                <a href="{{ route('sedeTraslados.index') }}" class="btn btn-info float-end">
                    <span class="ms-2">
                        <i class="fa-duotone fa-solid fa-people-carry-box"></i>
                    </span>
                    <span class="mx-2">Traslados</span>
                </a>
            @endcan
        </div>
    </div>
    <div class="card">
        @include('flash::message')
        <div class="card-body p-2">
            @livewire('DataTables.sede-recepciones-table', [])
        </div>
    </div>
	<x-slot name="styles">
        
    </x-slot>

    <x-slot name="scripts">
        
    </x-slot>
</x-admin-layout>