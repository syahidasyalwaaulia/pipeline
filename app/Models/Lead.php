<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lead extends Model
{
    public const STAGES = [
        'initial_contact',
        'needs_analysis',
        'budgetary_check',
        'quotation_sent',
        'negotiation',
        'won',
        'lost',
    ];

    public const STAGE_LABELS = [
        'initial_contact' => 'Initial Contact',
        'needs_analysis' => 'Needs Analysis',
        'budgetary_check' => 'Budgetary Check',
        'quotation_sent' => 'Quotation Sent',
        'negotiation' => 'Negotiation',
        'won' => 'Won',
        'lost' => 'Lost',
    ];

    protected $fillable = [
        'customer_id',
        'assigned_to',
        'stage',
        'potential_value',
        'closing_reason',
        'notes',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function assignee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function activities(): HasMany
    {
        return $this->hasMany(LeadActivity::class);
    }

    public function quotations(): HasMany
    {
        return $this->hasMany(Quotation::class);
    }

    public function getActivitySubjectName(): string
    {
        return 'Lead #'.$this->id;
    }

    public function getFormattedPotentialValueAttribute(): string
    {
        if ($this->potential_value === null) {
            return '-';
        }

        return 'Rp '.number_format($this->potential_value, 0, ',', '.');
    }
}
