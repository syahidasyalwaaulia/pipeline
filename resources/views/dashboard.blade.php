<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-slate-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="grid gap-4 md:grid-cols-3">
                <div class="card">
                    <div class="card-body">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="card-title">{{ __('Total Leads') }}</div>
                                <div class="text-3xl font-semibold text-slate-900">{{ $totalLeads }}</div>
                            </div>
                            <div class="p-3 rounded-full bg-indigo-100 text-indigo-600">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="card-title">{{ __('Total Quotations') }}</div>
                                <div class="text-3xl font-semibold text-slate-900">{{ $totalQuotations }}</div>
                            </div>
                            <div class="p-3 rounded-full bg-amber-100 text-amber-600">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <div class="flex items-center justify-between">
                            <div>
                                <div class="card-title">{{ __('Pipeline Value') }}</div>
                                <div class="text-3xl font-semibold text-slate-900">{{ 'Rp '.number_format($pipelineValue ?? 0, 0, ',', '.') }}</div>
                            </div>
                            <div class="p-3 rounded-full bg-emerald-100 text-emerald-600">
                                <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-4">
                <div class="card">
                    <div class="card-body">
                        <div class="flex items-center justify-between mb-3">
                            <div class="card-title">{{ __('Leads Won Rate') }}</div>
                            <div class="p-2 rounded-full bg-emerald-100 text-emerald-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                            </div>
                        </div>
                        @php($wonRate = ($conversionRate['leads_total'] ?? 0) > 0 ? round(($conversionRate['leads_won'] / $conversionRate['leads_total']) * 100) : 0)
                        <div class="text-3xl font-semibold text-slate-900">{{ $wonRate }}%</div>
                        <div class="text-xs text-slate-500 mt-1">{{ ($conversionRate['leads_won'] ?? 0).' / '.($conversionRate['leads_total'] ?? 0) }}</div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <div class="flex items-center justify-between mb-3">
                            <div class="card-title">{{ __('Quotation Acceptance Rate') }}</div>
                            <div class="p-2 rounded-full bg-sky-100 text-sky-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                        </div>
                        @php($qRate = ($conversionRate['quotations_total'] ?? 0) > 0 ? round(($conversionRate['quotations_accepted'] / $conversionRate['quotations_total']) * 100) : 0)
                        <div class="text-3xl font-semibold text-slate-900">{{ $qRate }}%</div>
                        <div class="text-xs text-slate-500 mt-1">{{ ($conversionRate['quotations_accepted'] ?? 0).' / '.($conversionRate['quotations_total'] ?? 0) }}</div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <div class="card-title mb-3">{{ __('Leads (Last 6 Months)') }}</div>
                        <div class="h-72">
                            <canvas
                                id="leadsChart"
                                data-chart="dashboard"
                                data-chart-label="Leads"
                                data-chart-singular="lead"
                                data-chart-plural="leads"
                                data-chart-color="99, 102, 241"
                                data-chart-labels='@json($months->map(fn($m) => \Illuminate\Support\Str::of($m)->substr(5)."/".\Illuminate\Support\Str::of($m)->substr(2, 2))->values())'
                                data-chart-values='@json($months->map(fn($m) => (int) ($leadsMonthly->get($m)->total ?? 0))->values())'
                            ></canvas>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <div class="card-title mb-3">{{ __('Quotations (Last 6 Months)') }}</div>
                        <div class="h-72">
                            <canvas
                                id="quotationsChart"
                                data-chart="dashboard"
                                data-chart-label="Quotations"
                                data-chart-singular="quotation"
                                data-chart-plural="quotations"
                                data-chart-color="245, 158, 11"
                                data-chart-labels='@json($months->map(fn($m) => \Illuminate\Support\Str::of($m)->substr(5)."/".\Illuminate\Support\Str::of($m)->substr(2, 2))->values())'
                                data-chart-values='@json($months->map(fn($m) => (int) ($quotationsMonthly->get($m)->total ?? 0))->values())'
                            ></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid gap-4 lg:grid-cols-2">
                <div class="card">
                    <div class="card-body space-y-4">
                        <h3 class="text-lg font-semibold text-slate-800 flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            {{ __('Leads by Stage') }}
                        </h3>
                        <div class="overflow-x-auto">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Stage</th>
                                        <th>Count</th>
                                        <th>Potential Value</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($leadStageLabels as $stage => $label)
                                        @php($stat = $leadStageStats->get($stage))
                                        <tr>
                                            <td>{{ $label }}</td>
                                            <td>{{ $stat?->total ?? 0 }}</td>
                                            <td>{{ 'Rp '.number_format($stat?->value_total ?? 0, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body space-y-4">
                        <h3 class="text-lg font-semibold text-slate-800 flex items-center gap-2">
                            <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            {{ __('Quotations by Status') }}
                        </h3>
                        <div class="overflow-x-auto">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Status</th>
                                        <th>Count</th>
                                        <th>Grand Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($quotationStatuses as $status)
                                        @php($stat = $quotationStatusStats->get($status))
                                        <tr>
                                            <td>{{ $status }}</td>
                                            <td>{{ $stat?->total ?? 0 }}</td>
                                            <td>{{ 'Rp '.number_format($stat?->value_total ?? 0, 0, ',', '.') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid gap-4 lg:grid-cols-2">
                <div class="card">
                    <div class="card-body space-y-4">
                        <h3 class="text-lg font-semibold text-slate-800 flex items-center gap-2">
                            <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                            </svg>
                            {{ __('Sales Leaderboard') }}
                        </h3>
                        <div class="space-y-3">
                            @foreach ($salesLeaderboard as $row)
                                <div>
                                    <div class="flex items-center justify-between mb-2">
                                        <div class="text-sm font-semibold text-slate-700">{{ $row->assignee?->name ?? '—' }}</div>
                                        <div class="text-sm text-slate-600">{{ 'Rp '.number_format($row->pipeline_total ?? 0, 0, ',', '.') }}</div>
                                    </div>
                                    @php($maxPipe = max(1, $salesLeaderboard->max('pipeline_total')))
                                    <div class="h-2 bg-slate-200 rounded-full overflow-hidden">
                                        <div class="h-full bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-full" style="width: {{ intval((($row->pipeline_total ?? 0) / $maxPipe) * 100) }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body space-y-4">
                        <h3 class="text-lg font-semibold text-slate-800 flex items-center gap-2">
                            <svg class="w-5 h-5 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            {{ __('Top Customers') }}
                        </h3>
                        <div class="space-y-3">
                            <div class="text-sm font-semibold text-slate-600">{{ __('By Pipeline Value') }}</div>
                            @foreach ($topCustomersByPipeline as $row)
                                <div class="flex items-center justify-between">
                                    <div class="text-sm font-semibold text-slate-700">{{ $row->customer?->company_name ?? '—' }}</div>
                                    <div class="text-sm text-slate-600">{{ 'Rp '.number_format($row->value_total ?? 0, 0, ',', '.') }}</div>
                                </div>
                            @endforeach
                            <div class="text-sm font-semibold text-slate-600 mt-4">{{ __('By Sales (Accepted)') }}</div>
                            @foreach ($topCustomersBySales as $row)
                                <div class="flex items-center justify-between">
                                    <div class="text-sm font-semibold text-slate-700">{{ $row->customer?->company_name ?? '—' }}</div>
                                    <div class="text-sm text-slate-600">{{ 'Rp '.number_format($row->sales_total ?? 0, 0, ',', '.') }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-body space-y-4">
                    <h3 class="text-lg font-semibold text-slate-800 flex items-center gap-2">
                        <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        {{ __('Recent Activities') }}
                    </h3>
                    <div class="space-y-3">
                        @forelse ($recentActivities as $act)
                            @php($actionLower = strtolower($act->action))
                            @php($badgeClass = $actionLower === 'created' ? 'bg-emerald-100 text-emerald-700' : ($actionLower === 'updated' ? 'bg-amber-100 text-amber-700' : 'bg-rose-100 text-rose-700'))
                            @php($iconPath = $actionLower === 'created' ? 'M12 6v6m0 0v6m0-6h6m-6 0H6' : ($actionLower === 'updated' ? 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15' : 'M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16'))
                            <div class="flex items-center justify-between p-3 bg-slate-50 rounded-lg hover:bg-slate-100 transition-colors">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 rounded-full {{ $badgeClass }}">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $iconPath }}"></path>
                                        </svg>
                                    </div>
                                    <div class="text-sm">
                                        <span class="font-semibold text-slate-700">{{ $act->user?->name ?? 'System' }}</span>
                                        <span class="text-slate-500">— {{ $act->action }} {{ $act->subject_type }} {{ $act->subject_name ?? '#'.$act->subject_id }}</span>
                                    </div>
                                </div>
                                <div class="text-xs text-slate-500">{{ $act->created_at?->diffForHumans() }}</div>
                            </div>
                        @empty
                            <div class="text-sm text-slate-500 text-center py-8">{{ __('No recent activities') }}</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
