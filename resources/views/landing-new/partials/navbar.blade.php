<header
  x-data="{ isScrolled: false, isMobileMenuOpen: false, activeSection: 'beranda' }"
  @scroll.window="isScrolled = window.scrollY > 10"
  x-init="
    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            activeSection = entry.target.id;
          }
        });
      },
      { rootMargin: '-20% 0px -79% 0px' }
    );
    ['beranda', 'masalah', 'layanan', 'proses', 'faq'].forEach((id) => {
      const el = document.getElementById(id);
      if (el) observer.observe(el);
    });
  "
  :class="isScrolled ? 'shadow-md py-3' : 'shadow-sm py-4'"
  class="fixed top-0 left-0 right-0 z-50 bg-white/90 backdrop-blur-xl border-b border-primary/10 transition-all duration-300"
>
  <div class="w-full px-6 md:px-12 lg:px-24 xl:px-32 2xl:px-48">
    <div class="navbar min-h-0 p-0 flex items-center justify-between">
      
      <!-- Brand -->
      <a href="/#beranda" class="flex items-center gap-2 group z-50">
        <img src="{{ $landingContent['application_logo_url'] ?? asset('landing/logo.png') }}" alt="Prima Halal Cendekia Logo" class="w-8 h-8 md:w-10 md:h-10 lg:w-8 lg:h-8 xl:w-10 xl:h-10 object-contain" />
        <span class="text-lg md:text-xl lg:text-lg xl:text-base 2xl:text-base font-extrabold text-foreground tracking-tight">
          Prima Halal Cendekia<span class="text-primary">.</span>
        </span>
      </a>

      <!-- Desktop Nav -->
      <nav class="hidden lg:flex items-center gap-4 xl:gap-6 2xl:gap-8">
        @php
          $navLinks = [
            ['name' => 'Beranda', 'href' => '/#beranda', 'id' => 'beranda'],
            ['name' => 'Masalah', 'href' => '/#masalah', 'id' => 'masalah'],
            ['name' => 'Layanan', 'href' => '/#layanan', 'id' => 'layanan'],
            ['name' => 'Proses', 'href' => '/#proses', 'id' => 'proses'],
            ['name' => 'Klien', 'href' => '/klien', 'id' => 'klien'],
            ['name' => 'FAQ', 'href' => '/#faq', 'id' => 'faq'],
          ];
        @endphp

        @foreach($navLinks as $link)
          <a
            href="{{ $link['href'] }}"
            class="text-sm xl:text-base 2xl:text-base font-bold transition-colors hover:text-primary relative group"
            x-bind:class="activeSection === '{{ $link['id'] }}' ? 'text-primary' : 'text-muted-foreground'"
          >
            {{ $link['name'] }}
            <span 
              class="absolute -bottom-1 left-0 h-0.5 bg-primary transition-all duration-300"
              x-bind:class="activeSection === '{{ $link['id'] }}' ? 'w-full' : 'w-0 group-hover:w-full'"
            ></span>
          </a>
        @endforeach
      </nav>

      <!-- CTA Button -->
      <div class="hidden lg:flex items-center gap-4">
        <a href="/dashboard">
          <button class="btn min-h-0 border-0 bg-gradient-to-r from-primary to-[#A855F7] text-primary-foreground hover:brightness-110 h-9 lg:h-10 xl:h-11 2xl:h-12 px-4 lg:px-5 xl:px-6 inline-flex items-center justify-center whitespace-nowrap rounded-lg text-sm lg:text-sm xl:text-base 2xl:text-base font-bold shadow-[0_10px_24px_-12px_rgba(109,40,217,0.8)] transition-all hover:-translate-y-0.5">
            Masuk Dashboard
          </button>
        </a>
      </div>

      <!-- Mobile Menu Toggle -->
      <button
        class="lg:hidden p-2 -mr-2 text-foreground hover:bg-black/5 rounded-md transition-colors z-50 relative"
        @click.stop="isMobileMenuOpen = !isMobileMenuOpen"
        aria-label="Toggle Menu"
      >
        <div x-show="!isMobileMenuOpen">
          <x-heroicon-o-bars-3 class="size-6" />
        </div>
        <div x-show="isMobileMenuOpen" style="display: none;">
          <x-heroicon-o-x-mark class="size-6" />
        </div>
      </button>
    </div>
  </div>

  <!-- Mobile Nav Drawer -->
  <div
    x-show="isMobileMenuOpen"
    x-transition:enter="transition ease-out duration-200"
    x-transition:enter-start="opacity-0 -translate-y-4"
    x-transition:enter-end="opacity-100 translate-y-0"
    x-transition:leave="transition ease-in duration-200"
    x-transition:leave-start="opacity-100 translate-y-0"
    x-transition:leave-end="opacity-0 -translate-y-4"
    class="absolute top-full left-0 w-full bg-white/95 backdrop-blur-xl border-b border-primary/10 shadow-lg lg:hidden"
    @click.outside="isMobileMenuOpen = false"
    style="display: none;"
  >
    <div class="w-full px-6 py-6 flex flex-col gap-4">
      <nav class="flex flex-col gap-2">
        @foreach($navLinks as $link)
          <a
            href="{{ $link['href'] }}"
            @click="isMobileMenuOpen = false"
            class="text-base md:text-lg font-bold px-4 py-3 rounded-lg transition-colors"
            x-bind:class="activeSection === '{{ $link['id'] }}' ? 'bg-primary/10 text-primary' : 'text-foreground hover:bg-muted'"
          >
            {{ $link['name'] }}
          </a>
        @endforeach
      </nav>
      <div class="mt-4 pt-4 border-t border-border/50 px-4">
        <a href="/dashboard" class="block w-full">
          <button class="btn min-h-0 border-0 bg-gradient-to-r from-primary to-[#A855F7] text-primary-foreground hover:brightness-110 w-full h-12 inline-flex items-center justify-center whitespace-nowrap rounded-lg text-base md:text-lg font-bold shadow-sm transition-all">
            Masuk Dashboard
          </button>
        </a>
      </div>
    </div>
  </div>
</header>
