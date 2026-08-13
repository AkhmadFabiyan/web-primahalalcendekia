<section class="py-8 md:py-16 bg-white border-y border-border/50 overflow-hidden relative">
  <div class="w-full px-6 md:px-12 lg:px-24 xl:px-32 2xl:px-48 mb-6 md:mb-8">
    <div data-aos="fade-in">
      <p class="text-center text-xs md:text-sm xl:text-base 2xl:text-base xl:text-base 2xl:text-base font-semibold text-muted-foreground uppercase tracking-widest">
        Dipercaya oleh berbagai industri:
      </p>
    </div>
  </div>

  <div class="relative flex overflow-x-hidden group">
    <!-- Gradient Fade Masks -->
    <div class="absolute left-0 top-0 bottom-0 w-[15vw] bg-gradient-to-r from-white to-transparent z-10 pointer-events-none"></div>
    <div class="absolute right-0 top-0 bottom-0 w-[15vw] bg-gradient-to-l from-white to-transparent z-10 pointer-events-none"></div>
    
    <div class="animate-marquee whitespace-nowrap flex items-center gap-8 md:gap-16 py-4 group-hover:[animation-play-state:paused]">
      <!-- First set of logos -->
      @for($i = 1; $i <= 6; $i++)
        <div class="flex items-center justify-center w-24 md:w-32 h-12 grayscale opacity-40 hover:grayscale-0 hover:opacity-100 hover:scale-105 transition-all duration-300 ease-out cursor-pointer">
          <div class="text-xl md:text-2xl xl:text-3xl 2xl:text-4xl font-bold text-muted-foreground/50 transition-colors duration-300">LOGO {{ $i }}</div>
        </div>
      @endfor
      <!-- Duplicate set for seamless loop -->
      @for($i = 1; $i <= 6; $i++)
        <div class="flex items-center justify-center w-24 md:w-32 h-12 grayscale opacity-40 hover:grayscale-0 hover:opacity-100 hover:scale-105 transition-all duration-300 ease-out cursor-pointer">
          <div class="text-xl md:text-2xl xl:text-3xl 2xl:text-4xl font-bold text-muted-foreground/50 transition-colors duration-300">LOGO {{ $i }}</div>
        </div>
      @endfor
    </div>
  </div>
  
  <style>
    @keyframes marquee {
      0% { transform: translate3d(0, 0, 0); }
      100% { transform: translate3d(-50%, 0, 0); }
    }
    .animate-marquee {
      animation: marquee 30s linear infinite;
      width: max-content;
      will-change: transform;
    }
  </style>
</section>
