@extends('layouts.app')

@section('title', $site->get('seo.title'))
@section('description', $site->get('seo.description'))

@php
    $arrow = '<svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M3 10a.75.75 0 0 1 .75-.75h10.638L10.23 5.29a.75.75 0 1 1 1.04-1.08l5.5 5.25a.75.75 0 0 1 0 1.08l-5.5 5.25a.75.75 0 1 1-1.04-1.08l4.158-3.96H3.75A.75.75 0 0 1 3 10Z" clip-rule="evenodd"/></svg>';
    $external = '<svg viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 14.78a.75.75 0 0 0 1.06 0l7.22-7.22v5.69a.75.75 0 0 0 1.5 0v-7.5a.75.75 0 0 0-.75-.75h-7.5a.75.75 0 0 0 0 1.5h5.69l-7.22 7.22a.75.75 0 0 0 0 1.06Z" clip-rule="evenodd"/></svg>';
@endphp

@section('content')

{{-- ============ HERO ============ --}}
<section id="top" data-section class="relative isolate overflow-hidden bg-white">
    {{-- Photo as background, washed with a white overlay --}}
    <img src="{{ asset('images/'.$site->get('hero.image')) }}" alt="" aria-hidden="true" fetchpriority="high" data-hero-image
         class="absolute inset-0 -z-20 h-full w-full object-cover object-[72%_center]">
    <div class="absolute inset-0 -z-10 bg-white/85 lg:bg-transparent lg:bg-gradient-to-r lg:from-white lg:from-30% lg:via-white/85 lg:via-55% lg:to-white/25" aria-hidden="true"></div>
    <div class="absolute inset-x-0 bottom-0 -z-10 h-20 bg-gradient-to-t from-white" aria-hidden="true"></div>

    <div class="container-x flex min-h-[calc(100svh-5rem)] items-center pb-44 pt-12 lg:min-h-[640px] lg:pb-52 lg:pt-14">
        <div class="max-w-3xl" data-hero-content>
            <h1 class="rise text-[clamp(3.1rem,8.4vw,6.75rem)] font-semibold leading-[0.95] tracking-[-0.045em] text-ink">
                {{ $site->get('hero.line_1') }}<br>
                <span class="text-primary">{{ $site->get('hero.line_2') }}</span><span class="text-secondary">.</span>
            </h1>

            <div class="rise rise-1 mt-10 flex flex-wrap gap-3">
                <a href="#contact" data-topic="Not sure yet" class="btn btn-primary !px-7 !py-4">{{ $site->get('hero.button_1') }} {!! $arrow !!}</a>
                <a href="#services" class="btn btn-ghost !px-7 !py-4">{{ $site->get('hero.button_2') }}</a>
            </div>
        </div>
    </div>
</section>

{{-- ============ SERVICES ============ --}}
<section id="services" data-section class="section bg-white">
    <div class="container-x">
        <div class="mx-auto max-w-4xl text-center" data-animate>
            <p class="eyebrow">{{ $site->get('services.label') }}</p>
            <h2 class="h2 mt-5">{{ $site->get('services.heading') }}</h2>
        </div>

        @include('partials.service-grid')

        <div class="mt-20 flex flex-col items-center justify-center gap-4 border-t border-line pt-10 text-center sm:flex-row sm:gap-6" data-animate>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-text-muted">Built for</p>
            <ul class="flex flex-wrap justify-center gap-2">
                @foreach ($site->get('services.audiences') as $who)
                    <li class="rounded-full border border-line bg-paper px-4 py-1.5 text-sm font-medium text-ink">{{ $who }}</li>
                @endforeach
            </ul>
        </div>
    </div>
</section>

