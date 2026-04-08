<x-admin-layout>
    <x-slot name="header">
        Registrar pago a Cotización {{ $cotizacion_id }}
    </x-slot>

    @livewire('pagos.realizar-pago.realizar-pago', ['cotizacion_id' => $cotizacion_id])

</x-admin-layout>