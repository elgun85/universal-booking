<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Override;

class ServiceCategory extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'parent_id',
        'name',
        'description',
        'sort_order',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function parent()
    {
        return $this->belongsTo(ServiceCategory::class, 'parent_id');
    }

    public function children()
    {
        return $this->hasMany(ServiceCategory::class, 'parent_id');
    }

    public function services()
    {
        return $this->hasMany(Service::class, 'category_id');
    }


    protected static function booted(): void
    {
        static::deleting(function (ServiceCategory $category) {
            if ($category->services()->exists() || $category->children()->exists()) {
                return false;
            }
        });
    }

    #[Scope]
    protected  function activeCategory(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    #[Scope]
    protected  function orderedCategory(Builder $query): Builder
    {
        return $query->orderBy('sort_order');
    }
}
