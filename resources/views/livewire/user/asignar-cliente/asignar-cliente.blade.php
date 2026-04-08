<span x-data="asignarCliente()" x-init="inicio()" class="">
    
    <label for="cliente" class="form-label">ASIGNAR CLIENTE</label>

    <div class="btn btn-info w-100" wire:click="asignarCliente()">
        ASIGNAR CLIENTE
    </div>

    @include("livewire.user.asignar-cliente.asignar-cliente-alpine")
</span>