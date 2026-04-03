<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class RecurringPayment extends Model
{
    protected $fillable = [
        'contact_id',
        'name',
        'frequency',
        'start_date',
        'next_payment_date',
        'last_payment_date',
        'end_date',
        'amount',
        'currency',
        'payment_account_id',
        'payment_method',
        'auto_approve',
        'status',
        'description',
        'notes',
    ];

    protected $casts = [
        'start_date' => 'date',
        'next_payment_date' => 'date',
        'last_payment_date' => 'date',
        'end_date' => 'date',
        'amount' => 'decimal:2',
        'auto_approve' => 'boolean',
    ];

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function paymentAccount(): BelongsTo
    {
        return $this->belongsTo(BankAccount::class, 'payment_account_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(RecurringPaymentItem::class);
    }

    public function calculateNextPaymentDate(): Carbon
    {
        $currentDate = Carbon::parse($this->next_payment_date);

        return match ($this->frequency) {
            'diario' => $currentDate->addDay(),
            'semanal' => $currentDate->addWeek(),
            'quincenal' => $currentDate->addDays(15),
            'mensual' => $currentDate->addMonth(),
            'bimestral' => $currentDate->addMonths(2),
            'trimestral' => $currentDate->addMonths(3),
            'semestral' => $currentDate->addMonths(6),
            'anual' => $currentDate->addYear(),
            default => $currentDate->addMonth(),
        };
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeDueToday($query)
    {
        return $query->where('next_payment_date', '<=', Carbon::today());
    }

    public function getFrequencyLabelAttribute(): string
    {
        return match ($this->frequency) {
            'diario' => 'Diario',
            'semanal' => 'Semanal',
            'quincenal' => 'Quincenal',
            'mensual' => 'Mensual',
            'bimestral' => 'Bimestral',
            'trimestral' => 'Trimestral',
            'semestral' => 'Semestral',
            'anual' => 'Anual',
            default => ucfirst($this->frequency),
        };
    }
}
