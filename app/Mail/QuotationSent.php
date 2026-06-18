<?php

namespace App\Mail;

use App\Models\Quotation;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class QuotationSent extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public Quotation $quotation,
        public string $pdfContent
    ) {}

    public function build(): self
    {
        return $this->subject('Quotation '.$this->quotation->quotation_number)
            ->view('emails.quotation-sent', [
                'quotation' => $this->quotation,
            ])
            ->attachData($this->pdfContent, 'quotation-'.$this->quotation->quotation_number.'.pdf', [
                'mime' => 'application/pdf',
            ]);
    }
}
