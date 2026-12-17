<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageUsers extends ManageRecords
{
    protected static string $resource = UserResource::class;

    protected ?string $subheading = 'People who can sign in to this dashboard. To stop someone signing in, turn off their access or delete them.';

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()->label('Add person')->modalHeading('Add person')->createAnother(false)];
    }
}
