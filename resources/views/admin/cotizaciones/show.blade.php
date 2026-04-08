<x-admin-layout>
    <x-slot name="header">
        Cotización {{ $cotizacione->id }}
    </x-slot>

    @livewire("cotizaciones.cotizacion-show.cotizacion-show",[
        "cotizacion" => $cotizacione
    ])

    <x-slot name="styles">

    </x-slot>

    <x-slot name="scripts">

    </x-slot>
</x-admin-layout>
