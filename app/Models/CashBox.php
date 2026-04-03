<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class CashBox extends Model
{
    protected $fillable = [
        'name',
        'description',
        'status',
        'initial_amount',
        'current_balance',
        'currency',
        'state',
    ];

    public function payments(): MorphMany
    {
        return $this->morphMany(Payment::class, 'source');
    }
}
