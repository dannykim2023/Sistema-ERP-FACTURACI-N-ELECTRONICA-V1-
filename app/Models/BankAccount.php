<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class BankAccount extends Model
{
    protected $fillable = [
        'bank_name',
        'account_number',
        'currency',
        'current_balance',
    ];

    public function payments(): MorphMany
    {
        return $this->morphMany(Payment::class, 'source');
    }
}
