<section 
  id="beranda" 
  class="relative pt-32 md:pt-40 lg:pt-48 pb-20 md:pb-28 lg:pb-36 overflow-hidden bg-gradient-to-b from-secondary/30 to-background"
>
  <div class="w-full px-6 md:px-12 lg:px-24 xl:px-32 2xl:px-48">
    <div class="flex flex-col lg:flex-row items-center gap-12 md:gap-16">
      
      <div class="flex-1 w-full lg:max-w-4xl flex flex-col items-center lg:items-start text-center lg:text-left z-10">
        <div data-aos="fade-up" data-aos-delay="0">
          <div class="inline-flex items-center gap-2 bg-accent/10 px-4 py-2 rounded-full border border-accent/20 mb-6 transition-transform duration-300 hover:scale-105 cursor-default">
            <x-heroicon-o-shield-check class="w-5 h-5 text-accent" />
            <span class="text-accent font-bold text-sm xl:text-base 2xl:text-base tracking-wide">
              Solusi Tuntas Sertifikasi
            </span>
          </div>
        </div>

        <div data-aos="fade-up" data-aos-delay="100">
          <h1 class="text-4xl md:text-4xl lg:text-4xl xl:text-5xl 2xl:text-5xl 2xl:leading-[1] font-extrabold text-foreground leading-[1.1] mb-5 md:mb-6 tracking-tight">
            Raih Sertifikasi <span class="text-primary relative inline-block">Halal
              <svg class="absolute -bottom-2 left-0 w-full h-3 text-primary/30" viewBox="0 0 100 10" preserveAspectRatio="none">
                <path d="M0 5 Q 50 10 100 5" stroke="currentColor" stroke-width="4" fill="transparent"/>
              </svg>
            </span> & Tingkatkan Kepercayaan Konsumen.
          </h1>
        </div>

        <div data-aos="fade-up" data-aos-delay="200">
          <p class="text-lg md:text-xl xl:text-base 2xl:text-base text-muted-foreground mb-8 md:mb-10 max-w-2xl leading-relaxed">
            Kami mengambil alih kerumitan pengurusan sertifikasi Halal, ISO, dan HACCP. Anda fokus pada operasional bisnis, tim ahli kami pastikan perusahaan Anda lolos audit.
          </p>
        </div>

        <div data-aos="fade-up" data-aos-delay="300">
          <div class="flex flex-col sm:flex-row flex-wrap gap-4 sm:gap-6 justify-center lg:justify-start mb-10 md:mb-12">
            @foreach([
              "Tanpa Ribet Dokumen",
              "Mencakup Berbagai Industri",
              "Didampingi hingga Lulus",
            ] as $item)
              <div class="flex items-center gap-2 text-foreground font-semibold group cursor-default">
                <x-heroicon-o-check-circle class="w-5 h-5 text-green-600 shrink-0 transition-transform duration-300 group-hover:scale-110" />
                <span class="transition-colors duration-300 group-hover:text-primary">{{ $item }}</span>
              </div>
            @endforeach
          </div>
        </div>

        <div data-aos="fade-up" data-aos-delay="400">
          <div class="flex flex-col gap-3 w-full sm:w-auto items-center lg:items-start">
            <a href="https://wa.me/6287877951615" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto group">
              <button class="relative bg-accent text-accent-foreground w-full sm:w-auto min-h-14 px-4 md:px-6 lg:px-8 text-lg xl:text-base 2xl:text-base rounded-xl inline-flex items-center justify-center whitespace-nowrap font-bold transition-all duration-300 ease-out hover:-translate-y-1 hover:shadow-[0_8px_25px_-5px_rgba(217,119,6,0.5)] active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2 overflow-hidden">
                <div class="absolute inset-0 bg-white/20 translate-y-full group-hover:translate-y-0 transition-transform duration-300 ease-out"></div>
                <span class="relative z-10 flex items-center gap-2">
                  Konsultasi Gratis Sekarang
                  <x-heroicon-m-arrow-right class="size-5 transition-transform duration-300 group-hover:translate-x-1" />
                </span>
              </button>
            </a>
            <div class="flex items-center gap-1.5 text-sm xl:text-base 2xl:text-base text-muted-foreground mt-2">
              <x-heroicon-o-lock-closed class="w-4 h-4" />
              <span>Rahasia perusahaan dijamin aman.</span>
            </div>
          </div>
        </div>
      </div>
      
      <div class="flex-1 w-full flex justify-center z-10 relative">
        <div data-aos="fade-left" data-aos-delay="200" class="w-full max-w-md md:max-w-lg">
          <div class="relative group">
            <div class="absolute -inset-4 bg-primary/10 rounded-3xl -z-10 blur-xl transform rotate-3 transition-transform duration-500 group-hover:rotate-6 group-hover:scale-105"></div>
            <div class="absolute -inset-1 bg-gradient-to-tr from-primary to-accent rounded-3xl -z-10 blur-md opacity-50 transition-opacity duration-500 group-hover:opacity-70"></div>
            <div class="w-full bg-muted rounded-2xl border-4 border-white shadow-2xl overflow-hidden relative transform transition-transform duration-500 hover:-translate-y-2">
              <img 
                src="{{ $landingContent['hero_image_url'] }}"
                alt="{{ $landingContent['hero_image_alt'] }}"
                class="w-full h-auto transition-transform duration-700 group-hover:scale-110" 
              />
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  
  <!-- Decorative background elements using viewport units -->
  <div class="absolute top-0 right-0 w-96 h-96 lg:w-[50rem] lg:h-[50rem] bg-primary/5 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3 pointer-events-none"></div>
  <div class="absolute bottom-0 left-0 w-80 h-80 lg:w-[40rem] lg:h-[40rem] bg-accent/5 rounded-full blur-2xl translate-y-1/2 -translate-x-1/3 pointer-events-none"></div>
</section>
