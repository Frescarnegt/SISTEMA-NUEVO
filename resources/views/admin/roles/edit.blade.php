<x-admin-layout>
	<x-slot name="header">
        {{ __('Edit') }} Role
    </x-slot>
    <div class="row">
        <h4 class="pt-1 mb-4 col-12">
            <span class="text-muted fw-light">{{ __('Edit record') }} Role</span> {{ $role->name }}
        </h4>
    </div>
    @livewire("role-permissions.role-permissions", ['role' => $role])
</x-admin-layout>