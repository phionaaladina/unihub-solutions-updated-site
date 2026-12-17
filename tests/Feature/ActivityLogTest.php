<?php

namespace Tests\Feature;

use App\Enums\ActivityType;
use App\Enums\Role;
use App\Filament\Pages\HomePageText;
use App\Filament\Pages\Settings;
use App\Filament\Resources\Activities\Pages\ListActivities;
use App\Filament\Resources\Services\Pages\ManageServices;
use App\Filament\Resources\Users\Pages\ManageUsers;
use App\Filament\Widgets\RecentActivity;
use App\Models\Activity;
use App\Models\Service;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Filament\Auth\Pages\Login;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Livewire\Livewire;
use LogicException;
use Tests\TestCase;

class ActivityLogTest extends TestCase
{
    use RefreshDatabase;

    private function signIn(Role $role = Role::SuperAdmin): User
    {
        $user = User::factory()->create(['role' => $role, 'name' => 'Grace']);
        $this->actingAs($user);

        return $user;
    }

    private function last(): Activity
    {
        return Activity::query()->latest('id')->firstOrFail();
    }

    public function test_content_changes_show_who_and_what(): void
    {
        $this->signIn();
        $service = Service::query()->firstOrFail();
        $old = $service->title;

        Livewire::test(ManageServices::class)
            ->callAction(TestAction::make('edit')->table($service), ['title' => 'Better name'])->assertHasNoFormErrors();

        $entry = $this->last();
        $this->assertSame(['Grace', ActivityType::Changed, 'Services', 'Better name'], [$entry->actor, $entry->type, $entry->area, $entry->description]);
        $this->assertEquals([['field' => 'Title', 'before' => $old, 'after' => 'Better name']], $entry->changes);

        Livewire::test(ManageServices::class)->call('reorderTable', Service::query()->orderByDesc('position')->pluck('id')->all());
        $this->assertSame('Changed the order on the website', $this->last()->description);

        Livewire::test(ManageServices::class)->callAction(TestAction::make('delete')->table($service));
        $this->assertSame(ActivityType::Deleted, $this->last()->type);
    }

    public function test_home_page_text_lists_only_the_fields_that_changed(): void
    {
        $this->signIn();

        Livewire::test(HomePageText::class)->set('data.hero.line_1', 'Hello')->call('save')->assertHasNoFormErrors();
        $this->assertSame(['Hero, line 1'], array_column($this->last()->changes, 'field'));

        $count = Activity::count();
        $this->app->forgetScopedInstances();
        Livewire::test(HomePageText::class)->call('save');
        $this->assertSame($count, Activity::count());
    }

    public function test_passwords_never_reach_the_log(): void
    {
        $this->signIn();
        $person = User::factory()->create();

        Livewire::test(ManageUsers::class)
            ->callAction(TestAction::make('edit')->table($person), ['password' => 'person-secret'])->assertHasNoFormErrors();
        $this->assertSame(['Password'], array_column($this->last()->changes, 'field'));

        Livewire::test(Settings::class)->set('data.mail_password', 'mailbox-secret')->call('save')->assertHasNoFormErrors();
        $this->assertSame('Mailbox password', $this->last()->description);

        $log = json_encode(Activity::all()->toArray(), JSON_UNESCAPED_SLASHES);
        foreach (['person-secret', 'mailbox-secret', $person->refresh()->password] as $secret) {
            $this->assertStringNotContainsString($secret, $log);
        }
    }

    public function test_sign_ins_are_recorded(): void
    {
        $user = User::factory()->create(['email' => 'grace@example.com', 'password' => 'right-password']);

        Livewire::test(Login::class)->fillForm(['email' => 'grace@example.com', 'password' => 'wrong-password'])->call('authenticate');
        $this->assertSame(['Unknown person', 'Tried to sign in as grace@example.com'], [$this->last()->actor, $this->last()->description]);

        Livewire::test(Login::class)->fillForm(['email' => 'grace@example.com', 'password' => 'right-password'])->call('authenticate');
        $this->assertSame([ActivityType::SignedIn, $user->id], [$this->last()->type, $this->last()->user_id]);

        $this->post('/admin/logout');
        $this->assertSame(ActivityType::SignedOut, $this->last()->type);
        $this->assertStringNotContainsString('-password', Activity::all()->toJson());
    }

    public function test_bookings_are_recorded_and_survive_a_broken_log(): void
    {
        Mail::fake();
        $details = ['name' => 'Jane', 'email' => 'jane@example.com', 'preferred_at' => now()->addDay()->format('Y-m-d\TH:i')];

        $this->post('/appointments', $details);
        $entry = $this->last();
        $this->assertSame(['Website visitor', 'Booking request from Jane', null], [$entry->actor, $entry->description, $entry->ip]);

        Schema::drop('activities');
        $this->post('/appointments', $details)->assertSessionHas('booking_sent');
        $this->assertDatabaseCount('appointments', 2);
    }

    public function test_only_super_admins_see_the_log(): void
    {
        $this->signIn(Role::Manager);
        $this->get('/admin/activity-log')->assertForbidden();
        $this->assertFalse(RecentActivity::canView());

        $this->signIn();
        $this->get('/admin/activity-log')->assertOk();
        $this->assertTrue(RecentActivity::canView());
        Livewire::test(RecentActivity::class)->assertOk();
    }

    public function test_the_log_can_be_filtered(): void
    {
        $this->signIn();
        $service = Service::query()->firstOrFail();
        $service->update(['title' => 'Changed']);
        $change = $this->last();
        $service->delete();

        Livewire::test(ListActivities::class)
            ->filterTable('type', [ActivityType::Deleted->value])
            ->assertCanSeeTableRecords([$this->last()])->assertCanNotSeeTableRecords([$change])
            ->resetTableFilters()->filterTable('dates', ['from' => now()->addDay()->toDateString()])
            ->assertCanNotSeeTableRecords([$change]);
    }

    public function test_history_outlives_the_person_and_cannot_be_edited(): void
    {
        $person = $this->signIn(Role::Manager);
        Service::query()->firstOrFail()->update(['title' => 'Changed']);
        $entry = $this->last();
        $this->signIn();
        $person->delete();

        $this->assertSame('Grace', $entry->refresh()->actor);
        $this->expectException(LogicException::class);
        $entry->delete();
    }
}
