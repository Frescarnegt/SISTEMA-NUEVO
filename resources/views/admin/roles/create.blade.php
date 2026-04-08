<x-admin-layout>
	<x-slot name="header">
        {{ __('Create') }} Role
    </x-slot>
    <div class="row">
        <h4 class="pt-1 mb-4 col-12">
            <span class="text-muted fw-light">{{ __('New record Fields') }} Role</span>
        </h4>
    </div>
    @livewire("role-permissions.role-permissions")
</x-admin-layout>