<section id="proses" class="py-16 md:py-24 lg:py-32 bg-muted/30 relative overflow-hidden">
  <div class="w-full px-6 md:px-12 lg:px-24 xl:px-32 2xl:px-48 relative z-10">
    <div data-aos="fade-up" class="mb-16 md:mb-24">
      <div class="flex flex-col gap-8 md:gap-16 text-center mx-auto items-center">
        <h2 class="text-3xl md:text-4xl lg:text-4xl xl:text-4xl 2xl:text-5xl font-extrabold text-foreground leading-[1.2] tracking-tight">
          Hanya 3 Langkah Menuju Sertifikasi
        </h2>
        <p class="text-base md:text-lg xl:text-base 2xl:text-base text-muted-foreground max-w-4xl leading-relaxed">
          Proses kami rancang sangat ringkas dan sistematis agar operasional bisnis harian Anda tidak terganggu.
        </p>
      </div>
    </div>

    @php
      $processes = [
        [
          'step' => 1,
          'title' => 'Konsultasi & Audit Awal',
          'description' => 'Tim kami mengidentifikasi kekurangan sistem Anda saat ini dan memetakan kebutuhan tanpa biaya tersembunyi.',
          'highlight' => false,
        ],
        [
          'step' => 2,
          'title' => 'Pembenahan & Implementasi',
          'description' => 'Kami membuatkan SOP lengkap, dokumen mutu, dan turun ke lapangan untuk melatih tim Anda.',
          'highlight' => false,
        ],
        [
          'step' => 3,
          'title' => 'Audit & Kelulusan',
          'description' => 'Sertifikat resmi terbit, standar perusahaan Anda naik level dan siap menyerap kontrak skala besar.',
          'highlight' => true,
        ]
      ];
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 md:gap-8 xl:gap-12 w-full group/timeline">
      @foreach($processes as $index => $process)
        <div data-aos="fade-up" data-aos-delay="{{ 100 + ($index * 100) }}" class="h-full relative group/card cursor-default">
          <!-- Connector Line (Desktop only) -->
          @if($index < count($processes) - 1)
            <div class="hidden md:block absolute top-6 left-[60%] w-[calc(100%-1rem)] h-0.5 bg-border z-0 overflow-hidden">
              <div class="w-full h-full bg-primary transform -translate-x-full transition-transform duration-700 ease-in-out group-hover/card:translate-x-0"></div>
            </div>
          @endif
          
          <div class="bg-white rounded-2xl p-6 md:p-8 shadow-[0_2px_10px_rgba(0,0,0,0.02)] h-full relative z-10 transition-all duration-300 ease-out hover:-translate-y-2 hover:shadow-[0_15px_40px_-10px_rgba(0,0,0,0.1)] mt-8 {{ $process['highlight'] ? 'border-2 border-accent hover:shadow-[0_15px_40px_-10px_rgba(217,119,6,0.2)]' : 'border border-border hover:border-primary/30' }}">
            
            <div class="absolute -top-8 left-1/2 -translate-x-1/2 w-16 h-16 rounded-full flex items-center justify-center font-extrabold text-2xl border-4 border-muted/50 transition-all duration-500 ease-out group-hover/card:scale-110 group-hover/card:-translate-y-1 shadow-sm {{ $process['highlight'] ? 'bg-accent text-accent-foreground group-hover/card:shadow-[0_0_20px_rgba(217,119,6,0.4)]' : 'bg-primary text-primary-foreground group-hover/card:shadow-[0_0_20px_rgba(107,33,168,0.4)]' }}">
              {{ $process['step'] }}
            </div>
            
            <div class="text-center mt-8">
              <h3 class="text-lg md:text-xl xl:text-base 2xl:text-base font-bold text-foreground mb-4 transition-colors duration-300 {{ $process['highlight'] ? 'group-hover/card:text-accent' : 'group-hover/card:text-primary' }}">
                {{ $process['title'] }}
              </h3>
              <p class="text-muted-foreground leading-relaxed text-base xl:text-base 2xl:text-base">
                {{ $process['description'] }}
              </p>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
