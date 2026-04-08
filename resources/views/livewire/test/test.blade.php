<div x-data="test()" x-init="inicio">

    {{-- @livewire('clientes.cliente-precio.clientes-cliente-precio') --}}

    <div class="mb-4" >
        <x-button wire:click="SendWhatsapp" >
            Enviar WATSAPP
        </x-button>
    </div>

    <div>
        <div class="btn btn-danger" wire:click="generarDTE">
            GENERAR DTE API
        </div>
    </div>

    <div class="mb-4" >
        <x-button wire:click="sumar">
            SUMAR con Livewire
        </x-button>
        {{ $resultado }}
    </div>

    <div class="mb-4" >
        <x-button wire:click="websocket" >
            SUMAR con Websocket
        </x-button>
        <span x-text="resultado"></span>
    </div>

    <div class="mb-4" >
        <x-button wire:click="sendMail" >
            Enviar CORREO
        </x-button>
    </div>    

    <div>
        <x-button x-on:click="sumar">
            SUMAR con ALPINE
        </x-button>
        <span x-text="resultado"></span>
    </div>

    <div>
        <div class="btn btn-primary" x-on:click="toast">
            TOAST
        </div>
    </div>


    <div>
        <div class="btn btn-success"  x-on:click="toast('HAHAHAHA')">
            TOAST
        </div>
    </div>

    
    @include('livewire.test.alpine')
    
</div>
