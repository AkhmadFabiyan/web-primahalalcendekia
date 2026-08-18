<section id="masalah" class="py-16 md:py-24 lg:py-32 bg-gradient-to-b from-white to-[#FFF8F4] relative overflow-hidden">
  <div class="absolute -right-24 top-24 size-72 rounded-full bg-destructive/5 blur-3xl pointer-events-none"></div>
  <div class="w-full px-6 md:px-12 lg:px-24 xl:px-32 2xl:px-48">
    <div data-motion="fade-up" class="mb-12 md:mb-20">
      <div class="flex flex-col gap-8 md:gap-16 text-center mx-auto items-center">
        <h2 class="landing-section-heading text-3xl md:text-4xl lg:text-4xl xl:text-4xl 2xl:text-5xl font-extrabold text-foreground leading-[1.2] tracking-tight">
          Mengurus Sertifikasi Sendiri Sangat Memusingkan...
        </h2>
        <p class="text-base md:text-lg xl:text-base 2xl:text-base text-muted-foreground max-w-4xl leading-relaxed">
          Jangan biarkan potensi kontrak besar hangus atau operasional terhambat hanya karena Anda gagal memenuhi standar kelayakan dan sertifikasi.
        </p>
      </div>
    </div>

    @php
      $problems = [
        [
          'icon' => 'document-text',
          'title' => 'Dokumen Menumpuk & Rumit',
          'description' => 'Persyaratan berbelit, puluhan SOP dan manual yang harus disiapkan dari nol tanpa panduan yang jelas.',
        ],
        [
          'icon' => 'exclamation-triangle',
          'title' => 'Proses Panjang & Melelahkan',
          'description' => 'Birokrasi yang rumit seringkali memakan waktu berbulan-bulan tanpa kepastian kelulusan sertifikasi.',
        ],
        [
          'icon' => 'bolt',
          'title' => 'Takut Gagal Audit',
          'description' => 'Khawatir ada temuan saat inspeksi dadakan yang berujung pada penolakan dan harus mengulang proses.',
        ]
      ];
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 md:gap-8 max-w-6xl mx-auto">
      @foreach($problems as $index => $problem)
        <div data-motion="fade-up" data-motion-delay="{{ 100 + ($index * 100) }}" class="h-full">
          <div class="card landing-surface-card rounded-xl p-6 md:p-8 h-full transition-all duration-300 ease-out hover:shadow-[0_18px_40px_-24px_rgba(239,68,68,0.55)] hover:-translate-y-2 hover:border-destructive/20 group cursor-default overflow-hidden relative">
            <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-destructive/30 to-destructive scale-x-0 group-hover:scale-x-100 transition-transform duration-500 origin-left"></div>
            <div class="bg-destructive/10 w-16 h-16 rounded-2xl flex items-center justify-center mb-6 transition-transform duration-300 group-hover:scale-110 group-hover:rotate-3">
                @if($problem['icon'] === 'document-text')
                  <x-heroicon-o-document-text class="w-8 h-8 text-destructive" />
                @elseif($problem['icon'] === 'exclamation-triangle')
                  <x-heroicon-o-exclamation-triangle class="w-8 h-8 text-destructive" />
                @elseif($problem['icon'] === 'bolt')
                  <x-heroicon-o-bolt class="w-8 h-8 text-destructive" />
                @endif
            </div>
            <h3 class="text-xl xl:text-base 2xl:text-base font-bold text-foreground mb-3 transition-colors duration-300 group-hover:text-destructive">
              {{ $problem['title'] }}
            </h3>
            <p class="text-muted-foreground leading-relaxed text-base xl:text-base 2xl:text-base">
              {{ $problem['description'] }}
            </p>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
