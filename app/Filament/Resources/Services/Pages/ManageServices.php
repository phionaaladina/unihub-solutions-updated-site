<?php

namespace App\Filament\Resources\Services\Pages;

use App\Filament\Resources\Services\ServiceResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageServices extends ManageRecords
{
    protected static string $resource = ServiceResource::class;

    protected ?string $subheading = 'Changes appear on the website straight away. To change the order, press the arrows button above the list and drag.';

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
