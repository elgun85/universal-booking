<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Model;

class StaffTimeOff extends Model
{
    protected $table = 'staff_time_offs';

    protected $fillable =
    [
        'staff_id',
        'start_at',
        'end_at',
        'reason',
    ];

    protected function casts(): array
    {
        return
            [
                'start_at' => 'datetime',
                'end_at' => 'datetime',
            ];
    }

    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    #[Scope]
    protected  function overLapping($query, $startAt, $endAt)
    {
        return $query
            ->where('start_at', '<', $endAt)
            ->where('end_at', '>', $startAt);
    }
}
