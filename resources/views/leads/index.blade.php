<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-slate-800 leading-tight">
                    {{ __('Leads') }}
                </h2>
                <p class="text-sm text-slate-500">Pantau pipeline dan aktivitas penjualan.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('leads.pipeline') }}" class="btn btn-primary">
                    {{ __('Pipeline') }}
                </a>
                <a href="{{ route('leads.create') }}" class="btn btn-secondary">
                    {{ __('Create Lead') }}
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-center gap-2 flex-wrap">
                    <a href="{{ route('leads.export') }}" class="btn btn-secondary">
                        {{ __('Export CSV') }}
                    </a>
                    <a href="{{ route('pipeline.export') }}" class="btn btn-outline">
                        {{ __('Export Pipeline CSV') }}
                    </a>
                </div>
                <form method="POST" action="{{ route('leads.import') }}" enctype="multipart/form-data" class="flex items-center gap-2 w-full sm:w-auto">
                    @csrf
                    <input type="file" name="file" accept=".csv,text/csv" class="block w-full sm:w-64 text-sm">
                    <x-primary-button class="w-full sm:w-auto">
                        {{ __('Import Leads CSV') }}
                    </x-primary-button>
                </form>
            </div>

            <div class="card">
                <div class="card-body">
                    <form method="GET" action="{{ route('leads.index') }}" class="grid gap-4 md:grid-cols-4">
                        <div>
                            <x-input-label for="filter_customer" :value="__('Customer')" />
                            <x-text-input id="filter_customer" name="customer" class="block mt-1 w-full" type="text" :value="($filters['customer'] ?? '')" />
                        </div>
                        <div>
                            <x-input-label for="filter_stage" :value="__('Stage')" />
                            <select id="filter_stage" name="stage" class="block mt-1 w-full rounded-lg border-slate-200 bg-white/80 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">{{ __('All') }}</option>
                                @foreach ($stageLabels as $value => $label)
                                    <option value="{{ $value }}" @selected(($filters['stage'] ?? '') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <x-input-label for="filter_assigned" :value="__('Assigned To')" />
                            <select id="filter_assigned" name="assigned_to" class="block mt-1 w-full rounded-lg border-slate-200 bg-white/80 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">{{ __('All') }}</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}" @selected((string) ($filters['assigned_to'] ?? '') === (string) $user->id)>{{ $user->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="flex flex-col sm:flex-row sm:items-end gap-2">
                            <x-primary-button>
                                {{ __('Filter') }}
                            </x-primary-button>
                            <a href="{{ route('leads.index') }}" class="btn btn-ghost">
                                {{ __('Reset') }}
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    @php($stageClasses = [
                        'initial_contact' => 'badge',
                        'needs_analysis' => 'badge badge-indigo',
                        'budgetary_check' => 'badge badge-amber',
                        'quotation_sent' => 'badge badge-sky',
                        'negotiation' => 'badge badge-indigo',
                        'won' => 'badge badge-emerald',
                        'lost' => 'badge badge-rose',
                    ])
                    <div class="overflow-x-auto hidden md:block">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Customer</th>
                                    <th>Stage</th>
                                    <th>Assigned</th>
                                    <th>Potential</th>
                                    <th class="text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($leads as $lead)
                                    <tr>
                                        <td>{{ $lead->customer?->company_name }}</td>
                                        <td>
                                            <span class="{{ $stageClasses[$lead->stage] ?? 'badge' }}">
                                                {{ $stageLabels[$lead->stage] ?? $lead->stage }}
                                            </span>
                                        </td>
                                        <td>{{ $lead->assignee?->name }}</td>
                                        <td>{{ 'Rp '.number_format($lead->potential_value ?? 0, 0, ',', '.') }}</td>
                                        <td class="text-right space-x-2">
                                            <a href="{{ route('leads.show', $lead) }}" class="btn btn-ghost">
                                                {{ __('View') }}
                                            </a>
                                            @can('update', $lead)
                                                <a href="{{ route('leads.edit', $lead) }}" class="btn btn-ghost">
                                                    {{ __('Edit') }}
                                                </a>
                                            @endcan
                                            @can('delete', $lead)
                                            <form class="inline" method="POST" action="{{ route('leads.destroy', $lead) }}" onsubmit="return confirm('Hapus lead ini? Tindakan ini tidak dapat dibatalkan.')">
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
                                            <div class="empty-state">{{ __('No leads found.') }}</div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="md:hidden space-y-3">
                        @forelse ($leads as $lead)
                            <div class="border border-slate-200 rounded-2xl p-4 bg-white/80">
                                <div class="font-semibold text-slate-800">{{ $lead->customer?->company_name }}</div>
                                <div class="text-sm text-slate-600">{{ $lead->assignee?->name }} • {{ 'Rp '.number_format($lead->potential_value ?? 0, 0, ',', '.') }}</div>
                                <div class="text-sm">
                                    <span class="{{ $stageClasses[$lead->stage] ?? 'badge' }}">
                                        {{ $stageLabels[$lead->stage] ?? $lead->stage }}
                                    </span>
                                </div>
                                <div class="mt-3 flex items-center gap-2">
                                    <a href="{{ route('leads.show', $lead) }}" class="btn btn-outline">{{ __('View') }}</a>
                                    @can('update', $lead)
                                        <a href="{{ route('leads.edit', $lead) }}" class="btn btn-ghost">{{ __('Edit') }}</a>
                                    @endcan
                                    @can('delete', $lead)
                                        <form class="inline" method="POST" action="{{ route('leads.destroy', $lead) }}" onsubmit="return confirm('Hapus lead ini? Tindakan ini tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger">{{ __('Delete') }}</button>
                                        </form>
                                    @endcan
                                </div>
                            </div>
                        @empty
                            <div class="empty-state">{{ __('No leads found.') }}</div>
                        @endforelse
                    </div>

                    <div class="mt-4 flex items-center justify-between text-sm text-slate-600">
                        <div>
                            @php($from = ($leads->currentPage()-1)*$leads->perPage()+1)
                            @php($to = min($leads->total(), $leads->currentPage()*$leads->perPage()))
                            Menampilkan {{ $from }}–{{ $to }} dari {{ $leads->total() }} data
                        </div>
                        <div>
                            {{ $leads->links() }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
