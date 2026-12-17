<?php

namespace App\Filament\Resources\Services;

use App\Filament\Resources\Services\Pages\ManageServices;
use App\Filament\Support\WebsiteListResource;
use App\Models\Service;
use BackedEnum;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Support\HtmlString;

class ServiceResource extends WebsiteListResource
{
    protected static ?string $model = Service::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquares2x2;

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            TextInput::make('title')->label('Name')->required()->maxLength(40)
                ->helperText('Also becomes a choice in the booking form.'),
            TextInput::make('text')->label('Short line')->required()->maxLength(80),
            ToggleButtons::make('icon')->label('Icon')->required()->inline()
                ->options(fn (): array => collect(config('icons'))->map(fn (array $icon): HtmlString => static::icon($icon))->all()),
            static::visibleToggle(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::websiteTable($table, [
            TextColumn::make('icon')->label('Icon')
                ->formatStateUsing(fn (string $state): HtmlString => static::icon(config("icons.$state"))),
            TextColumn::make('title')->label('Name')->weight('semibold')->searchable(),
            TextColumn::make('text')->label('Short line')->wrap(),
        ]);
    }

    /**
     * Icons are our own fixed drawings from config/icons.php, so printing them unescaped is safe.
     *
     * @param  array{label: string, svg: string}|null  $icon
     */
    private static function icon(?array $icon): HtmlString
    {
        $drawing = str_replace('class="text-secondary"', 'style="color:#f68143"', $icon['svg'] ?? '');
        $label = e($icon['label'] ?? '');

        return new HtmlString('<svg role="img" aria-label="'.$label.'" width="36" height="36" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"><title>'.$label.'</title>'.$drawing.'</svg>');
    }

    public static function getPages(): array
    {
        return ['index' => ManageServices::route('/')];
    }
}
