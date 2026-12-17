<?php

namespace App\Http\Requests;

use App\Support\SiteContent;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AppointmentRequest extends FormRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:190'],
            'phone' => ['nullable', 'string', 'max:40', 'regex:/^[0-9+()\-.\s]{7,}$/'],
            'preferred_at' => ['required', 'date', 'after:now', 'before:+1 year'],
            'service' => ['nullable', Rule::in(app(SiteContent::class)->topics())],
            'message' => ['nullable', 'string', 'max:3000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'phone.regex' => 'Please enter a valid phone number.',
            'preferred_at.after' => 'Please choose a date and time in the future.',
            'preferred_at.before' => 'Please choose a date within the next year.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return ['preferred_at' => 'preferred date and time'];
    }

    /** Bring people back to the form, not the top of the page. */
    protected function getRedirectUrl(): string
    {
        return route('home').'#contact';
    }
}
