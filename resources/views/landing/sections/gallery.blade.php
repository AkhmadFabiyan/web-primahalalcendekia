<section id="dokumentasi" class="py-16 md:py-24 lg:py-32 bg-white overflow-hidden border-y border-border/50">
  <div class="w-full px-6 md:px-12 lg:px-24 xl:px-32 2xl:px-48 mb-10 md:mb-12 flex flex-col md:flex-row items-end justify-between gap-6 md:gap-8">
    <div data-aos="fade-up" class="flex-1">
      <div class="flex flex-col gap-8 md:gap-16 text-left items-start">
        <h2 class="text-3xl md:text-4xl lg:text-4xl xl:text-4xl 2xl:text-5xl font-extrabold text-foreground leading-[1.2] tracking-tight">
          Bukti Nyata di Lapangan
        </h2>
        <p class="text-base md:text-lg xl:text-base 2xl:text-base text-muted-foreground max-w-4xl leading-relaxed">
          Momen implementasi dan pendampingan audit bersama klien B2B kami dari berbagai industri.
        </p>
      </div>
    </div>
  </div>

  <div class="w-full relative group" data-aos="fade-up" data-aos-delay="100">
    <!-- Gradient Fade Masks -->
    <div class="absolute left-0 top-0 bottom-0 w-[10vw] max-w-[100px] bg-gradient-to-r from-white to-transparent z-10 pointer-events-none"></div>
    <div class="absolute right-0 top-0 bottom-0 w-[10vw] max-w-[100px] bg-gradient-to-l from-white to-transparent z-10 pointer-events-none"></div>

    <div class="animate-gallery-marquee flex w-max group-hover:[animation-play-state:paused] pb-8 pt-4">
      <!-- Set 1 -->
      <div class="flex gap-8 md:gap-16 shrink-0 pr-4 md:pr-6">
        @for($index = 1; $index <= 6; $index++)
          <div class="w-[85vw] sm:w-[45vw] md:w-[35vw] max-w-md shrink-0 aspect-[4/3] bg-muted rounded-2xl border border-border shadow-[0_4px_10px_rgba(0,0,0,0.02)] overflow-hidden relative group/card cursor-pointer">
            <div class="w-full h-full flex items-center justify-center transform transition-transform duration-700 ease-[cubic-bezier(0.25,1,0.5,1)] group-hover/card:scale-110">
               <img src="{{ asset('landing/dok-' . $index . '.jpg') }}" alt="Dokumentasi {{ $index }}" class="w-full h-full object-cover z-0" loading="lazy" />
            </div>
          </div>
        @endfor
      </div>
      
      <!-- Set 2 for infinite loop -->
      <div class="flex gap-8 md:gap-16 shrink-0 pr-4 md:pr-6">
        @for($index = 1; $index <= 6; $index++)
          <div class="w-[85vw] sm:w-[45vw] md:w-[35vw] max-w-md shrink-0 aspect-[4/3] bg-muted rounded-2xl border border-border shadow-[0_4px_10px_rgba(0,0,0,0.02)] overflow-hidden relative group/card cursor-pointer">
            <div class="w-full h-full flex items-center justify-center transform transition-transform duration-700 ease-[cubic-bezier(0.25,1,0.5,1)] group-hover/card:scale-110">
               <img src="{{ asset('landing/dok-' . $index . '.jpg') }}" alt="Dokumentasi {{ $index }}" class="w-full h-full object-cover z-0" loading="lazy" />
            </div>
          </div>
        @endfor
      </div>
    </div>
  </div>

  <style>
    @keyframes gallery-marquee {
      0% { transform: translate3d(0, 0, 0); }
      100% { transform: translate3d(-50%, 0, 0); }
    }
    .animate-gallery-marquee {
      animation: gallery-marquee 40s linear infinite;
      will-change: transform;
    }
  </style>
</section>