{{-- ============ ABOUT ============ --}}
<section id="about" data-section class="relative overflow-hidden bg-ink text-white">
    <div class="grid-texture pointer-events-none absolute inset-0" aria-hidden="true"></div>
    <div class="container-x section relative">
        <div class="grid items-end gap-10 lg:grid-cols-12">
            <div class="lg:col-span-7" data-animate="left">
                <p class="eyebrow eyebrow-light">{{ $site->get('about.label') }}</p>
                <h2 class="mt-5 text-[clamp(1.9rem,3.6vw,2.9rem)] font-semibold leading-[1.1] {{ mb_strlen($site->get('about.heading').$site->get('about.highlight')) <= 32 ? 'lg:whitespace-nowrap' : '' }}">{{ $site->get('about.heading') }} <span class="text-secondary">{{ $site->get('about.highlight') }}</span></h2>
            </div>
            <p class="text-lg leading-relaxed text-white/70 lg:col-span-4 lg:col-start-9" data-animate="right" data-animate-delay="1">
                {{ $site->get('about.text') }}
            </p>
        </div>

        <div class="mt-16 grid gap-px overflow-hidden rounded-3xl bg-white/10 md:grid-cols-3">
            @foreach ($site->get('about.values') as $i => $value)
                <div class="bg-ink/95 p-8 sm:p-9" data-animate data-animate-delay="{{ $i + 1 }}">
                    <span class="text-sm font-semibold tabular-nums text-secondary">0{{ $i + 1 }}</span>
                    <h3 class="mt-8 text-2xl font-semibold">{{ $value['title'] }}</h3>
                    <p class="mt-2 text-white/65">{{ $value['text'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

@include('partials.process')

{{-- ============ SOLUTIONS ============ --}}
<section id="solutions" data-section class="section bg-white">
    <div class="container-x grid items-center gap-14 lg:grid-cols-12">
        <div class="lg:col-span-6" data-animate="left">
            <p class="eyebrow">{{ $site->get('diary.label') }}</p>
            <h2 class="mt-5 text-[clamp(1.9rem,2.9vw,2.6rem)] font-semibold leading-[1.1] text-ink {{ mb_strlen($site->get('diary.heading').$site->get('diary.highlight')) <= 32 ? 'lg:whitespace-nowrap' : '' }}">{{ $site->get('diary.heading') }} <span class="text-secondary-dark">{{ $site->get('diary.highlight') }}</span></h2>
            <p class="mt-6 text-lg text-text-muted">{{ $site->get('diary.text') }}</p>

            <ul class="mt-8 flex flex-wrap gap-2">
                @foreach ($site->get('diary.features') as $feature)
                    <li class="rounded-full border border-line bg-paper px-4 py-1.5 text-sm font-medium text-ink">{{ $feature }}</li>
                @endforeach
            </ul>

            <a href="{{ $site->get('diary.url') }}" target="_blank" rel="noopener noreferrer" class="btn btn-accent mt-10">
                {{ $site->get('diary.button') }} {!! $external !!}
                <span class="sr-only">(opens in a new tab)</span>
            </a>
        </div>

        <div class="lg:col-span-6" data-animate="right">
            <div class="overflow-hidden rounded-[2rem] border border-line">
                <img src="{{ asset('images/'.$site->get('diary.image')) }}" alt="{{ $site->get('diary.image_alt') }}"
                     width="1400" height="933" loading="lazy" class="w-full object-cover">
            </div>
        </div>
    </div>
</section>

{{-- ============ PRODUCTS ============ --}}
<section id="products" data-section class="section border-t border-line bg-paper">
    <div class="container-x">
        <div class="flex flex-col gap-6 sm:flex-row sm:items-end sm:justify-between" data-animate>
            <div>
                <p class="eyebrow">{{ $site->get('products.label') }}</p>
                <h2 class="h2 mt-5">{{ $site->get('products.heading') }} <span class="text-primary">{{ $site->get('products.highlight') }}</span></h2>
            </div>
            <a href="#contact" data-topic="{{ $site::QUOTE_TOPIC }}" class="btn btn-ghost shrink-0">{{ $site->get('products.button') }} {!! $arrow !!}</a>
        </div>

        <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($site->products() as $i => $product)
                <article data-animate="zoom" data-animate-delay="{{ ($i % 3) + 1 }}">
                    <a href="#contact" data-topic="{{ $site::QUOTE_TOPIC }}" class="product-card group flex h-full flex-col overflow-hidden rounded-3xl border border-line bg-white">
                        <div class="overflow-hidden">
                            <img src="{{ asset('images/'.$product->image) }}" alt="" width="900" height="600" loading="lazy" data-parallax
                                 class="aspect-[16/11] w-full object-cover transition-[scale] duration-700 ease-out group-hover:scale-[1.04]">
                        </div>
                        <div class="flex flex-1 items-center justify-between gap-5 p-6 sm:p-7">
                            <div>
                                <h3 class="text-xl font-semibold text-ink">{{ $product->title }}</h3>
                                <p class="mt-1.5 text-text-muted">{{ $product->text }}</p>
                            </div>
                            <span class="flex size-11 shrink-0 items-center justify-center rounded-full bg-primary text-white transition duration-300 group-hover:bg-secondary group-hover:text-ink [&>svg]:size-5" aria-hidden="true">{!! $arrow !!}</span>
                            <span class="sr-only">Request a quote</span>
                        </div>
                    </a>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ FAQ (chat style) ============ --}}
<section id="faq" data-section class="section bg-white">
    <div class="container-x">
        <div class="mx-auto max-w-4xl text-center" data-animate>
            <p class="eyebrow">{{ $site->get('faq.label') }}</p>
            <h2 class="h2 mt-5">{{ $site->get('faq.heading') }} <span class="text-primary">{{ $site->get('faq.highlight') }}</span></h2>
        </div>

        <div class="mx-auto mt-16 grid max-w-6xl gap-x-10 gap-y-8 md:grid-cols-2">
            @foreach ($site->faqs() as $i => $faq)
                <div class="space-y-3" data-animate data-animate-delay="{{ ($i % 2) + 1 }}">
                    {{-- Question --}}
                    <div class="pop flex justify-end">
                        <p class="max-w-[85%] rounded-3xl rounded-br-md bg-primary px-5 py-3.5 font-medium text-white shadow-[0_12px_24px_-16px_rgba(29,43,114,0.6)]">{{ $faq->question }}</p>
                    </div>
                    {{-- Answer --}}
                    <div class="pop pop-late flex items-end gap-3">
                        <img src="{{ asset('images/brand/unihub-mark.png') }}" alt="UniHub" class="size-9 shrink-0 rounded-full bg-white p-1 ring-1 ring-line">
                        <p class="max-w-[85%] rounded-3xl rounded-bl-md border border-line bg-paper px-5 py-3.5 text-ink">{{ $faq->answer }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ============ CONTACT ============ --}}
