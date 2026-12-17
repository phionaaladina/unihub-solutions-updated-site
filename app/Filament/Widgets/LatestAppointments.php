<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Appointments\AppointmentResource;
use App\Models\Appointment;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestAppointments extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return AppointmentResource::table($table)
            ->query(Appointment::query())
            ->heading('Latest requests')
            ->filters([])
            ->defaultPaginationPageOption(5);
    }
}
