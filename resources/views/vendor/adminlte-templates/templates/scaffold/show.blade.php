@php
    echo '<x-admin-layout>'. "\n" ;
    echo "\t".'<x-slot name="header">'. "\n";
@endphp
        {{ $config->modelNames->human }} @{{ __('Detail') }}
    @php
        echo '</x-slot>' . "\n";
    @endphp

    <div class="row">
        <h4 class="pt-1 mb-4 col-12">
            <span class="text-muted fw-light">@{{ __('Detail') }} {{ $config->modelNames->human }}</span> @{{ ${!! $config->modelNames->camel !!}->name  }}
        </h4>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                @@include('{{ $config->prefixes->getViewPrefixForInclude() }}{{ $config->modelNames->snakePlural }}.show_fields')
            </div>
        </div>
    </div>

    <!-- Insert hasMany -->

    <div class="card mt-2">
        <div class="card-body">
            @@can('{!! $config->prefixes->getRoutePrefixWith('.') !!}{!! $config->modelNames->camelPlural !!}.edit')
                <a href="@{{ route('{!! $config->prefixes->getRoutePrefixWith('.') !!}{!! $config->modelNames->camelPlural !!}.edit', ${!! $config->prefixes->getRoutePrefixWith('.') !!}{!! $config->modelNames->camel !!}->id) }}" class="btn btn-primary float-end me-2">
                    <span class="mx-2">@{{ __('Edit') }}</span>
                    <i class="fal fa-edit"></i>
                </a> 
            @@endcan
            <a href="@{{ route('{!! $config->prefixes->getRoutePrefixWith('.') !!}{!! $config->modelNames->camelPlural !!}.index') }}" class="btn btn-danger float-end me-2" >
                <span class="px-2">@{{ __('Back') }}</span>
                <i class="fal fa-ban"></i>
            </a>
        </div>
    </div>
@php
    echo "\t".'<x-slot name="styles">
        
    </x-slot>

    <x-slot name="scripts">
        
    </x-slot>' . "\n";
    echo '</x-admin-layout>';
@endphp