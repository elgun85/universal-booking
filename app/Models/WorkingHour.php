<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WorkingHour extends Model
{
    protected $table = 'working_hours';

    protected $fillable =
    [
        'staff_id',
        'day_of_week',
        'start_time',
        'end_time',
        'is_day_off',
    ];




    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    protected function casts():array
    {
        return [
            'day_of_week' => 'integer',
            'is_day_off' => 'boolean',
        ];
    }

    public function breaks()
    {
        return $this->hasMany(StaffBreaks::class);
    }
}
