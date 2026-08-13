<section id="layanan" class="py-16 md:py-24 lg:py-32 bg-white relative overflow-hidden">
  <div class="w-full px-6 md:px-12 lg:px-24 xl:px-32 2xl:px-48 relative z-10">
    <div data-aos="fade-up" class="mb-12 md:mb-20">
      <div class="flex flex-col gap-8 md:gap-16 text-center mx-auto items-center">
        <h2 class="text-3xl md:text-4xl lg:text-4xl xl:text-4xl 2xl:text-5xl font-extrabold text-foreground leading-[1.2] tracking-tight">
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
        <div data-aos="fade-up" data-aos-delay="{{ 100 + ($index * 100) }}" class="h-full">
          <div class="bg-white rounded-2xl p-6 md:p-8 shadow-[0_2px_10px_rgba(0,0,0,0.02)] border border-border h-full relative overflow-hidden group hover:shadow-[0_15px_40px_-10px_rgba(217,119,6,0.15)] transition-all duration-300 ease-out hover:-translate-y-2 text-center flex flex-col items-center">
            <!-- Accent top border -->
            <div class="absolute top-0 left-0 right-0 h-1 bg-accent transform origin-left scale-x-0 transition-transform duration-500 ease-out group-hover:scale-x-100"></div>
            
            <div class="bg-accent/10 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-6 transition-all duration-500 ease-out group-hover:scale-110 group-hover:bg-accent group-hover:shadow-[0_0_20px_rgba(217,119,6,0.3)]">
                @if($service['icon'] === 'shield-check')
                  <x-heroicon-o-shield-check class="w-10 h-10 text-accent transition-colors duration-500 group-hover:text-white" />
                @elseif($service['icon'] === 'globe-alt')
                  <x-heroicon-o-globe-alt class="w-10 h-10 text-accent transition-colors duration-500 group-hover:text-white" />
                @elseif($service['icon'] === 'shield-exclamation')
                  <x-heroicon-o-shield-exclamation class="w-10 h-10 text-accent transition-colors duration-500 group-hover:text-white" />
                @elseif($service['icon'] === 'lock-closed')
                  <x-heroicon-o-lock-closed class="w-10 h-10 text-accent transition-colors duration-500 group-hover:text-white" />
                @endif
            </div>
            <h3 class="text-lg md:text-xl xl:text-base 2xl:text-base font-bold text-foreground mb-4 transition-colors duration-300 group-hover:text-accent">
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
