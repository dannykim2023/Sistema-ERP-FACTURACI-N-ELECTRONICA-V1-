<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class CashBox extends Model
{
    protected $fillable = [
        'name',
        'status',
        'initial_amount',
        'current_balance',
    ];

    public function payments(): MorphMany
    {
        return $this->morphMany(Payment::class, 'source');
    }
}
