<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessProfile extends Model
{
    protected $fillable =
    [
        'name',
        'business_type',
        'description',
        'address',
        'email',
        'phone',
        'website',
        'logo',
        'timezone',
        'currency',
        'locale',
    ];

    public function businessSettings()
    {
        return $this->hasMany(BusinessSetting::class);
    }
}
