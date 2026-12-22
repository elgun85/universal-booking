<?php

namespace App\Models;

use App\Enums\AppointmentStatus;
use Illuminate\Database\Eloquent\Model;

class AppointStatusHistory extends Model
{
    protected $table = 'appoint_status_histories';

    public $timestamps = false;

    protected $fillable =
    [
        'appointment_id',
        'user_id',
        'old_status',
        'new_status',
        'comment',
        'created_at',
    ];

    protected function casts(): array
    {
        return
            [
                'old_status' => AppointmentStatus::class,
                'new_status' => AppointmentStatus::class,
                'created_at' => 'datetime',
            ];
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
