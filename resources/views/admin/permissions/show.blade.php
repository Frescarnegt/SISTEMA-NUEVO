<x-admin-layout>
	<x-slot name="header">
        Permission {{ __('Detail') }}
    </x-slot>

    <div class="row">
        <h4 class="pt-1 mb-4 col-12">
            <span class="text-muted fw-light">{{ __('Detail') }} Permission</span> {{ $permission->name  }}
        </h4>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                @include('admin.permissions.show_fields')
            </div>
        </div>
    </div>

    <!-- Insert hasMany -->

    @role('DEV')

        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Roles</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.roles-table", [
                    "id" => $permission->id,
                    "relation_name" => "permission",
                    "type" => "BelongsToMany",
                ])
            </div>
        </div>
    @endrole

    <div class="card mt-2">
        <div class="card-body">
            @can('permissions.edit')
                <a href="{{ route('permissions.edit', $permission->id) }}" class="btn btn-primary float-end me-2">
                    <span class="mx-2">{{ __('Edit') }}</span>
                    <i class="fal fa-edit"></i>
                </a> 
            @endcan
            <a href="{{ route('permissions.index') }}" class="btn btn-danger float-end me-2" >
                <span class="px-2">{{ __('Back') }}</span>
                <i class="fal fa-ban"></i>
            </a>
        </div>
    </div>
</x-admin-layout>