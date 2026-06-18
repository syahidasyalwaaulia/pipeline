<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-slate-800 leading-tight">
                    {{ __('Customer Detail') }}
                </h2>
                <p class="text-sm text-slate-500">Informasi lengkap dan relasi customer.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('customers.edit', $customer) }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-indigo-600 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
                    {{ __('Edit') }}
                </a>
                @can('delete', $customer)
                    <form method="POST" action="{{ route('customers.destroy', $customer) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-rose-600 text-sm font-semibold text-white shadow-sm hover:bg-rose-500">
                            {{ __('Delete') }}
                        </button>
                    </form>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <div class="card">
                <div class="card-body">
                    <dl class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-slate-500">{{ __('Company Name') }}</dt>
                            <dd class="text-base font-semibold text-slate-800">{{ $customer->company_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-slate-500">{{ __('PIC Name') }}</dt>
                            <dd class="text-base font-semibold text-slate-800">{{ $customer->pic_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-slate-500">{{ __('Email') }}</dt>
                            <dd class="text-base font-semibold text-slate-800">{{ $customer->email }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-slate-500">{{ __('Phone') }}</dt>
                            <dd class="text-base font-semibold text-slate-800">{{ $customer->phone }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-xs uppercase tracking-wide text-slate-500">{{ __('Address') }}</dt>
                            <dd class="text-base font-semibold text-slate-800 whitespace-pre-line">{{ $customer->address }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-xs uppercase tracking-wide text-slate-500">{{ __('Notes') }}</dt>
                            <dd class="text-base font-semibold text-slate-800 whitespace-pre-line">{{ $customer->notes ?? '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="card">
                <div class="card-body space-y-2">
                    @php($stageClasses = [
                        'initial_contact' => 'bg-slate-100 text-slate-700',
                        'needs_analysis' => 'bg-indigo-100 text-indigo-700',
                        'budgetary_check' => 'bg-amber-100 text-amber-700',
                        'quotation_sent' => 'bg-sky-100 text-sky-700',
                        'negotiation' => 'bg-violet-100 text-violet-700',
                        'won' => 'bg-emerald-100 text-emerald-700',
                        'lost' => 'bg-rose-100 text-rose-700',
                    ])
                    <h3 class="text-lg font-semibold text-slate-800">{{ __('Related Leads') }}</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead>
                                <tr class="text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    <th class="py-2 pr-4">Stage</th>
                                    <th class="py-2 pr-4">Assigned To</th>
                                    <th class="py-2 pr-4">Potential Value</th>
                                    <th class="py-2 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                                @forelse ($customer->leads as $lead)
                                    <tr>
                                        <td class="py-2 pr-4">
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold {{ $stageClasses[$lead->stage] ?? 'bg-slate-100 text-slate-700' }}">
                                                {{ \App\Models\Lead::STAGE_LABELS[$lead->stage] ?? $lead->stage }}
                                            </span>
                                        </td>
                                        <td class="py-2 pr-4">{{ $lead->assignee?->name }}</td>
                                        <td class="py-2 pr-4">{{ $lead->potential_value ?? '-' }}</td>
                                        <td class="py-2 text-right">
                                            <a href="{{ route('leads.show', $lead) }}" class="text-indigo-600 hover:text-indigo-800 font-semibold">
                                                {{ __('View') }}
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-6 text-center text-slate-500">
                                            {{ __('No leads yet.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body space-y-2">
                    @php($statusClasses = [
                        'draft' => 'bg-slate-100 text-slate-700',
                        'sent' => 'bg-sky-100 text-sky-700',
                        'pending_approval' => 'bg-amber-100 text-amber-700',
                        'accepted' => 'bg-emerald-100 text-emerald-700',
                        'rejected' => 'bg-rose-100 text-rose-700',
                    ])
                    <h3 class="text-lg font-semibold text-slate-800">{{ __('Related Quotations') }}</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-slate-200">
                            <thead>
                                <tr class="text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                                    <th class="py-2 pr-4">Number</th>
                                    <th class="py-2 pr-4">Status</th>
                                    <th class="py-2 pr-4">Total</th>
                                    <th class="py-2 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                                @forelse ($customer->quotations as $quotation)
                                    <tr>
                                        <td class="py-2 pr-4">{{ $quotation->quotation_number }}</td>
                                        <td class="py-2 pr-4">
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold {{ $statusClasses[$quotation->status] ?? 'bg-slate-100 text-slate-700' }}">
                                                {{ $quotation->status }}
                                            </span>
                                        </td>
                                        <td class="py-2 pr-4">{{ 'Rp '.number_format($quotation->grand_total, 0, ',', '.') }}</td>
                                        <td class="py-2 text-right">
                                            <a href="{{ route('quotations.show', $quotation) }}" class="text-indigo-600 hover:text-indigo-800 font-semibold">
                                                {{ __('View') }}
                                            </a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-6 text-center text-slate-500">
                                            {{ __('No quotations yet.') }}
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
