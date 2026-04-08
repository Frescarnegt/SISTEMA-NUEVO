<div x-data="makeSeeder()" x-init="inicio()" >
    
    <div class="btn btn-success float-end me-2" x-on:click="makeSeeder" data-bs-toggle="tooltip" data-bs-placement="top" title="Table: {{ $table }}">
        <span class="mx-2">Crear </span>
        <span class="ms-2"> 
            <i class="fa-thin fa-bag-seedling"></i>
        </span>
    </div>
    
    @include("livewire.make-seeder.make-seeder-alpine")
</div>