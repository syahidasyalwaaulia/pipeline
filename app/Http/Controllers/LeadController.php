<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Lead;
use App\Models\LeadActivity;
use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class LeadController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Lead::class, 'lead');
    }

    public function index(Request $request): View
    {
        $query = Lead::query()->with(['customer', 'assignee']);

        if ($request->filled('stage')) {
            $query->where('stage', $request->string('stage'));
        }

        if ($request->filled('customer')) {
            $query->whereHas('customer', function ($builder) use ($request): void {
                $builder->where('company_name', 'like', '%'.$request->string('customer').'%');
            });
        }

        if ($request->filled('assigned_to')) {
            $query->where('assigned_to', $request->integer('assigned_to'));
        }

        $leads = $query->orderByDesc('created_at')->paginate(15)->withQueryString();
        $users = User::query()->orderBy('name')->get();

        return view('leads.index', [
            'leads' => $leads,
            'users' => $users,
            'filters' => $request->only(['stage', 'customer', 'assigned_to']),
            'stageLabels' => Lead::STAGE_LABELS,
        ]);
    }

    public function pipeline(): View
    {
        $leads = Lead::query()
            ->with(['customer', 'assignee'])
            ->orderBy('created_at')
            ->get()
            ->groupBy('stage');

        $totalsByStage = [];
        foreach (Lead::STAGE_LABELS as $stage => $label) {
            $stageLeads = $leads->get($stage, collect());
            $totalsByStage[$stage] = $stageLeads->sum('potential_value');
        }

        // Calculate summary metrics
        $totalLeads = $leads->flatten()->count();
        $wonLeads = $leads->get('won', collect())->count();
        $activeStages = ['initial_contact', 'needs_analysis', 'budgetary_check', 'quotation_sent', 'negotiation'];
        $activePipelineValue = 0;
        foreach ($activeStages as $stage) {
            $activePipelineValue += $totalsByStage[$stage] ?? 0;
        }

        return view('leads.pipeline', [
            'leadsByStage' => $leads,
            'stageLabels' => Lead::STAGE_LABELS,
            'totalsByStage' => $totalsByStage,
            'totalLeads' => $totalLeads,
            'wonLeads' => $wonLeads,
            'activePipelineValue' => $activePipelineValue,
        ]);
    }

    public function create(): View
    {
        return view('leads.create', [
            'customers' => Customer::query()->orderBy('company_name')->get(),
            'users' => User::query()->orderBy('name')->get(),
            'stageLabels' => Lead::STAGE_LABELS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateLead($request);

        $requiresClosingReason = $validated['stage'] === 'lost';

        if ($requiresClosingReason && empty($validated['closing_reason'])) {
            return back()->withErrors(['closing_reason' => 'Lost Reason is required for Lost stage.'])->withInput();
        }

        $lead = Lead::create([
            'customer_id' => $validated['customer_id'],
            'assigned_to' => $validated['assigned_to'],
            'stage' => $validated['stage'],
            'potential_value' => $validated['potential_value'],
            'closing_reason' => $requiresClosingReason ? $validated['closing_reason'] : null,
            'notes' => $validated['notes'],
        ]);
        ActivityLogger::log($request->user(), 'created', 'lead', $lead->id, $lead->only([
            'customer_id',
            'assigned_to',
            'stage',
            'potential_value',
        ]), $lead->getActivitySubjectName());

        return redirect()->route('leads.show', $lead)->with('status', 'Lead created.');
    }

    public function show(Lead $lead): View
    {
        $lead->load(['customer', 'assignee', 'activities.user', 'quotations']);

        return view('leads.show', [
            'lead' => $lead,
            'stageLabels' => Lead::STAGE_LABELS,
        ]);
    }

    public function edit(Lead $lead): View
    {
        return view('leads.edit', [
            'lead' => $lead,
            'customers' => Customer::query()->orderBy('company_name')->get(),
            'users' => User::query()->orderBy('name')->get(),
            'stageLabels' => Lead::STAGE_LABELS,
        ]);
    }

    public function update(Request $request, Lead $lead): RedirectResponse
    {
        $validated = $this->validateLead($request, $lead->id);

        if (! $this->canMoveToStage($request->user(), $lead, $validated['stage'])) {
            return back()->withErrors(['stage' => 'Perpindahan stage harus berurutan.'])->withInput();
        }

        $requiresClosingReason = $validated['stage'] === 'lost';

        if ($requiresClosingReason && empty($validated['closing_reason'])) {
            return back()->withErrors(['closing_reason' => 'Lost Reason is required for Lost stage.'])->withInput();
        }

        $lead->update([
            'customer_id' => $validated['customer_id'],
            'assigned_to' => $validated['assigned_to'],
            'stage' => $validated['stage'],
            'potential_value' => $validated['potential_value'],
            'closing_reason' => $requiresClosingReason ? $validated['closing_reason'] : null,
            'notes' => $validated['notes'],
        ]);
        ActivityLogger::log($request->user(), 'updated', 'lead', $lead->id, $lead->only([
            'customer_id',
            'assigned_to',
            'stage',
            'potential_value',
        ]), $lead->getActivitySubjectName());

        return redirect()->route('leads.show', $lead)->with('status', 'Lead updated.');
    }

    public function destroy(Request $request, Lead $lead): RedirectResponse
    {
        $this->authorize('delete', $lead);

        ActivityLogger::log($request->user(), 'deleted', 'lead', $lead->id, $lead->only([
            'customer_id',
            'assigned_to',
            'stage',
            'potential_value',
        ]), $lead->getActivitySubjectName());
        $lead->delete();

        return redirect()->route('leads.index')->with('status', 'Lead deleted.');
    }

    public function updateStage(Request $request, Lead $lead): RedirectResponse
    {
        $this->authorize('update', $lead);

        $validated = $request->validate([
            'stage' => ['required', Rule::in(Lead::STAGES)],
            'closing_reason' => ['nullable', 'string'],
        ]);

        if (! $this->canMoveToStage($request->user(), $lead, $validated['stage'])) {
            return back()->withErrors(['stage' => 'Perpindahan stage harus berurutan.'])->withInput();
        }

        $requiresClosingReason = $validated['stage'] === 'lost';

        if ($requiresClosingReason && empty($validated['closing_reason'])) {
            return back()->withErrors(['closing_reason' => 'Lost Reason is required for Lost stage.'])->withInput();
        }

        $lead->update([
            'stage' => $validated['stage'],
            'closing_reason' => $requiresClosingReason ? $validated['closing_reason'] : null,
        ]);

        return back()->with('status', 'Stage updated.');
    }

    public function storeActivity(Request $request, Lead $lead): RedirectResponse
    {
        $this->authorize('update', $lead);

        $validated = $request->validate([
            'activity_type' => ['required', Rule::in(['note', 'meeting', 'call'])],
            'description' => ['required', 'string'],
        ]);

        LeadActivity::create([
            'lead_id' => $lead->id,
            'user_id' => $request->user()->id,
            'activity_type' => $validated['activity_type'],
            'description' => $validated['description'],
        ]);

        return back()->with('status', 'Activity added.');
    }

    public function export(Request $request)
    {
        $this->authorize('viewAny', Lead::class);

        $filename = 'leads-'.now()->format('Ymd-His').'.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        $callback = function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['customer', 'assigned_to_email', 'stage', 'potential_value', 'closing_reason', 'notes', 'created_at']);

            Lead::query()->with(['customer', 'assignee'])->orderByDesc('created_at')->chunk(200, function ($chunk) use ($handle): void {
                foreach ($chunk as $lead) {
                    fputcsv($handle, [
                        $lead->customer?->company_name,
                        $lead->assignee?->email,
                        $lead->stage,
                        $lead->potential_value,
                        $lead->closing_reason,
                        $lead->notes,
                        $lead->created_at?->toDateTimeString(),
                    ]);
                }
            });

            fclose($handle);
        };

        return response()->streamDownload($callback, $filename, $headers);
    }

    public function import(Request $request): RedirectResponse
    {
        $this->authorize('create', Lead::class);

        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt'],
        ]);

        $file = $validated['file'];
        $imported = 0;
        $updated = 0;

        if (($handle = fopen($file->getRealPath(), 'r')) !== false) {
            $header = fgetcsv($handle, 0, ',');
            while (($row = fgetcsv($handle, 0, ',')) !== false) {
                $data = $this->mapLeadRow($header, $row, $request->user());

                if (! $data['customer_id'] || ! $data['assigned_to']) {
                    continue;
                }

                $existing = Lead::query()
                    ->where('customer_id', $data['customer_id'])
                    ->where('assigned_to', $data['assigned_to'])
                    ->where('stage', $data['stage'])
                    ->where('potential_value', $data['potential_value'])
                    ->first();

                if ($existing) {
                    $existing->update($data);
                    $updated++;
                } else {
                    Lead::create($data);
                    $imported++;
                }
            }
            fclose($handle);
        }

        return redirect()->route('leads.index')->with('status', 'Import selesai. Baru: '.$imported.' • Update: '.$updated);
    }

    public function exportPipeline(Request $request)
    {
        $this->authorize('viewAny', Lead::class);

        $filename = 'pipeline-'.now()->format('Ymd-His').'.csv';
        $headers = [
            'Content-Type' => 'text/csv; charset=utf-8',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ];

        $callback = function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['lead_id', 'customer', 'assigned_to_email', 'stage', 'potential_value']);

            Lead::query()->with(['customer', 'assignee'])->orderBy('created_at')->chunk(200, function ($chunk) use ($handle): void {
                foreach ($chunk as $lead) {
                    fputcsv($handle, [
                        $lead->id,
                        $lead->customer?->company_name,
                        $lead->assignee?->email,
                        $lead->stage,
                        $lead->potential_value,
                    ]);
                }
            });

            fclose($handle);
        };

        return response()->streamDownload($callback, $filename, $headers);
    }

    public function importPipeline(Request $request): RedirectResponse
    {
        $this->authorize('update', Lead::class);

        $validated = $request->validate([
            'file' => ['required', 'file', 'mimes:csv,txt'],
        ]);

        $file = $validated['file'];
        $updated = 0;

        if (($handle = fopen($file->getRealPath(), 'r')) !== false) {
            $header = fgetcsv($handle, 0, ',');
            while (($row = fgetcsv($handle, 0, ',')) !== false) {
                $map = array_change_key_case(array_combine($header, $row) ?: [], CASE_LOWER);
                $leadId = (int) ($map['lead_id'] ?? 0);
                $stage = $map['stage'] ?? null;
                $closingReason = $map['closing_reason'] ?? null;

                if (! $leadId || ! $stage || ! in_array($stage, Lead::STAGES, true)) {
                    continue;
                }

                $lead = Lead::query()->find($leadId);
                if (! $lead) {
                    continue;
                }

                if (! $this->canMoveToStage($request->user(), $lead, $stage)) {
                    continue;
                }

                $requiresClosingReason = $stage === 'lost';

                if ($requiresClosingReason && empty($closingReason)) {
                    continue;
                }

                $lead->update([
                    'stage' => $stage,
                    'closing_reason' => $requiresClosingReason ? $closingReason : null,
                ]);
                $updated++;
            }
            fclose($handle);
        }

        return redirect()->route('leads.pipeline')->with('status', 'Import pipeline selesai. Update: '.$updated);
    }

    private function validateLead(Request $request, ?int $leadId = null): array
    {
        return $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'assigned_to' => ['required', 'exists:users,id'],
            'stage' => ['required', Rule::in(Lead::STAGES)],
            'potential_value' => ['nullable', 'numeric', 'min:0'],
            'closing_reason' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);
    }

    private function mapLeadRow(array $header, array $row, User $defaultAssignee): array
    {
        $map = array_change_key_case(array_combine($header, $row) ?: [], CASE_LOWER);

        $customerName = $map['customer'] ?? null;
        $assignedEmail = $map['assigned_to_email'] ?? null;
        $stage = $map['stage'] ?? 'initial_contact';
        $potential = is_numeric($map['potential_value'] ?? null) ? (int) $map['potential_value'] : 0;
        $closingReason = $map['closing_reason'] ?? null;
        $notes = $map['notes'] ?? null;

        $customerId = null;
        if ($customerName) {
            $customer = Customer::query()->where('company_name', $customerName)->first();
            if (! $customer) {
                $customer = Customer::create([
                    'company_name' => $customerName,
                    'pic_name' => 'PIC',
                    'phone' => '-',
                    'email' => strtolower(str_replace(' ', '.', $customerName)).'@example.com',
                    'address' => '-',
                    'notes' => null,
                ]);
            }
            $customerId = $customer->id;
        }

        $assigneeId = $defaultAssignee->id;
        if ($assignedEmail) {
            $user = User::query()->where('email', $assignedEmail)->first();
            if ($user) {
                $assigneeId = $user->id;
            }
        }

        $requiresClosing = $stage === 'lost';

        return [
            'customer_id' => $customerId,
            'assigned_to' => $assigneeId,
            'stage' => in_array($stage, Lead::STAGES, true) ? $stage : 'initial_contact',
            'potential_value' => $potential,
            'closing_reason' => $requiresClosing ? $closingReason : null,
            'notes' => $notes,
        ];
    }

    private function canMoveToStage(User $user, Lead $lead, string $nextStage): bool
    {
        if ($user->role === 'admin') {
            return true;
        }

        $currentIndex = array_search($lead->stage, Lead::STAGES, true);
        $nextIndex = array_search($nextStage, Lead::STAGES, true);

        if ($currentIndex === false || $nextIndex === false) {
            return false;
        }

        return $nextIndex === $currentIndex || $nextIndex === $currentIndex + 1;
    }
}
