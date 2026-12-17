{{-- Services (home page), edited in the dashboard. Icons come from config/icons.php. --}}

<div class="mt-16 grid gap-x-8 gap-y-14 sm:grid-cols-2 lg:grid-cols-3">
    @foreach ($site->services() as $i => $item)
        <a href="#contact" data-topic="{{ $item->title }}" class="group flex flex-col items-center text-center" data-animate data-animate-delay="{{ ($i % 3) + 1 }}">
            <span class="pop relative flex size-36 items-center justify-center rounded-full bg-paper outline outline-1 outline-line transition duration-500 ease-out group-hover:-translate-y-1.5 group-hover:outline-secondary/60 group-hover:shadow-[0_24px_40px_-24px_rgba(14,21,56,0.35)]">
                <span class="flex size-[6.75rem] items-center justify-center rounded-full bg-white shadow-sm ring-1 ring-line/70 transition duration-500 group-hover:ring-secondary/30">
                    <svg class="size-16 text-primary" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! config('icons.'.$item->icon.'.svg') !!}</svg>
                </span>
            </span>
            <h3 class="mt-7 text-xl font-semibold text-ink transition group-hover:text-primary">{{ $item->title }}</h3>
            <p class="mt-2 text-text-muted">{{ $item->text }}</p>
        </a>
    @endforeach
</div>
