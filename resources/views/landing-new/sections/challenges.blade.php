@php
    $challenges = [
        ['icon' => 'document', 'title' => 'Dokumen terasa rumit', 'description' => 'Persyaratan, SOP, dan manual harus disiapkan dengan format serta bukti yang tepat.'],
        ['icon' => 'clock', 'title' => 'Proses menyita waktu', 'description' => 'Koordinasi banyak pihak dapat mengganggu fokus tim dan operasional harian perusahaan.'],
        ['icon' => 'alert', 'title' => 'Khawatir ada temuan', 'description' => 'Ketidaksiapan saat audit dapat menambah revisi dan memperpanjang proses sertifikasi.'],
    ];
@endphp

<section id="tantangan" class="section-space bg-base-200">
    <div class="landing-container">
        <div x-data="reveal" :class="shown && 'is-visible'" class="reveal mx-auto max-w-3xl text-center">
            <span class="badge badge-outline badge-primary mb-4 font-semibold">Tantangan yang sering terjadi</span>
            <h2 class="section-heading">Mengurus sertifikasi sendiri bisa menguras waktu dan energi.</h2>
            <p class="mt-5 text-lg leading-8 text-base-content/65">Proses akan terasa lebih sederhana ketika setiap kebutuhan dipetakan dan dikerjakan bersama pendamping yang tepat.</p>
        </div>

        <div class="mt-12 grid gap-6 md:grid-cols-3">
            @foreach($challenges as $challenge)
                <article x-data="reveal" :class="shown && 'is-visible'" class="reveal card border border-base-300 bg-base-100 shadow-sm transition hover:-translate-y-1 hover:shadow-lg">
                    <div class="card-body">
                        <div class="mb-2 flex size-12 items-center justify-center rounded-2xl bg-error/10 text-error">
                            @if($challenge['icon'] === 'document')
                                <x-heroicon-o-document-text class="size-7" />
                            @elseif($challenge['icon'] === 'clock')
                                <x-heroicon-o-clock class="size-7" />
                            @else
                                <x-heroicon-o-exclamation-triangle class="size-7" />
                            @endif
                        </div>
                        <h3 class="card-title text-xl">{{ $challenge['title'] }}</h3>
                        <p class="leading-7 text-base-content/65">{{ $challenge['description'] }}</p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
