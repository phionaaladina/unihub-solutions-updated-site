<?php

namespace App\Filament\Resources\Products\Pages;

use App\Filament\Resources\Products\ProductResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageProducts extends ManageRecords
{
    protected static string $resource = ProductResource::class;

    protected ?string $subheading = 'Changes appear on the website straight away. To change the order, press the arrows button above the list and drag.';

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
