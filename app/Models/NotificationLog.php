<?php

namespace App\Models;

use App\Enums\NotificationChannel;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Model;

class NotificationLog extends Model
{
    protected $table = 'notification_logs';

    protected $fillable =
    [
        'appointment_id',
        'channel',
        'event',
        'recipient',
        'message',
        'status',
        'provider_message_id',
        'payload',
        'error_message',
        'sent_at',
    ];

    public function casts(): array
    {
        return
            [
                'channel' => NotificationChannel::class,
                'payload' => 'array',
                'sent_at' => 'datetime',

            ];
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    #[Scope]
    protected  function successful($query)
    {
        return $query->where('status', 'sent');
    }

    #[Scope]
    protected  function failed($query)
    {
        return $query->where('status', 'failed');
    }
}
