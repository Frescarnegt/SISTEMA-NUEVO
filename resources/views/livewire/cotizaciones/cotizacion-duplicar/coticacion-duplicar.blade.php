<span x-data="coticacionDuplicar()" x-init="inicio()" class="">
    <div class="btn btn-success p-2 " wire:click="duplicarCotizacion()" onclick="loader(true)"  data-bs-toggle="tooltip" data-bs-placement="top" title="DUPLICAR">
        <i class="fa-thin fa-copy"></i>
    </div>

    @include("livewire.cotizaciones.cotizacion-duplicar.coticacion-duplicar-alpine")
</span>