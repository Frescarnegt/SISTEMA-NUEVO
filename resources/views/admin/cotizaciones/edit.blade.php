<x-admin-layout>
	<x-slot name="header">
        Editar Cotización {{ $cotizacione->id }}
    </x-slot>
    <div class="row">
        <h4 class="pt-1 mb-4 col-6">
            <span class="text-muted fw-light">Editar Cotización</span> {{ $cotizacione->id }}
        </h4>

        <h4 class="pt-1 mb-4 col-6">
            @livewire('agencias-virutal.agencia-virtual-test.agencia-virtual-test')
        </h4>
    </div>
    
    @livewire('cotizaciones.cotizacion-edit.cotizacion-edit',[
        'cotizacion_id' => $cotizacione->id,
    ])

	<x-slot name="styles">
        
    </x-slot>

    <x-slot name="scripts">
        
    </x-slot>
    
</x-admin-layout>