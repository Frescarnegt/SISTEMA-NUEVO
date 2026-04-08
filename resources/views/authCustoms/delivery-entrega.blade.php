<x-admin-layout>
    <x-slot name="header">
        Entregas de Pedidos
    </x-slot>

    <x-slot name="styles">
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    </x-slot>

    @livewire("delivery.delivery-entrega.delivery-entrega")
</x-admin-layout>