@php
    echo '<x-admin-layout>'. "\n" ;
    echo "\t".'<x-slot name="header">'. "\n";
@endphp
    {{ $config->modelNames->humanPlural }}
    @php
        echo '</x-slot>' . "\n";
    @endphp
    <div class="row">
        <h4 class="pt-1 mb-4 col-6">
            <span class="text-muted fw-light">{{ $config->modelNames->humanPlural }}</span>
        </h4>
        <div class="col-6">
            @@can('{!! $config->modelNames->camelPlural !!}.create')
                <a href="@{{ route('{!! $config->prefixes->getRoutePrefixWith('.') !!}{!! $config->modelNames->camelPlural !!}.create') }}" class="btn btn-primary float-end">
                    <span class="ms-2">
                        <i class="fa-light fa-circle-plus"></i>
                    </span>
                    <span class="mx-2">@{{ __('Create') }}</span>
                </a>
            @@endcan

            @@hasrole('DEV')
                @@livewire('make-seeder.make-seeder',[ 'table' => '{!! $config->modelNames->snakePlural !!}',])
            @@endcan

            @@hasrole('DEV')
                @@livewire('run-seeder.run-seeder',[ 'class' => '{!!$config->modelNames->plural!!}TableSeeder',])
            @@endcan
        </div>
    </div>
    <div class="card">
        @@include('flash::message')
        {!! $table !!}
    </div>
@php
    echo "\t".'<x-slot name="styles">
        
    </x-slot>

    <x-slot name="scripts">
        
    </x-slot>' . "\n";
    echo '</x-admin-layout>';
@endphp