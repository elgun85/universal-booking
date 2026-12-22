<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Staff extends Model
{
    use SoftDeletes;
    protected $table = 'staff';

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'phone',
        'avatar',
        'position',
        'description',
        'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean',];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function services()
    {
        return $this->belongsToMany(Service::class, 'staff_services')->withTimestamps();
    }

    public function workingHours()
    {
        return $this->hasMany(WorkingHour::class);
    }

    public function timeOffs()
    {
        return $this->hasMany(StaffTimeOff::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    #[Scope]
    protected  function activeStaff(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    #[Scope]
    protected  function searchStaff(Builder $query, ?string $search): Builder
    {
        return $query->when(
            $search,
            fn($q) => $q->where('name', 'like', "%{$search}%")
        );
    }
}
