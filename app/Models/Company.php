<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $fillable = [
        'name',
        'document_number',
        'address',
        'phone',
        'email',
        'logo_path',
        'general_manager',
        'legal_representative',
        'currency',
        'tax_rate',
        'timezone',
    ];
}
