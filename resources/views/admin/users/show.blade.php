<x-admin-layout>
	<x-slot name="header">
        User {{ __('Detail') }}
    </x-slot>

    <div class="row">
        <h4 class="pt-1 mb-4 col-12">
            <span class="text-muted fw-light">{{ __('Detail') }} User</span> {{ $user->name  }}
        </h4>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                @include('admin.users.show_fields')
            </div>
        </div>
    </div>

    <!-- Insert hasMany -->

    {{-- @can("ventas.show")
        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Ventas</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.ventas-table", [
                    "id" => $user->id,
                    "relation_name" => "user",
                    "type" => "HasMany",
                ])
            </div>
        </div>
    @endcan --}}

    {{-- @can("trasladoDetalles.show")
        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Traslado Detalles</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.trasladoDetalles-table", [
                    "id" => $user->id,
                    "relation_name" => "user",
                    "type" => "HasMany",
                ])
            </div>
        </div>
    @endcan --}}

    @can("sedeUsers.show")
        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Sede Users</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.sedeUsers-table", [
                    "id" => $user->id,
                    "relation_name" => "user",
                    "type" => "HasMany",
                ])
            </div>
        </div>
    @endcan

    {{-- @can("sedeTraslados.show")
        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Sede Traslados</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.sedeTraslados-table", [
                    "id" => $user->id,
                    "relation_name" => "user",
                    "type" => "HasMany",
                ])
            </div>
        </div>
    @endcan --}}

    @can("sedeTraslados.show")
        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Sede Traslados</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.sedeTraslados-table", [
                    "id" => $user->id,
                    "relation_name" => "user",
                    "type" => "HasMany",
                    "name_fk" => "user_envia_id",
                ])
            </div>
        </div>
    @endcan

    {{-- @can("pagos.show")
        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Pagos</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.pagos-table", [
                    "id" => $user->id,
                    "relation_name" => "user",
                    "type" => "HasMany",
                ])
            </div>
        </div>
    @endcan --}}

    {{-- @can("facturas.show")
        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Facturas</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.facturas-table", [
                    "id" => $user->id,
                    "relation_name" => "user",
                    "type" => "HasMany",
                ])
            </div>
        </div>
    @endcan --}}

    @can("cotizaciones.show")
        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Cotizaciones</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.cotizaciones-table", [
                    "id" => $user->id,
                    "relation_name" => "user",
                    "type" => "HasMany",
                ])
            </div>
        </div>
    @endcan

    <div class="card mt-2">
        <div class="card-body">
            @can('users.edit')
                <a href="{{ route('users.edit', $user->id) }}" class="btn btn-primary float-end me-2">
                    <span class="mx-2">{{ __('Edit') }}</span>
                    <i class="fal fa-edit"></i>
                </a> 
            @endcan
            <a href="{{ route('users.index') }}" class="btn btn-danger float-end me-2" >
                <span class="px-2">{{ __('Back') }}</span>
                <i class="fal fa-ban"></i>
            </a>
        </div>
    </div>
	<x-slot name="styles">
        
    </x-slot>

    <x-slot name="scripts">
        
    </x-slot>
</x-admin-layout>