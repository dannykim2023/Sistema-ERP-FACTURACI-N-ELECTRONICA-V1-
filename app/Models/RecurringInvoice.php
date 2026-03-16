<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RecurringInvoice extends Model
{
    protected $fillable = [
        'contact_id',
        'type',
        'frequency',
        'start_date',
        'next_issue_date',
        'last_issue_date',
        'status',
        'total_igv',
        'total_amount',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'next_issue_date' => 'date',
        'last_issue_date' => 'date',
    ];

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(RecurringInvoiceItem::class);
    }
}
