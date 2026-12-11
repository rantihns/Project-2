<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyProfile extends Model
{
    protected $fillable = [
        'company_name',
        'brand_name',
        'about_short',
        'about_detail',
        'vision',
        'mission',
        'address',
        'phone',
        'email',
        'operational_hours',
        'logo',
    ];
}