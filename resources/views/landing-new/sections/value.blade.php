<section id="manfaat" class="py-16 md:py-24 lg:py-32 bg-gradient-to-br from-[#5B21B6] via-primary to-[#7C3AED] text-primary-foreground relative overflow-hidden">
  <div class="landing-dot-pattern absolute inset-0 opacity-20 pointer-events-none"></div>
  <!-- Decorative Elements with Viewport Units -->
  <div class="absolute top-0 right-0 w-80 h-80 lg:w-[40rem] lg:h-[40rem] bg-accent/20 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3 pointer-events-none"></div>
  <div class="absolute bottom-0 left-0 w-60 h-60 lg:w-[30rem] lg:h-[30rem] bg-accent/10 rounded-full blur-2xl translate-y-1/3 -translate-x-1/3 pointer-events-none"></div>

  <div class="w-full px-6 md:px-12 lg:px-24 xl:px-32 2xl:px-48 relative z-10">
    <div class="flex flex-col lg:flex-row gap-12 md:gap-16 items-center">
      
      <div class="flex-1 w-full lg:max-w-xl">
        <div data-motion="fade-up">
          <h2 class="text-3xl md:text-4xl lg:text-4xl xl:text-5xl 2xl:text-5xl font-extrabold leading-[1.1] mb-5 md:mb-6 tracking-tight">
            Anda Terima Beres, Kami yang Bekerja.
          </h2>
        </div>
        
        <div data-motion="fade-up" data-motion-delay="100">
          <p class="text-base md:text-lg xl:text-base 2xl:text-base text-primary-foreground/90 leading-relaxed mb-8 md:mb-10">
            Nilai kontrak bisnis besar tidak sebanding dengan risiko ditolak karena sistem belum siap. Tim ahli kami akan turun langsung membenahi sistem perusahaan Anda secara fisik dan administratif.
          </p>
        </div>
        
        <div data-motion="fade-up" data-motion-delay="200">
          <a href="https://wa.me/6287877951615" target="_blank" rel="noopener noreferrer" class="group relative inline-block w-full sm:w-auto">
            <div class="absolute -inset-0.5 bg-accent/50 rounded-xl blur-md opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>
            <button class="btn border-0 relative bg-accent text-accent-foreground hover:bg-accent/90 w-full sm:w-auto min-h-14 px-4 md:px-6 lg:px-8 text-lg xl:text-base 2xl:text-base rounded-xl inline-flex items-center justify-center whitespace-nowrap font-bold shadow-lg transition-all duration-300 ease-out hover:-translate-y-1 active:scale-95 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-primary">
              Cek Kebutuhan Sertifikasi Saya
            </button>
          </a>
        </div>
      </div>

      <div class="flex-1 w-full">
        <div class="flex flex-col gap-8 md:gap-16">
          @php
            $values = [
              "Analisis Gap & Pemetaan Kebutuhan Sertifikasi",
              "Pembuatan Seluruh Dokumen SOP & Manual",
              "Pelatihan Karyawan (In-House Training Terstruktur)",
              "Pendampingan Pra-Audit & Audit Resmi secara Langsung",
            ];
          @endphp
          
          @foreach($values as $index => $value)
            <div data-motion="fade-left" data-motion-delay="{{ 200 + ($index * 100) }}">
              <div class="group flex items-start gap-[1rem] bg-white/10 hover:bg-white/15 transition-all duration-300 ease-out hover:translate-x-2 hover:shadow-[0_14px_30px_-20px_rgba(0,0,0,0.5)] p-5 md:p-6 rounded-xl border border-white/15 backdrop-blur-md cursor-default">
                <div class="bg-accent rounded-full p-1.5 flex-shrink-0 mt-[0.125rem] transition-transform duration-300 group-hover:scale-110 group-hover:rotate-12">
                  <x-heroicon-s-check class="w-5 h-5 text-accent-foreground stroke-2" />
                </div>
                <span class="text-base md:text-lg xl:text-base 2xl:text-base font-medium text-white transition-colors duration-300">
                  {{ $value }}
                </span>
              </div>
            </div>
          @endforeach
        </div>
      </div>
      
    </div>
  </div>
</section>
