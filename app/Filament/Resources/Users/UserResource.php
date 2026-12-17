<?php

namespace App\Filament\Resources\Users;

use App\Enums\Role;
use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Models\User;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static string|UnitEnum|null $navigationGroup = 'Administration';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    protected static ?string $modelLabel = 'person';

    protected static ?string $pluralModelLabel = 'people';

    protected static ?string $slug = 'people';

    public static function form(Schema $schema): Schema
    {
        // Your own role and access are locked, so you cannot lock yourself out by mistake
        $isSelf = fn (?User $record): bool => $record?->is(auth()->user()) ?? false;

        return $schema->columns(1)->components([
            TextInput::make('name')->required()->maxLength(120),
            TextInput::make('email')->label('Email they sign in with')->email()->required()->maxLength(190)
                ->unique(ignoreRecord: true),
            Radio::make('role')->label('What can they do?')->options(Role::class)->required()
                ->default(Role::Manager)->disabled($isSelf),
            TextInput::make('password')->password()->revealable()->autocomplete('new-password')
                ->minLength(8)->maxLength(100)
                ->required(fn (string $operation): bool => $operation === 'create')
                ->dehydrated(fn (?string $state): bool => filled($state))
                ->helperText(fn (string $operation): string => $operation === 'create'
                    ? 'At least 8 characters. Tell them this password, they can change it under their profile.'
                    : 'Leave empty to keep their current password.'),
            Toggle::make('is_active')->label('Can sign in')->default(true)->disabled($isSelf),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->weight('semibold')->searchable(['name', 'email'])->sortable()
                    ->description(fn (User $record): string => $record->email),
                TextColumn::make('role')->badge(),
                IconColumn::make('is_active')->label('Can sign in')->boolean(),
                TextColumn::make('created_at')->label('Added')->date('j M Y')->sortable(),
            ])
            ->defaultSort('name')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageUsers::route('/')];
    }
}
