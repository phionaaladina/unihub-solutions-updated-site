<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Activities\ActivityResource;
use App\Models\Activity;
use Filament\Actions\Action;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class RecentActivity extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return ActivityResource::canViewAny();
    }

    public function table(Table $table): Table
    {
        return ActivityResource::table($table)
            ->query(fn () => Activity::query()->whereIn('id', Activity::query()->latest('id')->limit(5)->pluck('id')))
            ->heading('Recent activity')
            ->headerActions([Action::make('all')->label('See all activity')->link()->url(ActivityResource::getUrl())])
            ->filters([])
            ->searchable(false)
            ->paginated(false);
    }
}
