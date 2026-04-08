<div class="card-body p-2">
            @@livewire('{{ config('laravel_generator.livewire_tables') }}.{{  $config->modelNames->dashedPlural }}-table', [])
        </div>