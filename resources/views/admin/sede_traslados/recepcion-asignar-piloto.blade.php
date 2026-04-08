<x-admin-layout>
	<x-slot name="header">
        Asignar Piloto a Traslado entre sedes
    </x-slot>
    <div class="row">
        <h4 class="pt-1 mb-4 col-12">
            <span class="text-muted fw-light">Asignar Piloto a Traslado entre sedes</span>
        </h4>
    </div>
    
    @include('adminlte-templates::common.errors')
    
    @livewire("traslados.traslado-asignar-piloto.traslados-traslado-asignar-piloto",['sedeTraslado' => $sedeTraslado])
    
	<x-slot name="styles">
        
    </x-slot>

    <x-slot name="scripts">
        
    </x-slot>
</x-admin-layout>