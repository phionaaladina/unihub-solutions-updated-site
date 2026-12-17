<?php

namespace App\Filament\Resources\Faqs\Pages;

use App\Filament\Resources\Faqs\FaqResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageFaqs extends ManageRecords
{
    protected static string $resource = FaqResource::class;

    protected ?string $subheading = 'Changes appear on the website straight away. To change the order, press the arrows button above the list and drag.';

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
