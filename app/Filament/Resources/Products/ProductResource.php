<?php

namespace App\Filament\Resources\Products;

use App\Filament\Resources\Products\Pages\ManageProducts;
use App\Filament\Support\PhotoUpload;
use App\Filament\Support\WebsiteListResource;
use App\Models\Product;
use BackedEnum;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductResource extends WebsiteListResource
{
    protected static ?string $model = Product::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedComputerDesktop;

    protected static ?string $recordTitleAttribute = 'title';

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)->components([
            TextInput::make('title')->label('Name')->required()->maxLength(40),
            TextInput::make('text')->label('Short line')->required()->maxLength(80),
            PhotoUpload::make('image')->label('Photo')->required(),
            static::visibleToggle(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return static::websiteTable($table, [
            ImageColumn::make('image')->label('Photo')->disk('images')->visibility('public')->imageHeight(56),
            TextColumn::make('title')->label('Name')->weight('semibold')->searchable(),
            TextColumn::make('text')->label('Short line')->wrap(),
        ]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageProducts::route('/')];
    }
}
