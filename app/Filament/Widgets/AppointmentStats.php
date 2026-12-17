<?php

namespace App\Filament\Widgets;

use App\Enums\AppointmentStatus;
use App\Filament\Resources\Appointments\AppointmentResource;
use App\Models\Appointment;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AppointmentStats extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $open = [AppointmentStatus::New, AppointmentStatus::Confirmed];
        $notEmailed = Appointment::whereNull('emailed_at')->count();

        return [
            Stat::make('New requests', Appointment::where('status', AppointmentStatus::New)->count())
                ->description('Waiting for a reply')
                ->color('warning')
                ->url(AppointmentResource::getUrl()),
            Stat::make('Upcoming', Appointment::whereIn('status', $open)->where('preferred_at', '>=', now())->count())
                ->description('New or confirmed, still to come'),
            Stat::make('Received this month', Appointment::where('created_at', '>=', now()->startOfMonth())->count())
                ->description($notEmailed ? $notEmailed.' not emailed to the inbox' : 'All emailed to the inbox')
                ->color($notEmailed ? 'danger' : 'success'),
        ];
    }
}
