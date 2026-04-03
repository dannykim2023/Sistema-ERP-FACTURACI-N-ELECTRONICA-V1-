<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cancellation extends Model
{
    protected $fillable = [
        'number',
        'document_type',
        'series',
        'correlative_from',
        'correlative_to',
        'cancellation_date',
        'reason',
        'status',
    ];

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'accepted' => 'success',
            'processing' => 'warning',
            'rejected' => 'danger',
            default => 'default',
        };
    }

    public function getDocumentTypeLabelAttribute()
    {
        return match($this->document_type) {
            '01' => 'Factura',
            '03' => 'Boleta',
            '07' => 'Nota de Crédito',
            '08' => 'Nota de Débito',
            default => $this->document_type,
        };
    }
}
