<div x-data="userEdit()" x-init="inicio()" class="">
    
    <div class="card">
        <div class="row card-body">
            <!-- Name Field -->
            <div class="form-group col-sm-4 py-2">
                {!! Form::label('name', 'Name:') !!}
                <input type="text" class="form-control" x-model="user.name"  autocomplete="false">
            </div>

            <!-- UserName Field -->
            <div class="form-group col-sm-4 py-2">
                {!! Form::label('username', 'User Name:') !!}
                <input type="text" class="form-control" x-model="user.username"  autocomplete="false">
            </div>

            <!-- Email Field -->
            <div class="form-group col-sm-4 py-2">
                {!! Form::label('email', 'Email:') !!}
                <input type="email" class="form-control" x-model="user.email"  autocomplete="false">
            </div>

            <!-- password Field -->
            <div class="form-group col-sm-4 py-2">
                <label for="password">Password</label>
                <template x-if="!show">
                    <div class="btn btn-primary w-100" x-on:click="showPassword">
                        Change Password
                    </div>
                </template>

                <template x-if="show && action == 'update'">
                    <div class="input-group">
                        <input type="text" class="form-control" placeholder="New Password" x-model="password"  autocomplete="false">
                        <button class="btn btn-outline-danger" type="button" x-on:click="showPassword">
                            <i class="fa-thin fa-ban"></i>
                        </button>
                    </div>
                </template>

                <template x-if="action == 'create'">
                    <input type="password" class="form-control" x-model="password" name="password" autocomplete="false">
                </template>
            </div>

            {{-- Asignar Cliente existente --}}
            @if ($user != null AND \App\Models\User::find($user['id'])->cliente->count() == 0)
                <div class="form-group col-sm-4 py-2">

                    @livewire('user.asignar-cliente.asignar-cliente', [
                        'user_id' => $user['id'],
                    ])
                    
                </div>

            @else

                @if($user != null)
                    <div class="form-group col-sm-4 py-2">
                        <label for="cliente" class="form-label">CLIENTE ASIGNADO</label> <br>
                        
                        <span class="text-success">
                            {{ \App\Models\User::find($user['id'])->cliente->first()->id }} - 
                            {{ \App\Models\User::find($user['id'])->cliente->first()->name }} 
                        </span>
                        
                    </div>

                @endif
            @endif
        </div>
    </div>

    <div class="card mt-2">
        <div class="card-header">
            <h5>Sedes</h5>
        </div>
        <div class="card-body row">
            <template x-for="sede in sedes">
                <div class="form-check col-3 mb-2">
                    <input 
                        class="form-check-input"
                        name="sedes[]"
                        type="checkbox" 
                        :value="sede.id" 
                        :checked="sede.selected"
                        x-model="sede.selected"
                    >
                    <span x-text="sede.name"></span>
                </div>
            </template>
        </div>
    </div>

    <div class="card mt-2">
        <div class="card-header">
            <h5>ROLES</h5>
        </div>
        <div class="card-body row">
            <template x-for="role in roles">
                <div class="col-4 form-group mb-3">
                    <div class="btn w-100" :class="role.selected ? 'btn-success': 'btn-outline-secondary'" x-on:click="selectRole(role)">
                        <span x-text="role.name"></span>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <div class="card mt-2">
        <div class="card-header">
            <h5>Permisos</h5>
        </div>
        <div class="card-body row">
            <template x-for="permission in permissionsFiltered">
                <div class="col-12 mt-3 ">
                    <h5 class="mb-0">
                        <span x-text="permission.module"></span>
                    </h5>
                    <div class="row">
                        <template x-for="p in permission.permissions">
                            <div class="col-3 ">
                                <div class="btn w-100 mb-2" :class="p.selected ? 'btn-success': p.selected2 ? 'btn-warning' : 'btn-outline-secondary'" data-bs-toggle="tooltip" data-bs-placement="top" data-bs-custom-class="tooltip-primary" :title="p.description" x-on:click="selectpermission(p.id)">
                                    <span x-text="p.action"></span>
                                </div>
                            </div>
                        </template> 
                    </div>
                </div>
            </template>
        </div>
    </div>

    <div class="card mt-2">
        <div class="card-body row">
            <div class="col-12 ">
                <template x-if="action == 'update'">
                    <button class="btn btn-primary float-end" x-on:click="updateUser" onclick="loader(true)">Update</button>
                </template>
                <template x-if="action == 'create'">
                    <button class="btn btn-primary float-end" x-on:click="createUser" onclick="loader(true)">Create User</button>
                </template>
                <a href="{{ route('users.index') }}">
                    <div class="btn btn-danger float-end mx-2">
                        Regresar
                    </div>
                </a>
            </div>
       </div>
    </div>


    @include("livewire.user-edit.user-edit-alpine")
</div>