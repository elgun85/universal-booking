<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Customer extends Model
{
    use SoftDeletes;

    protected $table = 'customers';

    protected $fillable =
    [
        'user_id',
        'name',
        'email',
        'phone',
        'address',
        'birth_date',
        'gender',
        'is_active',
        'notes',

    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'birth_date' => 'date',
        ];
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function customerNotes()
    {
        return $this->hasMany(CustomerNote::class);
    }

    #[Scope]
    protected  function searchCustomer(Builder $query, ?string $search): Builder
    {
        return $query->when(
            $search,
            function ($q) use ($search) {
                $q->where(function ($subQuery) use ($search) {
                    $subQuery
                        ->where('name', 'like', "%$search%")
                        ->orWhere('phone', 'like', "%$search%")
                        ->orWhere('email', 'like', "%$search%");
                });
            }
        );
    }
}
