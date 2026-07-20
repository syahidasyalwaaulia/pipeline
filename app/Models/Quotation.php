<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quotation extends Model
{
    public const STATUSES = [
        'draft',
        'sent',
        'pending_approval',
        'accepted',
        'rejected',
    ];

    protected $fillable = [
        'quotation_number',
        'customer_id',
        'lead_id',
        'created_by',
        'status',
        'valid_until',
        'payment_term',
        'delivery_estimate',
        'remarks',
        'subtotal',
        'discount_total',
        'tax_total',
        'grand_total',
    ];

    protected $casts = [
        'valid_until' => 'date',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function lead(): BelongsTo
    {
        return $this->belongsTo(Lead::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function items(): HasMany
    {
        return $this->hasMany(QuotationItem::class);
    }

    public function approvals(): HasMany
    {
        return $this->hasMany(QuotationApproval::class);
    }

    public function emailLogs(): HasMany
    {
        return $this->hasMany(EmailLog::class);
    }

    public function recalculateTotals(): void
    {
        $items = $this->items()->get(['total', 'discount', 'qty', 'unit_price']);
        
        $discountTotal = $items->sum(function (QuotationItem $item): float {
            // Calculate discount nominal from percentage
            $gross = $item->qty * $item->unit_price;
            return ($item->discount / 100) * $gross;
        });
        
        $subtotal = $items->sum(function (QuotationItem $item): float {
            return $item->qty * $item->unit_price;
        });
        
        $taxPercent = 10;
        $taxAmount = (($subtotal - $discountTotal) * $taxPercent) / 100;
        $grandTotal = max(0, $subtotal - $discountTotal + $taxAmount);

        $this->forceFill([
            'subtotal' => $subtotal,
            'discount_total' => $discountTotal,
            'tax_total' => $taxPercent,
            'grand_total' => $grandTotal,
        ])->save();
    }

    // Accessor to get tax amount as nominal (Rp)
    public function getTaxNominalAttribute(): float
    {
        $items = $this->items()->get(['discount', 'qty', 'unit_price']);
        $discountTotal = $items->sum(function (QuotationItem $item): float {
            $gross = $item->qty * $item->unit_price;
            return ($item->discount / 100) * $gross;
        });
        $subtotal = $items->sum(function (QuotationItem $item): float {
            return $item->qty * $item->unit_price;
        });
        
        $taxPercent = 10;
        return (($subtotal - $discountTotal) * $taxPercent) / 100;
    }

    // Accessor to get tax percentage formatted without decimals
    public function getTaxFormattedAttribute(): string
    {
        return '10%';
    }

    public function getActivitySubjectName(): string
    {
        return $this->quotation_number;
    }
}
