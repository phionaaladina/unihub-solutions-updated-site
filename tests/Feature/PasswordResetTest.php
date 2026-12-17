<?php

namespace Tests\Feature;

use App\Models\User;
use Filament\Auth\Notifications\ResetPassword as ResetPasswordNotification;
use Filament\Auth\Pages\PasswordReset\RequestPasswordReset;
use Filament\Auth\Pages\PasswordReset\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_staff_can_reset_a_forgotten_password(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->get('/admin/login')->assertOk()->assertSee('/admin/password-reset/request');

        Livewire::test(RequestPasswordReset::class)->fillForm(['email' => $user->email])->call('request');

        $sent = Notification::sent($user, ResetPasswordNotification::class)->sole();
        $this->get($sent->url)->assertOk();
        $this->get($sent->url.'x')->assertForbidden();

        Livewire::test(ResetPassword::class, ['email' => $user->email, 'token' => $sent->token])
            ->fillForm(['password' => 'a-brand-new-password', 'passwordConfirmation' => 'a-brand-new-password'])
            ->call('resetPassword')
            ->assertHasNoFormErrors();

        $this->assertTrue(Hash::check('a-brand-new-password', $user->refresh()->password));
    }

    public function test_unknown_emails_get_no_reset_link(): void
    {
        Notification::fake();

        Livewire::test(RequestPasswordReset::class)->fillForm(['email' => 'stranger@example.com'])->call('request');

        Notification::assertNothingSent();
    }
}
