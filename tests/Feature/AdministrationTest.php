<?php

namespace Tests\Feature;

use App\Enums\Role;
use App\Filament\Pages\Settings;
use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Models\Appointment;
use App\Models\User;
use App\Support\SiteSettings;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use Tests\TestCase;

class AdministrationTest extends TestCase
{
    use RefreshDatabase;

    private function person(Role $role, array $extra = []): User
    {
        return User::factory()->create(['role' => $role, ...$extra]);
    }

    public function test_each_role_only_reaches_its_own_screens(): void
    {
        $content = ['home-page-text', 'services', 'products', 'faqs'];
        $admin = ['people', 'settings'];

        foreach ([[Role::SuperAdmin, true, true], [Role::Manager, true, false], [Role::Bookings, false, false]] as [$role, $seesContent, $seesAdmin]) {
            $this->actingAs($this->person($role));
            $this->get('/admin')->assertOk();
            $this->get('/admin/appointments')->assertOk();
            $this->get('/admin/profile')->assertOk();

            foreach ($content as $page) {
                $this->get("/admin/$page")->assertStatus($seesContent ? 200 : 403);
            }
            foreach ($admin as $page) {
                $this->get("/admin/$page")->assertStatus($seesAdmin ? 200 : 403);
            }
        }
    }

    public function test_people_without_access_are_locked_out(): void
    {
        $this->actingAs($this->person(Role::Manager, ['is_active' => false]));

        $this->get('/admin')->assertForbidden();
    }

    public function test_a_super_admin_can_add_edit_and_remove_people(): void
    {
        $this->actingAs($this->person(Role::SuperAdmin));

        Livewire::test(ManageUsers::class)
            ->callAction('create', ['name' => 'Grace', 'email' => 'grace@example.com', 'role' => 'manager', 'password' => 'first-password', 'is_active' => true])
            ->assertHasNoFormErrors();
        $grace = User::where('email', 'grace@example.com')->sole();
        $this->assertSame(Role::Manager, $grace->role);
        $this->assertTrue(Hash::check('first-password', $grace->password));

        Livewire::test(ManageUsers::class)
            ->callAction(TestAction::make('edit')->table($grace), ['role' => 'bookings', 'password' => ''])
            ->assertHasNoFormErrors();
        $grace->refresh();
        $this->assertSame(Role::Bookings, $grace->role);
        $this->assertTrue(Hash::check('first-password', $grace->password));

        Livewire::test(ManageUsers::class)->callAction(TestAction::make('delete')->table($grace));
        $this->assertModelMissing($grace);
    }

    public function test_a_super_admin_cannot_lock_themselves_out(): void
    {
        $me = $this->person(Role::SuperAdmin);
        $this->actingAs($me);

        Livewire::test(ManageUsers::class)
            ->assertActionHidden(TestAction::make('delete')->table($me))
            ->callAction(TestAction::make('edit')->table($me), ['name' => 'New name', 'role' => 'bookings', 'is_active' => false]);

        $me->refresh();
        $this->assertSame('New name', $me->name);
        $this->assertSame(Role::SuperAdmin, $me->role);
        $this->assertTrue($me->is_active);
    }

    public function test_the_mailbox_password_is_encrypted_kept_and_never_shown(): void
    {
        $this->actingAs($this->person(Role::SuperAdmin));

        Livewire::test(Settings::class)->set('data.mail_password', 'mailbox-secret')->call('save')
            ->assertHasNoFormErrors()->assertDontSee('mailbox-secret');
        $this->assertStringNotContainsString('mailbox-secret', DB::table('settings')->value('content'));

        $this->app->forgetScopedInstances();
        Livewire::test(Settings::class)->assertDontSee('mailbox-secret')
            ->set('data.facebook', 'https://facebook.com/unihub')->call('save')->assertHasNoFormErrors();
        $this->app->forgetScopedInstances();

        $this->assertSame('mailbox-secret', app(SiteSettings::class)->get('mail_password'));
        $this->get('/')->assertSee('https://facebook.com/unihub')->assertDontSee('mailbox-secret');

        app(SiteSettings::class)->applyToMail();
        $this->assertSame('smtp', config('mail.default'));
        $this->assertSame('info@unihubug.com', config('mail.from.address'));
    }

    public function test_bookings_can_be_paused_and_the_inbox_changed(): void
    {
        Mail::fake();
        $details = ['name' => 'Jane', 'email' => 'jane@example.com', 'preferred_at' => now()->addDay()->format('Y-m-d\TH:i')];

        app(SiteSettings::class)->save(['bookings_open' => false, 'bookings_closed_message' => 'Closed for Christmas.']);
        $this->get('/')->assertSee('Closed for Christmas.')->assertDontSee('Request appointment');
        $this->post('/appointments', $details);
        $this->assertDatabaseEmpty('appointments');

        app(SiteSettings::class)->save(['bookings_open' => true, 'inbox' => 'team@example.com']);
        $this->post('/appointments', $details)->assertSessionHas('booking_sent');
        $this->assertSame(1, Appointment::count());
        Mail::assertSent(\App\Mail\AppointmentRequested::class, fn ($mail) => $mail->hasTo('team@example.com'));
    }
}
