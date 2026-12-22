<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Model;

class BusinessSetting extends Model
{
    protected $fillable =
    [
        'business_profile_id',
        'key',
        'value',
    ];

    protected function casts(): array
    {
        return      [
            'value' => 'array',
        ];
    }

    public function businessProfile()
    {
        return $this->belongsTo(BusinessProfile::class);
    }

    #[Scope]
    protected  function ByKey($query, $key)
    {
        return $query->where('key', $key);
    }
}