<section id="contact" data-section class="relative overflow-hidden bg-ink text-white">
    {{-- Photo behind the section, tinted so the text stays readable and it does not run into the footer --}}
    <img src="{{ asset('images/web/hero.jpg') }}" alt="" width="1200" height="500" loading="lazy" class="pointer-events-none absolute inset-0 size-full object-cover object-[35%_50%]">
    <div class="pointer-events-none absolute inset-0 bg-linear-to-r from-ink/85 via-primary/70 to-primary/40" aria-hidden="true"></div>

    <div class="container-x section relative grid gap-14 lg:grid-cols-12">
        <div class="lg:col-span-6" data-animate="left">
            <p class="eyebrow eyebrow-light">{{ $site->get('contact.label') }}</p>
            <h2 class="mt-5 text-[clamp(1.9rem,2.9vw,2.6rem)] font-semibold leading-[1.1] {{ mb_strlen($site->get('contact.heading').$site->get('contact.highlight')) <= 32 ? 'lg:whitespace-nowrap' : '' }}">{{ $site->get('contact.heading') }} <span class="text-secondary">{{ $site->get('contact.highlight') }}</span></h2>

            <dl class="mt-10 grid gap-4 xl:mt-12 xl:gap-5 sm:grid-cols-2 lg:grid-cols-1 xl:grid-cols-2">
                <div class="contact-tile">
                    <span class="contact-icon" aria-hidden="true"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M6.6 3.5 9 3l1.8 4.3-2 1.5a12.5 12.5 0 0 0 6.4 6.4l1.5-2L21 15l-.5 2.4a3 3 0 0 1-3.2 2.4A15.5 15.5 0 0 1 4.2 6.7 3 3 0 0 1 6.6 3.5Z"/></svg></span>
                    <dt class="text-sm text-white/75">Call</dt>
                    <dd class="mt-1.5 font-medium">
                        <a href="tel:{{ $site->dial('contact.phone') }}" class="block hover:text-secondary-light">{{ $site->get('contact.phone') }}</a>
                        @if ($site->get('contact.phone_2'))
                            <a href="tel:{{ $site->dial('contact.phone_2') }}" class="block hover:text-secondary-light">{{ $site->get('contact.phone_2') }}</a>
                        @endif
                    </dd>
                </div>
                <div class="contact-tile">
                    <span class="contact-icon" aria-hidden="true"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="m4 7.5 8 5.5 8-5.5"/></svg></span>
                    <dt class="text-sm text-white/75">Email</dt>
                    <dd class="mt-1.5 font-medium"><a href="mailto:{{ $site->get('contact.email') }}" class="hover:text-secondary-light">{{ $site->get('contact.email') }}</a></dd>
                </div>
                <div class="contact-tile">
                    <span class="contact-icon" aria-hidden="true"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21s7-6.1 7-11.5a7 7 0 1 0-14 0C5 14.9 12 21 12 21Z"/><circle cx="12" cy="9.5" r="2.5"/></svg></span>
                    <dt class="text-sm text-white/75">Visit</dt>
                    <dd class="mt-1.5 font-medium">
                        <a href="https://www.google.com/maps/search/?api=1&query={{ urlencode($site->get('contact.address_1').' '.$site->get('contact.address_2')) }}" target="_blank" rel="noopener noreferrer" class="hover:text-secondary-light">{{ $site->get('contact.address_1') }}<br>{{ $site->get('contact.address_2') }}<span class="sr-only"> (opens Google Maps in a new tab)</span></a>
                    </dd>
                </div>
                <div class="contact-tile">
                    <span class="contact-icon" aria-hidden="true"><svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3.2 2"/></svg></span>
                    <dt class="text-sm text-white/75">Hours</dt>
                    <dd class="mt-1.5 grid grid-cols-[auto_1fr] gap-x-3 font-medium">
                        @foreach ($site->get('contact.opening_hours') as $open)
                            <span>{{ $open['days'] }}</span><span class="whitespace-nowrap">{{ $open['hours'] }}</span>
                        @endforeach
                    </dd>
                </div>
            </dl>

            @if ($settings->socialLinks())
                <div class="mt-8 flex flex-wrap items-center gap-x-5 xl:mt-10 gap-y-3">
                    <p class="font-medium">Follow us</p>
                    <x-social-links />
                </div>
            @endif
        </div>

        <div class="lg:col-span-6 lg:col-start-7" data-animate="right" data-animate-delay="1">
            <div class="rounded-[2rem] bg-white p-7 text-text sm:p-10">
                <h3 class="text-2xl font-semibold text-ink">{{ $site->get('contact.form_heading') }}</h3>
                @if ($settings->get('bookings_open'))
                    <p class="mt-2 text-text-muted">{{ $site->get('contact.form_text') }}</p>
                @endif

                @if (session('booking_sent'))
                    <p role="status" class="mt-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3.5 text-green-800">Thank you! We’ve received your request and will contact you to confirm a time.</p>
                @endif

                @if ($settings->get('bookings_open'))
                <form id="booking-form" action="{{ route('appointments.store') }}" method="post" class="mt-8 space-y-5">
                    @csrf
                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="name" class="label">Name</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required maxlength="120" autocomplete="name" class="field" placeholder="Enter your name">
                            @error('name')<p class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="email" class="label">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required maxlength="190" autocomplete="email" class="field" placeholder="Enter your email">
                            @error('email')<p class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="phone" class="label">Phone <span class="font-normal text-text-muted">(optional)</span></label>
                            <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" maxlength="40" autocomplete="tel" class="field" placeholder="Enter your phone number">
                            @error('phone')<p class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="preferred-at" class="label">Preferred date and time</label>
                            <input type="datetime-local" id="preferred-at" name="preferred_at" value="{{ old('preferred_at') }}" required min="{{ now()->format('Y-m-d\TH:i') }}" class="field">
                            @error('preferred_at')<p class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
                        </div>
                    </div>
                    <div>
                        <label for="topic" class="label">Service <span class="font-normal text-text-muted">(optional)</span></label>
                        <select id="topic" name="service" class="field">
                            @foreach ($site->topics() as $topic)
                                <option @selected(old('service') === $topic)>{{ $topic }}</option>
                            @endforeach
                        </select>
                        @error('service')<p class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="message" class="label">What would you like to discuss? <span class="font-normal text-text-muted">(optional)</span></label>
                        <textarea id="message" name="message" rows="4" maxlength="3000" class="field resize-y" placeholder="Tell us what you would like to discuss">{{ old('message') }}</textarea>
                        @error('message')<p class="mt-2 text-sm text-red-700">{{ $message }}</p>@enderror
                    </div>
                    {{-- Spam trap: hidden from people, bots fill it in --}}
                    <div class="hidden" aria-hidden="true">
                        <label for="website">Leave this field empty</label>
                        <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                    </div>
                    <div class="pt-2">
                        <button type="submit" class="btn btn-primary disabled:opacity-60">Request appointment {!! $arrow !!}</button>
                    </div>
                </form>
                @else
                    <p class="mt-6 rounded-xl border border-line bg-paper px-5 py-4 text-ink">{{ $settings->get('bookings_closed_message') }}</p>
                @endif
            </div>
        </div>
    </div>
</section>

@endsection
