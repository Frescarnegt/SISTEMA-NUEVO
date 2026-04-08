<x-admin-layout>
	<x-slot name="header">
        Customer {{ __('Detail') }}
    </x-slot>

    <div class="row">
        <h4 class="pt-1 mb-4 col-12">
            <span class="text-muted fw-light">{{ __('Detail') }} Customer</span> {{ $customer->name  }}  Q. {{ number_format($customer->transactions->sum('amount_in') - $customer->transactions->sum('amount_out'), 2) }}
        </h4>
    </div>

    <div class="card">
        <div class="card-body">
            <div class="row">
                @include('admin.customers.show_fields')
            </div>
        </div>
    </div>

    <!-- Insert hasMany -->

    @can("transactions.show")
        <div class="card mt-2">
            <div class="card-body my-2 py-0">
                <h4 class="">
                    <span class="fw-light">{{ __("Detail") }} Transactions</span>
                </h4>
            </div>
            <div class="card-body pt-0">
                @livewire("DataTables.transactions-table", [
                    "id" => $customer->id,
                    "relation_name" => "customer",
                    "type" => "HasMany",
                ])
            </div>
        </div>
    @endcan

    <div class="card mt-2">
        <div class="card-body">
            @can('customers.edit')
                <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-primary float-end me-2">
                    <span class="mx-2">{{ __('Edit') }}</span>
                    <i class="fal fa-edit"></i>
                </a> 
            @endcan
            <a href="{{ route('customers.index') }}" class="btn btn-danger float-end me-2" >
                <span class="px-2">{{ __('Back') }}</span>
                <i class="fal fa-ban"></i>
            </a>
        </div>
    </div>
</x-admin-layout>