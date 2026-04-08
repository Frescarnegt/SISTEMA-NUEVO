<x-admin-layout>
	<x-slot name="header">
        Detalle entre sedes
    </x-slot>

    <div class="row">
        <h4 class="pt-1 mb-4 col-12">
            <span class="text-muted fw-light">Detalle entre sedes</span> {{ $sedeTraslado->sedeEnvia->name  }} -> {{ $sedeTraslado->sedeRecibe->name  }}
        </h4>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                @include('admin.sede_traslados.show_fields')
            </div>
        </div>
    </div>

    <!-- Insert hasMany -->
    <div class="card mt-2">
        <div class="card-body my-2 py-0">
            <h4 class="">
                <span class="fw-light">Detalle del Traslado</span>
            </h4>
        </div>
        <div class="card-body pt-0">
            @livewire('DataTables.sede-traslado-detalles-table', [
                "id" => $sedeTraslado->id,
                "relation_name" => "sedeTraslado",
                "type" => "HasMany",
            ])
        </div>
    </div>
    

    <div class="card mt-2">
        <div class="card-body">
            <a href="{{ route('sedeTraslados.index') }}" class="btn btn-danger float-end me-2" >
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