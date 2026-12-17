<?php

namespace Tests\Feature;

use App\Enums\AppointmentStatus;
use App\Filament\Resources\Appointments\Pages\ListAppointments;
use App\Filament\Widgets\AppointmentStats;
use App\Filament\Widgets\LatestAppointments;
use App\Mail\AppointmentRequested;
use App\Models\Appointment;
use App\Models\User;
use App\Support\SiteContent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Livewire\Livewire;
use RuntimeException;
use Tests\TestCase;

class AppointmentTest extends TestCase
{
    use RefreshDatabase;

    private function details(array $overrides = []): array
    {
        return [
            'name' => 'Jane Visitor',
            'email' => 'jane@example.com',
            'phone' => '+256 700 000 000',
            'preferred_at' => now()->addDays(2)->format('Y-m-d\TH:i'),
            'service' => 'Networks & Wi-Fi',
            'message' => "Office Wi-Fi\n<b>is slow</b>",
            ...$overrides,
        ];
    }

    public function test_a_request_is_saved_and_emailed_to_the_inbox(): void
    {
        Mail::fake();

        $this->post('/appointments', $this->details())
            ->assertRedirect(route('home').'#contact')
            ->assertSessionHas('booking_sent');

        $appointment = Appointment::sole();
        $this->assertSame(AppointmentStatus::New, $appointment->status);
        $this->assertNotNull($appointment->emailed_at);

        Mail::assertSent(AppointmentRequested::class, fn ($mail) => $mail->hasTo('info@unihubug.com')
            && $mail->hasReplyTo('jane@example.com'));
        (new AppointmentRequested($appointment))->assertSeeInHtml('Jane Visitor')->assertDontSeeInHtml('<b>is slow</b>', false);
    }

    public function test_a_request_survives_a_mail_failure(): void
    {
        Mail::shouldReceive('to->send')->andThrow(new RuntimeException('Mail server down'));

        $this->post('/appointments', $this->details())->assertSessionHas('booking_sent');

        $this->assertNull(Appointment::sole()->emailed_at);
    }

    public function test_bad_input_and_bots_are_not_saved(): void
    {
        Mail::fake();

        $this->post('/appointments', $this->details(['email' => 'nope', 'preferred_at' => now()->subDay()->format('Y-m-d\TH:i'), 'service' => 'Made up']))
            ->assertRedirect(route('home').'#contact')
            ->assertSessionHasErrors(['email', 'preferred_at', 'service']);
        $this->post('/appointments', $this->details(['website' => 'http://spam.test']))->assertSessionHas('booking_sent');

        $this->assertDatabaseEmpty('appointments');
        Mail::assertNothingSent();
    }

    public function test_every_topic_link_matches_a_form_option(): void
    {
        preg_match_all('/data-topic="([^"]+)"/', $this->get('/')->getContent(), $links);

        $this->assertNotEmpty($links[1]);
        foreach ($links[1] as $topic) {
            $this->assertContains(html_entity_decode($topic), app(SiteContent::class)->topics());
        }
    }

    public function test_only_signed_in_staff_see_the_dashboard(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
        $this->get('/admin/appointments')->assertRedirect('/admin/login');

        $appointment = Appointment::create($this->details());
        $this->actingAs(User::factory()->create());

        $this->get('/admin')->assertOk();
        $this->get('/admin/appointments')->assertOk();
        Livewire::test(AppointmentStats::class)->assertSee('New requests')->assertSee('1 not emailed');
        Livewire::test(LatestAppointments::class)->assertSee('Jane Visitor');
        Livewire::test(ListAppointments::class)
            ->assertCanSeeTableRecords([$appointment])
            ->call('updateTableColumnState', 'status', (string) $appointment->getKey(), 'confirmed');

        $this->assertSame(AppointmentStatus::Confirmed, $appointment->refresh()->status);
    }
}
