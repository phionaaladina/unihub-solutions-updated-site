<?php

namespace App\Mail;

use App\Models\Appointment;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class AppointmentRequested extends Mailable
{
    public function __construct(public Appointment $appointment) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New appointment request: '.$this->appointment->name,
            // Pressing "Reply" in the inbox answers the visitor directly
            replyTo: [new Address($this->appointment->email, $this->appointment->name)],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.appointment-requested', text: 'mail.appointment-requested-text');
    }
}
