<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use App\Models\Quotation;
use App\Models\Customer;
use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $leadStageStats = Lead::query()
            ->select('stage', DB::raw('count(*) as total'), DB::raw('sum(potential_value) as value_total'))
            ->groupBy('stage')
            ->get()
            ->keyBy('stage');

        $quotationStatusStats = Quotation::query()
            ->select('status', DB::raw('count(*) as total'), DB::raw('sum(grand_total) as value_total'))
            ->groupBy('status')
            ->get()
            ->keyBy('status');

        $pipelineValue = Lead::query()
            ->whereNotIn('stage', ['won', 'lost'])
            ->sum('potential_value');

        $topCustomersByPipeline = Lead::query()
            ->select('customer_id', DB::raw('sum(potential_value) as value_total'), DB::raw('count(*) as leads_count'))
            ->groupBy('customer_id')
            ->orderByDesc('value_total')
            ->limit(5)
            ->get()
            ->load('customer');

        $topCustomersBySales = Quotation::query()
            ->select('customer_id', DB::raw('sum(grand_total) as sales_total'), DB::raw('count(*) as quotations_count'))
            ->where('status', 'accepted')
            ->groupBy('customer_id')
            ->orderByDesc('sales_total')
            ->limit(5)
            ->get()
            ->load('customer');

        $salesLeaderboard = Lead::query()
            ->select('assigned_to', DB::raw('count(*) as leads_count'), DB::raw('sum(potential_value) as pipeline_total'))
            ->groupBy('assigned_to')
            ->orderByDesc('pipeline_total')
            ->limit(5)
            ->get()
            ->load('assignee');

        $recentActivities = ActivityLog::query()
            ->with('user')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        $months = collect(range(0, 5))->map(function ($i) {
            return now()->copy()->subMonths($i)->format('Y-m');
        })->reverse()->values();

        $leadsMonthly = Lead::query()
            ->select(DB::raw("DATE_FORMAT(created_at, '%Y-%m') as ym"), DB::raw('count(*) as total'))
            ->whereDate('created_at', '>=', now()->copy()->subMonths(6)->startOfMonth())
            ->groupBy('ym')
            ->orderBy('ym')
            ->get()
            ->keyBy('ym');

        $quotationsMonthly = Quotation::query()
            ->select(DB::raw("DATE_FORMAT(created_at, '%Y-%m') as ym"), DB::raw('count(*) as total'))
            ->whereDate('created_at', '>=', now()->copy()->subMonths(6)->startOfMonth())
            ->groupBy('ym')
            ->orderBy('ym')
            ->get()
            ->keyBy('ym');

        $conversionRate = [
            'leads_won' => ($leadStageStats->get('won')->total ?? 0),
            'leads_total' => ($leadStageStats->sum('total') ?? 0),
            'quotations_accepted' => ($quotationStatusStats->get('accepted')->total ?? 0),
            'quotations_sent' => ($quotationStatusStats->get('sent')->total ?? 0),
        ];

        return view('dashboard', [
            'leadStageLabels' => Lead::STAGE_LABELS,
            'leadStageStats' => $leadStageStats,
            'quotationStatusStats' => $quotationStatusStats,
            'totalLeads' => Lead::count(),
            'totalQuotations' => Quotation::count(),
            'pipelineValue' => $pipelineValue,
            'quotationStatuses' => Quotation::STATUSES,
            'topCustomersByPipeline' => $topCustomersByPipeline,
            'topCustomersBySales' => $topCustomersBySales,
            'salesLeaderboard' => $salesLeaderboard,
            'recentActivities' => $recentActivities,
            'months' => $months,
            'leadsMonthly' => $leadsMonthly,
            'quotationsMonthly' => $quotationsMonthly,
            'conversionRate' => $conversionRate,
        ]);
    }
}
