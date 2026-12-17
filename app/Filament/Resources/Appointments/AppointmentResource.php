<?php

namespace App\Filament\Resources\Appointments;

use App\Enums\AppointmentStatus;
use App\Filament\Resources\Appointments\Pages\ListAppointments;
use App\Models\Appointment;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\SelectColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AppointmentResource extends Resource
{
    protected static ?string $model = Appointment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?string $recordTitleAttribute = 'name';

    /** Requests only come from the website form. */
    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        $new = Appointment::where('status', AppointmentStatus::New)->count();

        return $new ? (string) $new : null;
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->columns(2)->components([
            TextEntry::make('name'),
            TextEntry::make('status')->badge(),
            TextEntry::make('email')->copyable(),
            TextEntry::make('phone')->placeholder('Not given')->copyable(),
            TextEntry::make('preferred_at')->label('Preferred date and time')->dateTime('D j M Y, g:ia'),
            TextEntry::make('service')->placeholder('Not sure yet'),
            TextEntry::make('message')->label('What they would like to discuss')->placeholder('Nothing added')->columnSpanFull(),
            TextEntry::make('created_at')->label('Received')->dateTime('D j M Y, g:ia'),
            TextEntry::make('emailed_at')->label('Emailed to inbox')->dateTime('D j M Y, g:ia')->placeholder('Not sent'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable(['name', 'email', 'phone'])->sortable()->weight('semibold')
                    ->description(fn (Appointment $record): string => $record->phone ?: $record->email),
                TextColumn::make('service')->placeholder('Not sure yet')->wrap(),
                TextColumn::make('preferred_at')->label('Preferred time')->dateTime('D j M Y, g:ia')->sortable(),
                SelectColumn::make('status')->options(AppointmentStatus::class)->selectablePlaceholder(false),
                IconColumn::make('emailed_at')->label('Emailed')->boolean()
                    ->getStateUsing(fn (Appointment $record): bool => $record->emailed_at !== null),
                TextColumn::make('created_at')->label('Received')->since()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('status')->options(AppointmentStatus::class),
                Filter::make('upcoming')->label('Upcoming only')
                    ->query(fn (Builder $query): Builder => $query->where('preferred_at', '>=', now())),
            ])
            ->recordActions([
                ViewAction::make()->schema(fn (Schema $schema): Schema => static::infolist($schema)),
                ActionGroup::make([
                    Action::make('reply')->label('Reply by email')->icon(Heroicon::OutlinedEnvelope)
                        ->url(fn (Appointment $record): string => 'mailto:'.$record->email.'?subject='.rawurlencode('Your UniHub appointment request')),
                    Action::make('call')->label('Call')->icon(Heroicon::OutlinedPhone)
                        ->url(fn (Appointment $record): string => 'tel:'.preg_replace('/[^0-9+]/', '', (string) $record->phone))
                        ->visible(fn (Appointment $record): bool => filled($record->phone)),
                    DeleteAction::make(),
                ]),
            ])
            ->emptyStateHeading('No appointment requests yet')
            ->emptyStateDescription('Requests from the website form will appear here.')
            ->poll('30s');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAppointments::route('/'),
        ];
    }
}
