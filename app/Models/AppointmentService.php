<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AppointmentService extends Model
{
    protected $table = 'appointment_services';

    protected $fillable =
    [
        'appointment_id',
        'service_id',
        'service_name',
        'price',
        'duration',
        'quantity',
        'line_total',
        'buffer_before',
        'buffer_after',
    ];

    protected function casts(): array
    {
        return
            [
                'price' => 'decimal:2',
                'line_total' => 'decimal:2',
                'duration' => 'integer',
                'quantity' => 'integer',
            ];
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }
}
