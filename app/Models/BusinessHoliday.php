<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Model;

class BusinessHoliday extends Model
{
    protected $table = 'business_holidays';

    protected $fillable =
    [
        'name',
        'start_at',
        'end_at',
        'description',
    ];

    protected function casts(): array
    {
        return
            [
                'start_at' => 'datetime',
                'end_at' => 'datetime',
            ];
    }

    #[Scope]
    protected  function overLapping($query, $startAt, $endArt)
    {
        return $query
            ->where('start_at', '<', $endArt)
            ->where('end_at', '>', $startAt);
    }
}
