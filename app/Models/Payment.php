<?php

namespace App\Models;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    protected $table = 'payments';

    protected $fillable =
    [
        'appointment_id',
        'amount',
        'currency',
        'payment_method',
        'status',
        'transaction_reference',
        'paid_at',
        'notes',
    ];

    protected function casts()
    {
        return
            [
                'amount' => 'decimal:2',
                'paid_at' => 'datetime',
                'status' => PaymentStatus::class,
                'payment_method' => PaymentMethod::class,
            ];
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    #[Scope]
    protected  function paid(Builder $query): Builder
    {
        return $query->where('status', PaymentStatus::Paid);
    }

    #[Scope]
    protected  function byMethod(Builder $query, PaymentMethod $method): Builder
    {
        return $query->where('payment_method', $method);
    }
}
