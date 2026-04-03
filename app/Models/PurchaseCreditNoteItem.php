<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseCreditNoteItem extends Model
{
    protected $fillable = [
        'purchase_credit_note_id',
        'product_id',
        'name',
        'description',
        'quantity',
        'unit_price',
        'subtotal',
    ];

    public function purchaseCreditNote(): BelongsTo
    {
        return $this->belongsTo(PurchaseCreditNote::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
