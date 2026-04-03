<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PurchaseCreditNote extends Model
{
    protected $fillable = [
        'purchase_invoice_id',
        'contact_id',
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

    public function purchaseInvoice(): BelongsTo
    {
        return $this->belongsTo(PurchaseInvoice::class);
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PurchaseCreditNoteItem::class);
    }
}
