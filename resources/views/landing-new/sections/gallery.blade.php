<section id="dokumentasi" class="py-16 md:py-24 lg:py-32 bg-gradient-to-br from-[#FAFAFA] via-white to-secondary/50 overflow-hidden border-y border-primary/10 relative">
  <div class="w-full px-6 md:px-12 lg:px-24 xl:px-32 2xl:px-48 mb-10 md:mb-12 flex flex-col md:flex-row items-end justify-between gap-6 md:gap-8">
    <div data-motion="fade-up" class="flex-1">
      <div class="flex flex-col gap-8 md:gap-16 text-left items-start">
        <h2 class="text-3xl md:text-4xl lg:text-4xl xl:text-4xl 2xl:text-5xl font-extrabold text-foreground leading-[1.2] tracking-tight relative after:absolute after:-bottom-3 after:left-0 after:h-1 after:w-16 after:rounded-full after:bg-gradient-to-r after:from-primary after:to-accent">
          Bukti Nyata di Lapangan
        </h2>
        <p class="text-base md:text-lg xl:text-base 2xl:text-base text-muted-foreground max-w-4xl leading-relaxed">
          Momen implementasi dan pendampingan audit bersama klien B2B kami dari berbagai industri.
        </p>
      </div>
    </div>
  </div>

  <div class="w-full relative group" data-motion="fade-up" data-motion-delay="100">
    <!-- Gradient Fade Masks -->
    <div class="absolute left-0 top-0 bottom-0 w-[10vw] max-w-[100px] bg-gradient-to-r from-white to-transparent z-10 pointer-events-none"></div>
    <div class="absolute right-0 top-0 bottom-0 w-[10vw] max-w-[100px] bg-gradient-to-l from-white to-transparent z-10 pointer-events-none"></div>

    <div data-motion-marquee="40" aria-label="Galeri dokumentasi berjalan otomatis" class="flex w-max pb-8 pt-4">
      <!-- Set 1 -->
      <div data-motion-marquee-group class="flex gap-8 md:gap-16 shrink-0 pr-8 md:pr-16">
        @foreach($landingContent['gallery_images'] as $image)
          <div
            x-data="{ imageLoaded: false }"
            x-init="$nextTick(() => { if ($refs.galleryImage.complete) imageLoaded = true })"
            class="w-[85vw] sm:w-[45vw] md:w-[35vw] max-w-md shrink-0 aspect-[4/3] bg-muted rounded-xl border border-white shadow-[0_18px_40px_-26px_rgba(91,33,182,0.55)] overflow-hidden relative group/card cursor-pointer transition-all duration-500 hover:-translate-y-2 hover:shadow-[0_22px_46px_-24px_rgba(91,33,182,0.7)]"
          >
            <div
              x-show="!imageLoaded"
              data-motion-skeleton
              class="absolute inset-0 z-10 overflow-hidden bg-gradient-to-br from-secondary via-white to-primary/10"
              aria-hidden="true"
            >
              <div class="absolute inset-y-0 -left-1/2 w-1/2 skew-x-[-18deg] bg-gradient-to-r from-transparent via-white/80 to-transparent"></div>
              <div class="absolute inset-0 flex items-center justify-center">
                <x-heroicon-o-photo class="size-12 text-primary/20" />
              </div>
            </div>
            <div class="w-full h-full flex items-center justify-center transform transition-transform duration-700 ease-[cubic-bezier(0.25,1,0.5,1)] group-hover/card:scale-110">
               <img
                 x-ref="galleryImage"
                 x-on:load="imageLoaded = true"
                 x-on:error="imageLoaded = true"
                 x-bind:class="imageLoaded ? 'opacity-100' : 'opacity-0'"
                 src="{{ $image['url'] }}"
                 alt="{{ $image['alt'] }}"
                 class="w-full h-full object-cover z-0 transition-opacity duration-500"
                 loading="lazy"
               />
            </div>
          </div>
        @endforeach
      </div>
      
      <!-- Set 2 for infinite loop -->
      <div aria-hidden="true" class="flex gap-8 md:gap-16 shrink-0 pr-8 md:pr-16">
        @foreach($landingContent['gallery_images'] as $image)
          <div
            x-data="{ imageLoaded: false }"
            x-init="$nextTick(() => { if ($refs.galleryImage.complete) imageLoaded = true })"
            class="w-[85vw] sm:w-[45vw] md:w-[35vw] max-w-md shrink-0 aspect-[4/3] bg-muted rounded-xl border border-white shadow-[0_18px_40px_-26px_rgba(91,33,182,0.55)] overflow-hidden relative group/card cursor-pointer transition-all duration-500 hover:-translate-y-2 hover:shadow-[0_22px_46px_-24px_rgba(91,33,182,0.7)]"
          >
            <div
              x-show="!imageLoaded"
              data-motion-skeleton
              class="absolute inset-0 z-10 overflow-hidden bg-gradient-to-br from-secondary via-white to-primary/10"
              aria-hidden="true"
            >
              <div class="absolute inset-y-0 -left-1/2 w-1/2 skew-x-[-18deg] bg-gradient-to-r from-transparent via-white/80 to-transparent"></div>
              <div class="absolute inset-0 flex items-center justify-center">
                <x-heroicon-o-photo class="size-12 text-primary/20" />
              </div>
            </div>
            <div class="w-full h-full flex items-center justify-center transform transition-transform duration-700 ease-[cubic-bezier(0.25,1,0.5,1)] group-hover/card:scale-110">
               <img
                 x-ref="galleryImage"
                 x-on:load="imageLoaded = true"
                 x-on:error="imageLoaded = true"
                 x-bind:class="imageLoaded ? 'opacity-100' : 'opacity-0'"
                 src="{{ $image['url'] }}"
                 alt="{{ $image['alt'] }}"
                 class="w-full h-full object-cover z-0 transition-opacity duration-500"
                 loading="lazy"
               />
            </div>
          </div>
        @endforeach
      </div>
    </div>
  </div>

</section>
