<div x-data="{ isVisible: false }" @scroll.window="isVisible = window.scrollY > 300">
    <a
      href="https://wa.me/6287877951615"
      target="_blank"
      rel="noopener noreferrer"
      aria-label="Konsultasi via WhatsApp"
      :class="isVisible ? 'translate-y-0 opacity-100' : 'translate-y-20 opacity-0 pointer-events-none'"
      class="fixed bottom-6 right-6 md:bottom-8 md:right-8 z-[9999] bg-[#25D366] text-white w-14 h-14 md:w-16 md:h-16 rounded-full flex items-center justify-center shadow-[0_10px_25px_rgba(37,211,102,0.5)] transition-all duration-500 hover:scale-110"
    >
      <div class="absolute inset-0 rounded-full animate-ping bg-[#25D366] opacity-20" style="animation-duration: 3s"></div>
      <svg 
        xmlns="http://www.w3.org/2000/svg" 
        fill="currentColor" 
        viewBox="0 0 24 24" 
        class="w-8 h-8 md:w-9 md:h-9 relative z-10"
      >
        <path d="M12.031 0C5.385 0 0 5.386 0 12.031c0 2.12.553 4.195 1.602 6.01L.223 23.363l5.485-1.44a11.96 11.96 0 006.323 1.8c6.645 0 12.03-5.386 12.03-12.032S18.676 0 12.031 0zm0 21.691c-1.787 0-3.535-.48-5.07-1.389l-.364-.216-3.766.988.995-3.666-.237-.377A9.973 9.973 0 012.025 12.03C2.025 6.51 6.51 2.025 12.031 2.025c5.521 0 10.005 4.485 10.005 10.006 0 5.52-4.484 10.005-10.005 10.005zM16.592 13.9c-.25-.125-1.482-.732-1.712-.816-.23-.083-.398-.125-.565.125-.167.25-.648.816-.794.983-.146.166-.293.187-.542.062-1.396-.704-2.456-1.31-3.413-3.033-.146-.25.148-.235.626-.957.125-.187.062-.354 0-.48-.063-.125-.565-1.363-.775-1.868-.204-.492-.41-.424-.565-.432-.146-.008-.314-.008-.48-.008-.167 0-.44.062-.67.312-.23.25-.879.858-.879 2.092 0 1.233.9 2.425 1.025 2.592.125.167 1.767 2.698 4.28 3.782 1.482.639 2.025.68 2.756.57.828-.124 1.482-.607 1.691-1.196.208-.588.208-1.092.146-1.196-.062-.104-.23-.166-.48-.291z"/>
      </svg>
    </a>
</div>
