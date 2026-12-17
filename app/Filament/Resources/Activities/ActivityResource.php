<?php

namespace App\Filament\Resources\Activities;

use App\Enums\ActivityType;
use App\Filament\Resources\Activities\Pages\ListActivities;
use App\Models\Activity;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\RepeatableEntry\TableColumn;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class ActivityResource extends Resource
{
    protected static ?string $model = Activity::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static string|UnitEnum|null $navigationGroup = 'Administration';

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Activity log';

    protected static ?string $modelLabel = 'activity';

    protected static ?string $pluralModelLabel = 'activity log';

    protected static ?string $slug = 'activity-log';

    public static function infolist(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextEntry::make('actor')->label('Who')->helperText(fn (Activity $record): ?string => $record->actor_email),
            TextEntry::make('created_at')->label('When')->dateTime('D j M Y, g:ia'),
            TextEntry::make('type')->label('What happened')->badge(),
            TextEntry::make('area')->label('Where'),
            TextEntry::make('description')->label('Details'),
            TextEntry::make('ip')->label('Internet address (IP)')->placeholder('Not recorded'),
            RepeatableEntry::make('changes')->label('What changed')->columnSpanFull()
                ->visible(fn (Activity $record): bool => filled($record->changes))
                ->table([TableColumn::make('Field'), TableColumn::make('Before'), TableColumn::make('After')])
                ->schema([
                    TextEntry::make('field')->weight('semibold'),
                    TextEntry::make('before')->color('gray'),
                    TextEntry::make('after'),
                ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('When')->dateTime('j M Y, g:ia')
                    ->description(fn (Activity $record): string => $record->created_at->diffForHumans()),
                TextColumn::make('actor')->label('Who')->weight('semibold')->searchable(['actor', 'actor_email'])
                    ->description(fn (Activity $record): ?string => $record->actor_email),
                TextColumn::make('type')->label('What happened')->badge(),
                TextColumn::make('area')->label('Where'),
                TextColumn::make('description')->label('Details')->limit(60)->wrap()->searchable(),
            ])
            // By id, because several things can happen in the same second
            ->defaultSort('id', 'desc')
            ->filters([
                SelectFilter::make('actor')->label('Who')->searchable()->options(fn (): array => self::used('actor')),
                SelectFilter::make('type')->label('What happened')->options(ActivityType::class)->multiple(),
                SelectFilter::make('area')->label('Where')->options(fn (): array => self::used('area')),
                Filter::make('dates')
                    ->schema([
                        DatePicker::make('from')->label('From date'),
                        DatePicker::make('until')->label('To date'),
                    ])
                    ->query(fn (Builder $query, array $data): Builder => $query
                        ->when($data['from'] ?? null, fn (Builder $query, string $date) => $query->whereDate('created_at', '>=', $date))
                        ->when($data['until'] ?? null, fn (Builder $query, string $date) => $query->whereDate('created_at', '<=', $date)))
                    ->indicateUsing(fn (array $data): array => array_filter([
                        'from' => filled($data['from'] ?? null) ? 'From '.$data['from'] : null,
                        'until' => filled($data['until'] ?? null) ? 'To '.$data['until'] : null,
                    ])),
            ])
            ->recordActions([
                ViewAction::make()->modalHeading('Activity details')
                    ->schema(fn (Schema $schema): Schema => static::infolist($schema)),
            ])
            ->defaultPaginationPageOption(25)
            ->emptyStateHeading('Nothing recorded yet')
            ->emptyStateDescription('Sign-ins and changes will appear here.');
    }

    public static function getPages(): array
    {
        return ['index' => ListActivities::route('/')];
    }

    /** @return array<string, string> Values that appear in the log, for a filter */
    private static function used(string $column): array
    {
        return Activity::query()->distinct()->orderBy($column)->pluck($column, $column)->all();
    }
}
