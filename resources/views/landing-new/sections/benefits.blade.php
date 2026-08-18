@php
    $benefits = [
        'Analisis gap dan pemetaan kebutuhan sertifikasi',
        'Penyusunan SOP, manual, dan formulir pendukung',
        'Pelatihan tim perusahaan secara terstruktur',
        'Pendampingan pra-audit hingga audit resmi',
    ];
@endphp

<section class="section-space relative overflow-hidden bg-primary text-primary-content">
    <div class="pointer-events-none absolute -right-32 -top-32 size-96 rounded-full bg-secondary/20 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-40 -left-20 size-96 rounded-full bg-white/10 blur-3xl"></div>

    <div class="landing-container relative grid gap-12 lg:grid-cols-[.9fr_1.1fr] lg:items-center lg:gap-20">
        <div x-data="reveal" :class="shown && 'is-visible'" class="reveal">
            <span class="badge border-white/30 bg-white/10 text-white">Mengapa PHC?</span>
            <h2 class="section-heading mt-5">Anda terima beres, kami bantu mengerjakannya.</h2>
            <p class="mt-6 text-lg leading-8 text-primary-content/75">Tim kami bekerja pada sisi administratif dan implementasi lapangan agar perusahaan lebih siap menghadapi audit.</p>
            <a href="https://wa.me/6287877951615" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-lg mt-8">Cek Kebutuhan Saya</a>
        </div>

        <div class="grid gap-4 sm:grid-cols-2">
            @foreach($benefits as $benefit)
                <div x-data="reveal" :class="shown && 'is-visible'" class="reveal rounded-2xl border border-white/15 bg-white/10 p-5 backdrop-blur-sm transition hover:bg-white/15">
                    <x-heroicon-s-check-circle class="mb-4 size-7 text-secondary" />
                    <p class="font-semibold leading-7">{{ $benefit }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
