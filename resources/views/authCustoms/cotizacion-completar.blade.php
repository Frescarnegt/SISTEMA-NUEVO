<x-admin-layout>
    <x-slot name="header">
        Completar Cotización
    </x-slot>
    @livewire("cotizaciones.cotizacion-completar.cotizacion-completar",[
        "cotizacion_id" => $cotizacion_id
    ])
</x-admin-layout>