<x-admin-layout>
	<x-slot name="header">
    Delivery Sede Traslados
    </x-slot>
    <div class="row">
        <h4 class="pt-1 mb-4 col-4">
            <span class="text-muted fw-light">Delivery Sede Traslados</span>
        </h4>
    </div>
    <div class="card">
        @include('flash::message')
        <div class="card-body p-2">
            @livewire('DataTables.sede-delivery-table', [])
        </div>
    </div>
	<x-slot name="styles">
        
    </x-slot>

    <x-slot name="scripts">
        
    </x-slot>
</x-admin-layout>