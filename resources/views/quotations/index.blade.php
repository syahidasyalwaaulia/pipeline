<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-slate-800 leading-tight">
                    {{ __('Quotations') }}
                </h2>
                <p class="text-sm text-slate-500">Kelola dan monitor status penawaran.</p>
            </div>
            <a href="{{ route('quotations.create') }}" class="btn btn-primary">
                {{ __('Create Quotation') }}
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <div class="card">
                <div class="card-body">
                    <form method="GET" action="{{ route('quotations.index') }}" class="grid gap-4 md:grid-cols-5">
                        <div>
                            <x-input-label for="filter_customer" :value="__('Customer')" />
                            <x-text-input id="filter_customer" name="customer" class="block mt-1 w-full" type="text" :value="($filters['customer'] ?? '')" />
                        </div>
                        <div>
                            <x-input-label for="filter_status" :value="__('Status')" />
                            <select id="filter_status" name="status" class="block mt-1 w-full rounded-lg border-slate-200 bg-white/80 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">{{ __('All') }}</option>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ $status }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="filter_date_from" :value="__('Date From')" />
                            <x-text-input id="filter_date_from" name="date_from" class="block mt-1 w-full" type="date" :value="($filters['date_from'] ?? '')" />
                        </div>
                        <div>
                            <x-input-label for="filter_date_to" :value="__('Date To')" />
                            <x-text-input id="filter_date_to" name="date_to" class="block mt-1 w-full" type="date" :value="($filters['date_to'] ?? '')" />
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-end gap-2">
                            <x-primary-button>
                                {{ __('Filter') }}
                            </x-primary-button>
                            <a href="{{ route('quotations.index') }}" class="btn btn-ghost">
                                {{ __('Reset') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    @php($statusClasses = [
                        'draft' => 'badge',
                        'sent' => 'badge badge-sky',
                        'pending_approval' => 'badge badge-amber',
                        'accepted' => 'badge badge-emerald',
                        'rejected' => 'badge badge-rose',
                    ])
                    <div class="overflow-x-auto hidden md:block">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Number</th>
                                    <th>Customer</th>
                                    <th>Status</th>
                                    <th>Total</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($quotations as $quotation)
                                    <tr>
                                        <td>{{ $quotation->quotation_number }}</td>
                                        <td>{{ $quotation->customer?->company_name }}</td>
                                        <td>
                                            <span class="{{ $statusClasses[$quotation->status] ?? 'badge' }}">
                                                {{ $quotation->status }}
                                            </span>
                                        </td>
                                        <td>{{ 'Rp '.number_format($quotation->grand_total, 0, ',', '.') }}</td>
                                        <td class="text-right space-x-2">
                                            <a href="{{ route('quotations.show', $quotation) }}" class="btn btn-ghost">
                                                {{ __('View') }}
                                            </a>
                                            @can('update', $quotation)
                                                <a href="{{ route('quotations.edit', $quotation) }}" class="btn btn-ghost">
                                                    {{ __('Edit') }}
                                                </a>
                                            @endcan
                                            @can('delete', $quotation)
                                                <form class="inline" method="POST" action="{{ route('quotations.destroy', $quotation) }}" onsubmit="return confirm('Hapus quotation ini? Tindakan ini tidak dapat dibatalkan.')">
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
                                            <div class="empty-state">{{ __('No quotations found.') }}</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="md:hidden space-y-3">
                        @forelse ($quotations as $quotation)
                            <div class="border border-slate-200 rounded-2xl p-4 bg-white/80">
                                <div class="font-semibold text-slate-800">{{ $quotation->quotation_number }}</div>
                                <div class="text-sm text-slate-600">{{ $quotation->customer?->company_name }}</div>
                                <div class="text-sm">
                                    <span class="{{ $statusClasses[$quotation->status] ?? 'badge' }}">
                                        {{ $quotation->status }}
                                    </span>
                                    <span class="ml-2">{{ 'Rp '.number_format($quotation->grand_total, 0, ',', '.') }}</span>
                                </div>
                                <div class="mt-3 flex items-center gap-2">
                                    <a href="{{ route('quotations.show', $quotation) }}" class="btn btn-outline">{{ __('View') }}</a>
                                    @can('update', $quotation)
                                        <a href="{{ route('quotations.edit', $quotation) }}" class="btn btn-ghost">{{ __('Edit') }}</a>
                                    @endcan
                                    @can('delete', $quotation)
                                        <form class="inline" method="POST" action="{{ route('quotations.destroy', $quotation) }}" onsubmit="return confirm('Hapus quotation ini? Tindakan ini tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">{{ __('Delete') }}</button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">{{ __('No quotations found.') }}</div>
                        @endforelse
                    </div>

                    <div class="mt-4 flex items-center justify-between text-sm text-slate-600">
                        <div>
                            @php($from = ($quotations->currentPage()-1)*$quotations->perPage()+1)
                            @php($to = min($quotations->total(), $quotations->currentPage()*$quotations->perPage()))
                            Menampilkan {{ $from }}–{{ $to }} dari {{ $quotations->total() }} data
                        </div>
                        <div>
                            {{ $quotations->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
