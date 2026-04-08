<div x-data="roles()" x-init="inicio()" class="row">
    <div>
        @hasrole('DEV')
            @livewire('make-seeder.make-seeder',[ 'table' => 'roles',])
        @endcan

        @hasrole('DEV')
            @livewire('make-seeder.make-seeder',[ 'table' => 'role_has_permissions',])
        @endcan
    </div>
    <div class="row g-4">
        <template x-for="role in roles">
            <div class="col-xl-4 col-lg-6 col-md-6">
                <div class="card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <h5 class="fw-normal mb-2">  <i class="fa-thin fa-user"></i> = <span x-text="users.filter((user) => { return user.user_roles.find( (r) => { return r == role.id  })  } ).length" class="fs-4"></span></h5>
                            <ul class="list-unstyled d-flex align-items-center avatar-group mb-0">
                                <template x-for="user in users.filter((user) => { return user.user_roles.find( (r) => { return r == role.id  })  } ).slice(0, 10)">
                                    <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top"
                                        :title="user.name" class="avatar avatar-sm pull-up">
                                        <a :href="'users/'+user.id+'/edit'">
                                            <img class="rounded-circle" :src="user.profile_photo_url ? user.profile_photo_url : '{{ asset('assets/img/avatars/1.png') }}' "
                                                alt="Avatar">
                                        </a>
                                    </li>
                                </template>
                                <template x-if="users.filter((user) => { return user.user_roles.find( (r) => { return r == role.id  })  } ).length > 10">
                                    <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top"
                                        title="More..." class="avatar avatar-sm pull-up">
                                        <img src="{{ asset('assets/img/avatars/1.png') }}" class="rounded-circle bg-info" ></img>
                                    </li>
                                </template>
                            </ul>
                        </div>
                        <div class="d-flex justify-content-between align-items-end mt-1">
                            <div class="role-heading">
                                <h4 class="mb-1">
                                    <span x-text="role.name"></span>
                                </h4>
                                <span x-text="role.permissions.length"></span> Permissions
                                <div>
                                    <a :href="'{{ route('roles.index') }}' +'/'+ role.id +''" class="role-edit-modal">
                                        <span>Show Role</span>
                                    </a>
                                </div>
                                @can('roles.edit')
                                    <div>
                                        <a :href="'{{ route('roles.index') }}' +'/'+ role.id +'/edit'" class="text-success">
                                            <span>Edit Role</span>
                                        </a>
                                    </div>
                                @endcan
                            </div>
                            <a href="javascript:void(0);" class="text-muted"><i class="ti ti-copy ti-md"></i></a>
                        </div>

                        
                    </div>
                </div>
            </div>
        </template>

        {{-- Usuario sin roles --}}
        <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <h5 class="fw-normal mb-2">  <i class="fa-thin fa-user"></i> = <span x-text="users.filter((user) => { return user.user_roles.length == 0}).length" class="fs-4"></span></h5>
                        <ul class="list-unstyled d-flex align-items-center avatar-group mb-0">
                            <template x-for="user in users.filter((user) => { return user.user_roles.length == 0}).slice(0, 10)">
                                <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top"
                                    :title="user.name" class="avatar avatar-sm pull-up">
                                    <a :href="'users/'+user.id+'/edit'">
                                        <img class="rounded-circle" :src="user.profile_photo_url ? user.profile_photo_url : '{{ asset('assets/img/avatars/1.png') }}' "
                                        alt="Avatar">
                                    </a>
                                </li>
                            </template>
                            <template x-if="users.filter((user) => { return user.user_roles.find( (r) => { return r.length == 0  })  } ).length > 10">
                                <li data-bs-toggle="tooltip" data-popup="tooltip-custom" data-bs-placement="top"
                                    title="More..." class="avatar avatar-sm pull-up">
                                    <img src="{{ asset('assets/img/avatars/1.png') }}" class="rounded-circle bg-info" ></img>
                                </li>
                            </template>
                        </ul>
                    </div>
                    <div class="d-flex justify-content-between align-items-end mt-1">
                        <div class="role-heading">
                            <h4 class="mb-1">
                                <span >SIN ROL</span>
                            </h4>
                        </div>
                        <a href="javascript:void(0);" class="text-muted"><i class="ti ti-copy ti-md"></i></a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-lg-6 col-md-6">
            <div class="card h-100">
                <div class="row h-100">
                    <div class="col-sm-5">
                        <div class="d-flex align-items-end h-100 justify-content-center mt-sm-0 mt-3">
                            <img src="{{ asset('assets/img/illustrations/add-new-roles.png') }}"
                                class="img-fluid mt-sm-4 mt-md-0" alt="add-new-roles" width="83">
                        </div>
                    </div>
                    <div class="col-sm-7">
                        <div class="card-body text-sm-end text-center ps-sm-0">
                            <a href="{{ route('roles.create') }}"  class="btn btn-primary mb-2 text-nowrap add-new-role">
                                Add New Role
                            </a>
                            <p class="mb-0 mt-1">Add role, if it does not exist</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @include('livewire.roles.roles-alpine')
</div>
