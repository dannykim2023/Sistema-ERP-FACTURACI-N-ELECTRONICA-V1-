<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Transfer extends Model
{
    protected $fillable = [
        'from_account_type',
        'from_account_id',
        'to_account_type',
        'to_account_id',
        'amount',
        'currency',
        'reference',
        'notes',
        'transfer_date',
        'is_reconciled',
    ];

    protected $casts = [
        'transfer_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function fromAccount()
    {
        if ($this->from_account_type === 'bank') {
            return $this->belongsTo(BankAccount::class, 'from_account_id');
        } elseif ($this->from_account_type === 'cash') {
            return $this->belongsTo(CashBox::class, 'from_account_id');
        }
        return null;
    }

    public function toAccount()
    {
        if ($this->to_account_type === 'bank') {
            return $this->belongsTo(BankAccount::class, 'to_account_id');
        } elseif ($this->to_account_type === 'cash') {
            return $this->belongsTo(CashBox::class, 'to_account_id');
        }
        return null;
    }
}
