<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DispatchGuide extends Model
{
    protected $fillable = [
        'invoice_id',
        'contact_id',
        'series',
        'number',
        'issue_date',
        'transfer_start_date',
        'reason_code',
        'transport_mode',
        'transfer_modality',
        'weight',
        'unit_of_measure',
        'packages_count',
        'origin_ubigeo',
        'origin_address',
        'destination_ubigeo',
        'destination_address',
        'carrier_document_type',
        'carrier_document_number',
        'carrier_name',
        'vehicle_plate',
        'driver_document_type',
        'driver_document_number',
        'driver_name',
        'driver_license',
        'status',
        'notes',
    ];

    protected $casts = [
        'issue_date' => 'date',
        'transfer_start_date' => 'date',
    ];

    public function invoice(): BelongsTo
    {
        return $this->belongsTo(Invoice::class);
    }

    public function contact(): BelongsTo
    {
        return $this->belongsTo(Contact::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(DispatchGuideItem::class);
    }
}
