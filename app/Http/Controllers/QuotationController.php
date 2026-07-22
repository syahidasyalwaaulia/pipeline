<?php

namespace App\Http\Controllers;

use App\Jobs\SendQuotationEmail;
use App\Mail\QuotationSent;
use App\Models\Customer;
use App\Models\EmailLog;
use App\Models\Lead;
use App\Models\Product;
use App\Models\Quotation;
use App\Models\QuotationApproval;
use App\Models\QuotationItem;
use App\Services\ActivityLogger;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class QuotationController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Quotation::class, 'quotation');
    }

    public function index(Request $request): View
    {
        $query = Quotation::query()->with(['customer', 'lead', 'creator']);

        if ($request->filled('customer')) {
            $query->whereHas('customer', function ($builder) use ($request): void {
                $builder->where('company_name', 'like', '%'.$request->string('customer').'%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->string('date_from'));
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->string('date_to'));
        }

        $quotations = $query->orderByDesc('created_at')->paginate(15)->withQueryString();

        return view('quotations.index', [
            'quotations' => $quotations,
            'filters' => $request->only(['customer', 'status', 'date_from', 'date_to']),
            'statuses' => Quotation::STATUSES,
        ]);
    }

    public function create(): View
    {
        return view('quotations.create', [
            'customers' => Customer::query()->orderBy('company_name')->get(),
            'leads' => Lead::query()->orderByDesc('created_at')->get(),
            'products' => Product::query()->where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateQuotation($request);
        $lead = $this->findLeadForCustomer($validated['lead_id'], $validated['customer_id']);

        if ($validated['lead_id'] && ! $lead) {
            return back()->withErrors(['lead_id' => 'Lead harus sesuai dengan customer yang dipilih.'])->withInput();
        }

        $quotation = Quotation::create([
            'quotation_number' => $this->generateQuotationNumber(),
            'customer_id' => $validated['customer_id'],
            'lead_id' => $lead?->id,
            'created_by' => $request->user()->id,
            'status' => 'draft',
            'valid_until' => $validated['valid_until'],
            'payment_term' => $validated['payment_term'],
            'delivery_estimate' => $validated['delivery_estimate'],
            'remarks' => $validated['remarks'],
            'tax_total' => 10,
        ]);
        ActivityLogger::log($request->user(), 'created', 'quotation', $quotation->id, $quotation->only([
            'quotation_number',
            'customer_id',
            'lead_id',
            'status',
        ]), $quotation->getActivitySubjectName());

        if ($lead) {
            $this->ensureLeadStageForQuotation($lead);
        }

        return redirect()->route('quotations.show', $quotation)->with('status', 'Quotation created.');
    }

    public function show(Quotation $quotation): View
    {
        $quotation->load(['customer', 'lead', 'creator', 'items', 'approvals.approver', 'emailLogs']);

        return view('quotations.show', [
            'quotation' => $quotation,
            'products' => Product::query()->where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function edit(Quotation $quotation): View
    {
        return view('quotations.edit', [
            'quotation' => $quotation,
            'customers' => Customer::query()->orderBy('company_name')->get(),
            'leads' => Lead::query()->orderByDesc('created_at')->get(),
            'products' => Product::query()->where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Quotation $quotation): RedirectResponse
    {
        $validated = $this->validateQuotation($request, $quotation);
        $lead = $this->findLeadForCustomer($validated['lead_id'], $validated['customer_id']);

        if ($validated['lead_id'] && ! $lead) {
            return back()->withErrors(['lead_id' => 'Lead harus sesuai dengan customer yang dipilih.'])->withInput();
        }

        $quotation->update([
            'customer_id' => $validated['customer_id'],
            'lead_id' => $lead?->id,
            'valid_until' => $validated['valid_until'],
            'payment_term' => $validated['payment_term'],
            'delivery_estimate' => $validated['delivery_estimate'],
            'remarks' => $validated['remarks'],
            'tax_total' => 10,
        ]);
        $quotation->recalculateTotals();
        ActivityLogger::log($request->user(), 'updated', 'quotation', $quotation->id, $quotation->only([
            'quotation_number',
            'customer_id',
            'lead_id',
            'status',
        ]), $quotation->getActivitySubjectName());

        if ($lead) {
            $this->ensureLeadStageForQuotation($lead);
        }

        return redirect()->route('quotations.show', $quotation)->with('status', 'Quotation updated.');
    }

    public function destroy(Quotation $quotation): RedirectResponse
    {
        ActivityLogger::log(request()->user(), 'deleted', 'quotation', $quotation->id, $quotation->only([
            'quotation_number',
            'customer_id',
            'lead_id',
            'status',
        ]), $quotation->getActivitySubjectName());
        $quotation->delete();

        return redirect()->route('quotations.index')->with('status', 'Quotation deleted.');
    }

    public function storeItem(Request $request, Quotation $quotation): RedirectResponse
    {
        $this->authorize('update', $quotation);

        $validated = $this->validateItem($request);

        $discount = $this->sanitizeDiscount($validated['qty'], $validated['unit_price'], $validated['discount']);
        $total = $this->calculateItemTotal($validated['qty'], $validated['unit_price'], $discount);
        
        $product = Product::findOrFail($validated['product_id']);

        QuotationItem::create([
            'quotation_id' => $quotation->id,
            'product_id' => $product->id,
            'product_name' => $product->name,
            'description' => $validated['description'],
            'qty' => $validated['qty'],
            'unit_price' => $validated['unit_price'],
            'discount' => $discount,
            'total' => $total,
        ]);

        $quotation->recalculateTotals();

        return back()->with('status', 'Item added.');
    }

    public function editItem(Quotation $quotation, QuotationItem $item): View
    {
        $this->authorize('update', $quotation);
        $this->ensureItemBelongsToQuotation($quotation, $item);

        return view('quotations.items.edit', [
            'quotation' => $quotation,
            'item' => $item,
            'products' => Product::query()->where('status', 'active')->orderBy('name')->get(),
        ]);
    }

    public function updateItem(Request $request, Quotation $quotation, QuotationItem $item): RedirectResponse
    {
        $this->authorize('update', $quotation);
        $this->ensureItemBelongsToQuotation($quotation, $item);

        $validated = $this->validateItem($request);

        $discount = $this->sanitizeDiscount($validated['qty'], $validated['unit_price'], $validated['discount']);
        $total = $this->calculateItemTotal($validated['qty'], $validated['unit_price'], $discount);
        
        $product = Product::findOrFail($validated['product_id']);

        $item->update([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'description' => $validated['description'],
            'qty' => $validated['qty'],
            'unit_price' => $validated['unit_price'],
            'discount' => $discount,
            'total' => $total,
        ]);

        $quotation->recalculateTotals();

        return redirect()->route('quotations.show', $quotation)->with('status', 'Item updated.');
    }

    public function destroyItem(Quotation $quotation, QuotationItem $item): RedirectResponse
    {
        $this->authorize('update', $quotation);
        $this->ensureItemBelongsToQuotation($quotation, $item);

        $item->delete();
        $quotation->recalculateTotals();

        return back()->with('status', 'Item deleted.');
    }

    public function send(Request $request, Quotation $quotation): RedirectResponse
    {
        $this->authorize('update', $quotation);

        $quotation->load(['items', 'customer']);

        if (in_array($quotation->status, ['accepted', 'rejected'], true)) {
            return back()->withErrors(['status' => 'Quotation sudah final dan tidak bisa dikirim.']);
        }

        if ($quotation->items->isEmpty()) {
            return back()->withErrors(['items' => 'Tambahkan minimal satu item sebelum mengirim.']);
        }

        $quotation->recalculateTotals();

        if ($this->requiresApproval($quotation)) {
            $quotation->update(['status' => 'pending_approval']);
            $pending = $quotation->approvals()->where('status', 'pending')->exists();

            if (! $pending) {
                QuotationApproval::create([
                    'quotation_id' => $quotation->id,
                    'status' => 'pending',
                ]);
            }

            return back()->with('status', 'Quotation menunggu approval karena diskon tinggi.');
        }

        if (! $this->sendEmail($quotation)) {
            return back()->withErrors(['email' => 'Gagal mengirim email quotation.']);
        }

        $quotation->update(['status' => 'sent']);

        return back()->with('status', 'Quotation sent.');
    }

    public function accept(Request $request, Quotation $quotation): RedirectResponse
    {
        if ($request->user()->role !== 'admin') {
            abort(403);
        }

        $quotation->update(['status' => 'accepted']);

        $approval = $quotation->approvals()->latest()->first();
        if ($approval) {
            $approval->update([
                'approved_by' => $request->user()->id,
                'status' => 'approved',
            ]);
        }

        if ($quotation->lead) {
            $quotation->lead->update([
                'stage' => 'won',
                'closing_reason' => 'Quotation diterima',
            ]);
        }

        return back()->with('status', 'Quotation accepted.');
    }

    public function reject(Request $request, Quotation $quotation): RedirectResponse
    {
        if ($request->user()->role !== 'admin') {
            abort(403);
        }

        $validated = $request->validate([
            'reason' => ['required', 'string'],
        ]);

        $quotation->update(['status' => 'rejected']);

        $approval = $quotation->approvals()->latest()->first();
        if ($approval) {
            $approval->update([
                'approved_by' => $request->user()->id,
                'status' => 'rejected',
                'reason' => $validated['reason'],
            ]);
        }

        if ($quotation->lead) {
            $quotation->lead->update([
                'stage' => 'lost',
                'closing_reason' => $validated['reason'],
            ]);
        }

        return back()->with('status', 'Quotation rejected.');
    }

    public function approve(Request $request, Quotation $quotation): RedirectResponse
    {
        if ($request->user()->role !== 'admin') {
            abort(403);
        }

        $approval = $quotation->approvals()->latest()->first();

        if ($approval) {
            $approval->update([
                'approved_by' => $request->user()->id,
                'status' => 'approved',
            ]);
        }

        if (! $this->sendEmail($quotation)) {
            return back()->withErrors(['email' => 'Gagal mengirim email quotation.']);
        }

        $quotation->update(['status' => 'sent']);

        return back()->with('status', 'Quotation approved and sent.');
    }

    public function pdf(Quotation $quotation)
    {
        $quotation->load(['customer', 'lead', 'creator', 'items']);
        $logoPath = $this->getLogoBase64();

        $pdf = Pdf::loadView('quotations.pdf', [
            'quotation' => $quotation,
            'logoPath' => $logoPath,
        ]);

        return $pdf->download('quotation-'.$quotation->quotation_number.'.pdf');
    }

    private function getLogoBase64(): string
    {
        $path = public_path('images/logo-lfc.png');
        if (!file_exists($path)) {
            return '';
        }
        $type = pathinfo($path, PATHINFO_EXTENSION);
        $data = file_get_contents($path);
        return 'data:image/' . $type . ';base64,' . base64_encode($data);
    }

    private function validateQuotation(Request $request, ?Quotation $quotation = null): array
    {
        $minDate = $quotation ? $quotation->created_at->toDateString() : today()->toDateString();
        
        return $request->validate([
            'customer_id' => ['required', 'exists:customers,id'],
            'lead_id' => ['nullable', 'exists:leads,id'],
            'valid_until' => ['required', 'date', 'after_or_equal:'.$minDate],
            'payment_term' => ['required', 'string', 'max:50'],
            'delivery_estimate' => ['required', 'string', 'max:100'],
            'remarks' => ['nullable', 'string'],
        ]);
    }

    private function validateItem(Request $request): array
    {
        return $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'description' => ['nullable', 'string'],
            'qty' => ['required', 'integer', 'min:1'],
            'unit_price' => ['required', 'numeric', 'min:0'],
            'discount' => ['nullable', 'numeric', 'min:1', 'max:100'],
        ]);
    }

    private function calculateItemTotal(int $qty, float $unitPrice, float $discountPercent): float
    {
        $gross = $qty * $unitPrice;
        $discountNominal = ($discountPercent / 100) * $gross;

        return $gross - $discountNominal;
    }

    private function sanitizeDiscount(int $qty, float $unitPrice, ?float $discountPercent): float
    {
        $discountPercent = $discountPercent ?? 1;
        
        // Make sure discount is between 1 and 100
        return max(1, min(100, $discountPercent));
    }

    // Helper function to calculate discount nominal for an item
    private function calculateDiscountNominal(int $qty, float $unitPrice, float $discountPercent): float
    {
        $gross = $qty * $unitPrice;
        return ($discountPercent / 100) * $gross;
    }

    private function generateQuotationNumber(): string
    {
        $prefix = 'QTN-'.now()->format('Ym').'-';

        return DB::transaction(function () use ($prefix): string {
            $sequence = DB::table('quotation_sequences')
                ->where('prefix', $prefix)
                ->lockForUpdate()
                ->first();

            if (! $sequence) {
                DB::table('quotation_sequences')->insert([
                    'prefix' => $prefix,
                    'last_number' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $next = 1;
            } else {
                $next = $sequence->last_number + 1;

                DB::table('quotation_sequences')
                    ->where('id', $sequence->id)
                    ->update([
                        'last_number' => $next,
                        'updated_at' => now(),
                    ]);
            }

            return $prefix.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
        });
    }

    private function requiresApproval(Quotation $quotation): bool
    {
        $threshold = (float) config('quotation.approval_discount_threshold', 20);
        $subtotal = (float) $quotation->subtotal;
        $discount = (float) $quotation->discount_total;

        if ($subtotal <= 0) {
            return false;
        }

        $percentage = ($discount / $subtotal) * 100;

        return $percentage >= $threshold;
    }

    private function sendEmail(Quotation $quotation): bool
    {
        $quotation->loadMissing(['customer', 'items', 'creator']);
        $logoPath = $this->getLogoBase64();

        $pdf = Pdf::loadView('quotations.pdf', [
            'quotation' => $quotation,
            'logoPath' => $logoPath,
        ]);

        if (config('queue.default') !== 'sync') {
            SendQuotationEmail::dispatch($quotation->id);

            return true;
        }

        try {
            Mail::to($quotation->customer->email)->send(new QuotationSent($quotation, $pdf->output()));

            EmailLog::create([
                'quotation_id' => $quotation->id,
                'recipient_email' => $quotation->customer->email,
                'status' => 'success',
                'sent_at' => now(),
            ]);

            return true;
        } catch (\Throwable $exception) {
            EmailLog::create([
                'quotation_id' => $quotation->id,
                'recipient_email' => $quotation->customer->email,
                'status' => 'failed',
                'error_message' => $exception->getMessage(),
            ]);

            return false;
        }
    }

    private function ensureLeadStageForQuotation(Lead $lead): void
    {
        if ($lead->stage === 'quotation_sent' || $lead->stage === 'won' || $lead->stage === 'lost') {
            return;
        }

        $lead->update(['stage' => 'quotation_sent']);
    }

    private function ensureItemBelongsToQuotation(Quotation $quotation, QuotationItem $item): void
    {
        if ($item->quotation_id !== $quotation->id) {
            abort(404);
        }
    }

    private function findLeadForCustomer(?int $leadId, int $customerId): ?Lead
    {
        if (! $leadId) {
            return null;
        }

        return Lead::query()->where('id', $leadId)->where('customer_id', $customerId)->first();
    }
}
