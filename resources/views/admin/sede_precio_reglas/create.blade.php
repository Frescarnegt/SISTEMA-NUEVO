<x-admin-layout>
	<x-slot name="header">
    {{ __('Create') }} Regla Precio  Sede
    </x-slot>
    <div class="row">
        <h4 class="pt-1 mb-4 col-12">
            <span class="text-muted fw-light">Regla de Pesos por sede</span>
        </h4>
    </div>

    @livewire("sedes.sede-precios.sede-precios")

	<x-slot name="styles">
        
    </x-slot>

    <x-slot name="scripts">
        
    </x-slot>
</x-admin-layout>