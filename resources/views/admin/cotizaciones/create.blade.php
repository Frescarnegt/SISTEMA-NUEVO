<x-admin-layout>
	<x-slot name="header">
        Nueva Cotización
    </x-slot>
    <div class="row">
        <h4 class="pt-1 mb-4 col-6">
            <span class="text-muted fw-light">Nueva Cotización</span> 
        </h4>

        <h4 class="pt-1 mb-4 col-6">
            @livewire('agencias-virutal.agencia-virtual-test.agencia-virtual-test')
        </h4>
        
    </div>
    
    @livewire('cotizaciones.cotizacion-nueva.cotizacion-nueva')

	<x-slot name="styles">
        
    </x-slot>

    <x-slot name="scripts">
        
    </x-slot>
</x-admin-layout>