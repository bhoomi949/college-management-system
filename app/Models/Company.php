<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Company extends Model
{
    protected $table = 'companies';

    protected $fillable = [
        'cin',
        'company_name',
        'registration_date',
        'company_category',
        'company_class',
        'listing_status',
        'authorized_capital',
        'paidup_capital',
        'company_roc',
        'company_address',
        'pin_code',
        'company_state',
        'company_status',
        'company_sub_category',
        'industrial_classification',
    ];
}