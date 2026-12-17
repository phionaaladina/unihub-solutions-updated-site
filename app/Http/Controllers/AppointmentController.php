<?php

namespace App\Http\Controllers;

use App\Http\Requests\AppointmentRequest;
use App\Mail\AppointmentRequested;
use App\Models\Appointment;
use App\Support\SiteSettings;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Mail;
use Throwable;

class AppointmentController extends Controller
{
    public function store(AppointmentRequest $request, SiteSettings $settings): RedirectResponse
    {
        $done = redirect()->to(route('home').'#contact')->with('booking_sent', true);

        // Switched off in the dashboard: the page shows the closed message instead of the form
        if (! $settings->get('bookings_open')) {
            return redirect()->to(route('home').'#contact');
        }

        // Hidden field that only bots fill in: pretend it worked, keep nothing
        if ($request->filled('website')) {
            return $done;
        }

        $appointment = Appointment::create($request->validated());

        // The request is already saved, so a mail problem must never lose it or show an error.
        // The dashboard flags any request whose email did not go out.
        try {
            Mail::to($settings->get('inbox'))->send(new AppointmentRequested($appointment));

            // The "log" mailer only writes to a file, so nothing reached the inbox
            if (config('mail.default') !== 'log') {
                $appointment->forceFill(['emailed_at' => now()])->save();
            }
        } catch (Throwable $e) {
            report($e);
        }

        return $done;
    }
}
