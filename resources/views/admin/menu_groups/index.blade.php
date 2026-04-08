<x-admin-layout>
	<x-slot name="header">
        Menu Groups
    </x-slot>
    <div class="row">
        <h4 class="pt-1 mb-4 col-6">
            <span class="text-muted fw-light">Menu Groups</span>
        </h4>
        <div class="col-6">
            @can('menuGroups.create')
                <a href="{{ route('menuGroups.create') }}" class="btn btn-primary float-end">
                    <span class="ms-2">
                        <i class="fa-light fa-circle-plus"></i>
                    </span>
                    <span class="mx-2">{{ __('Create') }}</span>
                </a>
            @endcan
        </div>
    </div>
    <div class="card">
        @include('flash::message')
        <div class="card-body p-2">
            @livewire('DataTables.menu-groups-table', [])
        </div>
    </div>
</x-admin-layout>