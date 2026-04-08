<div x-data="rolePermissions()" x-init="inicio()" class="card">

    <div class="card-body">
        <div class="row">
            <div class="col-md-6 col-12 form-group">
                <label for="name">Role Name</label>
                <input type="text" class="form-control" x-model="name">
            </div>
            <div class="col-md-6 col-12 form-group">
                <label for="name">Guard Name</label>
                <input type="text" class="form-control" x-model="guard">
            </div>
        </div>
    </div>

    <div class="card-body">
        <div class="col-12 form-group">
            <div class="input-group">
                <input type="text" class="form-control" placeholder="Find Permission" x-model="search">
                <template x-if="search.length == 0">
                    <button class="btn btn-outline-success" type="button" x-on:click="selectAll()">All</button>
                </template>

                <template x-if="search.length > 0">
                    <button class="btn btn-outline-success" type="button" x-on:click="selectFiltered()">Filtered</button>
                </template>

                <button class="btn btn-outline-danger" type="button" x-on:click="clearAll()">Clear</button>
            </div>
        </div>
    
        <div class="row">
            <template x-for="permission in permissionsFiltered">
                <div class="col-12 mt-3 ">
                    <h5 class="mb-0">
                        <span x-text="permission.module"></span>
                    </h5>
                    <div class="row">
                        <template x-for="p in permission.permissions">
                            <div class="col-12 col-md-3 mb-2">
                                <div class="btn  w-100" :class="p.selected ? 'btn-success': 'btn-outline-secondary'" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="tooltip-primary" :title="p.description" x-on:click="changePermission(p.id)">
                                    <span x-text="p.action"></span>
                                </div>
                            </div>
                        </template> 
                    </div>
                </div>
            </template>
        </div>
    </div>
    <div class="card-body">
        <div class="col-12 mt-4">
            <template x-if="savePermissions && role != null">
                <button class="btn btn-primary float-end" x-on:click="updatePermission">Update</button>
            </template>
            <template x-if="role == null">
                <button class="btn btn-primary float-end" x-on:click="createRole">Create Role</button>
            </template>
            <a href="{{ route('roles.index') }}">
                <div class="btn btn-danger float-end mx-2">
                    Regresar
                </div>
            </a>
        </div>
   </div>

    @include("livewire.role-permissions.role-permissions-alpine")
</div>