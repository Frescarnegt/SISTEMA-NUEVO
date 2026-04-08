<x-admin-layout>
    <x-slot name="header">
        DATOS DEL CLIENTE
    </x-slot>
    @livewire("clientes.cliente.show", ["cliente" => $cliente])
</x-admin-layout>