<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum ActivityType: string implements HasColor, HasLabel
{
    case Added = 'added';
    case Changed = 'changed';
    case Deleted = 'deleted';
    case SignedIn = 'signed_in';
    case SignedOut = 'signed_out';
    case FailedSignIn = 'failed_sign_in';
    case PasswordReset = 'password_reset';

    public function getLabel(): string
    {
        return match ($this) {
            self::SignedIn => 'Signed in',
            self::SignedOut => 'Signed out',
            self::FailedSignIn => 'Failed sign-in',
            self::PasswordReset => 'Password reset',
            default => $this->name,
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Added => 'success',
            self::Changed => 'info',
            self::Deleted, self::FailedSignIn => 'danger',
            self::PasswordReset => 'warning',
            self::SignedIn, self::SignedOut => 'gray',
        };
    }
}
