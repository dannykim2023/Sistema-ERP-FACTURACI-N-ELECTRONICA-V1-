<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalesNoteItem extends Model
{
    protected $fillable = [
        'sales_note_id',
        'product_id',
        'name',
        'description',
        'quantity',
        'unit_price',
        'discount',
        'tax_amount',
        'subtotal',
    ];

    public function salesNote(): BelongsTo
    {
        return $this->belongsTo(SalesNote::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
