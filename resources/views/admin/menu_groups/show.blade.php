<x-admin-layout>
	<x-slot name="header">
        Menu Group {{ __('Detail') }}
    </x-slot>

    <div class="row">
        <h4 class="pt-1 mb-4 col-12">
            <span class="text-muted fw-light">{{ __('Detail') }} Menu Group</span> {{ $menuGroup->name  }}
        </h4>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                @include('admin.menu_groups.show_fields')
            </div>
        </div>
    </div>

    <!-- Insert hasMany -->

    @can("menuItems.show")
        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Menu Items</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.menuItems-table", [
                    "id" => $menuGroup->id,
                    "relation_name" => "menu_group",
                    "type" => "HasMany",
                ])
            </div>
        </div>
    @endcan

    <div class="card mt-2">
        <div class="card-body">
            @can('menuGroups.edit')
                <a href="{{ route('menuGroups.edit', $menuGroup->id) }}" class="btn btn-primary float-end me-2">
                    <span class="mx-2">{{ __('Edit') }}</span>
                    <i class="fal fa-edit"></i>
                </a> 
            @endcan
            <a href="{{ route('menuGroups.index') }}" class="btn btn-danger float-end me-2" >
                <span class="px-2">{{ __('Back') }}</span>
                <i class="fal fa-ban"></i>
            </a>
        </div>
    </div>
</x-admin-layout>