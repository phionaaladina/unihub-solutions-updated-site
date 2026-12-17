{{-- "How we work", four steps, shared by Home, About and Services --}}
<section class="section border-y border-line bg-paper">
    <div class="container-x">
        <div class="mx-auto max-w-4xl text-center" data-animate>
            <p class="eyebrow">{{ $site->get('process.label') }}</p>
            <h2 class="h2 mt-5">{{ $site->get('process.heading') }}</h2>
        </div>

        <ol class="mt-16 grid gap-px overflow-hidden rounded-3xl border border-line bg-line sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($site->get('process.steps') as $i => $step)
                <li class="bg-white p-8 sm:p-9" data-animate data-animate-delay="{{ $i + 1 }}">
                    <span class="text-[2.75rem] font-semibold leading-none tracking-tight text-line">0{{ $i + 1 }}</span>
                    <h3 class="mt-8 text-xl font-semibold text-ink">{{ $step['title'] }}</h3>
                    <p class="mt-2 text-text-muted">{{ $step['text'] }}</p>
                </li>
            @endforeach
        </ol>
    </div>
</section>
