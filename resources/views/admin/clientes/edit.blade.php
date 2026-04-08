<x-admin-layout>
	<x-slot name="header">
        {{ __('Edit') }} Cliente
    </x-slot>
    <div class="row">
        <h4 class="pt-1 mb-4 col-12">
            <span class="text-muted fw-light">{{ __('Edit record') }} Cliente</span> {{ $cliente['name'] }}
        </h4>
    </div>
    
    {!! Form::model($cliente, ['route' => ['clientes.update', $cliente['id']], 'method' => 'patch', 'files' => true]) !!}
    
    @include('adminlte-templates::common.errors')    
    @include('admin.clientes.fields')
    

    <div class="card mt-2 mb-4" x-data="{ button: true }">
        <div class="card-body">
            <button id="send" type="submit" class="btn btn-success float-end" :class="!button ? 'disabled' : '' " x-on:click="button=false; " onclick="loader(true)">
                <span class="px-2">{{ __('Save') }}</span>
                <i class="fal fa-save"></i>
            </button>
            <a href="{{ route('clientes.index') }}" class="btn btn-danger float-end me-2" >
                <span class="px-2">{{ __('Cancel') }}</span>
                <i class="fal fa-ban"></i>
            </a>
        </div>
    </div>
    {!! Form::close() !!}

    @if(isset($cliente))
        @hasanyrole('DEV|SUPERADMIN')
            @livewire('clientes.cliente-precio.clientes-cliente-precio',["cliente_id" => $cliente['id'] ])
        @endhasanyrole
    @endif

	<x-slot name="styles">
        
    </x-slot>

    <x-slot name="scripts">
        
    </x-slot>
</x-admin-layout>