<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-slate-800 leading-tight">
                    {{ __('Customers') }}
                </h2>
                <p class="text-sm text-slate-500">Kelola data customer dan relasinya.</p>
            </div>
            <a href="{{ route('customers.create') }}" class="btn btn-primary">
                {{ __('Create Customer') }}
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-2 flex-wrap">
                    <a href="{{ route('customers.export') }}" class="btn btn-secondary">
                        {{ __('Export CSV') }}
                    </a>
                </div>
                <form method="POST" action="{{ route('customers.import') }}" enctype="multipart/form-data" class="flex items-center gap-2 w-full sm:w-auto">
                    @csrf
                    <input type="file" name="file" accept=".csv,text/csv" class="block w-full sm:w-64 text-sm">
                    <x-primary-button class="w-full sm:w-auto">
                        {{ __('Import CSV') }}
                    </x-primary-button>
                </form>
            </div>

            <div class="card">
                <div class="card-body">
                    <form method="GET" action="{{ route('customers.index') }}" class="grid gap-4 md:grid-cols-4">
                        <div>
                            <x-input-label for="filter_name" :value="__('Name')" />
                            <x-text-input id="filter_name" name="name" class="block mt-1 w-full" type="text" :value="($filters['name'] ?? '')" />
                        </div>
                        <div>
                            <x-input-label for="filter_email" :value="__('Email')" />
                            <x-text-input id="filter_email" name="email" class="block mt-1 w-full" type="text" :value="($filters['email'] ?? '')" />
                        </div>
                        <div>
                            <x-input-label for="filter_pic" :value="__('PIC')" />
                            <x-text-input id="filter_pic" name="pic" class="block mt-1 w-full" type="text" :value="($filters['pic'] ?? '')" />
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-end gap-2">
                            <x-primary-button>
                                {{ __('Filter') }}
                            </x-primary-button>
                            <a href="{{ route('customers.index') }}" class="btn btn-ghost">
                                {{ __('Reset') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="overflow-x-auto hidden md:block">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Company</th>
                                    <th>PIC</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($customers as $customer)
                                    <tr>
                                        <td>{{ $customer->company_name }}</td>
                                        <td>{{ $customer->pic_name }}</td>
                                        <td>{{ $customer->email }}</td>
                                        <td>{{ $customer->phone }}</td>
                                        <td class="text-right space-x-2">
                                            <a href="{{ route('customers.show', $customer) }}" class="btn btn-ghost">
                                                {{ __('View') }}
                                            </a>
                                            <a href="{{ route('customers.edit', $customer) }}" class="btn btn-ghost">
                                                {{ __('Edit') }}
                                            </a>
                                            @can('delete', $customer)
                                                <form class="inline" method="POST" action="{{ route('customers.destroy', $customer) }}" onsubmit="return confirm('Hapus customer ini? Tindakan ini tidak dapat dibatalkan.')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">
                                                        {{ __('Delete') }}
                                                    </button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5">
                                            <div class="empty-state">{{ __('No customers found.') }}</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="md:hidden space-y-3">
                        @forelse ($customers as $customer)
                            <div class="border border-slate-200 rounded-2xl p-4 bg-white/80">
                                <div class="font-semibold text-slate-800">{{ $customer->company_name }}</div>
                                <div class="text-sm text-slate-600">{{ $customer->pic_name }} • {{ $customer->phone }}</div>
                                <div class="text-sm text-slate-600">{{ $customer->email }}</div>
                                <div class="mt-3 flex items-center gap-2">
                                    <a href="{{ route('customers.show', $customer) }}" class="btn btn-outline">{{ __('View') }}</a>
                                    <a href="{{ route('customers.edit', $customer) }}" class="btn btn-ghost">{{ __('Edit') }}</a>
                                    @can('delete', $customer)
                                        <form class="inline" method="POST" action="{{ route('customers.destroy', $customer) }}" onsubmit="return confirm('Hapus customer ini? Tindakan ini tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">{{ __('Delete') }}</button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">{{ __('No customers found.') }}</div>
                        @endforelse
                    </div>

                    <div class="mt-4 flex items-center justify-between text-sm text-slate-600">
                        <div>
                            @php($from = ($customers->currentPage()-1)*$customers->perPage()+1)
                            @php($to = min($customers->total(), $customers->currentPage()*$customers->perPage()))
                            Menampilkan {{ $from }}–{{ $to }} dari {{ $customers->total() }} data
                        </div>
                        <div>
                            {{ $customers->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
