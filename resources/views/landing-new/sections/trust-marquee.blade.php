@if($landingContent['client_logos'] !== [])
<section class="py-8 md:py-14 bg-white border-y border-primary/10 overflow-hidden relative shadow-[0_12px_35px_-32px_rgba(91,33,182,0.5)]">
  <div class="w-full px-6 md:px-12 lg:px-24 xl:px-32 2xl:px-48 mb-6 md:mb-8">
    <div data-motion="fade-in">
      <p class="text-center text-xs md:text-sm xl:text-base 2xl:text-base xl:text-base 2xl:text-base font-bold text-primary/70 uppercase tracking-[0.2em]">
        Dipercaya oleh berbagai industri:
      </p>
    </div>
  </div>

  <div class="relative flex overflow-x-hidden group">
    <!-- Gradient Fade Masks -->
    <div class="absolute left-0 top-0 bottom-0 w-[15vw] bg-gradient-to-r from-white to-transparent z-10 pointer-events-none"></div>
    <div class="absolute right-0 top-0 bottom-0 w-[15vw] bg-gradient-to-l from-white to-transparent z-10 pointer-events-none"></div>
    
    <div data-motion-marquee="30" class="animate-marquee whitespace-nowrap flex items-center gap-8 md:gap-16 py-4">
      <!-- First set of logos -->
      @foreach($landingContent['client_logos'] as $logo)
        <div class="flex items-center justify-center w-24 md:w-32 h-14 grayscale opacity-50 hover:grayscale-0 hover:opacity-100 hover:scale-110 transition-all duration-300 ease-out cursor-pointer">
          <img src="{{ $logo['url'] }}" alt="{{ $logo['alt'] }}" class="h-full w-full object-contain" loading="lazy" />
        </div>
      @endforeach
      <!-- Duplicate set for seamless loop -->
      @foreach($landingContent['client_logos'] as $logo)
        <div class="flex items-center justify-center w-24 md:w-32 h-14 grayscale opacity-50 hover:grayscale-0 hover:opacity-100 hover:scale-110 transition-all duration-300 ease-out cursor-pointer">
          <img src="{{ $logo['url'] }}" alt="{{ $logo['alt'] }}" class="h-full w-full object-contain" loading="lazy" />
        </div>
      @endforeach
    </div>
  </div>
  
</section>
@endif
