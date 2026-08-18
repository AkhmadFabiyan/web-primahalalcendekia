<section class="py-16 md:py-24 lg:py-32 bg-white min-h-[30rem] relative">
  <div class="w-full px-6 md:px-12 lg:px-24 xl:px-32 2xl:px-48">
    <div data-motion="fade-up" class="mb-10 md:mb-12">
      <div class="flex flex-col gap-8 md:gap-16 text-center mx-auto items-center">
        <h2 class="text-3xl md:text-4xl lg:text-4xl xl:text-4xl 2xl:text-5xl font-extrabold text-foreground leading-[1.2] tracking-tight">
          Daftar Klien Tersertifikasi
        </h2>
        <p class="text-base md:text-lg xl:text-base 2xl:text-base text-muted-foreground max-w-4xl leading-relaxed">
          Cari data klien dan nomor ID sertifikasi halal yang telah kami bantu proses penerbitannya.
        </p>
      </div>
    </div>

    <div data-motion="fade-up" data-motion-delay="100">
      <div class="bg-white rounded-2xl border border-border shadow-[0_4px_25px_rgba(0,0,0,0.03)] overflow-hidden transition-all duration-300 hover:shadow-[0_8px_30px_rgba(0,0,0,0.06)]" 
           x-data="{ 
             searchQuery: '', 
             clients: {{ \Illuminate\Support\Js::from($certificates ?? []) }},
             get filteredClients() {
               if (this.searchQuery === '') return this.clients;
               const q = this.searchQuery.toLowerCase();
               return this.clients.filter(c => 
                 (c.nama && c.nama.toLowerCase().includes(q)) || 
                 (c.noHalal && c.noHalal.toLowerCase().includes(q)) || 
                 (c.bidang && c.bidang.toLowerCase().includes(q))
               );
             }
           }">
        <!-- Search Header -->
        <div class="p-5 md:p-6 border-b border-border/50 bg-muted/20 relative">
          <div class="relative max-w-md mx-auto sm:mx-0 group">
            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none transition-transform duration-300 group-focus-within:scale-110">
              <x-heroicon-o-magnifying-glass class="w-5 h-5 text-muted-foreground transition-colors duration-300 group-focus-within:text-primary" />
            </div>
            <input
              type="text"
              placeholder="Cari nama klien, ID Halal, atau bidang usaha..."
              class="flex w-full pl-12 h-14 rounded-xl border border-border/70 bg-white px-4 py-2 text-sm sm:text-base xl:text-base 2xl:text-base xl:text-base 2xl:text-base ring-offset-background transition-all duration-300 placeholder:text-muted-foreground focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-primary/30 focus-visible:border-primary disabled:cursor-not-allowed disabled:opacity-50"
              x-model="searchQuery"
            />
          </div>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto custom-scrollbar">
          <table class="w-full caption-bottom text-sm sm:text-base xl:text-base 2xl:text-base xl:text-base 2xl:text-base">
            <thead class="bg-muted/30">
              <tr class="border-b border-border/50 transition-colors">
                <th class="h-14 px-5 text-left align-middle text-muted-foreground w-20 font-bold text-center">No</th>
                <th class="h-14 px-5 text-left align-middle text-muted-foreground font-bold whitespace-nowrap">No ID Halal</th>
                <th class="h-14 px-5 text-left align-middle text-muted-foreground font-bold">Nama Klien / Yayasan</th>
                <th class="h-14 px-5 text-left align-middle text-muted-foreground font-bold">Bidang Usaha</th>
              </tr>
            </thead>
            <tbody class="[&_tr:last-child]:border-0">
              <template x-for="(client, index) in filteredClients" :key="client.id || index">
                <tr class="border-b border-border/30 transition-all duration-300 hover:bg-primary/5 cursor-default group/row">
                  <td class="text-center font-medium p-5 align-middle text-muted-foreground group-hover/row:text-primary transition-colors" x-text="index + 1"></td>
                  <td class="font-mono text-sm xl:text-base 2xl:text-base text-muted-foreground p-5 align-middle" x-text="client.noHalal"></td>
                  <td class="font-semibold text-foreground p-5 align-middle" x-text="client.nama"></td>
                  <td class="p-5 align-middle text-muted-foreground" x-text="client.bidang"></td>
                </tr>
              </template>
              <tr x-show="filteredClients.length === 0">
                <td colspan="4" class="p-8 align-middle h-40 text-center text-muted-foreground" x-text="searchQuery ? `Tidak ada data klien yang cocok dengan pencarian &quot;${searchQuery}&quot;` : 'Belum ada data klien yang tersertifikasi.'">
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
  <style>
    /* Custom Scrollbar for the table */
    .custom-scrollbar::-webkit-scrollbar {
      height: 0.375rem;
    }
    .custom-scrollbar::-webkit-scrollbar-track {
      background: rgba(0,0,0,0.02);
      border-radius: 0.25rem;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb {
      background: rgba(0,0,0,0.1);
      border-radius: 0.25rem;
    }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover {
      background: rgba(0,0,0,0.2);
    }
  </style>
</section>
