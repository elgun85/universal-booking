<?php

namespace App\Models;

use App\Enums\AppointmentStatus;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $table = 'appointments';

    protected $fillable =
    [
        'booking_code',
        'customer_id',
        'staff_id',
        'created_by',
        'start_at',
        'end_at',
        'total_duration',
        'total_price',
        'discount_amount',
        'status',
        'source',
        'notes',
        'cancellation_reason',
        'confirmed_at',
        'canceled_at',

    ];

    protected function casts()
    {
        return
            [
                'start_at' => 'datetime',
                'end_at' => 'datetime',
                'confirmed_at' => 'datetime',
                'canceled_at' => 'datetime',

                'total_duration' => 'integer',

                'total_price' => 'decimal:2',
                'discount_amount' => 'decimal:2',

                'status' => AppointmentStatus::class,
            ];
    }


    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function appointmentServices()
    {
        return $this->hasMany(AppointmentService::class);
    }

    public function services()
    {
        return $this->belongsToMany(
            Service::class,
            'appointment_services'
        )->withPivot([
            'id',
            'service_name',
            'price',
            'duration',
            'quantity',
            'line_total',
        ]);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(AppointStatusHistory::class);
    }

    public function notificationLogs()
    {
        return $this->hasMany(NotificationLog::class);
    }

    #[Scope]
    protected function pending(Builder $query): Builder
    {
        return $query->where('status', AppointmentStatus::Pending);
    }

    #[Scope]
    protected  function confirmed(Builder $query): Builder
    {
        return $query->where('status', AppointmentStatus::Confirmed);
    }

    #[Scope]
    protected  function upcoming(Builder $query): Builder
    {
        return $query
            ->where('start_at', '>=', now())
            ->whereIn('status', [
                AppointmentStatus::Pending->value,
                AppointmentStatus::Confirmed->value,
            ]);
    }

    #[Scope]
    protected  function betweenDates(Builder $query, $startDate, $endDate): Builder
    {
        return $query
            ->where('start_at', '<', $endDate)
            ->where('end_at', '>', $startDate);
    }

    public function getIsPaidAttribute(): bool
    {
        $paid = $this->payments()
            ->where('status', 'paid')
            ->sum('amount');

        return (float) $paid >=
            (float) $this->total_price;
    }
}
