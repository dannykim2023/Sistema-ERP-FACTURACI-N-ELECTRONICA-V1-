<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Payment extends Model
{
    protected $fillable = [
        'contact_id',
        'number',
        'amount',
        'payment_date', // Retained original 'payment_date'
        'payment_method',
        'transaction_number',
        'notes',
        'payable_id',
        'payable_type',
        'source_id',
        'source_type',
        'payment_type',
        'concept_type',
        'is_reconciled',
    ];

    protected $casts = [
        'payment_date' => 'date',
    ];

    public function contact()
    {
        return $this->belongsTo(Contact::class);
    }

    /**
     * Get the owning payable model (Invoice, PurchaseInvoice, SalesNote).
     */
    public function payable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get the source of funds (BankAccount, CashBox).
     */
    public function source(): MorphTo
    {
        return $this->morphTo();
    }
}
