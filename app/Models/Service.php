<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Service extends Model
{
    use SoftDeletes;

    protected $fillable =
    [
        'category_id',
        'name',
        'description',
        'price',
        'duration',
        'buffer_before',
        'buffer_after',
        'is_active',
    ];


    protected function casts(): array
    {
        return
            [
                'price' => 'decimal:2',
                'duration' => 'integer',
                'buffer_before' => 'integer',
                'buffer_after' => 'integer',
                'is_active' => 'boolean',
            ];
    }

    public function category()
    {
        return $this->belongsTo(ServiceCategory::class, 'category_id')->where('is_active', true);
    }

    public function staff()
    {
        return $this->belongsToMany(Staff::class, 'staff_services')->withTimestamps();
    }

    public function appointmentServices()
    {
        return $this->hasMany(
            AppointmentService::class
        );
    }

    #[Scope]
    protected  function activeService(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    #[Scope]
    protected  function searchService(Builder $query, string $search): Builder
    {
        return $query->when(
            filled($search),
            fn(Builder $q) => $q->where('name', 'like', "%{$search}%")
        );
    }
    #[Scope]
    protected  function filterByCategory(Builder $query, ?int $categoryId): Builder
    {
        return $query->when(
            $categoryId,
            fn($q) => $q->where('category_id', $categoryId)
        );
    }
}
