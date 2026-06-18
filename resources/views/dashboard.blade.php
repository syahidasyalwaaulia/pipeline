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
                        <div class="card-title">{{ __('Total Leads') }}</div>
                        <div class="text-3xl font-semibold text-slate-900">{{ $totalLeads }}</div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <div class="card-title">{{ __('Total Quotations') }}</div>
                        <div class="text-3xl font-semibold text-slate-900">{{ $totalQuotations }}</div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <div class="card-title">{{ __('Pipeline Value') }}</div>
                        <div class="text-3xl font-semibold text-slate-900">{{ 'Rp '.number_format($pipelineValue ?? 0, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-4">
                <div class="card">
                    <div class="card-body">
                        <div class="card-title">{{ __('Leads Won Rate') }}</div>
                        @php($wonRate = ($conversionRate['leads_total'] ?? 0) > 0 ? round(($conversionRate['leads_won'] / $conversionRate['leads_total']) * 100) : 0)
                        <div class="text-3xl font-semibold text-slate-900">{{ $wonRate }}%</div>
                        <div class="text-xs text-slate-500 mt-1">{{ ($conversionRate['leads_won'] ?? 0).' / '.($conversionRate['leads_total'] ?? 0) }}</div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <div class="card-title">{{ __('Quotation Acceptance Rate') }}</div>
                        @php($qRate = ($conversionRate['quotations_sent'] ?? 0) > 0 ? round(($conversionRate['quotations_accepted'] / $conversionRate['quotations_sent']) * 100) : 0)
                        <div class="text-3xl font-semibold text-slate-900">{{ $qRate }}%</div>
                        <div class="text-xs text-slate-500 mt-1">{{ ($conversionRate['quotations_accepted'] ?? 0).' / '.($conversionRate['quotations_sent'] ?? 0) }}</div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <div class="card-title">{{ __('Leads (Last 6 Months)') }}</div>
                        @php($maxLeads = max(1, collect($months)->map(fn($m) => $leadsMonthly->get($m)->total ?? 0)->max()))
                        <div class="flex items-end gap-2 h-24">
                            @foreach ($months as $m)
                                @php($v = $leadsMonthly->get($m)->total ?? 0)
                                <div class="w-6 bg-indigo-200 rounded-t" style="height: {{ max(4, intval(($v / $maxLeads) * 100)) }}%"></div>
                            @endforeach
                        </div>
                        <div class="text-xs text-slate-500 mt-2">{{ implode(' • ', $months->map(fn($m) => \Illuminate\Support\Str::of($m)->substr(5).'/'.\Illuminate\Support\Str::of($m)->substr(2,2))->toArray()) }}</div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <div class="card-title">{{ __('Quotations (Last 6 Months)') }}</div>
                        @php($maxQt = max(1, collect($months)->map(fn($m) => $quotationsMonthly->get($m)->total ?? 0)->max()))
                        <div class="flex items-end gap-2 h-24">
                            @foreach ($months as $m)
                                @php($v = $quotationsMonthly->get($m)->total ?? 0)
                                <div class="w-6 bg-amber-200 rounded-t" style="height: {{ max(4, intval(($v / $maxQt) * 100)) }}%"></div>
                            @endforeach
                        </div>
                        <div class="text-xs text-slate-500 mt-2">{{ implode(' • ', $months->map(fn($m) => \Illuminate\Support\Str::of($m)->substr(5).'/'.\Illuminate\Support\Str::of($m)->substr(2,2))->toArray()) }}</div>
                    </div>
                </div>
            </div>

            <div class="grid gap-4 lg:grid-cols-2">
                <div class="card">
                    <div class="card-body space-y-4">
                        <h3 class="text-lg font-semibold text-slate-800">{{ __('Leads by Stage') }}</h3>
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
                        <h3 class="text-lg font-semibold text-slate-800">{{ __('Quotations by Status') }}</h3>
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
                        <h3 class="text-lg font-semibold text-slate-800">{{ __('Sales Leaderboard') }}</h3>
                        <div class="space-y-2">
                            @foreach ($salesLeaderboard as $row)
                                <div class="flex items-center justify-between">
                                    <div class="text-sm font-semibold text-slate-700">{{ $row->assignee?->name ?? '—' }}</div>
                                    <div class="text-sm text-slate-600">{{ 'Rp '.number_format($row->pipeline_total ?? 0, 0, ',', '.') }}</div>
                                </div>
                                @php($maxPipe = max(1, $salesLeaderboard->max('pipeline_total')))
                                <div class="h-2 bg-slate-200 rounded-full">
                                    <div class="h-2 bg-indigo-600 rounded-full" style="width: {{ intval((($row->pipeline_total ?? 0) / $maxPipe) * 100) }}%"></div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-body space-y-4">
                        <h3 class="text-lg font-semibold text-slate-800">{{ __('Top Customers') }}</h3>
                        <div class="space-y-2">
                            <div class="text-sm text-slate-500">{{ __('By Pipeline Value') }}</div>
                            @foreach ($topCustomersByPipeline as $row)
                                <div class="flex items-center justify-between">
                                    <div class="text-sm font-semibold text-slate-700">{{ $row->customer?->company_name ?? '—' }}</div>
                                    <div class="text-sm text-slate-600">{{ 'Rp '.number_format($row->value_total ?? 0, 0, ',', '.') }}</div>
                                </div>
                            @endforeach
                            <div class="text-sm text-slate-500 mt-3">{{ __('By Sales (Accepted)') }}</div>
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
                    <h3 class="text-lg font-semibold text-slate-800">{{ __('Recent Activities') }}</h3>
                    <div class="space-y-2">
                        @forelse ($recentActivities as $act)
                            <div class="flex items-center justify-between">
                                <div class="text-sm">
                                    <span class="font-semibold text-slate-700">{{ $act->user?->name ?? 'System' }}</span>
                                    <span class="text-slate-500">— {{ $act->action }} {{ $act->subject_type }} {{ $act->subject_name ?? '#'.$act->subject_id }}</span>
                                </div>
                                <div class="text-xs text-slate-500">{{ $act->created_at?->diffForHumans() }}</div>
                            </div>
                        @empty
                            <div class="text-sm text-slate-500">{{ __('No recent activities') }}</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
