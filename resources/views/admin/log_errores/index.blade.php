<x-admin-layout>
	<x-slot name="header">
    Log Errores
    </x-slot>
    <div class="row">
        <h4 class="pt-1 mb-4 col-6">
            <span class="text-muted fw-light">Log Errores</span>
        </h4>
        <div class="col-6">
            @can('logErrores.create')
                <a href="{{ route('logErrores.create') }}" class="btn btn-primary float-end">
                    <span class="ms-2">
                        <i class="fa-light fa-circle-plus"></i>
                    </span>
                    <span class="mx-2">{{ __('Create') }}</span>
                </a>
            @endcan

            @hasrole('DEV')
                @if(App\Models\LogErrore::count() > 0)
                    <a href="{{ route('logErrores.truncate') }}" class="btn btn-danger float-end me-2">
                        <span class="ms-2">
                            <i class="fa-light fa-trash"></i>
                        </span>
                        <span class="mx-2">TRUNCATE</span>
                    </a>
                @endif
            @endhasrole
        </div>
    </div>
    <div class="card">
        @include('flash::message')
        <div class="card-body p-2">
            @livewire('DataTables.log-errores-table', [])
        </div>
    </div>
	<x-slot name="styles">
        
    </x-slot>

    <x-slot name="scripts">
        
    </x-slot>
</x-admin-layout>