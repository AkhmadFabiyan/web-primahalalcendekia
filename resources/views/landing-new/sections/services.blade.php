@php
    $services = [
        ['icon' => 'halal', 'title' => 'Sertifikasi Halal', 'description' => 'Pendampingan Sistem Jaminan Produk Halal hingga sertifikat BPJPH terbit.', 'tag' => 'Paling diminati'],
        ['icon' => 'food', 'title' => 'ISO 22000', 'description' => 'Membangun sistem manajemen keamanan pangan berstandar internasional.', 'tag' => null],
        ['icon' => 'safety', 'title' => 'ISO 45001', 'description' => 'Penerapan sistem keselamatan dan kesehatan kerja yang lebih terstruktur.', 'tag' => null],
        ['icon' => 'shield', 'title' => 'HACCP', 'description' => 'Mengidentifikasi dan mengendalikan bahaya dalam seluruh rantai produksi.', 'tag' => null],
    ];
@endphp

<section id="layanan" class="section-space bg-base-100">
    <div class="landing-container">
        <div x-data="reveal" :class="shown && 'is-visible'" class="reveal flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">
            <div class="max-w-3xl">
                <span class="badge badge-secondary badge-outline mb-4 font-semibold">Layanan terintegrasi</span>
                <h2 class="section-heading">Satu pendamping untuk kebutuhan sertifikasi perusahaan.</h2>
            </div>
            <p class="max-w-xl text-lg leading-8 text-base-content/65">Mulai dari pemetaan awal, penyusunan dokumen, implementasi, hingga pendampingan audit resmi.</p>
        </div>

        <div class="mt-12 grid gap-6 sm:grid-cols-2 xl:grid-cols-4">
            @foreach($services as $service)
                <article x-data="reveal" :class="shown && 'is-visible'" class="reveal card group border border-base-300 bg-base-100 shadow-sm transition duration-300 hover:-translate-y-2 hover:border-primary/30 hover:shadow-xl">
                    <div class="card-body gap-4">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex size-14 items-center justify-center rounded-2xl bg-primary/10 text-primary transition group-hover:bg-primary group-hover:text-primary-content">
                                @if($service['icon'] === 'halal')
                                    <x-heroicon-o-shield-check class="size-8" />
                                @elseif($service['icon'] === 'food')
                                    <x-heroicon-o-globe-alt class="size-8" />
                                @elseif($service['icon'] === 'safety')
                                    <x-heroicon-o-heart class="size-8" />
                                @else
                                    <x-heroicon-o-lock-closed class="size-8" />
                                @endif
                            </div>
                            @if($service['tag'])
                                <span class="badge badge-secondary badge-sm font-semibold">{{ $service['tag'] }}</span>
                            @endif
                        </div>
                        <h3 class="card-title text-xl">{{ $service['title'] }}</h3>
                        <p class="leading-7 text-base-content/65">{{ $service['description'] }}</p>
                        <div class="card-actions mt-auto pt-2">
                            <a href="https://wa.me/6287877951615" target="_blank" rel="noopener noreferrer" class="link link-primary inline-flex items-center gap-1 font-bold no-underline">
                                Konsultasikan
                                <x-heroicon-m-arrow-right class="size-4" />
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
