<section id="faq" class="py-16 md:py-24 lg:py-32 bg-white relative overflow-hidden">
  <div class="absolute -left-32 top-20 size-80 rounded-full bg-primary/5 blur-3xl pointer-events-none"></div>
  <div class="absolute -right-32 bottom-16 size-80 rounded-full bg-accent/10 blur-3xl pointer-events-none"></div>
  <div class="w-full px-6 md:px-12 lg:px-24 xl:px-32 2xl:px-48">
    <div data-motion="fade-up" class="mb-12 md:mb-20">
      <div class="flex flex-col gap-8 md:gap-16 text-center mx-auto items-center">
        <h2 class="landing-section-heading text-3xl md:text-4xl lg:text-4xl xl:text-4xl 2xl:text-5xl font-extrabold text-foreground leading-[1.2] tracking-tight">
          Pertanyaan yang Sering Diajukan
        </h2>
      </div>
    </div>

    @php
      $faqs = [
        [
          "q" => "Apakah saya harus punya dokumen SOP terlebih dahulu?",
          "a" => "Tidak perlu. Sebagian besar klien kami mulai dari nol. Tim ahli kami yang akan membantu menyusunkan seluruh SOP, manual, dan formulir kerja yang dibutuhkan sesuai standar nasional & internasional."
        ],
        [
          "q" => "Berapa lama proses pendampingan hingga sertifikat terbit?",
          "a" => "Sangat bergantung pada kondisi awal fasilitas bisnis Anda dan kelengkapan dasar. Namun, dengan metode fast-track kami, proses bisa ditekan menjadi jauh lebih cepat dibandingkan mengurus sendiri secara otodidak."
        ],
        [
          "q" => "Apakah ada jaminan kelulusan audit?",
          "a" => "Tentu. Kami melakukan simulasi audit (Pre-Audit) yang sangat ketat sebelum jadwal audit resmi. Jika Anda mengikuti seluruh panduan dari konsultan kami, kelulusan adalah sebuah kepastian."
        ],
        [
          "q" => "Untuk bisnis apa saja layanan ini cocok?",
          "a" => "Kami melayani berbagai skala dan jenis bisnis. Mulai dari UMKM, restoran, katering, manufaktur F&B, kosmetik, farmasi, hingga perusahaan logistik yang membutuhkan sertifikasi."
        ],
        [
          "q" => "Apakah data perusahaan saya aman?",
          "a" => "Sangat aman. Kami menandatangani Non-Disclosure Agreement (NDA) sebelum proyek dimulai. Kerahasiaan resep, data klien, dan strategi operasional Anda terjamin."
        ]
      ];
    @endphp

    <div class="max-w-4xl mx-auto flex flex-col gap-4" x-data="{ openIndex: 0 }">
      @foreach($faqs as $index => $faq)
        <div data-motion="fade-up" data-motion-delay="{{ 100 + ($index * 100) }}">
          <div 
            class="bg-white rounded-xl border overflow-hidden transition-all duration-300 ease-out"
            x-bind:class="openIndex === {{ $index }} ? 'border-primary/30 shadow-[0_16px_36px_-26px_rgba(109,40,217,0.75)] ring-1 ring-primary/15' : 'border-border hover:border-primary/20 hover:shadow-sm'"
          >
            <button
              @click="openIndex = openIndex === {{ $index }} ? null : {{ $index }}"
              class="w-full flex items-center justify-between p-5 md:p-6 text-left focus-visible:outline-none focus-visible:bg-muted/50 transition-colors"
              x-bind:aria-expanded="openIndex === {{ $index }}"
            >
              <span 
                class="text-base md:text-lg xl:text-base 2xl:text-base font-bold pr-8 transition-colors duration-300"
                x-bind:class="openIndex === {{ $index }} ? 'text-primary' : 'text-foreground'"
              >
                {{ $faq['q'] }}
              </span>
              <div 
                class="flex-shrink-0 rounded-full p-1 transition-all duration-500 ease-[cubic-bezier(0.25,1,0.5,1)]"
                x-bind:class="openIndex === {{ $index }} ? 'rotate-180 bg-primary text-primary-foreground' : 'bg-muted text-muted-foreground'"
              >
                <x-heroicon-s-chevron-down class="w-5 h-5" />
              </div>
            </button>
            
            <div 
              class="grid transition-all duration-500 ease-[cubic-bezier(0.25,1,0.5,1)]"
              x-bind:class="openIndex === {{ $index }} ? 'grid-rows-[1fr] opacity-100' : 'grid-rows-[0fr] opacity-0'"
            >
              <div class="overflow-hidden">
                <div class="p-5 md:p-6 pt-0 text-muted-foreground leading-relaxed text-base xl:text-base 2xl:text-base border-t border-border/50 mx-5 md:mx-6 mt-2">
                  {{ $faq['a'] }}
                </div>
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>
  </div>
</section>
