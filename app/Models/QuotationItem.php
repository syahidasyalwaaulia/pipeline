<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QuotationItem extends Model
{
    protected $fillable = [
        'quotation_id',
        'product_id',
        'product_name',
        'description',
        'qty',
        'unit_price',
        'discount',
        'total',
    ];

    public function quotation(): BelongsTo
    {
        return $this->belongsTo(Quotation::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    // Accessor to get discount as nominal (Rp)
    public function getDiscountNominalAttribute(): float
    {
        $gross = $this->qty * $this->unit_price;
        return ($this->discount / 100) * $gross;
    }

    // Accessor to get discount percentage formatted without decimals
    public function getDiscountFormattedAttribute(): string
    {
        return (int) round($this->discount) . '%';
    }
}
