<footer class="bg-gradient-to-br from-[#2D0D47] to-[#45146B] text-white pt-[clamp(4rem,8vw,5rem)] pb-[clamp(2rem,4vw,2rem)] border-t border-white/10 w-full relative overflow-hidden">
    <div class="w-full px-6 md:px-12 lg:px-24 xl:px-32 2xl:px-48">
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-6 md:gap-8 xl:gap-12 mb-8 md:mb-10">
        
        <!-- Brand & Socials -->
        <div class="lg:col-span-2">
          <div class="flex flex-col gap-[1rem]">
            <div class="flex items-center gap-[0.75rem]">
              <div class="bg-white p-1 rounded-[0.75rem]">
                <img src="{{ $landingContent['application_logo_url'] ?? asset('landing/logo.png') }}" alt="Prima Halal Cendekia Logo" width="40" height="40" class="w-[2.5rem] h-[2.5rem] object-contain" />
              </div>
              <div class="text-2xl md:text-3xl xl:text-4xl font-extrabold text-white leading-tight">
                Prima Halal<br/>Cendekia
              </div>
            </div>
            <p class="text-white/70 leading-relaxed max-w-sm text-sm md:text-base xl:text-base 2xl:text-base">
              Mitra tepercaya untuk layanan konsultasi dan pendampingan sertifikasi Halal, ISO, dan HACCP di Indonesia.
            </p>
            
            <div class="mt-[0.25rem]">
              <h3 class="text-sm md:text-base xl:text-base 2xl:text-base font-bold mb-3 text-white">Ikuti Kami</h3>
              <div class="flex flex-wrap items-center gap-3 text-white/70">
                <a href="https://instagram.com/primahalalcendekia" target="_blank" rel="noopener noreferrer" class="bg-white/5 hover:bg-accent hover:text-white p-[0.5rem] rounded-lg transition-colors" aria-label="Instagram">
                  <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                </a>
                <a href="https://facebook.com/primahalalcendekia" target="_blank" rel="noopener noreferrer" class="bg-white/5 hover:bg-accent hover:text-white p-[0.5rem] rounded-lg transition-colors" aria-label="Facebook">
                  <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.469h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.469h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </a>
                <a href="https://tiktok.com/@primahalalcendekia" target="_blank" rel="noopener noreferrer" class="bg-white/5 hover:bg-accent hover:text-white p-[0.5rem] rounded-lg transition-colors" aria-label="TikTok">
                  <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M12.525.02c1.31-.02 2.61-.01 3.91-.01.08 1.53.63 3.09 1.75 4.17 1.12 1.11 2.7 1.62 4.24 1.79v4.03c-1.44-.05-2.89-.35-4.2-.97-.57-.26-1.1-.59-1.62-.93-.01 2.92.01 5.84-.02 8.75-.08 2.22-1.15 4.39-2.92 5.69-1.78 1.3-4.14 1.52-6.14.77-2.02-.74-3.52-2.39-4.04-4.47-.52-2.09-.07-4.4 1.25-6.07 1.34-1.69 3.49-2.58 5.6-2.57v4.06c-1.39.06-2.73.91-3.23 2.19-.51 1.27-.12 2.81.93 3.65 1.05.85 2.61 1.02 3.84.42 1.25-.62 1.95-1.92 1.97-3.32.06-5.83.02-11.66.02-17.49z"/></svg>
                </a>
              </div>
            </div>
          </div>
        </div>
        
        <!-- Layanan -->
        <div class="lg:col-span-1">
          <h4 class="text-base md:text-lg xl:text-base 2xl:text-base font-bold mb-4 text-white">Layanan</h4>
          <ul class="flex flex-col gap-[0.5rem]">
            <li><a href="/#layanan" class="text-white/70 hover:text-accent transition-colors text-sm md:text-base xl:text-base 2xl:text-base">Sertifikasi Halal (SJH)</a></li>
            <li><a href="/#layanan" class="text-white/70 hover:text-accent transition-colors text-sm md:text-base xl:text-base 2xl:text-base">ISO 22000</a></li>
            <li><a href="/#layanan" class="text-white/70 hover:text-accent transition-colors text-sm md:text-base xl:text-base 2xl:text-base">ISO 45001</a></li>
            <li><a href="/#layanan" class="text-white/70 hover:text-accent transition-colors text-sm md:text-base xl:text-base 2xl:text-base">HACCP</a></li>
          </ul>
        </div>
        
        <!-- Navigasi -->
        <div class="lg:col-span-1">
          <h4 class="text-base md:text-lg xl:text-base 2xl:text-base font-bold mb-4 text-white">Navigasi</h4>
          <ul class="flex flex-col gap-[0.5rem]">
            <li><a href="/#beranda" class="text-white/70 hover:text-accent transition-colors text-sm md:text-base xl:text-base 2xl:text-base">Beranda</a></li>
            <li><a href="/#masalah" class="text-white/70 hover:text-accent transition-colors text-sm md:text-base xl:text-base 2xl:text-base">Masalah</a></li>
            <li><a href="/#layanan" class="text-white/70 hover:text-accent transition-colors text-sm md:text-base xl:text-base 2xl:text-base">Layanan</a></li>
            <li><a href="/#proses" class="text-white/70 hover:text-accent transition-colors text-sm md:text-base xl:text-base 2xl:text-base">Proses</a></li>
            <li><a href="/klien" class="text-white/70 hover:text-accent transition-colors text-sm md:text-base xl:text-base 2xl:text-base">Klien</a></li>
            <li><a href="/#faq" class="text-white/70 hover:text-accent transition-colors text-sm md:text-base xl:text-base 2xl:text-base">FAQ</a></li>
          </ul>
        </div>
        
        <!-- Kontak -->
        <div class="lg:col-span-2">
          <h4 class="text-base md:text-lg xl:text-base 2xl:text-base font-bold mb-4 text-white">Kontak</h4>
          <ul class="flex flex-col gap-[0.75rem]">
            <li class="flex items-start gap-[0.75rem]">
              <x-heroicon-o-map-pin class="w-5 h-5 text-accent shrink-0 mt-[0.125rem]" />
              <span class="text-white/70 leading-relaxed text-sm md:text-base xl:text-base 2xl:text-base">
                Jl. Menganti Babatan 2C No. 6<br />
                Babatan, Wiyung<br />
                Surabaya
              </span>
            </li>
            <li class="flex items-center gap-[0.75rem]">
              <x-heroicon-o-phone class="w-5 h-5 text-accent shrink-0" />
              <span class="text-white/70 text-sm md:text-base xl:text-base 2xl:text-base">087 877 951615</span>
            </li>
            <li class="flex items-center gap-[0.75rem]">
              <x-heroicon-o-envelope class="w-5 h-5 text-accent shrink-0" />
              <span class="text-white/70 text-sm md:text-base xl:text-base 2xl:text-base break-all">primahalalcendekia@gmail.com</span>
            </li>
          </ul>
        </div>
        
      </div>
      
      <div>
        <div class="border-t border-white/10 pt-[2rem] mt-8 flex flex-col md:flex-row items-center justify-between gap-[1rem]">
          <p class="text-white/50 text-sm xl:text-base 2xl:text-base text-center md:text-left w-full">
            &copy; {{ date('Y') }} Prima Halal Cendekia. Hak cipta dilindungi.
          </p>
        </div>
      </div>
    </div>
</footer>
