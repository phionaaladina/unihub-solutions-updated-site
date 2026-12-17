<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasDescription;
use Filament\Support\Contracts\HasLabel;

enum Role: string implements HasColor, HasDescription, HasLabel
{
    case SuperAdmin = 'super_admin';
    case Manager = 'manager';
    case Bookings = 'bookings';

    public function getLabel(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Super admin',
            self::Manager => 'Site manager',
            self::Bookings => 'Bookings staff',
        };
    }

    public function getDescription(): string
    {
        return match ($this) {
            self::SuperAdmin => 'Can do everything, including adding people and changing settings.',
            self::Manager => 'Can edit the website and handle bookings.',
            self::Bookings => 'Can only see and handle bookings.',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::SuperAdmin => 'warning',
            self::Manager => 'info',
            self::Bookings => 'gray',
        };
    }
}
