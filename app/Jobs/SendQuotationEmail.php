<?php

namespace App\Jobs;

use App\Mail\QuotationSent;
use App\Models\EmailLog;
use App\Models\Quotation;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class SendQuotationEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(public int $quotationId)
    {
    }

    public function handle(): void
    {
        $quotation = Quotation::query()->with(['customer', 'items', 'creator'])->findOrFail($this->quotationId);

        $pdf = Pdf::loadView('quotations.pdf', [
            'quotation' => $quotation,
        ]);

        try {
            Mail::to($quotation->customer->email)->send(new QuotationSent($quotation, $pdf->output()));

            EmailLog::create([
                'quotation_id' => $quotation->id,
                'recipient_email' => $quotation->customer->email,
                'status' => 'success',
                'sent_at' => now(),
            ]);
        } catch (\Throwable $exception) {
            EmailLog::create([
                'quotation_id' => $quotation->id,
                'recipient_email' => $quotation->customer->email,
                'status' => 'failed',
                'error_message' => $exception->getMessage(),
            ]);

            throw $exception;
        }
    }
}
