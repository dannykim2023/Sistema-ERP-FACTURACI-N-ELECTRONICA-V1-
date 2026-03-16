<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CreditNote extends Model
{
    protected $fillable = [
        'invoice_id',
        'series',
        'number',
        'reason_code',
        'reason_description',
        'issue_date',
        'total_igv',
        'total_amount',
        'status',
        'refund_amount',
        'refund_method',
        'refund_reference',
    ];

    protected $casts = [
        'issue_date' => 'date',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CreditNoteItem::class);
    }
}
