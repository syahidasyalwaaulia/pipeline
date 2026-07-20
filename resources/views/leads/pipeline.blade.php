<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="font-semibold text-2xl text-slate-800 leading-tight">
                    {{ __('Pipeline') }}
                </h2>
                <p class="text-sm text-slate-500">Monitor lead progress at each stage.</p>
            </div>
            <a href="{{ route('leads.index') }}" class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-slate-900 text-sm font-semibold text-white shadow-sm hover:bg-slate-800">
                {{ __('Back to Leads') }}
            </a>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="card">
                    <div class="p-4">
                        <div class="text-sm font-semibold text-slate-600 mb-1">Total Leads</div>
                        <div class="text-3xl font-bold text-indigo-600">
                            {{ $totalLeads }}
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="p-4">
                        <div class="text-sm font-semibold text-slate-600 mb-1">Active Pipeline Value</div>
                        <div class="text-3xl font-bold text-green-600">
                            {{ $activePipelineValue > 0 ? 'Rp ' . number_format($activePipelineValue, 0, ',', '.') : '-' }}
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="p-4">
                        <div class="text-sm font-semibold text-slate-600 mb-1">Won Leads</div>
                        <div class="text-3xl font-bold text-amber-600">
                            {{ $wonLeads }}
                        </div>
                    </div>
                </div>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <a href="{{ route('pipeline.export') }}" class="btn btn-secondary w-full sm:w-auto">
                    {{ __('Export Pipeline CSV') }}
                </a>
                <form method="POST" action="{{ route('pipeline.import') }}" enctype="multipart/form-data" class="flex items-center gap-2 w-full sm:w-auto">
                    @csrf
                    <input type="file" name="file" accept=".csv,text/csv" class="block w-full sm:w-64 text-sm">
                    <x-primary-button class="w-full sm:w-auto">
                        {{ __('Import Pipeline CSV') }}
                    </x-primary-button>
                </form>
            </div>
            <div class="grid gap-4 lg:grid-cols-7">
                @foreach ($stageLabels as $stage => $label)
                    <div class="card">
                        <div class="px-4 py-3 border-b border-slate-200/70">
                            <h3 class="font-semibold text-slate-700 text-sm">{{ $label }}</h3>
                            @php
                                $total = $totalsByStage[$stage] ?? 0;
                                $formattedTotal = $total > 0 ? 'Rp ' . number_format($total, 0, ',', '.') : '-';
                            @endphp
                            <div class="text-xs text-green-600 font-semibold mt-1">Total: {{ $formattedTotal }}</div>
                        </div>
                        <div class="p-4 space-y-4">
                            @forelse ($leadsByStage->get($stage, collect()) as $lead)
                                <div class="border border-slate-200 rounded-xl p-4 space-y-3 bg-white/80">
                                    <div class="space-y-1">
                                        <div class="text-sm font-semibold text-slate-800">{{ $lead->customer?->company_name }}</div>
                                        <div class="text-xs text-slate-500 flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                                            {{ $lead->assignee?->name }}
                                        </div>
                                        <div class="text-xs text-slate-600 font-medium flex items-center gap-1">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                                            {{ $lead->formatted_potential_value }}
                                        </div>
                                    </div>
                                    <form method="POST" action="{{ route('leads.stage', $lead) }}" class="space-y-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="stage" class="stage-select block w-full rounded-lg border-slate-200 bg-white/80 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-xs" data-lead-id="{{ $lead->id }}">
                                            @foreach ($stageLabels as $value => $stageLabel)
                                                <option value="{{ $value }}" @selected($lead->stage === $value)>{{ $stageLabel }}</option>
                                            @endforeach
                                        </select>
                                        <div class="closing-reason-section" data-lead-id="{{ $lead->id }}" style="display: {{ $lead->stage === 'lost' ? 'block' : 'none' }};">
                                            <textarea name="closing_reason" class="block w-full rounded-lg border-slate-200 bg-white/80 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 text-xs" placeholder="Lost Reason" rows="2">{{ $lead->closing_reason ?? '' }}</textarea>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <button type="submit" class="flex-1 text-xs text-white bg-indigo-600 hover:bg-indigo-500 rounded-lg py-1.5 font-medium">
                                                {{ __('Update') }}
                                            </button>
                                            <a href="{{ route('leads.show', $lead) }}" class="flex-1 text-xs font-medium text-indigo-600 hover:text-indigo-800 text-center py-1.5 border border-indigo-600 rounded-lg">
                                                {{ __('View') }}
                                            </a>
                                        </div>
                                    </form>
                                </div>
                            @empty
                                <div class="empty-state text-xs">{{ __('No leads') }}</div>
                            @endforelse
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const stageSelects = document.querySelectorAll('.stage-select');
            
            stageSelects.forEach(function (select) {
                const leadId = select.getAttribute('data-lead-id');
                const closingSection = document.querySelector('.closing-reason-section[data-lead-id="' + leadId + '"]');
                
                function toggleClosingReason() {
                    if (select.value === 'lost') {
                        closingSection.style.display = 'block';
                    } else {
                        closingSection.style.display = 'none';
                    }
                }
                
                toggleClosingReason();
                select.addEventListener('change', toggleClosingReason);
            });
        });
    </script>
</x-app-layout>
