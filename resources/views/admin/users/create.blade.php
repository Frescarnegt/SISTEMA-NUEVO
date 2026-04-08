<x-admin-layout>
	<x-slot name="header">
        {{ __('Create') }} User
    </x-slot>
    <div class="row">
        <h4 class="pt-1 mb-4 col-12">
            <span class="text-muted fw-light">{{ __('New record Fields') }} User</span>
        </h4>
    </div>
    @livewire('user-edit.user-edit',[])

    <x-slot name="styles">
        
    </x-slot>

    <x-slot name="scripts">
        
    </x-slot>
</x-admin-layout>