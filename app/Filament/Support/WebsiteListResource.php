<?php

namespace App\Filament\Support;

use App\Enums\ActivityType;
use App\Support\ActivityLog;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;
use UnitEnum;

/** Shared behaviour for lists shown on the website: edit in a popup, drag to reorder, hide or delete. */
abstract class WebsiteListResource extends Resource
{
    protected static string|UnitEnum|null $navigationGroup = 'Website content';

    protected static function visibleToggle(): Toggle
    {
        return Toggle::make('is_visible')->label('Show on website')->default(true);
    }

    /** @param array<int, mixed> $columns */
    protected static function websiteTable(Table $table, array $columns): Table
    {
        return $table
            ->columns([
                ...$columns,
                ToggleColumn::make('is_visible')->label('Show on website'),
            ])
            ->defaultSort('position')
            ->reorderable('position')
            ->afterReordering(fn () => ActivityLog::record(ActivityType::Changed, static::getNavigationLabel(), 'Changed the order on the website'))
            ->paginated(false)
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }
}
