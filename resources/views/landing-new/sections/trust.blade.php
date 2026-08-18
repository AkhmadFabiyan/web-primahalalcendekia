@if($landingContent['client_logos'] !== [])
    <section class="overflow-hidden border-y border-base-300 bg-base-100 py-10" aria-labelledby="trust-title">
        <div class="landing-container">
            <p id="trust-title" class="text-center text-sm font-bold uppercase tracking-[0.2em] text-base-content/50">Dipercaya berbagai industri</p>
        </div>

        <div class="relative mt-7 overflow-hidden">
            <div class="pointer-events-none absolute inset-y-0 left-0 z-10 w-24 bg-gradient-to-r from-base-100 to-transparent"></div>
            <div class="pointer-events-none absolute inset-y-0 right-0 z-10 w-24 bg-gradient-to-l from-base-100 to-transparent"></div>
            <div class="marquee-track flex items-center gap-12 px-6">
                @foreach(array_merge($landingContent['client_logos'], $landingContent['client_logos']) as $logo)
                    <img src="{{ $logo['url'] }}" alt="{{ $logo['alt'] }}" class="h-12 w-32 shrink-0 object-contain grayscale transition hover:grayscale-0" loading="lazy">
                @endforeach
            </div>
        </div>
    </section>
@endif
