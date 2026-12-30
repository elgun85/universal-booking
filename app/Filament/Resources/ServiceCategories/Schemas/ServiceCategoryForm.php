<?php

namespace App\Filament\Resources\ServiceCategories\Schemas;

use App\Models\ServiceCategory;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class ServiceCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label(__('resource.name'))
                    ->required()
                    ->maxLength(255),

                Select::make('parent_id')
                    ->label(__('resource.parent_category'))
                    ->relationship(
                        'parent',
                        'name',
                        // özünü və alt kateqoriyalarını seçmək olmaz
                        modifyQueryUsing: fn(Builder $query, ?ServiceCategory $record) => $record
                            ? $query->whereNotIn('id', self::selfAndDescendantIds($record))
                            : $query,
                    )
                    ->searchable()
                    ->preload(),

                TextInput::make('sort_order')
                    ->label(__('resource.sort_order'))
                    ->integer()
                    ->placeholder(0)
                    ->minValue(0)
                    ->required(),

                Toggle::make('is_active')
                    ->label(__('resource.is_active'))
                    ->default(true),

                Textarea::make('description')
                    ->label(__('resource.description'))
                    ->maxLength(600)
                    ->columnSpanFull(),
            ]);
    }
    private static function selfAndDescendantIds(ServiceCategory $category): array
    {
        $ids = [$category->getKey()];
        $level = $ids;

        while ($level) {
            $level = ServiceCategory::withTrashed()
                ->whereIn('parent_id', $level)
                ->whereNotIn('id', $ids)
                ->pluck('id')
                ->all();

            $ids = [...$ids, ...$level];
        }

        return $ids;
    }
}
