<div x-data="cotizacionNueva()" x-init="inicio()" class="row">

    {{-- cotizacion nueva --}}
    <template x-if="!modal">
        @include("livewire.cotizaciones.cotizacion-nueva.cotizacion")
    </template>

    {{-- Nuevo Cliente --}}
    <template x-if="modal">
        @include("livewire.cotizaciones.cotizacion-nueva.cliente-nuevo")
    </template>
    
    @include("livewire.cotizaciones.cotizacion-nueva.cotizacion-nueva-alpine")
</div>