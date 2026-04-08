<x-admin-layout>
	<x-slot name="header">
        {{ __('Edit') }} User
    </x-slot>
    <div class="row">
        <h4 class="pt-1 mb-4 col-12">
            <span class="text-muted fw-light">{{ __('Edit record') }} User</span> {{ $user->name }}
        </h4>
    </div>
    @livewire("user-edit.user-edit", ['user' => $user])
</x-admin-layout>