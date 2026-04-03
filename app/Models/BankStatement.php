<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\BankAccount;

class BankStatement extends Model
{
    use HasFactory;

    protected $fillable = [
        'bank_account_id',
        'date',
        'description',
        'amount',
        'reference',
        'is_reconciled',
        'reconciled_to_id',
        'reconciled_to_type',
    ];

    protected $casts = [
        'date' => 'date',
        'is_reconciled' => 'boolean',
    ];

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function reconciledTo()
    {
        return $this->morphTo();
    }

    public function reconciliations()
    {
        return $this->belongsToMany(Reconciliation::class, 'reconciliation_bank_statements')
            ->withTimestamps();
    }
}
