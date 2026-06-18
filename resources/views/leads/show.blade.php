<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-slate-800 leading-tight">
                    {{ __('Lead Detail') }}
                </h2>
                <p class="text-sm text-slate-500">Detail pipeline dan histori aktivitas.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('leads.edit', $lead) }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-indigo-600 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500">
                    {{ __('Edit') }}
                </a>
                @can('delete', $lead)
                    <form method="POST" action="{{ route('leads.destroy', $lead) }}">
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
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <div class="card">
                <div class="card-body">
                    @php($stageClasses = [
                        'initial_contact' => 'bg-slate-100 text-slate-700',
                        'needs_analysis' => 'bg-indigo-100 text-indigo-700',
                        'budgetary_check' => 'bg-amber-100 text-amber-700',
                        'quotation_sent' => 'bg-sky-100 text-sky-700',
                        'negotiation' => 'bg-violet-100 text-violet-700',
                        'won' => 'bg-emerald-100 text-emerald-700',
                        'lost' => 'bg-rose-100 text-rose-700',
                    ])
                    <dl class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-slate-500">{{ __('Customer') }}</dt>
                            <dd class="text-base font-semibold text-slate-800">{{ $lead->customer?->company_name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-slate-500">{{ __('Assigned To') }}</dt>
                            <dd class="text-base font-semibold text-slate-800">{{ $lead->assignee?->name }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-slate-500">{{ __('Stage') }}</dt>
                            <dd class="text-base font-semibold text-slate-800">
                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-semibold {{ $stageClasses[$lead->stage] ?? 'bg-slate-100 text-slate-700' }}">
                                    {{ $stageLabels[$lead->stage] ?? $lead->stage }}
                                </span>
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs uppercase tracking-wide text-slate-500">{{ __('Potential Value') }}</dt>
                            <dd class="text-base font-semibold text-slate-800">{{ $lead->potential_value ?? '-' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-xs uppercase tracking-wide text-slate-500">{{ __('Notes') }}</dt>
                            <dd class="text-base font-semibold text-slate-800 whitespace-pre-line">{{ $lead->notes ?? '-' }}</dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-xs uppercase tracking-wide text-slate-500">{{ __('Closing Reason') }}</dt>
                            <dd class="text-base font-semibold text-slate-800 whitespace-pre-line">{{ $lead->closing_reason ?? '-' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="card">
                <div class="card-body">
                    <h3 class="text-lg font-semibold text-slate-800 mb-4">{{ __('Update Stage') }}</h3>
                    <form method="POST" action="{{ route('leads.stage', $lead) }}" class="grid gap-4 md:grid-cols-3">
                        @csrf
                        @method('PATCH')
                        <div>
                            <x-input-label for="stage" :value="__('Stage')" />
                            <select id="stage" name="stage" class="block mt-1 w-full rounded-lg border-slate-200 bg-white/80 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                @foreach ($stageLabels as $value => $label)
                                    <option value="{{ $value }}" @selected(old('stage', $lead->stage) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('stage')" class="mt-2" />
                        </div>
                        <div class="sm:col-span-2">
                            <x-input-label for="closing_reason" :value="__('Closing Reason (Lost only)')" />
                            <x-text-input id="closing_reason" name="closing_reason" class="block mt-1 w-full" type="text" :value="old('closing_reason', $lead->closing_reason)" />
                            <x-input-error :messages="$errors->get('closing_reason')" class="mt-2" />
                        </div>
                        <div class="md:col-span-3 flex justify-end">
                            <x-primary-button>
                                {{ __('Update Stage') }}
                            </x-primary-button>
                        </div>
                    </form>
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
                                @forelse ($lead->quotations as $quotation)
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

            <div class="card">
                <div class="card-body space-y-4">
                    <h3 class="text-lg font-semibold text-slate-800">{{ __('Lead Activities') }}</h3>

                    <form method="POST" action="{{ route('leads.activities.store', $lead) }}" class="grid gap-4 md:grid-cols-4">
                        @csrf
                        <div>
                            <x-input-label for="activity_type" :value="__('Type')" />
                            <select id="activity_type" name="activity_type" class="block mt-1 w-full rounded-lg border-slate-200 bg-white/80 shadow-sm focus:border-indigo-500 focus:ring-indigo-500" required>
                                <option value="note" @selected(old('activity_type') === 'note')>note</option>
                                <option value="meeting" @selected(old('activity_type') === 'meeting')>meeting</option>
                                <option value="call" @selected(old('activity_type') === 'call')>call</option>
                            </select>
                            <x-input-error :messages="$errors->get('activity_type')" class="mt-2" />
                        </div>
                        <div class="md:col-span-3">
                            <x-input-label for="description" :value="__('Description')" />
                            <x-text-input id="description" name="description" class="block mt-1 w-full" type="text" :value="old('description')" required />
                            <x-input-error :messages="$errors->get('description')" class="mt-2" />
                        </div>
                        <div class="md:col-span-4 flex justify-end">
                            <x-primary-button>
                                {{ __('Add Activity') }}
                            </x-primary-button>
                        </div>
                    </form>

                    <div class="divide-y divide-slate-200">
                        @forelse ($lead->activities->sortByDesc('created_at') as $activity)
                            <div class="py-4">
                                <div class="flex items-center justify-between">
                                    <div class="text-sm font-semibold text-slate-700">
                                        {{ ucfirst($activity->activity_type) }}
                                    </div>
                                    <div class="text-xs text-slate-500">
                                        {{ $activity->created_at->format('d M Y H:i') }} · {{ $activity->user?->name }}
                                    </div>
                                </div>
                                <p class="mt-2 text-sm text-slate-700">{{ $activity->description }}</p>
                            </div>
                        @empty
                            <p class="py-4 text-sm text-slate-500">{{ __('No activities yet.') }}</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
