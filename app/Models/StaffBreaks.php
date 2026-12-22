<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StaffBreaks extends Model
{
    protected $table = 'staff_breaks';

    protected $fillable =
    [
        'working_hour_id',
        'start_time',
        'end_time',
    ];


    public function workingHour()
    {
        return $this->belongsTo(WorkingHour::class);
    }
}
