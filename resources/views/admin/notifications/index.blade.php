<x-admin-layout>
	<x-slot name="header">
        Notifications
    </x-slot>
    <div class="row">
        <h4 class="pt-1 mb-4 col-6">
            <span class="text-muted fw-light">Notifications</span>
        </h4>
        <div class="col-6">
            @can('notifications.create')
                <a href="{{ route('notifications.create') }}" class="btn btn-primary float-end">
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
            @livewire('DataTables.notifications-table', [])
        </div>
    </div>
</x-admin-layout>