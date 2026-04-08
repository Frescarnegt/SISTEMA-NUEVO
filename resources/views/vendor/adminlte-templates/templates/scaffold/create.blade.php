@php
    echo '<x-admin-layout>'. "\n" ;
    echo "\t".'<x-slot name="header">'. "\n";
@endphp
@{{ __('Create') }} {{ $config->modelNames->human }}
    @php
        echo '</x-slot>' . "\n";
    @endphp
    <div class="row">
        <h4 class="pt-1 mb-4 col-12">
            <span class="text-muted fw-light">@{{ __('New record Fields') }} {{ $config->modelNames->human }}</span>
        </h4>
    </div>
    @{!! Form::open(['route' => '{{ $config->prefixes->getRoutePrefixWith('.') }}{{ $config->modelNames->camelPlural }}.store', 'files' => true]) !!}
    <div class="card" >
        @@include('adminlte-templates::common.errors')
        <div class="card-body">
            <div class="row">
                @@include('{{ $config->prefixes->getViewPrefixForInclude() }}{{ $config->modelNames->snakePlural }}.fields')
            </div>
        </div>
    </div>

    <div class="card mt-2" x-data="{ button: true}">
        <div class="card-body" >
            <button id="send" type="submit" class="btn btn-primary float-end" :class="!button ? 'disabled' : '' " x-on:click="button=false; " onclick="loader(true)">
                <span class="px-2">@{{ __('Save') }}</span>
                <i class="fal fa-save"></i>
            </button>
            
            <a href="@{{ route('{!! $config->prefixes->getRoutePrefixWith('.') !!}{!! $config->modelNames->camelPlural !!}.index') }}" class="btn btn-danger float-end me-2" >
                <span class="px-2">@{{ __('Cancel') }}</span>
                <i class="fal fa-ban"></i>
            </a>
        </div>
    </div>
    @{!! Form::close() !!}
@php
    echo "\t".'<x-slot name="styles">
        
    </x-slot>

    <x-slot name="scripts">
        
    </x-slot>' . "\n";
    echo '</x-admin-layout>';
@endphp