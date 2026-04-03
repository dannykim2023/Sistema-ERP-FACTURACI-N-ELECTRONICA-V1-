<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reconciliation extends Model
{
    use HasFactory;

    protected $fillable = [
        'bank_account_id',
        'start_date',
        'end_date',
        'initial_balance',
        'final_balance',
        'bank_balance',
        'difference',
        'status',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function bankAccount()
    {
        return $this->belongsTo(BankAccount::class);
    }

    public function bankStatements()
    {
        return $this->belongsToMany(BankStatement::class, 'reconciliation_bank_statements')
            ->withTimestamps();
    }
}
