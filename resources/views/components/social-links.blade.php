{{-- Round icons for the social media links saved under Settings. Empty ones are left out. --}}
@php
    $icons = [
        'Instagram' => '<g fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/></g><circle cx="17.2" cy="6.8" r="1.2"/>',
        'TikTok' => '<path d="M16.6 2h-3.4v13.4a2.9 2.9 0 1 1-2-2.75V9.2a6.3 6.3 0 1 0 5.4 6.2V8.6A7.7 7.7 0 0 0 21 10V6.6A4.5 4.5 0 0 1 16.6 2Z"/>',
        'LinkedIn' => '<path d="M3.4 9h3.9v12H3.4zM5.35 3a2.25 2.25 0 1 1 0 4.5 2.25 2.25 0 0 1 0-4.5zM9.8 9h3.7v1.65h.05c.5-.95 1.8-1.95 3.7-1.95 3.9 0 4.65 2.55 4.65 5.9V21H18v-5.7c0-1.35 0-3.1-1.9-3.1s-2.2 1.5-2.2 3V21H9.8z"/>',
        'Facebook' => '<path d="M14 21.9v-8h2.7l.5-3.3H14V8.5c0-.9.45-1.8 1.9-1.8h1.45V3.9s-1.3-.25-2.6-.25c-2.65 0-4.35 1.6-4.35 4.5v2.45H7.5v3.3h2.9v8z"/>',
        'X' => '<path d="M17.8 3h3.1l-6.8 7.7L22 21h-6.2l-4.9-6.4L5.3 21H2.2l7.2-8.3L2 3h6.4l4.4 5.8zm-1.1 16.2h1.7L7.4 4.7H5.6z"/>',
        'YouTube' => '<path d="M22.5 7.2a2.8 2.8 0 0 0-2-2C18.8 4.8 12 4.8 12 4.8s-6.8 0-8.5.4a2.8 2.8 0 0 0-2 2A29 29 0 0 0 1.1 12c0 1.6.1 3.2.4 4.8a2.8 2.8 0 0 0 2 2c1.7.4 8.5.4 8.5.4s6.8 0 8.5-.4a2.8 2.8 0 0 0 2-2c.3-1.6.4-3.2.4-4.8s-.1-3.2-.4-4.8ZM9.8 15.3V8.7l5.7 3.3z"/>',
    ];
@endphp
@if ($links = $settings->socialLinks())
    <ul {{ $attributes->class('flex flex-wrap gap-3') }} aria-label="Social media">
        @foreach ($links as $label => $url)
            <li>
                <a href="{{ $url }}" target="_blank" rel="noopener noreferrer" title="{{ $label }}" aria-label="{{ $label }} (opens in a new tab)"
                   class="flex size-11 items-center justify-center rounded-full border border-white/25 bg-white/10 text-white transition hover:border-secondary hover:bg-secondary hover:text-ink">
                    <svg class="size-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">{!! $icons[$label] !!}</svg>
                </a>
            </li>
        @endforeach
    </ul>
@endif
