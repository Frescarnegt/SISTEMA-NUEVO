<x-admin-layout>
	<x-slot name="header">
        Recepción y Aceptación de Traslado entre sedes
    </x-slot>
    <div class="row">
        <h4 class="pt-1 mb-4 col-12">
            <span class="text-muted fw-light">Recepción y Aceptación de Traslado entre sedes</span>
        </h4>
    </div>
    
    @include('adminlte-templates::common.errors')
    
    @livewire("traslados.traslado-recibir.traslados-traslado-recibir",['sedeTraslado' => $sedeTraslado])
    
	<x-slot name="styles">
        
    </x-slot>

    <x-slot name="scripts">
        
    </x-slot>
</x-admin-layout>