# UI - Landing Page

## Status Versi

- Landing page aktif berada di `resources/views/landing-new` dan route `/` menggunakan versi ini.
- Snapshot kode landing page aktif disimpan tanpa perubahan di `resources/views/landing-old`.
- Snapshot layout, stylesheet, dan aset publik masing-masing disimpan di `resources/views/layouts/landing-old.blade.php`, `resources/css/landing-old.css`, dan `public/landing-old`.
- Landing page baru dikembangkan terpisah dan tidak boleh mengubah snapshot `landing-old`.

## Stack Landing Page Baru

- Tailwind CSS untuk layout responsif dan styling.
- daisyUI untuk komponen siap pakai. Implementasi aktif memakai komponen navbar, button, card, dan badge tanpa mengubah rupa landing page acuan.
- Alpine.js untuk interaksi ringan seperti mobile menu, dropdown, accordion, dan modal.
- Motion untuk reveal saat scroll, marquee logo/galeri, dan pulse tombol WhatsApp.
- AOS dan animasi `@keyframes` CSS tidak digunakan pada landing page baru.

## Kontrak Paritas

- Struktur visual, urutan bagian, dan seluruh teks mengikuti landing page yang disimpan pada `landing-old`.
- Pembangunan ulang hanya mengganti fondasi frontend ke Tailwind CSS, daisyUI, Motion, dan Alpine.js.
- Integrasi backend tetap melalui Laravel 13 dan `LandingPageContentService`.

## Fondasi File

```text
resources/views/layouts/landing-new.blade.php
resources/views/landing-new/
resources/css/landing-new.css
resources/js/landing-new.js
```

Route `/` menggunakan `landing-new.welcome`. Route `/klien` tetap memakai halaman klien yang sudah ada dan membaca logo serta hero dari sumber konten yang sama.

## Integrasi Konten

Landing baru menggunakan `LandingPageContentService` yang sama untuk membaca logo halaman depan, hero, logo klien, dan galeri dari System Preference. Data Client tersertifikasi tetap berasal dari relasi Certificate, Project, dan Client.

## Brand

Tema daisyUI `phc` mengikuti `14-brand-guideline.md`: latar terang, primary ungu, secondary emas, heading Poppins, dan body Inter. Dark mode tidak digunakan.

Inter dan Poppins disimpan sebagai aset lokal melalui Fontsource dan dibundel oleh Vite. Landing page tidak mengambil stylesheet atau font dari Google Fonts. Inter menggunakan variable weight, sedangkan Poppins hanya memuat bobot 600, 700, dan 800 yang digunakan oleh heading.

## Cache Konten Publik

`LandingPageContentService` menyimpan logo, hero, logo klien, dan galeri dalam cache selama satu jam agar halaman publik tidak membaca database dan Media Library pada setiap request. Cache dibersihkan langsung setelah perubahan efektif disimpan melalui halaman Preferensi Sistem sehingga pengunjung menerima konten terbaru tanpa menunggu TTL berakhir.
