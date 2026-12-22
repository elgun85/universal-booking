<?php

namespace App\Models;

use App\Enums\NotificationChannel;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Model;

class NotificationSetting extends Model
{

    protected $table = 'notification_settings';

    protected $fillable =
    [
        'channel',
        'is_enabled',
        'settings',

    ];

    public function casts(): array
    {
        return
            [
                'channel' => NotificationChannel::class,
                'is_enabled' => 'boolean',
                'settings' => 'array',
            ];
    }

    #[Scope]
    protected  function enabled($query)
    {
        return $query->where('is_enabled', true);
    }
}
