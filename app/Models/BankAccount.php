<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class BankAccount extends Model
{
    protected $fillable = [
        'bank_name',
        'account_number',
        'account_type',
        'currency',
        'current_balance',
        'initial_balance',
        'initial_balance_date',
        'description',
        'status',
    ];

    protected $casts = [
        'initial_balance' => 'decimal:2',
        'current_balance' => 'decimal:2',
        'initial_balance_date' => 'date',
    ];

    public function payments(): MorphMany
    {
        return $this->morphMany(Payment::class, 'source');
    }

    public function reconciliations(): HasMany
    {
        return $this->hasMany(Reconciliation::class);
    }

    public function bankStatements(): HasMany
    {
        return $this->hasMany(BankStatement::class);
    }
}
