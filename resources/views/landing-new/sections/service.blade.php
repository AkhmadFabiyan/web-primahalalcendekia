<section id="layanan" class="py-16 md:py-24 lg:py-32 bg-gradient-to-br from-secondary/65 via-white to-white relative overflow-hidden">
  <div class="w-full px-6 md:px-12 lg:px-24 xl:px-32 2xl:px-48 relative z-10">
    <div data-motion="fade-up" class="mb-12 md:mb-20">
      <div class="flex flex-col gap-8 md:gap-16 text-center mx-auto items-center">
        <h2 class="landing-section-heading text-3xl md:text-4xl lg:text-4xl xl:text-4xl 2xl:text-5xl font-extrabold text-foreground leading-[1.2] tracking-tight">
          Satu Pendampingan Terintegrasi. Semua Kebutuhan Terpenuhi.
        </h2>
        <p class="text-base md:text-lg xl:text-base 2xl:text-base text-muted-foreground max-w-4xl leading-relaxed">
          Mengurus sertifikasi satu per satu akan membuang waktu dan biaya besar. Kami merangkum semuanya dalam satu layanan terpadu yang praktis.
        </p>
      </div>
    </div>

    @php
      $services = [
        [
          'icon' => 'shield-check',
          'title' => 'Sertifikasi Halal (SJH)',
          'description' => 'Pendampingan Sistem Jaminan Produk Halal hingga sertifikat resmi dari BPJPH/MUI terbit.',
        ],
        [
          'icon' => 'globe-alt',
          'title' => 'Mutu Pangan (ISO 22000)',
          'description' => 'Membangun sistem manajemen keamanan pangan agar proses produksi berstandar internasional.',
        ],
        [
          'icon' => 'shield-exclamation',
          'title' => 'K3 Lingkungan (ISO 45001)',
          'description' => 'Penerapan standar keselamatan dan kesehatan kerja agar operasional bisnis lebih aman.',
        ],
        [
          'icon' => 'lock-closed',
          'title' => 'Keamanan Pangan (HACCP)',
          'description' => 'Mengidentifikasi dan mengendalikan total potensi bahaya dalam seluruh rantai produksi.',
        ]
      ];
    @endphp

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 md:gap-8 max-w-7xl mx-auto">
      @foreach($services as $index => $service)
        <div data-motion="fade-up" data-motion-delay="{{ 100 + ($index * 100) }}" class="h-full">
          <div class="card landing-surface-card rounded-xl p-6 md:p-8 h-full relative overflow-hidden group hover:shadow-[0_20px_45px_-26px_rgba(109,40,217,0.6)] transition-all duration-300 ease-out hover:-translate-y-2 hover:border-primary/25 text-center flex flex-col items-center">
            <!-- Accent top border -->
            <div class="absolute top-0 left-0 right-0 h-1 bg-gradient-to-r from-primary via-[#A855F7] to-accent transform origin-left scale-x-0 transition-transform duration-500 ease-out group-hover:scale-x-100"></div>
            
            <div class="bg-primary/10 w-20 h-20 rounded-xl flex items-center justify-center mx-auto mb-6 transition-all duration-500 ease-out group-hover:scale-110 group-hover:-rotate-3 group-hover:bg-primary group-hover:shadow-[0_12px_28px_-14px_rgba(109,40,217,0.75)]">
                @if($service['icon'] === 'shield-check')
                  <x-heroicon-o-shield-check class="w-10 h-10 text-primary transition-colors duration-500 group-hover:text-white" />
                @elseif($service['icon'] === 'globe-alt')
                  <x-heroicon-o-globe-alt class="w-10 h-10 text-primary transition-colors duration-500 group-hover:text-white" />
                @elseif($service['icon'] === 'shield-exclamation')
                  <x-heroicon-o-shield-exclamation class="w-10 h-10 text-primary transition-colors duration-500 group-hover:text-white" />
                @elseif($service['icon'] === 'lock-closed')
                  <x-heroicon-o-lock-closed class="w-10 h-10 text-primary transition-colors duration-500 group-hover:text-white" />
                @endif
            </div>
            <h3 class="text-lg md:text-xl xl:text-base 2xl:text-base font-bold text-foreground mb-4 transition-colors duration-300 group-hover:text-primary">
              {{ $service['title'] }}
            </h3>
            <p class="text-muted-foreground leading-relaxed text-base xl:text-base 2xl:text-base">
              {{ $service['description'] }}
            </p>
          </div>
        </div>
      @endforeach
    </div>
  </div>
  <!-- Decorative Background Glow -->
  <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-[40rem] h-80 lg:w-[80rem] lg:h-[40rem] bg-accent/5 rounded-full blur-3xl -z-10 pointer-events-none"></div>
</section>
