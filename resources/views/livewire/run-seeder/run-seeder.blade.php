<div x-data="runSeeder()" x-init="inicio()" >
    
    <div class="btn btn-danger float-end me-2" x-on:click="runSeeder" data-bs-toggle="tooltip" data-bs-placement="top" title="Class: {{ $class }}">
        <span class="mx-2">Ejecutar </span>
        <span class="ms-2"> 
            <i class="fa-light fa-seedling"></i>
        </span>
    </div>
    
    @include("livewire.run-seeder.run-seeder-alpine")
</div>