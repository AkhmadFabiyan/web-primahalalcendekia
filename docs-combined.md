========== D:\docs\00-glossary.md ==========
# 00. Glossary

## Tujuan

Dokumen ini berisi definisi seluruh istilah yang digunakan pada sistem Prima Halal Cendekia (PHC System).

Semua dokumentasi wajib menggunakan istilah yang ada pada dokumen ini.

Dilarang membuat istilah baru tanpa memperbarui glossary.

---

# Aturan Penamaan

- Gunakan satu istilah untuk satu konsep.
- Hindari sinonim pada dokumentasi.
- Nama tabel database, API, UI, dan kode program harus mengikuti glossary.
- Jika terdapat perubahan istilah, glossary menjadi dokumen pertama yang diperbarui.

Konvensi bahasa:

- Narasi bisnis dan label UI menggunakan istilah Indonesia: Klien, Pembayaran, Notifikasi, dan Pengguna.
- Nama entitas kode, tabel, endpoint, serta route menggunakan istilah Inggris: `Client`, `Payment`, `Notification`, `User`, `/clients`, `/payments`, dan `/notifications`.
- `Project` dan `Invoice` tetap digunakan pada narasi maupun kode karena merupakan istilah produk yang ditetapkan.

---

# Istilah Bisnis

## Lead

Calon klien yang belum menjadi Project.

Lead dibuat oleh Marketing.

Status Lead:

- Draft
- Deal
- Batal

Referensi:
- workflow/marketing.md

---

## Klien (Client)

Perusahaan, yayasan, atau pelaku usaha yang menggunakan layanan Prima Halal Cendekia.

Satu Klien memiliki tepat satu Project.

ID Klien dibuat otomatis ketika Lead berubah menjadi Deal dan menjadi identitas bisnis utama pada seluruh tampilan operasional.

User dengan Role Klien hanya mengakses data miliknya sendiri melalui `/dashboard`.

Referensi:
- database/clients.md

---

## Tipe Klien

Klasifikasi jalur masuk atau akuisisi Client ke PHC dan hubungan komersialnya. Tipe Klien tidak menunjukkan siapa yang memproses sertifikasi; seluruh proses operasional tetap dikerjakan oleh Prima Halal Cendekia (PHC).

| Kode | Label UI | Keterangan |
|---|---|---|
| `DIRECT` | Langsung | Client menghubungi dan bekerja sama dengan PHC tanpa perantara |
| `PARTNER` | Mitra | Client masuk ke PHC melalui Mitra/perantara dan menggunakan skema komersial Mitra |

Tipe Klien ditampilkan pada detail Client versi internal dan tidak dapat diubah setelah Invoice diterbitkan.

---

## Mitra (Partner)

Pihak perantara, agen, atau rekanan yang membawa atau menghubungkan Client kepada PHC. Dalam percakapan bisnis, pihak ini dapat disebut calo/perantara, tetapi label resmi pada sistem tetap **Mitra**.

Mitra bukan pelaksana proses sertifikasi. Entry, pendampingan, audit, administrasi BPJPH, dan proses operasional lainnya tetap ditangani oleh PHC sesuai Assignment internal.

Satu Mitra dapat berelasi dengan banyak Client, sedangkan satu Client bertipe Mitra hanya terhubung ke satu Mitra.

---

## Nominal Klien

Nilai yang digunakan untuk Invoice dengan penerima Client.

---

## Nominal Mitra

Nilai yang digunakan untuk Invoice dengan penerima Mitra.

Nominal Mitra hanya tersedia untuk Client bertipe Mitra. Selisih antara Nominal Klien dan Nominal Mitra tidak dicatat sebagai diskon.

---

## Project

Satu proses sertifikasi halal milik satu Klien.

Seluruh aktivitas sistem selalu terhubung ke Project.

Project tetap menggunakan UUID internal untuk kebutuhan relasi database, tetapi tidak memiliki Business ID yang ditampilkan kepada pengguna. Pada UI, API bisnis, pencarian, tugas, Invoice, dan laporan, Project dikenali melalui ID Klien.

Referensi:
- database/projects.md

---

## Jenis Pengurusan (Service Type)

Jenis pengurusan atau layanan utama yang dipilih oleh Klien.

Pilihan resmi:

| Kode | Label UI |
|---|---|
| `HALAL` | Halal |
| `HACCP` | HACCP |
| `ISO_22000` | ISO 22000 |
| `ISO_45001` | ISO 45001 |

---

## Jenis Paket (Package Type)

Kategori kecepatan pengurusan yang dijual kepada Klien.

Pilihan resmi:

| Kode | Label UI |
|---|---|
| `REGULAR` | Reguler |
| `EXPRESS` | Kilat |

Nominal pembayaran mengikuti kombinasi Jenis Pengurusan dan Jenis Paket.

---

## PIC

Person In Charge.

Orang yang menjadi kontak utama dari Klien.

---

## Tim Internal

Karyawan Prima Halal Cendekia yang menangani Project.

---

# Workflow

## Workflow A

Proses administrasi dokumen dan Entry SIHALAL.

Tahapan:

Admin
↓

Entry
↓

SPV Entry

---

## Workflow B

Proses pendampingan audit.

Tahapan:

Pendamping Auditor
↓

Auditor

---

## Paralel Workflow

Workflow A dan Workflow B berjalan secara bersamaan.

Tahap berikutnya hanya dapat dimulai apabila kedua workflow selesai.

---

# Dokumen

## Dokumen Wajib

Dokumen yang harus diunggah sebelum proses Entry SIHALAL.

Jenis dokumen wajib awal: NIB, KTP.M, KTP.P, DD, SO, PM, BAHAN, MENU, SH.A, SH.D, SH.T, dan SLHS.

Setiap jenis dokumen wajib dapat diunggah lebih dari satu file apabila diperlukan.

Daftar final dokumen wajib ditentukan oleh kebijakan perusahaan dan master Document Type.

---

## Dokumen Opsional

Dokumen tambahan yang dapat diunggah apabila diperlukan.

---

## Lampiran

Seluruh file yang berhubungan dengan Project.

Contoh:

- PDF
- Word
- Excel
- Gambar

---

# SIHALAL

## Akun SIHALAL

Email dan password akun SIHALAL milik Klien.

Digunakan oleh Tim Entry.

---

## Entry SIHALAL

Proses memasukkan data ke sistem SIHALAL.

Dilakukan di luar PHC System.

PHC System hanya mencatat progresnya.

---

# Audit

## Booking Audit

Proses penjadwalan audit.

Dilakukan oleh Pendamping Auditor.

---

## Temuan Audit

Catatan hasil audit.

Dapat berupa revisi maupun rekomendasi.

---

## LPH

Lembaga Pemeriksa Halal asal Auditor.

Pilihan resmi:

- Brawijaya
- Hidayatullah
- Mujahidin
- ESQ
- Baslan
- Walisongo
- Janeeta
- Almahyra

---

## Nama Auditor

Nama Auditor yang melakukan review atau pemeriksaan.

Auditor mengisi Nama Auditor dan LPH saat melakukan review audit.

---

## Revisi Audit

Perbaikan berdasarkan hasil audit.

---

# Sertifikat

## Nomor Sertifikat

Nomor resmi sertifikat halal.

Diinput setelah sertifikat diterbitkan.

---

## Sertifikat Halal

Dokumen resmi yang diterbitkan setelah proses selesai.

---

# Pembayaran

Pembayaran (Payment) adalah satu modul yang mencakup pengelolaan Invoice dan transaksi Payment. Invoice bukan modul terpisah.

## Invoice

Tagihan pembayaran yang diterbitkan oleh Finance.

Satu Project dapat memiliki banyak Invoice.

Pada Client bertipe Mitra, satu event penagihan komersial menghasilkan dua Invoice:

- Invoice Client
- Invoice Mitra

Kedua Invoice tetap merupakan satu transaksi bisnis karena terhubung ke Client dan Project yang sama.

---

## Termin

Satu tahapan pembayaran.

Contoh:

- DP
- Termin 2
- Pelunasan

Jumlah Termin tidak dibatasi.

---

## Pembayaran

Proses pelunasan Invoice.

Status pembayaran dapat berbeda dengan status Invoice.

---

## Invoice Aktivasi

Invoice pertama yang harus diverifikasi agar Project menjadi aktif.

---

## Invoice Negara

Tagihan resmi dari BPJPH yang diunggah oleh Admin Perusahaan.

---

## Pelunasan

Pembayaran terakhir dari Klien.

Tidak selalu merupakan Termin terakhir apabila terdapat skema pembayaran khusus.

---

# Status

## Status Utama

Status global Project.

Contoh:

Aktif

Selesai

---

## Status Modul

Status pada masing-masing divisi.

Contoh:

Entry

Audit

Finance

Dokumen

---

## Progress

Persentase penyelesaian Project.

Dihitung oleh sistem berdasarkan status modul.

---

# User

## Role

Hak akses pengguna dalam sistem.

Referensi:

03-role-permission.md

---

## User

Akun yang dapat masuk ke sistem.

Satu User hanya memiliki satu Role.

---

## Akun Klien

User dengan Role Klien yang digunakan untuk login ke PHC System.

Akun Klien bukan data Client. Data Client dibuat saat Lead Deal, sedangkan akun login dibuat kemudian oleh Super Admin melalui aksi **Buat Akun**.

Email dibuat otomatis dengan pola:

`{user}@primahalalcendekia.com`

---

# Sistem

## Dashboard

Halaman ringkasan kondisi sistem pada `/dashboard`.

- Staf internal selain Super Admin melihat Dashboard Progres Operasional organisasi.
- Super Admin melihat Dashboard Administrasi Sistem.
- Klien melihat portal read-only untuk datanya sendiri.

---

## Status Progress

Status perkembangan yang dipilih manual oleh role berwenang pada jalur Entry, Pendamping, atau Auditor.

Persentase progress bukan input manual. Sistem menurunkannya dari status resmi pada `07-status.md`.

---

## Timeline

Riwayat seluruh aktivitas pada Project.

Tidak dapat dihapus.

---

## Activity Log

Catatan seluruh perubahan data.

Digunakan untuk audit internal.

---

## Notifikasi

Pesan otomatis yang dikirim oleh sistem berdasarkan suatu kejadian.

---

## SLA

Batas waktu maksimal penyelesaian suatu tahapan.

---

# Identitas

## ID Klien

Identitas bisnis unik setiap Klien sekaligus Project tunggal miliknya.

Format:

PHC-HAL-YYYY-XXXX

Contoh:

PHC-HAL-2026-0001

`PHC-HAL` adalah prefix identitas Klien resmi yang digunakan sistem. Prefix ini tetap digunakan untuk seluruh Jenis Pengurusan.

ID Klien dibuat otomatis saat Lead berubah menjadi Deal, tidak dapat diisi manual, dan tidak berubah selama siklus hidup Klien.

---

## Nomor Invoice

Nomor unik Invoice.

Format:

INV/PHC/YYYY/XXXX-XX-A

Contoh:

INV/PHC/2026/0045-01-C

Invoice Client pertama milik Klien PHC-HAL-2026-0045. Suffix `P` digunakan untuk Invoice Partner.

---

# Referensi

- 01-business.md
- 02-workflow.md
- 03-role-permission.md
- 04-database.md
- 07-status.md

========== D:\docs\00-overview.md ==========
# 00. Overview

## Tujuan

Dokumen ini merupakan titik awal dokumentasi sistem Prima Halal Cendekia (PHC System).

Semua dokumen lain pada folder `/docs` mengacu pada dokumen ini sebagai referensi utama.

Dokumen ini tidak menjelaskan implementasi teknis secara detail, melainkan memberikan gambaran umum mengenai tujuan sistem, ruang lingkup, arsitektur dokumentasi, dan hubungan antar dokumen.

---

# Tentang Sistem

PHC System adalah aplikasi internal berbasis web yang digunakan untuk mengelola seluruh proses layanan pengurusan seperti Halal, HACCP, ISO 22000, dan ISO 45001 mulai dari prospek klien (Lead), administrasi, pembayaran, entry sistem eksternal bila diperlukan, audit, penerbitan sertifikat, hingga pelunasan.

Website ini bukan sekadar sistem pencatatan data, melainkan sistem operasional yang digunakan setiap divisi untuk menjalankan pekerjaannya.

---

# Tujuan Sistem

Sistem dibuat untuk:

- Mengelola seluruh data klien dalam satu platform.
- Mengurangi penggunaan spreadsheet manual.
- Mengontrol workflow antar divisi.
- Mencatat seluruh histori aktivitas.
- Mempermudah monitoring progress setiap proyek.
- Menjadi sumber data utama (Single Source of Truth).

---

# Konsep Utama

Sistem dibangun berdasarkan konsep berikut.

## 1. Project-Centric

Seluruh aktivitas operasional berpusat pada Project milik Klien.

Semua modul seperti pembayaran, dokumen, audit, entry, hingga sertifikat selalu terhubung dengan satu Project.

Setiap Client memiliki tepat satu Project. Project menggunakan UUID internal untuk relasi, sedangkan ID Client menjadi identitas bisnis utama yang ditampilkan kepada pengguna.

Referensi:
- database/projects.md

---

## 2. Workflow Driven

Setiap Project bergerak mengikuti workflow bisnis yang telah ditentukan.

Workflow dikontrol oleh status sistem.

Referensi:
- 02-workflow.md
- 07-status.md

---

## 3. Role Based Access

Setiap pengguna hanya dapat melihat dan mengakses fitur sesuai perannya.

Role Klien hanya mengakses `/dashboard` dan hanya melihat data yang berelasi dengan Client miliknya.

Referensi:

- 03-role-permission.md

---

## 4. Modular

Setiap fitur dipisahkan menjadi modul yang saling terhubung.

Contoh:

Lead
↓

Project
↓

Pembayaran

(Invoice + transaksi Payment)
↓

Dokumen
↓

Audit
↓

Sertifikat

---

# Arsitektur Dokumentasi

docs/

├── 00-overview.md

↓

├── 01-business.md

↓

├── 02-workflow.md

↓

├── 03-role-permission.md

↓

├── 04-database.md

↓

├── 05-api.md

↓

├── 06-routing.md

↓

├── dst...

Semakin besar nomor dokumen, semakin teknis pembahasannya.

---

# Prinsip Dokumentasi

Seluruh dokumentasi wajib mengikuti aturan berikut.

## Single Source of Truth

Setiap informasi hanya memiliki satu sumber resmi.

Contoh:

Role hanya dijelaskan pada:

03-role-permission.md

Status hanya dijelaskan pada:

07-status.md

Database hanya dijelaskan pada:

04-database.md

Dokumen lain cukup memberikan referensi.

---

## Tidak Ada Duplikasi

Dilarang menuliskan ulang informasi yang sudah dijelaskan pada dokumen lain.

Gunakan referensi.

Contoh:

"Lihat 04-database.md"

bukan menjelaskan ulang struktur tabel.

---

## Hubungan Antar Dokumen

Business
↓
Workflow
↓
Role
↓
Status
↓
Database
↓
API
↓
Routing
↓
UI

Semua dokumen mengikuti urutan tersebut.

---

# Struktur Folder

Lihat:

11-folder-structure.md

---

# Roadmap

Lihat:

13-roadmap.md

---

# Catatan

Dokumen ini adalah root document.

Seluruh AI Assistant, Developer, maupun Contributor wajib membaca dokumen ini sebelum membaca dokumen lainnya.


# Technology Stack

PHC System dibangun menggunakan teknologi berikut.

## Backend

- PHP 8.4.23
- Laravel 13.8.0
- MySQL / MariaDB
- Redis
- Queue
- Scheduler

## Admin Panel

- Filament 5.x

## Frontend

- Livewire 4.x
- Volt
- Alpine.js
- Tailwind CSS 4.1+
- Heroicons / Lucide

Komponen UI internal menggunakan Filament 5, Blade, Livewire, dan Volt. `shadcn/ui`, React, dan TypeScript SPA tidak digunakan.

## Realtime

- Laravel Reverb

## Storage

- Local Storage
- S3 Compatible Storage (Opsional)

## PDF

- DomPDF

## Excel

- Laravel Excel

## Media

- Spatie Media Library

## Permission

- Spatie Permission
- Filament Shield

## Activity Log

- Spatie Activity Log

## Backup

- Spatie Backup

## Health Monitoring

- Spatie Health

## Queue Monitor

- Laravel Queue Monitor

Seluruh library yang digunakan harus bersifat open-source dan memiliki komunitas aktif.

Seluruh implementasi wajib mengikuti Version Lock pada `start-here.md`. Kode atau dokumentasi Filament sebelum v5, fitur yang membutuhkan PHP di atas 8.4.23, dan compatibility layer PHP lama tidak boleh digunakan.

========== D:\docs\01-business.md ==========
# 01. Business

## Tujuan

Dokumen ini menjelaskan proses bisnis (Business Process) pada PHC System.

Dokumen ini hanya membahas proses bisnis tingkat tinggi dan tidak membahas implementasi teknis seperti database, API, routing, maupun UI.

---

# Referensi

Dokumen terkait:

- 00-overview.md
- 00-glossary.md
- 02-workflow.md
- 03-role-permission.md
- 07-status.md

---

# Gambaran Sistem

PHC System merupakan sistem operasional internal Prima Halal Cendekia yang digunakan untuk mengelola seluruh proses sertifikasi halal mulai dari Lead hingga Project selesai.

Seluruh aktivitas sistem berpusat pada Project.

Workflow dikontrol menggunakan status sistem sehingga setiap divisi mengetahui pekerjaan yang harus dilakukan tanpa perlu berkomunikasi secara manual.

---

# Tujuan Bisnis

PHC System dibuat untuk:

- Menyatukan seluruh data klien dalam satu sistem.
- Mengurangi penggunaan spreadsheet manual.
- Mengurangi human error.
- Mengontrol workflow antar divisi.
- Mempermudah monitoring progres Project.
- Menyediakan histori aktivitas yang lengkap.
- Mempermudah pembuatan laporan operasional.

---

# Aktor Bisnis

Sistem memiliki beberapa aktor utama.

| Aktor | Tanggung Jawab |
|--------|----------------|
| Marketing | Mencari Lead dan melakukan Deal |
| Finance | Mengelola Invoice dan Pembayaran |
| Admin | Administrasi dan monitoring operasional sesuai permission; bukan pengunggah dokumen perusahaan |
| Entry | Melakukan Entry SIHALAL |
| SPV Entry | Melakukan Review Entry |
| Pendamping Auditor | Menjadwalkan dan mendampingi Audit |
| Auditor | Memvalidasi hasil Audit |
| Admin Perusahaan | Upload dokumen perusahaan, input akun SIHALAL, Upload Invoice Negara, Upload Sertifikat, dan Input Nomor Sertifikat |
| Direktur | Monitoring |
| Klien | Melihat data dan progres Project miliknya melalui Dashboard |

Detail hak akses dijelaskan pada:

03-role-permission.md

---

# Siklus Bisnis

PHC System memiliki lima fase utama.

## 1. Akuisisi

Marketing membuat Lead.

Output:

Lead

↓

Deal

Referensi:

workflow/marketing.md

---

## 2. Aktivasi

Sistem membuat draft Invoice Aktivasi otomatis setelah Lead Deal. Finance memeriksa dan menerbitkannya.

Project belum dapat diproses sebelum pembayaran diverifikasi.

Output:

Project Aktif

Referensi:

workflow/finance.md

---

## 3. Operasional

Setelah Project aktif, sistem menjalankan dua workflow secara paralel.

Workflow A

- Administrasi
- Entry SIHALAL
- Review SPV

Workflow B

- Booking Audit
- Pendampingan Audit
- Review Auditor

Kedua workflow harus selesai sebelum melanjutkan ke tahap berikutnya.

Referensi:

02-workflow.md

---

## 4. Penyelesaian

Admin Perusahaan mengunggah Invoice Negara.

Finance melakukan proses pembayaran sesuai kebutuhan.

Setelah proses negara selesai:

- Upload Sertifikat
- Input Nomor Sertifikat

Referensi:

workflow/sertifikat.md

---

## 5. Penutupan

Finance menyelesaikan seluruh pembayaran.

Project diubah menjadi:

Selesai

---

# Workflow Paralel

PHC System menggunakan dua workflow utama.

Workflow A

Admin

↓

Entry

↓

SPV Entry

Workflow B

Pendamping Auditor

↓

Auditor

Kedua workflow berjalan secara bersamaan.

Tahapan berikutnya hanya dapat dimulai apabila kedua workflow telah berstatus Selesai.

---

# Model Pembayaran

Invoice dan Payment berada dalam satu modul Pembayaran.

Invoice merupakan tagihan, sedangkan Payment merupakan transaksi pembayaran terhadap tagihan tersebut. Keduanya tetap menggunakan entitas database terpisah agar histori dan rekonsiliasi terjaga.

PHC System tidak membatasi jumlah pembayaran.

Satu Project dapat memiliki:

- 1 Termin
- 2 Termin
- 3 Termin
- 4 Termin
- atau lebih

Setiap Termin menghasilkan satu Invoice.

Nominal setiap Invoice berasal dari data komersial Project dan diperiksa oleh Finance.

## Skema Klien Langsung

Client bertipe Langsung adalah Client yang menghubungi dan bekerja sama dengan PHC tanpa melalui Mitra/perantara.

Client bertipe Langsung menggunakan satu Nominal Klien dan satu Invoice untuk setiap event penagihan komersial. Seluruh proses sertifikasi tetap dikerjakan oleh staf PHC.

## Skema Klien Mitra

Client bertipe Mitra adalah Client yang masuk ke PHC melalui Mitra/perantara. Client tersebut terhubung ke satu Partner untuk kebutuhan sumber akuisisi dan hubungan komersial.

Mitra tidak mengambil alih pekerjaan sertifikasi. Seluruh proses dokumen, Entry, review SPV Entry, pendampingan, audit, administrasi BPJPH, Sertifikat, dan penutupan Project tetap dikerjakan oleh PHC.

Setiap event penagihan komersial menghasilkan:

- satu Invoice Client berdasarkan Nominal Klien
- satu Invoice Mitra berdasarkan Nominal Mitra

Kedua Invoice memiliki `project_id` dan ID Client yang sama. Pada KPI dan laporan, pasangan tersebut dihitung sebagai satu transaksi menggunakan Project sebagai transaction group.

Diskon tidak digunakan pada kedua Invoice dalam skema Mitra. Selisih nilai komersial dikelola melalui Nominal Mitra dan `discount_total` tetap nol.

Satu billing group Mitra dianggap lunas setelah Invoice Client dan Invoice Mitra sama-sama Lunas. Aktivasi dan penutupan Project menunggu seluruh Invoice wajib pada billing group terkait selesai.

Referensi:

database/invoices.md

database/payments.md

---

# Model Project

Satu Lead hanya dapat menghasilkan satu Client.

Satu Client memiliki tepat satu Project.

Seluruh aktivitas sistem selalu terhubung ke Project.

Project menjadi pusat relasi seluruh modul.

Project tidak memiliki Business ID yang ditampilkan. Seluruh tampilan operasional menggunakan ID Client yang dibuat otomatis saat Lead berubah menjadi Deal.

Contoh:

Project

↓

Pembayaran

(Invoice + Payment)

↓

Document

↓

Timeline

↓

Notification

↓

Activity Log

---

# Prinsip Bisnis

## Workflow Driven

Seluruh proses dikontrol oleh Workflow.

---

## Project Centric

Seluruh data terhubung dengan Project.

---

## Modular

Setiap divisi bekerja pada modul masing-masing.

---

## Role Based

Hak akses ditentukan berdasarkan Role.

---

## Activity Log

Seluruh perubahan data dicatat oleh sistem.

Data histori tidak boleh dihapus.

---

## Single Source of Truth

PHC System menjadi sumber data utama.

Spreadsheet, chat, atau dokumen lain bukan merupakan sumber data resmi.

---

# Batasan Sistem

PHC System tidak melakukan Entry SIHALAL secara langsung.

PHC System tidak menerbitkan Sertifikat Halal.

PHC System tidak terhubung langsung dengan sistem BPJPH.

PHC System hanya mengelola workflow, data, dan monitoring proses internal.

---

# Diagram Proses Bisnis

Lead

↓

Deal

↓

Invoice Aktivasi

↓

Pembayaran Diverifikasi

↓

Project Aktif

↓

━━━━━━━━━━━━━━━━━━━━━━

Workflow A

Admin

↓

Entry

↓

SPV

━━━━━━━━━━━━━━━━━━━━━━

||

━━━━━━━━━━━━━━━━━━━━━━

Workflow B

Pendamping

↓

Auditor

━━━━━━━━━━━━━━━━━━━━━━

↓

Invoice Negara

↓

Upload Sertifikat

↓

Pelunasan

↓

Project Selesai

---

# Dokumen Selanjutnya

Dokumen ini menjadi dasar bagi:

- 02-workflow.md
- 03-role-permission.md
- 04-database.md
- 05-api.md
- 06-routing.md

========== D:\docs\02-workflow.md ==========
# 02. Workflow

## Tujuan

Dokumen ini menjelaskan alur kerja (workflow) PHC System dari awal hingga akhir.

Dokumen ini hanya menjelaskan hubungan antar proses.

Detail setiap proses dijelaskan pada folder `/workflow`.

---

# Referensi

Dokumen terkait:

- 00-overview.md
- 00-glossary.md
- 01-business.md
- 03-role-permission.md
- 07-status.md

Workflow Detail:

- workflow/marketing.md
- workflow/finance.md
- workflow/admin.md
- workflow/entry.md
- workflow/spv-entry.md
- workflow/audit.md
- workflow/sertifikat.md
- workflow/pembayaran.md

---

# Gambaran Workflow

Seluruh aktivitas sistem selalu berpusat pada satu Project.

Setiap Project akan melewati beberapa fase hingga selesai.

Lead

↓

Deal

↓

ID Klien dan Project tunggal dibuat otomatis

↓

Invoice Aktivasi

↓

Verifikasi Pembayaran

↓

Project Aktif

↓

Workflow Paralel

↓

Invoice Negara

↓

Upload Sertifikat

↓

Pelunasan

↓

Project Selesai

---

# Tracker Progress Operasional

Selama Workflow paralel dan tahap pasca-audit, perkembangan satu Project dipantau melalui tiga tracker:

- Status Entry dan Progress Entry
- Status Pendamping dan Progress Pendamping
- Status Auditor dan Progress Auditor

Status dipilih manual melalui dropdown oleh role yang berwenang. Persentase tidak diinput dan selalu mengikuti mapping `07-status.md`. Ketiga tracker ditampilkan pada Dashboard Progres Operasional untuk seluruh staf internal selain Super Admin serta secara read-only pada Dashboard Klien.

Tracker tidak mengganti Status Project. Status Project tetap merupakan agregat bisnis, sedangkan tracker menunjukkan posisi pekerjaan masing-masing jalur.

---

# Workflow Level 1

Tahapan utama sistem terdiri dari delapan proses.

## 1. Lead

Role:

Marketing

Output:

Lead

Referensi:

workflow/marketing.md

---

## 2. Aktivasi

Role:

Finance

Output:

Project Aktif

Referensi:

workflow/finance.md

---

## 3. Workflow A

Role:

Admin Perusahaan

↓

Entry

↓

SPV Entry

Output:

Workflow A Selesai

Referensi:

workflow/admin.md

workflow/entry.md

workflow/spv-entry.md

---

## 4. Workflow B

Role:

Pendamping Auditor

↓

Auditor

Output:

Workflow B Selesai

Referensi:

workflow/audit.md

---

## 5. Sinkronisasi Workflow

Tahap selanjutnya hanya dapat dimulai apabila:

Workflow A = Selesai

DAN

Workflow B = Selesai

Apabila salah satu workflow masih berjalan, Project tetap berada pada status "Operasional".

---

## 6. Invoice Negara

Role:

Admin Perusahaan

Output:

Invoice Negara

Referensi:

workflow/sertifikat.md

---

## 7. Upload Sertifikat

Role:

Admin Perusahaan

Output:

Nomor Sertifikat

File Sertifikat

Referensi:

workflow/sertifikat.md

---

## 8. Pelunasan

Role:

Finance

Output:

Project Selesai

Referensi:

workflow/pembayaran.md

---

# Diagram Workflow

Lead

↓

Deal

↓

Invoice Aktivasi

↓

Pembayaran Diverifikasi

↓

━━━━━━━━━━━━━━━━━━━

Project Aktif

━━━━━━━━━━━━━━━━━━━

↓

┌─────────────────────┐

│                     │

▼                     ▼

Workflow A        Workflow B

│                     │

▼                     ▼

Admin              Pendamping

↓

Entry              Auditor

↓

SPV

│                     │

└──────────┬──────────┘

↓

Invoice Negara

↓

Upload Sertifikat

↓

Pelunasan

↓

Project Selesai

---

# Workflow Paralel

Workflow A dan Workflow B berjalan secara bersamaan.

Sistem tidak boleh mengizinkan proses berikutnya berjalan apabila salah satu workflow belum selesai.

Rule:

IF

Workflow A = Done

AND

Workflow B = Done

THEN

Enable Tahap Selanjutnya

ELSE

Lock Tahap Berikutnya

---

# Perpindahan Antar Role

Marketing

↓

Finance

↓

Admin

↓

Entry

↓

SPV Entry

↓

(Admin menunggu Workflow B)

↓

Pendamping Auditor

↓

Auditor

↓

Admin Perusahaan

↓

Finance

↓

Project Close

---

# Workflow Tidak Dapat Mundur

Project tidak dapat kembali ke tahap sebelumnya.

Yang dapat kembali hanyalah modul.

Contoh:

Workflow A

Entry

↓

SPV

↓

Revisi

↓

Entry

Project tetap berada pada fase Operasional.

---

# Workflow Revisi

Revisi hanya terjadi di dalam modul masing-masing.

Contoh:

Entry

↓

SPV

↓

Revisi

↓

Entry

atau

Pendamping

↓

Auditor

↓

Revisi

↓

Pendamping

Workflow utama tidak berubah.

---

# Trigger Workflow

Setiap perpindahan workflow dipicu oleh Action.

Contoh:

Lead Deal

↓

Generate Project

↓

Generate ID Klien

↓

Generate Draft Invoice Aktivasi

↓

Verifikasi Pembayaran

↓

Project Aktif

↓

Enable Workflow A

↓

Enable Workflow B

↓

Workflow Done

↓

Enable Sertifikat

---

# Status Workflow

Workflow menggunakan Status Modul.

Referensi:

07-status.md

---

# Hak Akses

Setiap workflow hanya dapat dijalankan oleh Role yang memiliki izin.

Referensi:

03-role-permission.md

---

# Activity Log

Setiap perubahan workflow wajib menghasilkan Activity Log.

Contoh:

Marketing membuat Lead

↓

Finance memeriksa dan menerbitkan Invoice

↓

Entry menyelesaikan SIHALAL

↓

SPV melakukan Approve

↓

Auditor melakukan Review

↓

Admin Perusahaan mengunggah Sertifikat

Referensi:

database/logs.md

---

# Notifikasi

Perubahan workflow dapat menghasilkan Notifikasi.

Contoh:

Lead Deal

↓

Notifikasi ke Finance

Invoice Dibayar

↓

Notifikasi ke Admin

Entry Selesai

↓

Notifikasi ke SPV

Audit Selesai

↓

Notifikasi ke Admin Perusahaan

Referensi:

08-notification.md

---

# Dokumen Selanjutnya

Workflow ini menjadi dasar bagi:

- 03-role-permission.md
- 04-database.md
- 05-api.md
- 06-routing.md

========== D:\docs\03-role-permission.md ==========
# 03. Role & Permission

## Tujuan

Dokumen ini mendefinisikan seluruh Role (Hak Akses) yang terdapat pada PHC System.

Seluruh proses otorisasi sistem harus mengacu pada dokumen ini.

Dokumen ini tidak menjelaskan alur kerja (workflow), tetapi hanya menjelaskan hak akses setiap Role.

---

# Referensi

Dokumen terkait:

- 00-overview.md
- 00-glossary.md
- 02-workflow.md
- 06-routing.md
- 07-status.md

---

# Prinsip Hak Akses

PHC System menggunakan Role Based Access Control (RBAC).

Setiap User memiliki tepat satu Role.

Hak akses ditentukan berdasarkan Role.

User hanya dapat melihat menu dan melakukan aksi yang diizinkan.

---

# Daftar Role

## Super Admin

Role dengan hak akses penuh.

### Tanggung Jawab

- Mengelola seluruh sistem
- Mengelola User
- Mengelola Role
- Mengelola Pengaturan
- Mengakses seluruh Project
- Membuat akun login Klien melalui aksi **Buat Akun**
- Melakukan override status progress dengan alasan wajib
- Menggunakan Dashboard Administrasi Sistem sebagai beranda

### Akses

✅ Semua Menu

---

## Direktur

Role monitoring.

### Tanggung Jawab

- Monitoring seluruh Project
- Monitoring Dashboard
- Melihat laporan

### Akses

Dashboard

Klien

Laporan

---

## Manager Operasional

Role pengawas operasional.

### Tanggung Jawab

- Monitoring seluruh proses
- Monitoring seluruh divisi
- Melihat seluruh Project

### Akses

Dashboard

Klien

Laporan

---

## Marketing

Role pencari klien.

### Tanggung Jawab

- Membuat Lead
- Mengubah Lead
- Mengubah Status Lead
- Deal / Batal

### Tidak Dapat

- Membuat Invoice
- Mengedit Project Aktif
- Mengubah Status Workflow

### Akses

Dashboard

Leads

Klien (Read Only)

---

## Finance

Role keuangan.

### Tanggung Jawab

- Memeriksa dan menerbitkan Invoice yang dibuat otomatis
- Verifikasi Pembayaran
- Mengelola Termin
- Mengelola Pelunasan

### Tidak Dapat

- Mengubah Dokumen
- Entry SIHALAL
- Audit

### Akses

Dashboard

Pembayaran (termasuk Invoice)

Klien

---

## Admin

Role administrasi Project.

### Tanggung Jawab

- Monitoring administrasi Project sesuai permission
- Melihat data dan Assignment Project
- Menjalankan tugas administrasi yang secara eksplisit diberikan oleh workflow

### Tidak Dapat

- Upload atau mengedit Dokumen Wajib perusahaan
- Input Akun SIHALAL
- Approve Entry
- Approve Audit

### Akses

Dashboard

Klien

---

## Entry

Role Entry SIHALAL.

### Tanggung Jawab

- Membaca Dokumen
- Entry SIHALAL
- Menandai Entry Selesai
- Mengubah Status Entry untuk Project yang ditugaskan

### Tidak Dapat

- Approve Entry
- Mengubah Invoice

### Akses

Dashboard

Tugas

Klien

---

## SPV Entry

Role reviewer Entry.

### Tanggung Jawab

- Review Entry
- Approve
- Revisi
- Mengoreksi Status Entry saat review

### Akses

Dashboard

Tugas

Klien

---

## Pendamping Auditor

Role pendamping lapangan.

### Tanggung Jawab

- Booking Audit
- Menentukan Pendamping
- Input Temuan
- Upload Lampiran Audit
- Mengubah Status Pendamping untuk Project yang ditugaskan

### Tidak Dapat

- Approve Audit

### Akses

Dashboard

Tugas

Klien

---

## Auditor

Role pemeriksa audit.

### Tanggung Jawab

- Review Audit
- Approve Audit
- Revisi Audit
- Mengubah Status Auditor sampai Laporan Audit Selesai

### Akses

Dashboard

Tugas

Klien

---

## Admin Perusahaan

Role administrasi dokumen perusahaan dan sertifikat. Role ini bukan Admin Sistem.

### Tanggung Jawab

- Upload Dokumen Wajib
- Upload Dokumen Opsional
- Edit Dokumen
- Input Akun SIHALAL
- Upload Invoice Negara
- Upload Sertifikat
- Input Nomor Sertifikat
- Mengubah milestone Auditor pasca-audit dari Menunggu Sidang Fatwa sampai Sertifikat Halal Terbit

### Tidak Dapat

- Mengubah Workflow A
- Melakukan Entry SIHALAL
- Approve Entry
- Approve Audit
- Mengubah hasil pemeriksaan Audit 0%–75%; hanya milestone pasca-audit 82%–100% yang dapat diperbarui

### Akses

Dashboard

Klien

Tugas

---

## Klien

Role eksternal.

### Tanggung Jawab

Melihat data miliknya sendiri melalui `/dashboard`.

### Dapat Melihat

- Detail Klien miliknya
- Project miliknya
- Status dan progress Project
- Tahap workflow yang boleh ditampilkan
- Dokumen miliknya yang ditandai dapat dilihat Klien
- Pembayaran miliknya (Invoice dan histori Payment)
- Sertifikat miliknya
- Timeline yang ditandai dapat dilihat Klien
- Notifikasi miliknya

### Tidak Dapat

- Mengubah data Project
- Melihat data Klien lain
- Mengakses route operasional selain `/dashboard`
- Mengirim `client_id` atau `project_id` untuk memperluas scope data

---

# Permission Matrix

| Modul | Super Admin | Direktur | Manager Operasional | Marketing | Finance | Admin | Entry | SPV Entry | Pendamping Auditor | Auditor | Admin Perusahaan | Klien |
|---------|:----------:|:--------:|:-------:|:---------:|:-------:|:-----:|:-----:|:---:|:-----------:|:-------:|:----------------:|:------:|
| Dashboard | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | ✅ | 👁 Data Sendiri |
| Leads | ✅ | 👁 | 👁 | CRUD | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Klien | CRUD | 👁 | 👁 | 👁 | 👁 | Edit | 👁 | 👁 | 👁 | 👁 | Edit | ❌ |
| Tugas | View/Update | 👁 | View/Update | ❌ | View/Update | View/Update | View/Update | View/Update | View/Update | View/Update | View/Update | ❌ |
| Pembayaran (Invoice & Payment) | View/Update | 👁 | 👁 | 👁 Invoice | View/Update | ❌ | ❌ | ❌ | ❌ | ❌ | 👁 Invoice | ❌ |
| Dokumen | CRUD | 👁 | 👁 | 👁 | 👁 | CRUD | 👁 | 👁 | Upload | 👁 | Upload/Edit | ❌ |
| Entry | CRUD | 👁 | 👁 | ❌ | ❌ | 👁 | Edit | Approve | ❌ | ❌ | ❌ | ❌ |
| Audit | CRUD | 👁 | 👁 | ❌ | ❌ | 👁 | ❌ | ❌ | Edit | Approve | ❌ | ❌ |
| Sertifikat | CRUD | 👁 | 👁 | 👁 | 👁 | 👁 | 👁 | 👁 | 👁 | 👁 | Upload | ❌ |
| User | CRUD | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |
| Setting | CRUD | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ | ❌ |

---

## Permission Status Progress

Matrix status progress berikut memperinci permission modul Entry/Audit di atas:

| Jalur | Super Admin | Entry | SPV Entry | Pendamping Auditor | Auditor | Admin Perusahaan | Internal Lain | Klien |
|---|---|---|---|---|---|---|---|---|
| Status Entry | Override | Update Assigned | Review/Update | View | View | View | View | View Own |
| Status Pendamping | Override | View | View | Update Assigned | View | View | View | View Own |
| Status Auditor 0%–75% | Override | View | View | View | Update Assigned | View | View | View Own |
| Status Auditor 82%–100% | Override | View | View | View | View | Update | View | View Own |

`Override` oleh Super Admin selalu meminta alasan. `View Own` pada Klien hanya berlaku melalui `/dashboard` dan tidak membuka endpoint perubahan.

---

# Permission Level

Hak akses menggunakan empat level.

| Permission | Keterangan |
|------------|------------|
| View | Hanya melihat |
| Create | Membuat data |
| Update | Mengubah data |
| Delete | Menghapus data |

CRUD merupakan gabungan seluruh permission di atas.

Tanda `❌` pada kolom Klien berarti route modul tidak dapat diakses. Data milik Klien yang relevan tetap ditampilkan secara read-only melalui Dashboard.

---

# Aturan Otorisasi

1. User harus Login.
2. User hanya memiliki satu Role.
3. Seluruh request API wajib melakukan pengecekan Role.
4. Menu, tombol, tab, action, shortcut, dan tautan disembunyikan apabila User tidak memiliki izin.
5. User tidak boleh melihat halaman penolakan akses. Apabila membuka route tanpa kewenangan secara langsung, sistem mengarahkan User ke halaman aman yang dapat diakses, dengan prioritas `/dashboard`.
6. Seluruh aksi penting dicatat pada Activity Log.
7. Role Klien hanya dapat mengakses `/dashboard`.
8. Query role Klien wajib dibatasi menggunakan `client_id` milik User yang sedang Login.
9. `client_id` dari query parameter, request body, atau URL tidak boleh digunakan untuk menentukan scope role Klien.
10. Seluruh staf internal dapat melihat detail Client beserta Project tunggalnya; aksi tetap mengikuti Role, Permission, dan Assignment.
11. Menu tugas wajib tersedia per jenis pekerjaan untuk Admin Perusahaan, Entry, SPV Entry, Auditor, Pendamping Auditor, dan Finance. Tugas yang selesai tetap tampil dengan status **Selesai**.
12. Data operasional tidak menyediakan Create generik, Bulk Action, atau Delete. Create manual hanya tersedia pada Leads; aksi **Buat Akun** merupakan aksi khusus Super Admin.
13. Penyembunyian UI bukan pengganti authorization. Policy, middleware, ownership scope, dan query scope tetap wajib diterapkan pada backend.
14. Seluruh staf internal dapat melihat Tipe Klien. Nominal Client, Nominal Mitra, dan Invoice Mitra mengikuti permission keuangan; Role Klien hanya melihat Invoice audience Client dan tidak dapat melihat data Mitra.
15. Seluruh staf internal selain Super Admin menggunakan Dashboard Progres Operasional yang sama; scope data adalah organisasi, sedangkan action tetap dibatasi Role, Permission, dan Assignment.
16. Super Admin menggunakan Dashboard Administrasi Sistem sebagai beranda dan dapat membuka halaman monitoring operasional dari menu Client atau Laporan.
17. Status Entry, Pendamping, dan Auditor dipilih manual oleh role pemilik jalur. Persentase diturunkan otomatis dari `07-status.md` dan tidak dapat dikirim sebagai input.
18. Status yang turun progress wajib memiliki alasan. Override Super Admin selalu wajib memiliki alasan.
19. Admin Perusahaan hanya dapat mengubah Status Auditor pada milestone 82%–100% sebagaimana didefinisikan pada `07-status.md`.

---

# Pembuatan Akun Login Klien

Data Client dan akun login Klien merupakan dua hal berbeda.

- Data Client dibuat otomatis ketika Lead berubah menjadi Deal.
- Akun login Klien hanya dibuat oleh Super Admin melalui tombol **Buat Akun** pada detail Client.
- Super Admin tidak mengisi form akun secara manual.
- Sistem mengambil nama, relasi `client_id`, dan data kontak dari Client.
- Sistem membuat email unik dengan pola `{user}@primahalalcendekia.com`.
- Nilai `{user}` dibuat otomatis dari identitas Client dan harus unik.
- Aksi bersifat idempotent: Client yang telah memiliki akun tidak boleh dibuatkan akun kedua melalui tombol yang sama.
- Aktivitas pembuatan akun wajib tercatat pada Activity Log.

---

# Perubahan Role

Perubahan Role hanya dapat dilakukan oleh Super Admin.

Perubahan Role harus tercatat pada Activity Log.

---

# Hubungan Dengan Workflow

Workflow tidak menentukan Role.

Role menjalankan Workflow.

Referensi:

02-workflow.md

---

# Hubungan Dengan Routing

Setiap Route memiliki daftar Role yang diperbolehkan.

Referensi:

06-routing.md

---

# Hubungan Dengan API

Setiap Endpoint API harus memiliki middleware authorization.

Referensi:

05-api.md

---

# Hubungan Dengan Database

Role disimpan pada tabel:

users

Referensi:

database/users.md

========== D:\docs\04-database.md ==========
# 04. Database

## Tujuan

Dokumen ini menjelaskan arsitektur database PHC System.

Dokumen ini hanya menjelaskan struktur besar database, hubungan antar entitas, serta prinsip penyimpanan data.

Struktur detail setiap tabel dijelaskan pada folder `/database`.

---

# Referensi

Dokumen terkait:

- 00-overview.md
- 00-glossary.md
- 01-business.md
- 02-workflow.md
- 03-role-permission.md

Detail tabel:

- database/users.md
- database/leads.md
- database/clients.md
- database/partners.md
- database/projects.md
- database/project-assignments.md
- database/workflows.md

---

# Kontrak Schema

File pada folder `database/` adalah kontrak schema implementasi. Daftar kolom, nullable, relasi, enum, default, constraint, dan index pada file entitas tersebut bersifat tertutup.

- Migration tidak boleh menambah kolom, tabel, enum, atau relasi hanya karena kebutuhan implementasi belum dijelaskan.
- Kolom teknis bawaan yang selalu diperlukan (`id`, `created_at`, dan `updated_at`) hanya digunakan bila tercantum pada kontrak entitas.
- File fisik dan metadata fisik upload tetap dikelola oleh tabel package `media`; tabel bisnis tidak menduplikasi path, MIME type, atau ukuran file.
- Detail yang belum ditetapkan ditulis sebagai **Keputusan Bisnis Terbuka** pada file entitas terkait. Implementasi harus berhenti untuk meminta keputusan tersebut, bukan mengisi nilai asumsi.
- Perubahan schema wajib memperbarui file entitas, dokumen ini, API, UI, workflow, dan roadmap yang terdampak dalam perubahan yang sama.
- database/invoices.md
- database/payments.md
- database/documents.md
- database/certificates.md
- database/sihalal-credentials.md
- database/tasks.md
- database/logs.md
- database/notifications.md

---

# Tujuan Database

Database digunakan sebagai sumber data utama (Single Source of Truth).

Seluruh aktivitas sistem harus tersimpan di database.

Tidak boleh ada data penting yang hanya disimpan di Spreadsheet, WhatsApp, atau media lain.

---

# Prinsip Database

Database mengikuti prinsip berikut.

## Project Centric

Seluruh data selalu terhubung dengan Project.

Project merupakan pusat relasi seluruh sistem.

Contoh:

Project

↓

Invoice

↓

Payment

↓

Document

↓

Notification

↓

Timeline

↓

Activity Log

---

## Normalisasi

Data tidak boleh diduplikasi.

Contoh:

Nama Marketing tidak disimpan pada tabel Invoice.

Invoice hanya menyimpan:

marketing_id

Relasi dilakukan melalui tabel User.

---

## Audit Trail

Setiap perubahan data wajib menghasilkan Activity Log.

Data histori tidak boleh dihapus.

---

## Soft Delete

Data penting tidak dihapus secara permanen.

Gunakan:

deleted_at

untuk menandai data yang dihapus.

---

## Timestamp

Seluruh tabel wajib memiliki:

created_at

updated_at

Apabila menggunakan Soft Delete:

deleted_at

---

# Struktur Database

Database dikelompokkan berdasarkan domain. Jumlah tabel tidak dijadikan kontrak karena tabel histori dan tabel package dapat bertambah tanpa menciptakan modul bisnis baru.

## User

Menyimpan akun pengguna.

Referensi:

database/users.md

---

## Lead

Menyimpan prospek sebelum dikonversi menjadi Client dan Project.

Referensi:

database/leads.md

---

## Client

Menyimpan data perusahaan atau yayasan.

Referensi:

database/clients.md

---

## Partner

Menyimpan master Mitra untuk Client bertipe Mitra.

Referensi:

database/partners.md

---

## Project

Menyimpan proses sertifikasi halal.

Seluruh modul terhubung ke tabel ini.

Referensi:

database/projects.md

---

## Assignment dan Workflow

Menyimpan PIC internal, status langkah, dan histori workflow.

Referensi:

- database/project-assignments.md
- database/workflows.md

---

## Payment

Modul Payment menggunakan dua entitas.

### Invoice

Menyimpan tagihan pembayaran.

Satu Project dapat memiliki banyak Invoice.

Referensi:

database/invoices.md

---

### Payment

Menyimpan histori pembayaran.

Satu Invoice dapat memiliki satu atau lebih pembayaran.

Referensi:

database/payments.md

---

## Document

Menyimpan seluruh lampiran Project.

Referensi:

database/documents.md

---

## Certificate dan SIHALAL Credential

Menyimpan metadata Sertifikat serta kredensial eksternal pada tabel khusus.

Referensi:

- database/certificates.md
- database/sihalal-credentials.md

---

## Notification

Menyimpan notifikasi sistem.

Referensi:

database/notifications.md

---

## Task

Menyimpan antrean pekerjaan yang dibuat otomatis oleh workflow.

Referensi:

database/tasks.md

---

## Activity Log

Menyimpan seluruh histori perubahan sistem.

Referensi:

database/logs.md

---

# Hubungan Antar Modul

User

↓

Lead

↓

Client

↓

Project

↓

├── Invoice

├── Payment

├── Document

├── Workflow

├── Timeline

├── Notification

└── Activity Log

---

# Entity Relationship

User

│

├──── membuat ────► Lead

│

├──── menangani ─► Project

│

└──── menerima ─► Notification



Lead

│

└──── menghasilkan ─► Client

Partner

│

└──── memiliki ─► Client bertipe Mitra



Client

│

└──── memiliki ─► Project



Project

│

├──── memiliki ─► Invoice

├──── memiliki ─► Document

├──── memiliki ─► Activity Log

├──── memiliki ─► Notification

└──── memiliki ─► Workflow

Client bertipe Mitra menghasilkan dua Invoice per event penagihan komersial, masing-masing untuk audience Client dan Partner, tetapi tetap berada dalam satu transaction group Project.



Invoice

│

└──── memiliki ─► Payment

---

# Primary Key

Seluruh tabel aplikasi wajib menggunakan UUID atau ULID sebagai Primary Key.

Dilarang menggunakan auto-increment integer, ID angka berurutan, atau pola `1..x` untuk Primary Key aplikasi.

ID yang ditampilkan kepada User bukan Primary Key.

Contoh:

Primary Key

```
id = 9f5f1f2e-7c3a-4a1b-9c9b-8d1f4f4f9a10
```

Ditampilkan menjadi

```
PHC-HAL-2026-0001
```

Nomor tersebut merupakan Business ID Client. Project tidak memiliki Business ID terpisah.

Route, API request, notifikasi, deep link, dan URL internal tidak boleh mengekspos ID angka berurutan. Gunakan UUID/ULID internal atau Business ID yang memang aman untuk ditampilkan sesuai konteks.

---

# Business ID

Client

```
PHC-HAL-YYYY-XXXX
```

Contoh

```
PHC-HAL-2026-0001
```

Prefix `PHC-HAL` adalah prefix Business ID Client resmi dan tetap digunakan untuk seluruh Jenis Pengurusan.

ID Client dibuat otomatis ketika Lead menjadi Deal dan menjadi Business ID utama untuk Client beserta Project tunggalnya. Project tetap memiliki UUID internal, tetapi tidak memiliki Business ID terpisah.

Invoice

```
INV/PHC/YYYY/XXXX-XX-A
```

Contoh

```
INV/PHC/2026/0001-01-C
```

Payment

```
PAY/PHC/YYYY/XXXXXX
```

Contoh

```
PAY/PHC/2026/000145
```

---

# Relasi Utama

Satu User

↓

Memiliki satu Role

---

Satu Lead

↓

Menghasilkan satu Client

---

Satu Client

↓

Memiliki tepat satu Project

---

Satu Project

↓

Memiliki banyak Dokumen

↓

Memiliki banyak Invoice

↓

Memiliki banyak Activity Log

↓

Memiliki banyak Notification

---

Satu Invoice

↓

Memiliki banyak Payment

---

# Activity Log

Seluruh perubahan berikut harus dicatat.

- Login
- Logout
- Create
- Update
- Delete
- Approve
- Reject
- Upload
- Download
- Generate Invoice
- Verifikasi Pembayaran
- Upload Sertifikat

Referensi:

database/logs.md

---

# Integritas Data

Database wajib menjaga integritas data.

Contoh:

Project tidak boleh dihapus apabila masih memiliki Invoice.

Invoice tidak boleh dihapus apabila sudah memiliki Payment.

User tidak boleh dihapus apabila masih menjadi PIC Project.

---

# Dokumentasi Detail

Dokumen ini hanya menjelaskan arsitektur.

Seluruh struktur tabel dijelaskan pada folder:

database/

Setiap perubahan struktur tabel harus dilakukan pada dokumen masing-masing.

Contoh:

Perubahan tabel Invoice

↓

database/invoices.md

Bukan pada dokumen ini.

========== D:\docs\05-api.md ==========
# 05. API

## Tujuan

Dokumen ini mendefinisikan standar API yang digunakan pada PHC System.

Dokumen ini tidak menjelaskan implementasi controller maupun business logic.

Seluruh endpoint harus mengikuti aturan yang terdapat pada dokumen ini.

---

# Referensi

Dokumen terkait:

- 00-overview.md
- 00-glossary.md
- 02-workflow.md
- 03-role-permission.md
- 04-database.md
- 06-routing.md
- 07-status.md

---

# Arsitektur API

PHC System menyediakan REST API berversi untuk integrasi dan konsumen eksternal yang disetujui.

Panel internal PHC tidak mengonsumsi REST API ini melalui Axios, `fetch`, atau API client browser. Panel menggunakan Filament 5, Livewire 4, Volt, dan Action/Service domain pada proses Laravel yang sama.

Setiap Resource memiliki endpoint sendiri.

Contoh Resource:

- Authentication
- Users
- Leads
- Clients
- Projects
- Documents
- Invoices
- Payments
- Notifications

Daftar di atas adalah resource API, bukan daftar modul aplikasi. Resource `Invoices` dan `Payments` sama-sama dimiliki oleh modul Payment.

---

# Base URL

Contoh:

/api/v1

Seluruh endpoint integrasi berada di bawah versi API.

Contoh:

/api/v1/projects

---

# Format Response

Seluruh API wajib menggunakan format response yang sama.

Success

```json
{
  "success": true,
  "message": "Project berhasil dibuat.",
  "data": {}
}
```

Error

```json
{
  "success": false,
  "message": "Data tidak ditemukan.",
  "errors": {}
}
```

---

# Authentication

Seluruh endpoint (kecuali Login) wajib menggunakan Authentication.

Contoh:

Authorization: Bearer {token}

---

# Authorization

Hak akses mengikuti Role.

Referensi:

03-role-permission.md

Contoh:

Marketing

✓ Create Lead

✗ Approve Audit

Finance

✓ Review dan Publish Invoice

✗ Upload Sertifikat

Role Klien:

- hanya menggunakan endpoint self-scoped Client Dashboard
- scope diambil dari `client_id` pada User yang sedang Login
- tidak boleh menentukan `client_id` atau `project_id` melalui request
- endpoint resource umum seperti `/clients`, `/projects`, dan `/payments` tidak diekspos pada navigasi atau request Klien
- request langsung ke endpoint di luar scope diperlakukan sebagai resource tidak tersedia dan mengembalikan 404

---

# Resource API

# Route Identifier

Seluruh path parameter API wajib menggunakan identifier aman.

Aturan:

- `{clientId}`, `{projectId}`, `{invoiceId}`, `{paymentId}`, `{taskId}`, `{documentId}`, `{certificateId}`, dan `{userId}` berarti UUID/ULID atau Business ID yang memang boleh dipakai pada konteks tersebut.
- Dilarang menggunakan auto-increment integer, angka berurutan, atau pola `1..x` pada route/API.
- Server wajib melakukan resolve identifier ke record internal dan tetap menjalankan authorization serta ownership scope.
- Resource di luar scope User dikembalikan sebagai 404.

Contoh aman:

```text
/clients/9f5f1f2e-7c3a-4a1b-9c9b-8d1f4f4f9a10
/payments/invoices/01JZ8Z7YQZQ8S6X0M6YH2R7K9A
```

Contoh dilarang:

```text
/clients/{autoIncrementId}
/payments/invoices/{autoIncrementId}
```

## Client Dashboard

Endpoint read-only khusus role Klien:

GET /client/dashboard

Response menggabungkan data milik Client yang terhubung dengan User:

- profil Client
- Project dan progress
- status workflow publik
- dokumen dengan `is_client_visible = true`
- Invoice dan Payment milik Project
- Sertifikat
- Timeline dengan `is_client_visible = true`
- notifikasi milik User

Endpoint detail yang diperlukan tetap self-scoped:

GET /client/dashboard/documents/{documentId}/download

GET /client/dashboard/certificates/{certificateId}/download

Server wajib memverifikasi bahwa resource berelasi ke `users.client_id`. Resource milik Client lain harus dikembalikan sebagai 404 agar keberadaannya tidak terungkap.

## Internal Operational Dashboard

Endpoint read-only untuk staf internal selain Super Admin:

GET /dashboard/operational-progress

Response minimal:

- KPI Total Klien, Proses Entry, Menunggu Audit, dan Sertifikat Terbit
- KPI Audit 7 Hari, Proses Revisi, Perlu Follow Up, dan Kritis lebih dari tujuh hari
- ringkasan tahap sertifikasi
- distribusi tahap
- kondisi pembaruan data
- daftar prioritas
- `generated_at`

Query menggunakan Project unik sebagai basis hitung agar pasangan Invoice Mitra, banyak Assignment, atau banyak dokumen tidak menggandakan Client. Filter yang diizinkan: periode, Jenis Pengurusan, Jenis Paket, tipe Client, PIC, dan status.

Super Admin menggunakan endpoint kesehatan/administrasi sistem untuk beranda. Role Klien tidak boleh mengakses endpoint ini.

## Manual Progress Status

Endpoint staf internal:

PATCH /clients/{clientId}/progress/entry

PATCH /clients/{clientId}/progress/companion

PATCH /clients/{clientId}/progress/auditor

Request:

```json
{
  "status": "DOCUMENT_REVISION",
  "note": "Dokumen bahan perlu diperbarui.",
  "auditor_name": "Nama Auditor",
  "lph_name": "Brawijaya"
}
```

Rule:

- `clientId` adalah UUID/ULID atau identifier aman route yang di-resolve ke satu Client dan satu Project; response menampilkan Business ID sebagai ID Klien
- status wajib berupa enum resmi sesuai jalur pada `07-status.md`
- `progress_percent` tidak diterima
- server menghitung label dan persentase dari status
- perubahan mundur wajib memiliki `note`
- Super Admin override wajib memiliki `note`
- Entry/SPV Entry, Pendamping Auditor, Auditor, dan Admin Perusahaan hanya dapat mengubah rentang status yang diizinkan `03-role-permission.md`
- Assignment aktif wajib diverifikasi untuk pengubah utama
- endpoint idempotent untuk status yang sama dan tidak membuat histori duplikat tanpa perubahan
- perubahan memakai transaction, row lock, histori append-only, dan Activity Log
- `HALAL_CERTIFICATE_ISSUED` wajib memiliki Sertifikat valid
- `auditor_name` dan `lph_name` wajib dikirim ketika Auditor melakukan review atau approve audit
- `lph_name` wajib salah satu dari daftar LPH resmi pada `00-glossary.md`

Response minimal:

```json
{
  "track": "ENTRY",
  "status": "DOCUMENT_REVISION",
  "label": "Revisi Dokumen",
  "progress_percent": 90,
  "changed_at": "2026-07-31T10:00:00+07:00",
  "changed_by": {
    "id": "uuid",
    "name": "Nama User"
  }
}
```

Pengguna web yang tidak berwenang tidak melihat dropdown/action. Request API langsung di luar scope diperlakukan sebagai resource tidak tersedia dan mengembalikan 404, bukan halaman 403.

## Authentication

Digunakan untuk Login, Logout, dan Refresh Session.

Endpoint:

POST /auth/login

POST /auth/logout

GET /auth/me

---

## Users

Mengelola User.

Contoh:

GET /users

POST /users

PATCH /users/{userId}

DELETE /users/{userId}

---

## Leads

Mengelola Lead.

Contoh:

GET /leads

POST /leads

PATCH /leads/{leadId}

PATCH /leads/{leadId}/deal

PATCH /leads/{leadId}/cancel

Field komersial:

- `client_type`: `DIRECT` atau `PARTNER`
- `partner_id` untuk Partner existing atau data Partner baru untuk `PARTNER`
- `client_nominal`
- `partner_nominal`: wajib untuk `PARTNER`

Untuk `DIRECT`, `partner_id` dan `partner_nominal` harus kosong.

Semantik `client_type`:

- `DIRECT`: Client menghubungi PHC tanpa perantara.
- `PARTNER`: Client masuk ke PHC melalui Mitra/perantara.

Nilai ini tidak menentukan pelaksana workflow. Seluruh proses sertifikasi untuk kedua tipe tetap dilaksanakan oleh PHC.

---

## Clients

Mengelola Client.

Contoh:

GET /clients

GET /clients/{clientId}

PATCH /clients/{clientId}

GET /clients/{clientId}/project

POST /clients/{clientId}/login-account

Rule:

- Client dan Project tidak dibuat melalui endpoint Create umum; keduanya dibuat otomatis oleh aksi Lead Deal.
- `POST /clients/{clientId}/login-account` hanya dapat dijalankan Super Admin melalui aksi **Buat Akun**.
- Endpoint pembuatan akun tidak menerima nama, email, role, atau `client_id` dari request.
- Email dibuat otomatis dengan pola `{user}@primahalalcendekia.com`.
- Kredensial awal atau token aktivasi dibuat otomatis secara aman.
- Endpoint harus idempotent dan mengembalikan konflik terkontrol jika akun sudah tersedia.

Detail Client internal menampilkan `client_type`, Partner, Nominal Client, dan Nominal Partner sesuai permission.

---

## Partners

Master Partner untuk Client bertipe Mitra.

Contoh:

GET /partners

GET /partners/{partnerId}

Partner dipilih ketika Lead atau Client bertipe Mitra. Partner bukan transaksi dan tidak memiliki Project.

---

## Projects

Mengelola Project internal yang berelasi 1:1 dengan Client.

Contoh:

GET /projects

GET /clients/{clientId}/project

PATCH /clients/{clientId}/project

Project tetap memiliki UUID internal, tetapi API bisnis tidak mengekspos Business ID Project. Identitas bisnis pada request dan response menggunakan ID Client.

---

## Tasks

Mengelola antrean tugas hasil workflow.

Contoh:

GET /tasks

GET /tasks?task_type=DOCUMENT_UPLOAD

GET /tasks/{taskId}

PATCH /tasks/{taskId}/start

PATCH /tasks/{taskId}/complete

GET /tasks/uncompleted-count

Response daftar Task wajib menggunakan kolom default:

- No.
- Timestamp Masuk
- ID Klien
- Nama Klien
- Tugas
- Penanggung Jawab
- Status
- Action

Status Task hanya menerima:

- `TODO`
- `IN_PROGRESS`
- `COMPLETED`

`PATCH /tasks/{taskId}/start` menetapkan User sebagai `assigned_to`, membuat atau memperbarui PIC aktif untuk role terkait pada Project, mengisi `started_at`, dan mengubah status menjadi `IN_PROGRESS`.

Task selesai tetap dikembalikan oleh endpoint daftar sesuai `task_type`; UI menampilkan status **Selesai**.

Task tidak menyediakan endpoint Create, Delete, atau Bulk Action. Task dibuat otomatis oleh event workflow.

---

## Documents

Mengelola Dokumen.

Contoh:

GET /projects/{projectId}/documents

POST /projects/{projectId}/documents

DELETE /documents/{documentId}

---

## Payment Module

Invoice dan Payment dikelola oleh satu modul Payment. Pemisahan endpoint tetap digunakan karena keduanya merupakan resource yang berbeda.

### Invoices

Mengelola Invoice.

Contoh:

GET /payments/invoices

PATCH /payments/invoices/{invoiceId}

GET /payments/invoices/{invoiceId}

PATCH /payments/invoices/{invoiceId}/publish

Field wajib:

- `billing_group_id`
- `audience`: `CLIENT` atau `PARTNER`
- `partner_id` untuk audience Partner
- `subtotal`
- `discount_total`
- `total`

`billing_snapshot` dibuat server dari Client atau Partner saat Invoice diterbitkan dan tidak diterima sebagai input bebas.

Untuk penagihan komersial Client Mitra, API mengembalikan pasangan Invoice Client dan Invoice Partner dalam satu `billing_group_id`. Keduanya memiliki `project_id` dan ID Client yang sama. Invoice Government tidak dipasangkan.

`discount_total` wajib `0` untuk seluruh Invoice pada skema Mitra.

Status billing group Mitra hanya Lunas apabila kedua Invoice berstatus `PAID`. Transisi aktivasi atau pelunasan menggunakan status billing group, bukan satu Payment individual.

---

### Payments

Mengelola Pembayaran.

Contoh:

GET /payments/transactions

POST /payments/transactions

PATCH /payments/transactions/{paymentId}/verify

---

## Notifications

Mengelola Notifikasi.

Contoh:

GET /notifications

PATCH /notifications/read

---

# HTTP Method

Gunakan HTTP Method sesuai standar.

| Method | Fungsi |
|---------|--------|
| GET | Mengambil data |
| POST | Membuat data |
| PATCH | Mengubah sebagian data |
| PUT | Mengganti seluruh data |
| DELETE | Menghapus data |

---

# Penamaan Endpoint

Gunakan:

- huruf kecil
- plural
- kebab-case

Contoh:

/projects

/project-assignments

/document-types

Jangan gunakan:

/Project

/GetProject

/createInvoice

---

# Filtering

Gunakan Query Parameter.

Contoh:

GET /projects?status=active

GET /projects?marketing_id=25

GET /projects?search=ayam

GET /payments/invoices?audience=PARTNER

---

# Sorting

Gunakan:

sort_by

sort_order

Contoh:

GET /projects?sort_by=created_at&sort_order=desc

---

# Pagination

Gunakan:

page

per_page

Contoh:

GET /projects?page=1&per_page=20

---

# Upload File

Upload menggunakan multipart/form-data.

Contoh:

POST /projects/{projectId}/documents

---

# Status Code

| Status | Arti |
|---------|------|
| 200 | Success |
| 201 | Created |
| 400 | Bad Request |
| 401 | Unauthorized |
| 404 | Not Found |
| 409 | Conflict |
| 422 | Validation Error |
| 500 | Internal Server Error |

---

# Validation

Semua input wajib divalidasi.

Contoh:

- Required
- Email
- Nomor HP
- Nominal
- Tanggal
- Enum Status
- Tipe Client
- Partner
- Nominal Client dan Nominal Partner
- Audience Invoice

Validasi lintas-field:

- Client Langsung tidak menerima Partner atau Nominal Partner.
- Client Mitra wajib memiliki Partner existing atau data Partner baru, Nominal Client, dan Nominal Partner.
- Pasangan Invoice Mitra wajib menggunakan satu billing group.
- Discount Invoice Mitra wajib nol.

---

# Business Rule

API tidak boleh mengizinkan proses yang melanggar Workflow.

Contoh:

Tidak boleh membuat Sertifikat apabila Workflow belum selesai.

Tidak boleh membuat Payment apabila Invoice belum ada.

Tidak boleh menghasilkan Invoice apabila Lead belum Deal.

Data operasional tidak menyediakan Create generik, Delete, atau Bulk Action. Create manual hanya tersedia untuk Leads. Pembuatan resource setelah Lead Deal dilakukan oleh workflow atau context action yang terdokumentasi, termasuk aksi **Buat Akun** oleh Super Admin.

Referensi:

02-workflow.md

07-status.md

---

# Activity Log

Seluruh endpoint yang mengubah data wajib membuat Activity Log.

Contoh:

POST

PATCH

DELETE

APPROVE

REJECT

UPLOAD

DOWNLOAD

Referensi:

database/logs.md

---

# Notification

Endpoint tertentu menghasilkan Notifikasi.

Contoh:

Lead Deal

↓

Notifikasi Finance

Invoice Dibuat

↓

Notifikasi Klien

Pembayaran Diverifikasi

↓

Notifikasi Admin

Referensi:

08-notification.md

---

# Versioning

Gunakan Versioning.

Contoh:

/api/v1

Apabila terdapat perubahan besar:

/api/v2

---

# Prinsip API

- RESTful
- Stateless
- Resource Based
- Versioned
- Secure
- Consistent Response
- Role Based Authorization
- Activity Logged

REST API bukan transport internal antara komponen Filament/Livewire dan domain. Jika API belum memiliki konsumen integrasi yang disetujui pada phase aktif, endpoint tidak perlu diimplementasikan hanya untuk UI internal.

API tidak mengembalikan response penolakan kewenangan kepada pengguna aplikasi. Resource dan action di luar scope disembunyikan dari client; request langsung diperlakukan sebagai resource tidak tersedia dengan response 404. Endpoint tetap wajib melakukan authorization di backend.

========== D:\docs\06-routing.md ==========
# 06. Routing

## Tujuan

Dokumen ini mendefinisikan seluruh Route (URL) yang digunakan pada PHC System.

Dokumen ini hanya menjelaskan struktur navigasi aplikasi.

Dokumen ini tidak menjelaskan business logic maupun workflow.

---

# Referensi

Dokumen terkait:

- 00-overview.md
- 02-workflow.md
- 03-role-permission.md
- 05-api.md
- 09-ui-ux.md

---

# Prinsip Routing

PHC System menggunakan Route berbasis Modul (Module Based Routing).

Route tidak mengikuti Role.

Route tidak mengikuti Workflow.

Route mengikuti Modul Sistem.

Contoh:

✓ /clients

✓ /projects

✓ /payments

✗ /marketing

✗ /entry

✗ /audit

Role menentukan hak akses terhadap Route, bukan nama Route.

---

# Struktur Routing

/

├── login

├── dashboard

├── leads

├── clients

├── tasks

├── payments

├── notifications

├── reports

├── settings

├── users

└── profile

---

# Public Route

Route yang tidak membutuhkan Login.

| Route | Keterangan |
|--------|------------|
| /login | Login |
| /forgot-password | Lupa Password |

---

# Protected Route

Seluruh Route berikut memerlukan Login.

---

## Dashboard

Route

```
/dashboard
```

Deskripsi

Dashboard utama sistem.

Untuk role Klien, route ini merupakan satu-satunya protected route dan berfungsi sebagai portal read-only untuk seluruh data miliknya.

Resolver Dashboard berdasarkan Role:

- seluruh staf internal selain Super Admin: Dashboard Progres Operasional organisasi
- Super Admin: Dashboard Administrasi Sistem
- Klien: Dashboard Klien self-scoped

Dashboard Progres Operasional menampilkan struktur KPI, ringkasan tahap, panduan cepat, chart, dan daftar prioritas sesuai `ui/dashboard.md`.

Referensi UI

ui/dashboard.md

Hak Akses

Semua Role.

Mode Klien:

- hanya menampilkan data berdasarkan `client_id` pada User yang sedang Login
- tidak menerima `client_id` atau `project_id` sebagai penentu scope
- seluruh detail dibuka sebagai section, tab, drawer, atau modal di `/dashboard`

Status progress diubah dari detail Client, drawer Dashboard, atau detail Tugas. Tidak dibuat route halaman terpisah untuk setiap status.

---

## Leads

Route

```
/leads
```

Deskripsi

Manajemen Lead.

Menu:

- Daftar Lead
- Tambah Lead
- Edit Lead
- Deal
- Batal

Referensi

workflow/marketing.md

Hak Akses

- Super Admin
- Marketing

Read Only:

- Direktur
- Manager Operasional

---

## Clients

Route

```
/clients
```

Deskripsi

Daftar seluruh Klien sekaligus pintu masuk workspace Project tunggalnya.

Halaman ini menjadi pusat informasi Client dan pekerjaan Project.

Referensi

database/clients.md

ui/klien.md

Hak Akses

Semua role internal.

Hak Edit mengikuti Permission.

Role Klien tidak dapat mengakses route ini.

---

## Projects

Route

```
/projects
```

Deskripsi

Daftar operasional yang menampilkan Project berdasarkan ID Client.

Project merupakan pusat proses internal, tetapi tidak memiliki Business ID yang ditampilkan.

Setiap Project memiliki:

- Timeline
- Workflow
- Dokumen
- Pembayaran (Invoice dan Payment)
- Activity Log
- Notification

Referensi

database/projects.md

workflow/

Hak Akses

Semua role internal sesuai permission dan Assignment.

Role Klien tidak dapat mengakses route ini.

Membuka sebuah baris mengarah ke `/clients/{clientId}`.

---

## Client Detail dan Project Workspace

Route

```
/clients/{clientId}
```

Deskripsi

Menampilkan detail Client beserta satu Project miliknya.

Halaman ini merupakan halaman kerja utama.

Isi halaman:

- Informasi Project
- Tipe Klien dan Mitra
- Nominal komersial sesuai permission
- Workflow
- Dokumen
- Pembayaran (Invoice dan Payment)
- Timeline
- Activity Log
- Sertifikat

Referensi

ui/klien.md

Hak Akses

Semua role internal dapat melihat. Action mengikuti permission dan Assignment.

Role Klien tidak dapat mengakses route ini.

---

## Tasks

Route

```
/tasks
```

Deskripsi

Workspace tugas operasional. Setiap jenis tugas memiliki navigation menu sendiri agar pengguna dapat langsung masuk ke antrean kerja sesuai pekerjaannya.

Route utama:

```text
/tasks
```

Subroute tugas:

```text
/tasks/document-upload
/tasks/sihalal-credential-entry
/tasks/sihalal-entry
/tasks/spv-entry-review
/tasks/audit-scheduling
/tasks/audit-assistance
/tasks/auditor-review
/tasks/government-invoice
/tasks/certificate-upload
/tasks/payment-follow-up
```

Setiap subroute menampilkan daftar tugas dengan struktur tabel yang sama dan filter default berdasarkan `task_type`.

Task yang sudah selesai tetap tampil pada menu tugas terkait. Status berubah menjadi **Selesai**, bukan menghilang dari daftar.

Referensi

ui/tugas.md

Hak Akses

- Super Admin
- Manager Operasional
- Admin
- Finance
- Entry
- SPV Entry
- Pendamping Auditor
- Auditor
- Admin Perusahaan

Navigation menu setiap jenis tugas menampilkan badge angka berisi jumlah tugas milik User yang belum berstatus **Selesai**.

Halaman Tugas dan seluruh subroute tugas tidak menyediakan Create, Delete, atau Bulk Action.

---

## Payments

Route

```
/payments
```

Deskripsi

Workspace tunggal untuk mengelola Invoice dan transaksi Payment.

Referensi

database/invoices.md

database/payments.md

ui/pembayaran.md

Subroute:

```
/payments/invoices
/payments/transactions
```

Tab default adalah Invoice.

Hak Akses

Finance

Super Admin

Read Only:

Direktur

Manager Operasional

Marketing

Admin Perusahaan

---

### Payment Transactions

Route

```
/payments/transactions
```

Deskripsi

Daftar seluruh transaksi pembayaran di dalam modul Payment.

Referensi

database/payments.md

Hak Akses

Finance

Super Admin

Read Only:

Direktur

Manager Operasional

---

## Notifications

Route

```
/notifications
```

Deskripsi

Daftar seluruh notifikasi milik User yang sedang Login.

Referensi

08-notification.md

Hak Akses

Semua role internal.

Notifikasi role Klien ditampilkan di `/dashboard`, bukan melalui route ini.

---

## Reports

Route

```
/reports
```

Deskripsi

Laporan operasional.

Referensi

ui/laporan.md

Hak Akses

Manager Operasional

Direktur

Super Admin

---

## Users

Route

```
/users
```

Deskripsi

Manajemen User.

Hak Akses

Super Admin

---

## Settings

Route

```
/settings
```

Deskripsi

Pengaturan Sistem.

Hak Akses

Super Admin

---

## Profile

Route

```
/profile
```

Deskripsi

Profil User yang sedang Login.

Hak Akses

Semua role internal.

Profil role Klien ditampilkan di `/dashboard`.

---

# Dynamic Route

Seluruh parameter dynamic route wajib menggunakan identifier aman:

- UUID atau ULID untuk primary key internal;
- Business ID yang memang ditetapkan sebagai identifier publik, seperti ID Klien atau Nomor Invoice;
- tidak menggunakan auto-increment integer, angka berurutan, atau pola `1..x`.

Parameter seperti `{clientId}`, `{invoiceId}`, `{paymentId}`, `{taskId}`, `{documentId}`, `{certificateId}`, dan `{userId}` berarti UUID/ULID atau identifier aman yang di-resolve server, bukan angka database berurutan.

Project

```
/clients/{clientId}/project
```

Client

```
/clients/{clientId}
```

Invoice

```
/payments/invoices/{invoiceId}
```

Payment

```
/payments/transactions/{paymentId}
```

Task

```
/tasks/{taskId}
```

Document

```
/documents/{documentId}
```

Certificate

```
/certificates/{certificateId}
```

User

```
/users/{userId}
```

---

# Route Guard

Setiap Route memiliki Middleware.

Contoh:

Auth

↓

Role

↓

Permission

↓

Render Page

Apabila User tidak memiliki izin, sistem melakukan redirect ke route aman yang dapat diakses User, dengan prioritas `/dashboard`.

Sistem tidak menampilkan halaman penolakan akses. Redirect dapat disertai pesan netral seperti:

`Halaman tidak tersedia untuk akun Anda.`

Menu, tombol, tab, shortcut, dan link menuju route tersebut tidak dirender sejak awal.

Khusus role Klien:

- `/dashboard` diizinkan
- seluruh protected route lain diarahkan kembali ke `/dashboard`
- dynamic route dengan ID Client, Project, Invoice, Payment, Document, atau Certificate tidak boleh dibuka

Route Guard tetap menjalankan authorization pada server. Penyembunyian navigation bukan mekanisme keamanan.

---

# Navigasi Sidebar

Sidebar mengikuti Role.

Contoh

Marketing

- Dashboard
- Leads
- Clients

Finance

- Dashboard
- Clients
- Pembayaran
- Tugas Pembayaran

Entry

- Dashboard
- Tugas Entry SIHALAL
- Clients

Direktur

- Dashboard
- Clients
- Reports

Super Admin

- Dashboard Administrasi Sistem
- Semua Menu

Klien

- Dashboard

Admin Perusahaan, Entry, SPV Entry, Auditor, dan Pendamping Auditor wajib memiliki menu tugas sesuai jenis pekerjaannya dengan badge jumlah tugas belum berstatus **Selesai**.

Contoh menu tugas per role:

- Admin Perusahaan: Upload Dokumen, Input Akun SIHALAL, Invoice Negara, Upload Sertifikat
- Entry: Entry SIHALAL
- SPV Entry: Review Entry
- Pendamping Auditor: Jadwal Audit, Pendampingan Audit
- Auditor: Review Auditor
- Finance: Pembayaran

Seluruh role internal selain Super Admin melihat Dashboard Progres Operasional yang sama. Perbedaan role hanya memengaruhi action, dropdown yang dapat diubah, dan menu lain yang dirender.

Referensi

03-role-permission.md

---

# Breadcrumb

Seluruh halaman menggunakan Breadcrumb.

Contoh

Dashboard

↓

Klien

↓

PHC-HAL-2026-0001

---

# URL Convention

Gunakan:

- huruf kecil
- kebab-case
- plural
- route parameter aman berbasis UUID/ULID atau Business ID yang disetujui

Contoh

```
/projects
/project-types
/document-types
```

Jangan gunakan

```
/Project

/getProjects

/createInvoice

/clients/{autoIncrementId}

/payments/invoices/{autoIncrementId}
```

Route dengan contoh angka berurutan dilarang karena mudah ditebak dan dapat membuka risiko enumeration. Jika perlu contoh dynamic route, gunakan placeholder seperti `/clients/{clientId}` atau contoh UUID/ULID.

---

# Query Parameter

Filtering

```
/projects?status=active
```

Searching

```
/projects?search=ayam
```

Sorting

```
/projects?sort_by=created_at
```

Pagination

```
/projects?page=2
```

---

# Referensi

Routing hanya menjelaskan URL.

Business Process:

01-business.md

Workflow:

02-workflow.md

Permission:

03-role-permission.md

API:

05-api.md

UI:

09-ui-ux.md

========== D:\docs\07-status.md ==========
# 07. Status

## Tujuan

Dokumen ini mendefinisikan seluruh Status yang digunakan pada PHC System.

Seluruh Workflow, Database, API, UI, dan Business Rule wajib menggunakan status yang terdapat pada dokumen ini.

Dilarang membuat Status baru tanpa memperbarui dokumen ini.

---

# Referensi

Dokumen terkait:

- 00-overview.md
- 00-glossary.md
- 01-business.md
- 02-workflow.md
- 03-role-permission.md
- 04-database.md
- 05-api.md
- 06-routing.md
- 08-notification.md

---

# Prinsip Status

Status bisnis utama PHC System terdiri dari tiga jenis:

1. Status Lead
2. Status Project
3. Status Modul

Status Project merupakan status utama.

Status Modul hanya digunakan oleh masing-masing divisi.

Resource pendukung memiliki status lifecycle tersendiri untuk Invoice, Payment, Notification, User, record Dokumen, dan Tugas. Seluruhnya tetap didefinisikan pada dokumen ini.

---

# 1. Status Lead

Digunakan sebelum Project dibuat.

| Kode Enum | Label UI | Keterangan |
|----------|----------|----------------|
| `DRAFT` | Draft | Lead baru dibuat |
| `DEAL` | Deal | Lead berhasil menjadi Klien |
| `CANCELLED` | Batal | Lead dibatalkan |

Rule

Draft

↓

Deal

atau

↓

Batal

Lead yang sudah Deal tidak dapat kembali menjadi Draft.

---

# 2. Status Project

Merupakan status utama Project.

Status ini ditampilkan pada Dashboard.

## Daftar Status

| Kode Enum | Label UI | Keterangan |
|----------|----------|----------------|
| `WAITING_ACTIVATION` | Menunggu Aktivasi | Menunggu pembayaran pertama |
| `ACTIVE` | Aktif | Project dapat dikerjakan |
| `OPERATIONAL` | Operasional | Workflow sedang berjalan |
| `WAITING_GOVERNMENT_INVOICE` | Menunggu Invoice Negara | Menunggu proses BPJPH |
| `WAITING_CERTIFICATE` | Menunggu Sertifikat | Menunggu upload sertifikat |
| `CERTIFICATE_ISSUED` | Sertifikat Terbit | Sertifikat telah diunggah |
| `WAITING_SETTLEMENT` | Menunggu Pelunasan | Menunggu pembayaran akhir |
| `COMPLETED` | Selesai | Project selesai |
| `CANCELLED` | Dibatalkan | Project dihentikan |

---

# Perpindahan Status Project

Menunggu Aktivasi

↓

Aktif

↓

Operasional

↓

Menunggu Invoice Negara

↓

Menunggu Sertifikat

↓

Sertifikat Terbit

↓

Menunggu Pelunasan

↓

Selesai

atau

↓

Dibatalkan

---

# 3. Status Modul

Setiap divisi memiliki status sendiri.

Status Modul tidak mengubah Status Project secara langsung.

---

## Modul Dokumen

| Kode Enum | Label UI | Keterangan |
|----------|----------|----------------|
| `NOT_STARTED` | Belum Mulai | Belum ada dokumen |
| `IN_PROGRESS` | Proses | Sedang upload |
| `COMPLETE` | Lengkap | Semua dokumen wajib tersedia |
| `REVISION` | Revisi | Ada dokumen yang harus diperbaiki |

---

## Status Entry dan Progress Entry

Status dipilih manual oleh Entry atau SPV Entry yang berwenang. Progress tidak diinput dan selalu diturunkan dari status.

| Kode Enum | Label UI | Progress |
|----------|----------|:--------:|
| `ENTRY_NOT_STARTED` | Belum Dikerjakan | 0% |
| `WAITING_CLIENT_DOCUMENTS` | Menunggu Dokumen Klien | 10% |
| `DOCUMENTS_INCOMPLETE` | Dokumen Belum Lengkap | 20% |
| `CREATING_SIHALAL_ACCOUNT` | Pembuatan Akun SiHalal | 35% |
| `PREPARING_SJPH_MANUAL` | Penyusunan Manual SJPH | 50% |
| `INPUTTING_MATERIALS_PRODUCTS` | Input Bahan dan Produk | 65% |
| `SUBMITTED_TO_LPH` | Pengajuan ke LPH | 80% |
| `DOCUMENT_REVISION` | Revisi Dokumen | 90% |
| `ENTRY_COMPLETED` | Entry Selesai | 100% |

---

## Status Pendamping dan Progress Pendamping

Status dipilih manual oleh Pendamping Auditor yang ditugaskan. Progress tidak diinput dan selalu diturunkan dari status.

| Kode Enum | Label UI | Progress |
|----------|----------|:--------:|
| `COMPANION_NOT_PROCESSED` | Belum Diproses | 0% |
| `WAITING_AUDIT_SCHEDULE` | Menunggu Jadwal Audit | 15% |
| `AUDIT_PREPARATION` | Persiapan Audit | 30% |
| `FIELD_EVIDENCE_INCOMPLETE` | Bukti Lapangan Belum Lengkap | 40% |
| `AUDIT_SCHEDULED` | Jadwal Audit Ditentukan | 55% |
| `AUDIT_IN_PROGRESS` | Audit Berlangsung | 75% |
| `AUDIT_COMPLETED` | Audit Selesai | 90% |
| `WAITING_CLIENT_CORRECTION` | Menunggu Perbaikan Klien | 95% |
| `ASSISTANCE_COMPLETED` | Pendampingan Selesai | 100% |

---

## Status Auditor dan Progress Auditor

Status dipilih manual oleh Auditor yang ditugaskan. Empat milestone pasca-audit dapat dipilih oleh Admin Perusahaan. Progress tidak diinput dan selalu diturunkan dari status.

| Kode Enum | Label UI | Progress |
|----------|----------|:--------:|
| `AUDITOR_NOT_PROCESSED` | Belum Diproses | 0% |
| `DOCUMENT_REVIEW` | Pemeriksaan Dokumen | 10% |
| `WAITING_FIELD_AUDIT` | Menunggu Audit Lapangan | 20% |
| `FIELD_AUDIT_COMPLETED` | Audit Lapangan Selesai | 35% |
| `NONCONFORMITY_FOUND` | Ada Ketidaksesuaian | 45% |
| `WAITING_CORRECTIVE_EVIDENCE` | Menunggu Bukti Perbaikan | 55% |
| `CORRECTION_ACCEPTED` | Perbaikan Diterima | 65% |
| `AUDIT_REPORT_COMPLETED` | Laporan Audit Selesai | 75% |
| `WAITING_FATWA_SESSION` | Menunggu Sidang Fatwa | 82% |
| `FATWA_SESSION_COMPLETED` | Sidang Fatwa Selesai | 90% |
| `WAITING_BPJPH_ISSUANCE` | Menunggu Penerbitan BPJPH | 95% |
| `HALAL_CERTIFICATE_ISSUED` | Sertifikat Halal Terbit | 100% |

---

## Modul Sertifikat

| Kode Enum | Label UI | Keterangan |
|----------|----------|----------------|
| `NOT_STARTED` | Belum Diproses | Belum upload |
| `WAITING_UPLOAD` | Menunggu Upload | Menunggu Admin Perusahaan |
| `ISSUED` | Terbit | Sertifikat tersedia |

---

## Modul Pembayaran

Status dihitung berdasarkan seluruh Invoice.

| Kode Enum | Label UI | Keterangan |
|----------|----------|----------------|
| `NO_INVOICE` | Belum Ada Invoice | Belum membuat Invoice |
| `UNPAID` | Belum Bayar | Invoice belum dibayar |
| `PARTIAL` | Sebagian | Sebagian Invoice telah dibayar |
| `PAID` | Lunas | Seluruh Invoice telah lunas |

---

# Status Invoice

| Kode Enum | Label UI | Keterangan |
|----------|----------|----------------|
| `DRAFT` | Draft | Belum dikirim |
| `PUBLISHED` | Diterbitkan | Sudah dikirim |
| `PARTIAL` | Sebagian | Dibayar sebagian |
| `PAID` | Lunas | Sudah lunas |
| `CANCELLED` | Dibatalkan | Tidak berlaku |

---

# Status Payment

| Kode Enum | Label UI | Keterangan |
|----------|----------|----------------|
| `PENDING` | Menunggu Verifikasi | Bukti pembayaran diterima |
| `VERIFIED` | Terverifikasi | Pembayaran valid |
| `REJECTED` | Ditolak | Pembayaran ditolak |

---

# Status Notification

| Kode Enum | Label UI | Keterangan |
|----------|----------|----------------|
| `UNREAD` | Belum Dibaca | Belum dibuka |
| `READ` | Sudah Dibaca | Sudah dibuka |

Status Notification merupakan nilai turunan:

- `UNREAD` jika `read_at` kosong
- `READ` jika `read_at` tersedia

Database tidak menyimpan kolom status atau `is_read` terpisah.

---

# Status User

| Kode Enum | Label UI | Keterangan |
|----------|----------|----------------|
| `ACTIVE` | Aktif | Dapat Login |
| `INACTIVE` | Nonaktif | Tidak dapat Login |

---

# Status Record Dokumen

Status ini berlaku untuk satu record/file dokumen, bukan Status Modul Dokumen.

| Kode Enum | Label UI | Keterangan |
|----------|----------|----------------|
| `UPLOADED` | Diunggah | Versi aktif telah diunggah |
| `REPLACED` | Diganti | Versi lama telah digantikan |
| `ARCHIVED` | Diarsipkan | Dokumen tidak lagi aktif |

---

# Status Tugas

| Kode Enum | Label UI | Keterangan |
|----------|----------|----------------|
| `TODO` | Belum | Tugas siap dikerjakan |
| `IN_PROGRESS` | Proses | Pekerjaan sedang berlangsung |
| `COMPLETED` | Selesai | Tugas telah selesai |

Prioritas Tugas menggunakan `LOW`, `MEDIUM`, `HIGH`, dan `CRITICAL`.

Prioritas Notification menggunakan `LOW`, `MEDIUM`, dan `HIGH` sesuai `08-notification.md`.

---

# Trigger Perubahan Status

| Trigger | Status Baru |
|-----------|----------------|
| Lead Deal | Menunggu Aktivasi |
| Pembayaran Aktivasi Diverifikasi | Aktif untuk Client Langsung; Client Mitra menunggu kedua Invoice Aktivasi dalam billing group Lunas |
| Workflow Dimulai | Operasional |
| Workflow A & B Selesai | Menunggu Invoice Negara |
| Invoice Negara Diunggah | Menunggu Sertifikat |
| Sertifikat Diunggah dan masih ada Invoice belum lunas | Menunggu Pelunasan |
| Sertifikat Diunggah dan semua Invoice lunas | Selesai |
| Semua Invoice Lunas setelah Sertifikat Terbit | Selesai |

---

# Progress Project

Progress Project keseluruhan bersifat read-only dan dihitung server dari milestone wajib pada jalur Entry, Pendamping, Auditor, Sertifikat, dan pembayaran. Status jalur dipilih manual oleh role berwenang, tetapi persentase jalur selalu diturunkan dari mapping status resmi.

Rumus:

`progress_percent = jumlah langkah wajib selesai / jumlah seluruh langkah wajib × 100`

Aturan:

- langkah opsional tidak masuk denominator
- Workflow A dan Workflow B dihitung sebagai jalur paralel
- revisi mengembalikan langkah terkait ke status belum selesai
- progress 100% hanya ketika Status Project = Selesai
- nilai progress tidak boleh diedit manual; API hanya menerima kode status dan catatan

Rumus langkah wajib berlaku untuk progress Project keseluruhan, bukan untuk tiga angka progress jalur. Nilai keseluruhan tidak boleh dihitung sebagai rata-rata sederhana karena jalur dapat berjalan paralel. Perubahan status mundur wajib memiliki alasan; setiap transisi menyimpan aktor, waktu, status sebelum/sesudah, dan histori append-only. Status final tetap tunduk pada prasyarat workflow, Sertifikat, dan pembayaran.

Dashboard Klien menampilkan status dan persentase ketiga jalur, tahap saat ini, langkah selesai, dan status publik. Catatan internal, Assignment, serta alasan revisi internal tidak ditampilkan.

## Pengubah Status Jalur

| Jalur | Role yang Dapat Mengubah |
|---|---|
| Entry | Entry yang ditugaskan; SPV Entry untuk review dan koreksi |
| Pendamping | Pendamping Auditor yang ditugaskan |
| Auditor 0%–75% | Auditor yang ditugaskan |
| Auditor 82%–100% | Admin Perusahaan |
| Semua jalur | Super Admin sebagai override dengan alasan wajib |

Role lain hanya melihat kecuali permission eksplisit baru ditetapkan pada `03-role-permission.md`.

---

# Rule Workflow

Workflow A selesai

DAN

Workflow B selesai

↓

Status Project berubah menjadi

Menunggu Invoice Negara

---

# Rule Validasi

Project tidak boleh menjadi:

Sertifikat Terbit

apabila

Workflow A belum selesai.

Project tidak boleh menjadi:

Selesai

apabila

masih terdapat Invoice yang belum lunas.

Project juga tidak boleh menjadi Selesai apabila Sertifikat belum Terbit.

---

# Aturan Kode Enum dan Label

Seluruh Status wajib menggunakan Enum.

Tidak boleh menggunakan String bebas.

Database, API, query parameter, dan kode program menggunakan nilai pada kolom **Kode Enum**.

UI dan narasi bisnis menggunakan nilai pada kolom **Label UI**.

Contoh

✓

ACTIVE

COMPLETED

REJECTED

REVISION

×

aktif

Aktif

Sedang Aktif

done

selesai

---

# Referensi

Workflow

02-workflow.md

Database

04-database.md

API

05-api.md

Notification

08-notification.md

========== D:\docs\08-notification.md ==========
# 08. Notification

## Tujuan

Dokumen ini mendefinisikan sistem Notifikasi Internal (In-App Notification) pada PHC System.

Notifikasi digunakan untuk memberi tahu User bahwa terdapat aktivitas, perubahan status, atau tugas baru yang memerlukan perhatian.

Dokumen ini hanya membahas notifikasi di dalam website.

---

# Referensi

Dokumen terkait:

- 02-workflow.md
- 03-role-permission.md
- 04-database.md
- 07-status.md

Database:

- database/notifications.md

UI:

- ui/dashboard.md

---

# Tujuan Notifikasi

Notifikasi digunakan untuk:

- Memberitahu adanya tugas baru.
- Memberitahu perubahan status.
- Memberitahu adanya revisi.
- Memberitahu pembayaran.
- Memberitahu proses selesai.

Notifikasi bukan media komunikasi.

---

# Jenis Notifikasi

PHC System memiliki satu jenis notifikasi.

## In-App Notification

Notifikasi muncul di dalam website.

Lokasi:

- Icon Bell pada Header
- Notification Dropdown
- Halaman Semua Notifikasi

---

# Struktur Notifikasi

Setiap notifikasi memiliki:

- Judul
- Pesan
- Jenis
- Project
- Tujuan User
- Status Dibaca
- Waktu

Contoh

Judul

```
Invoice Baru
```

Pesan

```
Invoice Aktivasi untuk PHC-HAL-2026-0008 telah diterbitkan.
```

---

# Status Notifikasi

| Kode Enum | Label UI | Keterangan |
|---------|------------|------------|
| `UNREAD` | Belum Dibaca | Belum dibuka |
| `READ` | Sudah Dibaca | Sudah dibuka |

Referensi:

07-status.md

Arsip bukan Status Notification. Notifikasi yang diarsipkan tetap memiliki status baca dan ditandai terpisah melalui `archived_at`.

---

# Trigger Notifikasi

Notifikasi dibuat berdasarkan Event Sistem.

User tidak dapat membuat notifikasi secara manual.

---

# Daftar Event

| Kode Event | Nama Event |
|---|---|
| `LEAD_DEAL` | Lead Deal |
| `INVOICE_CREATED` | Invoice Dibuat |
| `PAYMENT_VERIFIED` | Pembayaran Diverifikasi |
| `DOCUMENTS_COMPLETED` | Dokumen Lengkap |
| `ENTRY_COMPLETED` | Entry Selesai |
| `ENTRY_REVISION_REQUESTED` | Entry Direvisi |
| `ENTRY_APPROVED` | Entry Disetujui |
| `AUDIT_SCHEDULED` | Audit Dijadwalkan |
| `AUDIT_COMPLETED` | Audit Selesai |
| `AUDIT_REVISION_REQUESTED` | Audit Direvisi |
| `AUDIT_APPROVED` | Audit Disetujui |
| `WORKFLOW_COMPLETED` | Workflow Selesai |
| `CERTIFICATE_UPLOADED` | Sertifikat Diunggah |
| `PAYMENT_COMPLETED` | Pembayaran Lunas |

Kode Event digunakan oleh database, API, queue, dan kode program. Nama Event digunakan pada dokumentasi bisnis dan UI.

## Lead Deal

Trigger

Marketing mengubah Lead menjadi Deal.

Penerima

Finance

Pesan

```
Lead baru telah menjadi Project dan siap dibuatkan Invoice Aktivasi.
```

---

## Invoice Dibuat

Trigger

Finance menerbitkan Invoice.

Penerima

Marketing

Admin

Pesan

```
Invoice Aktivasi telah diterbitkan.
```

---

## Pembayaran Diverifikasi

Trigger

Finance memverifikasi pembayaran.

Penerima

Admin

Pesan

```
Project telah aktif dan siap diproses.
```

---

## Dokumen Lengkap

Trigger

Admin Perusahaan menyelesaikan upload dokumen wajib.

Penerima

Entry

Pesan

```
Dokumen Project telah lengkap dan siap di-entry ke SIHALAL.
```

---

## Entry Selesai

Trigger

Entry menekan tombol Selesai.

Penerima

SPV Entry

Pesan

```
Project menunggu Review Entry.
```

---

## Entry Direvisi

Trigger

SPV memilih Revisi.

Penerima

Entry

Pesan

```
Entry memerlukan revisi.
```

---

## Entry Disetujui

Trigger

SPV memilih Approve.

Penerima

Pendamping Auditor

Pesan

```
Workflow Entry telah selesai.
```

---

## Audit Dijadwalkan

Trigger

Pendamping membuat jadwal audit.

Penerima

Auditor

Pesan

```
Audit telah dijadwalkan.
```

---

## Audit Selesai

Trigger

Pendamping mengirim hasil audit.

Penerima

Auditor

Pesan

```
Hasil audit menunggu review.
```

---

## Audit Direvisi

Trigger

Auditor memilih Revisi.

Penerima

Pendamping Auditor

Pesan

```
Audit memerlukan revisi.
```

---

## Audit Disetujui

Trigger

Auditor memilih Approve.

Penerima

Admin Perusahaan

Pesan

```
Workflow Audit telah selesai.
```

---

## Workflow Selesai

Trigger

Workflow A dan Workflow B selesai.

Penerima

Admin Perusahaan

Pesan

```
Project siap memasuki proses BPJPH.
```

---

## Sertifikat Diunggah

Trigger

Admin Perusahaan mengunggah sertifikat.

Penerima

Finance

Marketing

Pesan

```
Sertifikat Halal telah tersedia.
```

---

## Pembayaran Lunas

Trigger

Seluruh Invoice telah lunas.

Penerima

Marketing

Manager Operasional

Direktur

Pesan

```
Project telah selesai.
```

---

# Prioritas

| Kode Enum | Label UI | Keterangan |
|---------|------------|------------|
| `HIGH` | Tinggi | Memerlukan tindakan segera |
| `MEDIUM` | Sedang | Memerlukan tindakan |
| `LOW` | Rendah | Informasi |

---

# Tampilan

Notification Bell

↓

Dropdown

↓

Halaman Semua Notifikasi

Notifikasi terbaru berada di urutan paling atas.

---

# Badge

Icon Bell menampilkan jumlah notifikasi yang belum dibaca.

Contoh

```
🔔 7
```

Badge otomatis berkurang ketika User membaca notifikasi.

Badge pada navigation menu **Tugas** merupakan indikator terpisah. Nilainya berasal dari jumlah Task milik User yang belum berstatus Selesai, bukan dari jumlah Notification yang belum dibaca.

---

# Mark as Read

User dapat:

- Membaca satu notifikasi.
- Menandai semua sebagai sudah dibaca.

---

# Redirect

Setiap notifikasi memiliki tujuan.

Contoh

Invoice Baru

↓

Klik

↓

Membuka halaman Invoice.

Entry Direvisi

↓

Klik

↓

Membuka Project terkait.

Audit Direvisi

↓

Klik

↓

Membuka Project terkait.

Untuk role Klien, seluruh redirect tetap berada di `/dashboard` dan membuka section terkait. Notifikasi tidak boleh mengarahkan Klien ke `/clients`, `/projects`, `/payments`, `/notifications`, atau dynamic route operasional.

---

# Masa Simpan

Notifikasi tidak dihapus otomatis.

Notifikasi tetap disimpan sebagai histori.

Penghapusan hanya dapat dilakukan oleh sistem apabila terdapat kebijakan retensi data.

---

# Activity Log

Pembuatan notifikasi tidak perlu membuat Activity Log.

Namun Event yang memicu notifikasi wajib tercatat pada Activity Log.

Referensi:

database/logs.md

---

# Business Rules

- Notifikasi hanya dikirim kepada Role yang berkepentingan.
- Satu Event dapat menghasilkan lebih dari satu Notifikasi.
- Notifikasi tidak boleh dikirim dua kali untuk Event yang sama.
- Pasangan Invoice Client dan Invoice Partner dalam satu billing group menghasilkan satu event transaksi; notifikasi dapat menjelaskan kedua dokumen tanpa menggandakan hitungan event.
- Membaca notifikasi tidak mengubah Workflow.
- Menghapus notifikasi tidak menghapus Event.

---

# Contoh Alur

Marketing Deal

↓

Finance menerima Notifikasi

↓

Finance memeriksa dan menerbitkan Invoice

↓

Admin Perusahaan menerima Notifikasi

↓

Admin Perusahaan upload Dokumen

↓

Entry menerima Notifikasi

↓

SPV menerima Notifikasi

↓

Pendamping menerima Notifikasi

↓

Auditor menerima Notifikasi

↓

Admin Perusahaan menerima Notifikasi

↓

Finance menerima Notifikasi

↓

Project Selesai

========== D:\docs\09-ui-ux.md ==========
# 09. UI / UX

## Tujuan

Dokumen ini mendefinisikan prinsip User Interface (UI) dan User Experience (UX) pada PHC System.

Tujuannya adalah memastikan seluruh halaman memiliki tampilan, perilaku, dan pola interaksi yang konsisten.

Dokumen ini tidak menjelaskan desain setiap halaman secara detail.

Spesifikasi masing-masing halaman terdapat pada folder `/ui`.

---

# Referensi

Dokumen terkait:

- 02-workflow.md
- 03-role-permission.md
- 06-routing.md
- 07-status.md
- 10-design-system.md

Detail Halaman:

- ui/dashboard.md
- ui/leads.md
- ui/klien.md
- ui/invoice.md
- ui/pembayaran.md
- ui/tugas.md
- ui/laporan.md
- ui/settings.md

---

# Filosofi UI

PHC System merupakan aplikasi operasional.

Prioritas utama adalah:

- Cepat digunakan
- Mudah dipahami
- Sedikit klik
- Konsisten
- Fokus pada pekerjaan

Visual menarik bukan tujuan utama.

Efisiensi operasional lebih diutamakan.


---

# Prinsip UX

Seluruh halaman mengikuti prinsip berikut.

## Simple

Informasi penting langsung terlihat.

---

## Consistent

Komponen yang sama memiliki perilaku yang sama.

---

## Efficient

Semua pekerjaan dapat diselesaikan dengan klik seminimal mungkin.

---

## Predictable

User dapat menebak lokasi tombol dan informasi.

---

## Responsive

Aplikasi dapat digunakan pada Desktop maupun Tablet.

Desktop merupakan prioritas utama.

---

# Layout Aplikasi

Layout utama terdiri dari:

Header

↓

Sidebar

↓

Content

↓

Footer (opsional)

---

# Header

Header berisi:

- Logo
- Judul Halaman
- Global Search
- Notification
- Profile Menu

Header selalu terlihat saat berpindah halaman.

---

# Sidebar

Sidebar digunakan sebagai navigasi utama.

Menu yang tampil mengikuti Role User.

Sidebar dapat:

- Expand
- Collapse

---

# Content Area

Content merupakan area kerja utama.

Setiap halaman memiliki:

- Page Title
- Breadcrumb
- Action Bar
- Content

---

# Struktur Halaman

Setiap halaman menggunakan struktur berikut.

Page Header

↓

Filter

↓

Action

↓

Table / Card

↓

Pagination

---

# Navigasi

User tidak boleh melakukan navigasi yang berlebihan.

Target maksimal:

3 klik menuju informasi utama.

---

# Dashboard

Dashboard menampilkan Dashboard Progres Operasional organisasi untuk seluruh staf internal selain Super Admin, Dashboard Administrasi Sistem untuk Super Admin, dan ringkasan data milik sendiri untuk role Klien.

Dashboard Progres Operasional mengikuti susunan:

- header PHC Halal Progress Dashboard
- dua baris KPI
- ringkasan tahap dan panduan cepat
- bar chart distribusi tahap sertifikasi
- donut chart kondisi pembaruan data
- daftar Project prioritas

Dashboard bukan halaman CRUD. Satu-satunya perubahan kontekstual yang diperbolehkan adalah dropdown Status Entry, Pendamping, dan Auditor bagi role yang berwenang. Persentase selalu otomatis mengikuti status.

Untuk role Klien, Dashboard adalah satu-satunya halaman aplikasi dan seluruh informasi bersifat read-only.

Dashboard berisi:

- Statistik
- Progress
- Notifikasi
- Tugas
- Aktivitas Terbaru

Dashboard Klien juga berisi detail Client, progress Project, dokumen publik, Pembayaran, Sertifikat, dan Timeline miliknya.

Action, dropdown, tab, shortcut, dan menu yang tidak berizin tidak dirender. Navigasi langsung ke web route yang tidak berizin kembali ke `/dashboard`, sehingga tidak ada halaman 403 yang terlihat oleh pengguna.

Referensi:

ui/dashboard.md

---

# Halaman Master

Contoh:

- Leads
- Clients
- Users

Menggunakan tampilan:

Filter

↓

Table

↓

Drawer Detail

↓

Modal Edit

Tidak menggunakan halaman detail terpisah kecuali diperlukan.

---

# Halaman Operasional

Contoh:

Clients

Projects

Workflow

Menggunakan:

Table

↓

Drawer

↓

Tab

↓

Action

User tidak perlu berpindah halaman untuk pekerjaan umum.

---

# Drawer

Drawer digunakan untuk:

- Melihat Detail
- Edit Ringan
- Progress
- Timeline
- Activity Log

Drawer lebih diutamakan daripada halaman baru.

---

# Modal

Modal digunakan untuk:

- Konfirmasi
- Form Singkat
- Upload
- Approval
- Revisi

Modal tidak digunakan untuk Form yang panjang.

---

# Form

Form mengikuti prinsip berikut.

- Label jelas
- Placeholder seperlunya
- Validasi langsung
- Error di bawah field
- Required diberi tanda (*)

---

# Tabel

Sebagian besar data menggunakan Table.

Tabel mendukung:

- Search
- Filter
- Sorting
- Pagination
- Column Resize (opsional)
- Column Hide (opsional)

---

# Search

Search selalu berada di atas Table.

Search bersifat realtime atau menggunakan tombol Search.

---

# Filter

Filter ditempatkan sebelum Table.

Contoh:

- Status
- Marketing
- Tahun
- Jenis Pengurusan
- Jenis Paket

Filter dapat digabungkan.

---

# Sorting

Setiap kolom yang relevan dapat diurutkan.

Contoh:

- Nama
- Tanggal
- Nominal
- Status

---

# Pagination

Pagination berada di bawah Table.

Informasi yang ditampilkan:

- Total Data
- Halaman
- Data per Halaman

---

# Empty State

Apabila tidak ada data.

Tampilkan:

- Ilustrasi sederhana
- Pesan
- Tombol aksi (jika diperlukan)

Contoh:

```
Belum ada Invoice.
```

---

# Loading State

Saat mengambil data.

Gunakan:

- Skeleton
- Loading Spinner

Hindari halaman kosong.

---

# Error State

Jika terjadi kesalahan.

Tampilkan:

- Pesan Error
- Tombol Muat Ulang

---

# Success Feedback

Setelah aksi berhasil.

Gunakan:

- Toast Notification

Contoh:

```
Invoice berhasil dibuat.
```

---

# Confirmation

Aksi penting memerlukan konfirmasi.

Contoh:

- Delete
- Cancel
- Approve
- Reject

---

# Aturan Aksi Data

- Bulk Action dinonaktifkan pada halaman operasional.
- Delete tidak ditampilkan.
- Create manual hanya tersedia pada menu Leads.
- Resource setelah Lead Deal dibuat otomatis oleh workflow.
- Context action seperti **Buat Akun**, Publish, Submit, Approve, Revisi, Verifikasi, dan Selesai tetap tersedia sesuai Role dan status.

---

# Visibility Berdasarkan Permission

- Komponen yang tidak diizinkan tidak dirender.
- Berlaku untuk navigation menu, tombol, tab, action, shortcut, widget, dan link.
- User tidak melihat halaman penolakan akses.
- Akses URL langsung diarahkan ke halaman aman yang dapat diakses, dengan prioritas Dashboard.
- Tampilkan pesan netral tanpa membocorkan nama resource atau permission internal.
- Backend tetap wajib menjalankan authorization dan ownership scope.

---

# Status

Status menggunakan Badge.

Contoh:

Aktif

Selesai

Review

Revisi

Lunas

Referensi:

07-status.md

---

# Workflow

Workflow ditampilkan dalam bentuk Step Progress.

Contoh:

Dokumen

↓

Entry

↓

SPV

↓

Audit

↓

Sertifikat

↓

Selesai

---

# Activity Log

Activity Log ditampilkan dalam Timeline.

Urutan:

Terbaru di atas.

---

# Notification

Notification menggunakan:

- Bell Icon
- Badge
- Dropdown
- Halaman Semua Notifikasi

Referensi:

08-notification.md

---

# Aksesibilitas

Seluruh halaman harus:

- Mendukung navigasi keyboard
- Memiliki kontras yang baik
- Menggunakan ukuran teks yang mudah dibaca
- Memiliki label pada seluruh input

---

# Responsive

Prioritas tampilan:

1. Desktop
2. Tablet

Mobile hanya mendukung fungsi dasar.

---

# Konsistensi

Komponen yang sama harus memiliki:

- Warna yang sama
- Ukuran yang sama
- Posisi yang sama
- Perilaku yang sama

---

# Detail Halaman

Dokumen ini hanya menjelaskan prinsip UI.

Detail setiap halaman terdapat pada folder:

ui/

========== D:\docs\10-design-system.md ==========
# 10. Design System

## Tujuan

Dokumen ini mendefinisikan Design System yang digunakan pada PHC System.

Tujuan utama Design System adalah menjaga konsistensi tampilan, meningkatkan efisiensi pengembangan, dan memudahkan pemeliharaan antarmuka.

Seluruh halaman pada PHC System wajib menggunakan komponen yang didefinisikan pada dokumen ini.

---

# Referensi

Dokumen terkait:

- 09-ui-ux.md
- 14-brand-guideline.md

Nilai brand dasar seperti warna, font, radius, dan shadow bersumber dari `14-brand-guideline.md`. Dokumen ini menerapkan nilai tersebut pada komponen UI.

UI Detail:

- ui/dashboard.md
- ui/leads.md
- ui/klien.md
- ui/invoice.md
- ui/pembayaran.md
- ui/tugas.md
- ui/laporan.md
- ui/settings.md

---

# Prinsip Design

Design System mengikuti prinsip berikut.

- Consistent
- Simple
- Readable
- Reusable
- Accessible

---

# Filosofi

PHC System merupakan aplikasi operasional.

Prioritas utama:

- Kejelasan informasi
- Kecepatan bekerja
- Konsistensi
- Kemudahan membaca data

Visual dekoratif bukan prioritas.


---

# Grid System

Gunakan Layout 12 Column.

Content maksimal:

```
1440px
```

Container mengikuti ukuran layar.

---

# Spacing

Gunakan skala spacing.

| Token | Ukuran |
|---------|---------|
| xs | 4px |
| sm | 8px |
| md | 16px |
| lg | 24px |
| xl | 32px |
| 2xl | 48px |
| 3xl | 64px |

Jangan menggunakan nilai spacing acak.

---

# Border Radius

Gunakan radius yang konsisten.

| Token | Ukuran |
|---------|---------|
| sm | 4px |
| md | 8px |
| lg | 12px |
| xl | 16px |

---

# Shadow

Gunakan maksimal tiga tingkat Shadow.

| Level | Penggunaan |
|---------|------------|
| Small | Card |
| Medium | Dropdown |
| Large | Modal |

---

# Typography

Gunakan maksimal tiga ukuran Heading.

| Style | Penggunaan |
|---------|------------|
| H1 | Halaman |
| H2 | Section |
| H3 | Card |

Body:

- Body Large
- Body
- Small

---

# Font Weight

| Weight | Penggunaan |
|----------|------------|
| Regular | Isi |
| Medium | Label |
| Semibold | Subjudul |
| Bold | Judul |

---

# Color Palette

## Primary

Digunakan untuk:

- Button Primary
- Link
- Active State

---

## Success

Digunakan untuk:

- Berhasil
- Approved
- Lunas

---

## Warning

Digunakan untuk:

- Menunggu
- Review
- Proses

---

## Danger

Digunakan untuk:

- Error
- Revisi
- Delete

---

## Neutral

Digunakan untuk:

- Background
- Border
- Text
- Divider

---

# Icon

Gunakan satu library icon.

Contoh:

- Lucide
- Heroicons

Jangan mencampur beberapa library icon.

---

# Logo

Logo hanya digunakan pada:

- Login
- Sidebar
- Header

Logo tidak boleh dimodifikasi.

---

# Button

Jenis Button.

## Primary

Aksi utama.

Contoh:

- Simpan
- Terbitkan Invoice

---

## Secondary

Aksi tambahan.

---

## Outline

Aksi alternatif.

---

## Ghost

Aksi ringan.

---

## Danger

Aksi berbahaya.

Contoh:

Delete

Cancel

---

# Input

Seluruh Input memiliki:

- Label
- Placeholder
- Helper Text (opsional)
- Error Message

---

# Select

Gunakan Searchable Select apabila data lebih dari 20 item.

---

# Checkbox

Digunakan untuk Multi Selection.

---

# Radio

Digunakan untuk pilihan tunggal.

---

# Switch

Digunakan untuk nilai:

Aktif

atau

Nonaktif

---

# Badge

Badge digunakan untuk Status.

Contoh:

Aktif

Review

Revisi

Lunas

Referensi:

07-status.md

---

# Alert

Jenis Alert.

- Success
- Warning
- Error
- Info

---

# Toast

Toast digunakan untuk Feedback.

Contoh:

```
Data berhasil disimpan.
```

---

# Card

Card digunakan untuk:

- Statistik
- Ringkasan
- Dashboard

## Dashboard Progres Operasional

Dashboard internal non–Super Admin mengikuti hierarki visual referensi:

- header Primary Dark
- KPI Total Klien menggunakan Primary
- Proses Entry menggunakan Gold
- Menunggu Audit menggunakan Primary Light
- Sertifikat Terbit menggunakan Success
- Audit 7 Hari menggunakan Info
- Proses Revisi menggunakan Gold Dark
- Perlu Follow Up menggunakan Warning
- Kritis menggunakan Danger

Gunakan token warna resmi dari `14-brand-guideline.md`, bukan hex baru pada komponen. Semua angka KPI wajib memiliki label teks. Chart tidak boleh membedakan kategori hanya dengan warna.

Dropdown status menampilkan label, progress otomatis, dan konfirmasi saat nilai turun. Pengguna tanpa permission melihat badge, bukan kontrol disabled yang mengisyaratkan action tersembunyi.

---

# Table

Table merupakan komponen utama aplikasi.

Mendukung:

- Search
- Filter
- Sort
- Pagination
- Loading
- Empty State

---

# Drawer

Drawer digunakan untuk:

- Detail Data
- Timeline
- Workflow
- Activity Log

Drawer lebih diprioritaskan dibanding halaman detail.

---

# Modal

Modal digunakan untuk:

- Konfirmasi
- Approval
- Revisi
- Upload
- Form Singkat

---

# Tabs

Tabs digunakan untuk mengelompokkan informasi.

Contoh:

Informasi

Dokumen

Pembayaran

Timeline

Activity Log

---

# Breadcrumb

Gunakan pada seluruh halaman kecuali Login.

---

# Notification

Gunakan Bell Icon.

Badge menunjukkan jumlah notifikasi yang belum dibaca.

Referensi:

08-notification.md

---

# Loading

Gunakan:

- Skeleton
- Spinner

Hindari halaman kosong saat Loading.

---

# Empty State

Gunakan:

- Icon
- Judul
- Deskripsi
- Tombol (opsional)

---

# Error State

Tampilkan:

- Pesan Error
- Tombol Coba Lagi

---

# Responsive

Prioritas:

1. Desktop
2. Tablet
3. Mobile

Desktop merupakan target utama aplikasi.

---

# Accessibility

Seluruh komponen wajib:

- Mendukung Keyboard Navigation
- Memiliki Focus State
- Memiliki Contrast yang baik
- Memiliki Label yang jelas

---

# Penamaan Komponen

Gunakan PascalCase.

Contoh:

Button

DataTable

WorkflowCard

NotificationDropdown

ProjectDrawer

InvoiceCard

---

# Reusability

Komponen harus dapat digunakan kembali.

Hindari membuat komponen baru apabila fungsi yang sama sudah tersedia.

---

# Konsistensi

Semua halaman wajib menggunakan Design System ini.

Tidak diperbolehkan membuat variasi komponen tanpa alasan yang jelas.

Perubahan Design System harus diperbarui pada dokumen ini terlebih dahulu.

========== D:\docs\11-folder-structure.md ==========
# 11. Folder Structure

## Tujuan

Dokumen ini menetapkan struktur source code PHC System sebagai Laravel monolith berbasis Filament 5, Livewire 4, Volt, Blade, dan Alpine.js.

Dokumen ini menggantikan pola SPA React/TypeScript. File `.tsx`, React Hook, Axios client, React Provider, dan folder `src/` tidak digunakan.

---

# Arsitektur Kanonik

- Panel operasional dibuat dengan Filament 5.
- Interaksi UI internal dibuat dengan Filament Action, Livewire, atau Volt; UI tidak memanggil REST API PHC sendiri melalui Axios/fetch.
- Blade dipakai untuk view, layout, dan komponen pendukung.
- Alpine.js hanya untuk interaksi ringan di browser.
- REST API pada `routes/api.php` dan `app/Http/Controllers/Api/V1/` disediakan untuk integrasi atau konsumen eksternal yang disetujui, bukan sebagai backend khusus UI internal.
- Business rule berada pada Action/Service/Domain layer dan dipakai bersama oleh Filament, Livewire, queue, dan API controller.

Referensi kontrak integrasi: `05-api.md`.

---

# Struktur Root

```text
app/
bootstrap/
config/
database/
public/
resources/
routes/
storage/
tests/
```

Struktur mengikuti konvensi Laravel. Tidak ada folder root `src/`.

---

# Struktur `app/`

```text
app/
├── Actions/
├── Domain/
│   ├── Clients/
│   ├── Leads/
│   ├── Partners/
│   ├── Projects/
│   ├── Documents/
│   ├── Workflow/
│   ├── Tasks/
│   ├── Payments/
│   ├── Certificates/
│   ├── Notifications/
│   ├── Reports/
│   └── Settings/
├── Enums/
├── Events/
├── Filament/
│   ├── Pages/
│   ├── Resources/
│   └── Widgets/
├── Http/
│   ├── Controllers/
│   │   └── Api/
│   │       └── V1/
│   ├── Middleware/
│   └── Requests/
├── Jobs/
├── Listeners/
├── Livewire/
├── Models/
├── Notifications/
├── Policies/
├── Providers/
└── Support/
```

## Domain

Setiap domain bisnis berada di `app/Domain/{Domain}/`. Struktur internal dibuat hanya bila domain membutuhkannya:

```text
app/Domain/Projects/
├── Actions/
├── Data/
├── Queries/
├── Services/
└── Support/
```

Tidak semua domain wajib memiliki semua folder. Jangan membuat folder kosong atau domain baru tanpa kebutuhan yang didokumentasikan.

## Filament

- `app/Filament/Resources/`: Resource CRUD/panel yang diizinkan.
- `app/Filament/Pages/`: halaman panel yang bukan Resource.
- `app/Filament/Widgets/`: widget Dashboard.
- Form, table, action, dan infolist berada dekat Resource/Page yang menggunakannya sesuai konvensi Filament 5.

## HTTP

- `app/Http/Controllers/`: controller web bila diperlukan.
- `app/Http/Controllers/Api/V1/`: controller API integrasi yang mengikuti `05-api.md`.
- `app/Http/Requests/`: validasi request HTTP/API.
- `app/Http/Middleware/`: middleware Laravel.

## Livewire dan Volt

- `app/Livewire/`: class Livewire bila tidak memakai Volt.
- `resources/views/livewire/`: view atau single-file component Volt.
- Komponen tidak menyimpan business rule; panggil Action/Service domain.

## Model dan Data Pendukung

- `app/Models/`: Eloquent model dan relation.
- `app/Enums/`: enum yang telah didefinisikan pada `07-status.md` atau dokumen resmi lain.
- `app/Policies/`: otorisasi model/action.
- `app/Notifications/`: notifikasi Laravel.
- `app/Events/`, `app/Listeners/`, dan `app/Jobs/`: event-driven process dan pekerjaan asynchronous.
- `app/Support/`: helper lintas domain yang tidak mengandung business rule spesifik.

---

# Struktur `resources/`

```text
resources/
├── css/
│   └── app.css
├── js/
│   ├── app.js
│   └── bootstrap.js
└── views/
    ├── components/
    ├── filament/
    ├── livewire/
    └── layouts/
```

- Tailwind CSS dan asset frontend dibangun melalui Vite.
- JavaScript hanya untuk bootstrap, Alpine, atau kebutuhan browser yang tidak dapat ditangani Livewire/Filament.
- Jangan membuat API client Axios, React component, React hook, atau TypeScript SPA layer.

---

# Struktur `routes/`

```text
routes/
├── web.php
├── api.php
├── console.php
└── channels.php
```

- `web.php`: route web non-Filament bila diperlukan.
- Panel dan route Filament mengikuti konfigurasi panel Filament, bukan daftar route React.
- `api.php`: endpoint integrasi yang telah disetujui pada `05-api.md`.
- `channels.php`: authorization Reverb/broadcasting.

---

# Struktur `database/`

```text
database/
├── factories/
├── migrations/
└── seeders/
```

Migration hanya merealisasikan kontrak pada `04-database.md` dan seluruh file `database/*.md`. Seeder hanya membuat master data yang telah ditetapkan dokumentasi.

---

# Struktur `tests/`

```text
tests/
├── Feature/
│   ├── Filament/
│   ├── Http/
│   └── Livewire/
└── Unit/
    └── Domain/
```

Gunakan test Feature untuk panel, policy, route, dan API; gunakan test Unit untuk Action, Service, enum, dan rule domain.

---

# Konvensi Penamaan

- Namespace PHP mengikuti PSR-4 dan PascalCase: `App\Domain\Projects\Actions`.
- Nama class memakai PascalCase: `ActivateProjectAction`.
- Nama file PHP sama dengan class: `ActivateProjectAction.php`.
- Nama Blade menggunakan kebab-case: `project-summary.blade.php`.
- Nama migration mengikuti standar Laravel.
- Nama route memakai kebab-case dan parameter aman sesuai `06-routing.md`.
- Enum, role, status, dan task type tidak boleh dibuat sendiri; gunakan sumber resmi dokumentasi.

---

# Aturan Dependency

- Filament/Livewire/HTTP controller hanya mengorkestrasi input, authorization, dan response/UI.
- Action/Service domain menjadi pemilik business rule.
- Domain tidak memanggil Resource Filament atau komponen Livewire.
- API controller, Filament Action, Livewire component, Job, dan Listener menggunakan Action/Service domain yang sama.
- Resource antar domain berkomunikasi melalui Action, Event, relation model, atau query yang terdokumentasi; bukan melalui HTTP request internal ke API sendiri.

---

# Larangan

- Tidak menggunakan React, Next.js, React Hook, `.tsx`, atau React Provider.
- Tidak menggunakan Axios atau API service untuk UI internal.
- Tidak menggunakan folder root `src/`.
- Tidak menaruh business rule pada Blade, Filament Resource, Livewire component, controller, atau JavaScript.
- Tidak membuat route, tabel, enum, role, atau folder domain baru tanpa dokumentasi.

---

# Referensi

- `05-api.md`
- `06-routing.md`
- `10-design-system.md`
- `12-development-rules.md`

========== D:\docs\12-development-rules.md ==========
# 12. Development Rules

## Tujuan

Dokumen ini mendefinisikan standar pengembangan PHC System.

Seluruh Developer, AI Assistant, maupun Contributor wajib mengikuti aturan yang terdapat pada dokumen ini.

Dokumen ini menjadi acuan utama dalam proses implementasi, review, dan maintenance aplikasi.

---

# Referensi

Dokumen terkait:

- 04-database.md
- 05-api.md
- 06-routing.md
- 07-status.md
- 10-design-system.md
- 11-folder-structure.md
- engineering/README.md
- engineering/10-concurrency-and-realtime.md
- engineering/11-laravel-performance.md

---

# Prinsip Pengembangan

PHC System mengikuti prinsip berikut.

- Clean Code
- Modular
- Reusable
- Readable
- Scalable
- Secure
- Consistent

Kode yang mudah dipahami lebih diprioritaskan dibanding kode yang terlalu kompleks.

---

# Single Source of Truth

Seluruh aturan sistem hanya boleh memiliki satu sumber.

Contoh:

Status

↓

07-status.md

Role

↓

03-role-permission.md

Database

↓

04-database.md

Developer tidak diperbolehkan mendefinisikan ulang aturan tersebut di tempat lain.

---

# Business Rule

Business Rule tidak boleh ditulis langsung di UI.

Business Rule berada pada:

- Service
- Backend
- Domain Logic

UI hanya bertugas menampilkan data dan menerima input.

---

# Separation of Concern

Pisahkan tanggung jawab setiap layer.

UI internal menggunakan Filament Resource, Livewire, Volt, dan Blade. Business rule berada di Action atau Service Domain, lalu menggunakan Model, Query, dan Database. REST API hanya menjadi boundary integrasi eksternal; UI internal tidak memanggil API sendiri melalui Axios, `fetch`, Hook, atau API client browser.

Filament Resource / Livewire / Volt / Controller

↓

Action / Service Domain

↓

Model / Query / Database

Jangan mencampurkan beberapa tanggung jawab dalam satu file.

---

# Reusability

Apabila komponen telah tersedia, gunakan kembali.

Hindari membuat komponen baru dengan fungsi yang sama.

---

# DRY (Don't Repeat Yourself)

Logika yang sama tidak boleh ditulis berulang.

Gunakan:

- Helper
- Action atau Service Domain
- Blade Component atau komponen Filament/Livewire yang sudah ada

---

# KISS (Keep It Simple)

Gunakan solusi yang paling sederhana selama memenuhi kebutuhan.

Hindari abstraksi yang belum diperlukan.

---

# YAGNI (You Aren't Gonna Need It)

Jangan membuat fitur yang belum digunakan.

Implementasikan hanya kebutuhan yang telah disepakati.

---

# Penamaan

Gunakan nama yang jelas.

Baik

```
createInvoice()
```

Buruk

```
processData()
```

---

# Magic Number

Hindari angka tetap di dalam kode.

Buruk

```
if(status == 3)
```

Baik

```
if(status === PROJECT_STATUS.ACTIVE)
```

---

# Enum

Gunakan Enum untuk:

- Status
- Role
- Permission
- Notification Type
- Client Type
- Invoice Audience

Jangan menggunakan String bebas.

---

# Hardcode

Hindari Hardcode.

Contoh yang salah:

- Role
- Status
- Jenis Dokumen
- Jenis Invoice

Gunakan:

- Database
- Constant
- Enum

---

# Aturan Identitas Client dan Project

- Satu Client memiliki tepat satu Project.
- ID Client dibuat otomatis ketika Lead menjadi Deal.
- Format ID Client/ID Klien wajib `PHC-HAL-YYYY-XXXX`.
- Project menggunakan UUID internal dan tidak memiliki Business ID yang ditampilkan.
- UI, pencarian, tugas, Invoice, dan laporan menggunakan ID Client.
- Constraint unik pada `projects.client_id` wajib diterapkan.
- Seluruh Primary Key aplikasi wajib menggunakan UUID atau ULID.
- Route dan API tidak boleh menggunakan auto-increment integer, angka berurutan, atau pola `1..x`.
- Dynamic route hanya boleh menerima UUID/ULID atau Business ID yang memang aman untuk konteks tersebut.
- Server wajib resolve identifier route dan tetap menerapkan authorization serta ownership scope.

---

# Aturan Normalisasi Database

- Role hanya disimpan melalui tabel Spatie Permission; dilarang menambah `users.role`.
- Activity bisnis hanya disimpan melalui Spatie Activity Log pada tabel `activity_log`.
- Perubahan before/after disimpan di `activity_log.properties`, bukan kolom atau tabel audit kedua.
- File dan metadata fisik hanya disimpan melalui Spatie Media Library.
- Documents, Payments, Certificates, dan Users tidak menyimpan path, MIME type, ukuran, atau nama file secara duplikat.
- Status baca Notification diturunkan dari `read_at`; dilarang menambah `is_read` atau kolom status baca kedua.
- Project Assignment hanya menyimpan User internal; Client diturunkan dari `projects.client_id`.
- Field turunan tidak disimpan kecuali sebagai cache yang memiliki aturan invalidation.
- Foreign key, unique constraint, check constraint, dan index wajib mengikuti `database/*.md`.

---

# Aturan Client Mitra

- Client Type menggunakan `DIRECT` atau `PARTNER`.
- `DIRECT` berarti Client menghubungi PHC tanpa perantara; `PARTNER` berarti Client masuk melalui Mitra/perantara.
- Client Type hanya memengaruhi sumber akuisisi, relasi Partner, dan skema komersial. Client Type tidak boleh membuat percabangan yang memindahkan pelaksanaan sertifikasi dari PHC kepada Client atau Partner.
- Seluruh workflow operasional pada kedua tipe tetap dikerjakan oleh PHC.
- `PARTNER` wajib memiliki `partner_id`, Nominal Client, dan Nominal Mitra.
- Setiap event penagihan komersial Mitra menghasilkan Invoice audience Client dan Partner pada satu billing group.
- Kedua Invoice menggunakan satu Project dan satu ID Client.
- `discount_total` wajib nol untuk Invoice Mitra.
- Transaction count dihitung dengan Project unik, bukan jumlah Invoice.
- Nominal Mitra dan Invoice Partner tidak boleh dikirim ke Role Klien.

---

# Aturan Aksi Operasional

- Create manual hanya tersedia pada Leads.
- Resource lanjutan dibuat oleh event workflow.
- Bulk Action dinonaktifkan.
- Delete dinonaktifkan.
- Context action yang tervalidasi tetap diperbolehkan sesuai Role dan status.
- **Buat Akun** adalah context action khusus Super Admin dan bukan Create generik.
- Pembuatan akun Klien tidak menerima input manual dan harus idempotent.

---

# Validation

Semua input wajib divalidasi.

Validasi dilakukan:

Frontend

↓

Backend

---

# Error Handling

Seluruh Error harus ditangani.

Minimal:

- Logging
- User Friendly Message
- HTTP Status yang sesuai

---

# Logging

Gunakan Activity Log untuk aktivitas bisnis.

Gunakan System Log untuk Error aplikasi.

Keduanya memiliki fungsi berbeda.

---

# Security

Seluruh Endpoint harus:

- Authentication
- Authorization
- Validation

Tidak boleh mempercayai input dari Client.

Khusus role Klien:

- ownership scope wajib diterapkan di query/service/backend
- gunakan `users.client_id` dari session atau token yang tervalidasi
- abaikan atau tolak `client_id` dan `project_id` dari request sebagai penentu scope
- endpoint self-scoped tidak boleh menerima arbitrary Client ID
- resource milik Client lain dikembalikan sebagai 404
- pengujian authorization lintas Client wajib tersedia

Perilaku akses tanpa kewenangan:

- UI tidak merender menu, tombol, tab, action, atau link yang tidak diizinkan.
- Web route mengarahkan User ke halaman aman yang dapat diakses, dengan prioritas `/dashboard`.
- Aplikasi tidak menampilkan halaman penolakan akses.
- API memperlakukan resource di luar scope sebagai tidak tersedia dan mengembalikan 404.
- Policy, middleware, query scope, serta ownership check tetap wajib; menyembunyikan UI saja tidak cukup.

---

# Permission

Seluruh Action harus memeriksa Permission.

Contoh:

Delete Invoice

↓

Cek Permission

↓

Eksekusi

---

# Workflow

Workflow wajib mengikuti:

02-workflow.md

Developer tidak boleh mengubah alur Workflow tanpa memperbarui dokumentasi.

---

# Status

Seluruh Status wajib menggunakan:

07-status.md

Tidak diperbolehkan membuat Status baru secara langsung di kode.

---

# API

Seluruh Endpoint mengikuti:

05-api.md

Format Response harus konsisten.

---

# Database

Perubahan struktur Database wajib diperbarui pada:

04-database.md

dan

database/*.md

---

# UI

Seluruh UI mengikuti:

09-ui-ux.md

dan

10-design-system.md

---

# Folder Structure

Seluruh file mengikuti:

11-folder-structure.md

---

# Import

Gunakan Absolute Import.

Contoh

```
@/modules/projects
```

Hindari Relative Import yang terlalu panjang.

---

# Comment

Komentar hanya digunakan apabila benar-benar diperlukan.

Hindari komentar yang menjelaskan sesuatu yang sudah jelas.

Buruk

```ts
// tambah invoice
createInvoice()
```

Baik

```ts
// Invoice Aktivasi harus dibuat sebelum Project menjadi Aktif.
```

---

# TODO

Gunakan format:

```
TODO:
FIXME:
NOTE:
```

Jangan menggunakan komentar acak.

---

# Console

Tidak boleh ada:

```
console.log()
```

pada Production.

---

# Testing

Minimal lakukan pengujian pada:

- Business Logic
- Workflow
- API
- Validation
- Authorization lintas Client
- Concurrent write pada Payment, Invoice, workflow, dan numbering
- Realtime authorization, reconnect, duplicate event, dan event setelah commit

---

# Performance

Hindari:

- Query berulang
- Render berulang
- Request API yang tidak diperlukan

Gunakan:

- Pagination
- Lazy Loading
- Caching apabila diperlukan
- Queue untuk pekerjaan berat
- Laravel Reverb untuk server push tanpa polling terus-menerus
- Optimistic atau pessimistic locking sesuai risiko konflik
- Performance budget p95/p99 dan query-count test pada halaman kritis

Aturan wajib:

- Update bersamaan tidak boleh saling menimpa pada data kritis.
- Conflict optimistic lock dikembalikan sebagai HTTP 409 dan tidak disimpan paksa.
- Payment, Invoice numbering, billing group, dan workflow transition wajib aman terhadap request paralel.
- Broadcast, Notification, dan job yang bergantung pada transaction dikirim setelah commit.
- Polling bukan mekanisme utama pembaruan UI; gunakan Laravel Reverb dan private channel terotorisasi.
- Cache hanya diinvalidasi setelah perubahan efektif dan transaction berhasil commit.
- Update no-op tidak boleh memicu cache recompute, job agregat, atau broadcast.
- Cache Dashboard menggunakan dependency map, versioned key, dan debounce untuk burst event.
- Browser Dashboard Sistem mengambil satu snapshot awal lalu menerima perubahan melalui Reverb.
- Heartbeat kesehatan berjalan server-side; hasil yang tidak berubah tidak dibroadcast ulang.
- Octane hanya boleh diaktifkan setelah benchmark dan audit state isolation.

Referensi rinci:

- `engineering/04-request-efficiency.md`
- `engineering/05-database-efficiency.md`
- `engineering/10-concurrency-and-realtime.md`
- `engineering/11-laravel-performance.md`
- `engineering/12-codebase-hygiene.md`
- `engineering/13-event-driven-cache-and-system-dashboard.md`

---

# Unused File dan Dead Code

- File, kode, dependency, asset, route, config, event, listener, dan job yang terbukti tidak digunakan harus dibersihkan.
- Penghapusan wajib melalui inventaris, pemeriksaan referensi statis/dinamis, build, test, dan rollback path.
- Migration historis, data transaksi, upload User, backup, Activity Log, dan Workflow History tidak boleh dianggap unused.
- Public API atau contract yang pernah dirilis harus melewati deprecation sebelum dihapus.
- Cleanup dilakukan dalam perubahan kecil yang mudah direview dan dipulihkan.

Referensi rinci:

- `engineering/12-codebase-hygiene.md`

---

# Pull Request Checklist

Sebelum Merge.

Pastikan:

- Build berhasil.
- Tidak ada Error.
- Tidak ada Warning penting.
- Dokumentasi telah diperbarui.
- Tidak ada kode yang tidak digunakan.
- Permission telah diuji.
- Workflow telah diuji.
- Status telah sesuai.

---

# Code Review

Reviewer wajib memeriksa:

- Business Rule
- Naming
- Struktur Folder
- Permission
- Workflow
- Status
- Reusability
- Dokumentasi

---

# Breaking Change

Perubahan berikut dianggap Breaking Change.

- Struktur Database
- API
- Workflow
- Status
- Permission

Breaking Change wajib memperbarui dokumentasi terkait.

---

# Dokumentasi

Setiap perubahan fitur harus disertai pembaruan dokumentasi apabila memengaruhi:

- Workflow
- Database
- API
- Status
- UI
- Permission

Dokumentasi merupakan bagian dari Definition of Done.

---

# Definition of Done

Sebuah fitur dianggap selesai apabila:

- Requirement selesai.
- Business Rule sesuai.
- UI selesai.
- API selesai.
- Database selesai.
- Validation selesai.
- Permission selesai.
- Activity Log berjalan.
- Notifikasi berjalan (jika diperlukan).
- Dokumentasi diperbarui.
- Code Review disetujui.

Fitur belum dianggap selesai apabila salah satu poin di atas belum terpenuhi.

# Standard Libraries

Seluruh developer wajib menggunakan library standar berikut.

## Admin Panel

- filament/filament `^5.0`

Digunakan untuk:

- Authentication
- Dashboard
- Resource
- Form
- Table
- Widget
- Panel

Tidak diperbolehkan membuat Admin Panel manual.

Implementasi wajib menggunakan API, namespace, generator, resource, schema, action, table, form, dan panel Filament 5. Dilarang menyalin pola Filament 2, 3, atau 4.

---

## Permission

- spatie/laravel-permission
- bezhansalleh/filament-shield

Digunakan untuk:

- Role
- Permission
- Policy
- Authorization

Shield menjadi sinkronisasi utama dengan Filament 5.

---

## Activity Log

- spatie/laravel-activitylog

Digunakan untuk mencatat:

- Create
- Update
- Delete
- Login
- Workflow

---

## Media

- spatie/laravel-medialibrary
- spatie/image

Seluruh upload file wajib menggunakan Media Library.

Tidak diperbolehkan menyimpan path file secara manual.

---

## Tag

- spatie/laravel-tags

Digunakan untuk:

- Label
- Kategori
- Pencarian

---

## State Machine

- spatie/laravel-model-states

Digunakan untuk:

- Status Project
- Status Invoice
- Status Payment
- Workflow

Status tidak menggunakan string biasa.

---

## Settings

- spatie/laravel-settings

Digunakan untuk seluruh konfigurasi aplikasi.

Tidak diperbolehkan membuat tabel settings manual.

---

## Cache

- spatie/laravel-responsecache

Digunakan untuk endpoint read-only.

---

## PDF

- barryvdh/laravel-dompdf

Digunakan untuk:

- Invoice
- Laporan
- Dokumen

---

## Excel

- maatwebsite/excel

Digunakan untuk:

- Import
- Export

---

## Slug

- spatie/laravel-sluggable

Digunakan apabila terdapat URL publik.

---

## Backup

- spatie/laravel-backup

Digunakan untuk backup otomatis database dan storage.

---

## Sitemap

- spatie/laravel-sitemap

Digunakan apabila tersedia website publik.

---

## Health

- spatie/laravel-health

Digunakan untuk monitoring:

- Queue
- Database
- Storage
- Redis

---

## Queue Monitor

- romanzipp/laravel-queue-monitor

Digunakan untuk monitoring Job Queue.

---

## Log Viewer

- opcodesio/log-viewer

Digunakan untuk melihat log aplikasi.

---

## Realtime

- Laravel Reverb

Digunakan untuk:

- Notification
- Dashboard
- Progress Workflow

---

## Icons

Gunakan hanya:

- Heroicons
- Lucide

Tidak diperbolehkan mencampur banyak icon library.

---

## UI Component

Gunakan:

- Tailwind CSS 4.1+ dalam major 4.x
- Filament 5 component system
- Blade, Livewire, dan Volt

Seluruh komponen baru mengikuti Design System.

---

## Filament Plugins

Plugin kandidat standar:

| Kebutuhan | Plugin | Referensi |
|---|---|---|
| Permission | Filament Shield | `https://filamentphp.com/plugins/bezhansalleh-shield` |
| Excel import/export | Filament Excel | `https://filamentphp.com/plugins/pxlrbt-excel` |
| Activity Log UI | Filament Activity Log + Laravel Activity Log | `https://filamentphp.com/plugins/pxlrbt-activity-log` |
| Notification UI | Notifications Tabs | `https://filamentphp.com/plugins/zvizvi-notifications-tabs` |
| Profile | Filament Profile | `https://filamentphp.com/plugins/mrthito-filament-profile` |
| Column Filter | Column Filters | `https://filamentphp.com/plugins/zvizvi-column-filters` |
| Calendar | FullCalendar | `https://filamentphp.com/plugins/saade-fullcalendar` |
| Table Repeater | Table Repeater | `https://filamentphp.com/plugins/awcodes-table-repeater` |
| ERP Table Repeater | Aureus ERP Table Repeater | `https://filamentphp.com/plugins/aureus-erp-table-repeater` |
| Chart | Apex Charts | `https://filamentphp.com/plugins/leandrocfe-apex-charts` |
| Backup Monitor | Backup Monitor | `https://filamentphp.com/plugins/brimham-backup-monitor` |
| Spatie Backup UI | Spatie Laravel Backup | `https://filamentphp.com/plugins/shuvroroy-spatie-laravel-backup` |

Plugin lain harus melalui proses review dan persetujuan Project Owner sebelum digunakan.

Seluruh plugin wajib memiliki release yang kompatibel dengan Filament 5.x, Laravel 13.8.0, Livewire 4.x, dan PHP 8.4.23. Plugin tanpa bukti kompatibilitas tidak boleh dipasang.

Sebelum install plugin:

- cek kompatibilitas dengan Version Lock;
- cek lisensi dan maintenance;
- cek security advisory;
- cek dependency transitive;
- pastikan fitur memang masuk phase Ready;
- dokumentasikan alasan pemilihan dan alternatif yang ditolak;
- kunci resolved version pada `composer.lock`.

---

# Runtime dan Framework Version Policy

Versi wajib:

- PHP `8.4.23`
- Laravel `13.8.0`
- Filament `5.x`
- Livewire `4.x`
- Tailwind CSS `4.1+` dalam major `4.x`

Aturan implementasi:

1. Semua command PHP, Composer, Artisan, test, queue, scheduler, dan deployment dijalankan dengan PHP 8.4.23.
2. `composer.json` menggunakan `php: 8.4.23`, `laravel/framework: 13.8.0`, `filament/filament: ^5.0`, dan `livewire/livewire: ^4.0`.
3. `composer.lock` dan lockfile frontend wajib di-commit serta menjadi sumber versi patch yang diinstal.
4. Gunakan `composer install`, bukan update dependency tanpa review.
5. Dokumentasi Filament hanya dari `https://filamentphp.com/docs/5.x/`.
6. Dilarang menggunakan tutorial, snippet, generator, method, namespace, lifecycle hook, atau struktur resource dari Filament 2, 3, atau 4.
7. Dilarang menambahkan polyfill atau fallback untuk PHP sebelum 8.4.23.
8. Dilarang menggunakan syntax, fungsi, atau library yang membutuhkan PHP di atas 8.4.23.
9. CI wajib gagal apabila runtime bukan PHP 8.4.23, Laravel bukan 13.8.0, atau major Filament bukan 5.
10. Code review wajib memeriksa bahwa implementasi menggunakan pola Filament 5 dan kompatibel penuh dengan PHP 8.4.23.
11. Setiap perubahan versi PHP atau Laravel, termasuk patch version, merupakan Breaking Change dan harus mendapat persetujuan Project Owner.
12. Upgrade major Filament, Livewire, atau Tailwind merupakan Breaking Change dan harus mendapat persetujuan Project Owner.

========== D:\docs\13-roadmap.md ==========
# 13. Roadmap

## Tujuan

Dokumen ini mendefinisikan urutan pengembangan PHC System dari fondasi hingga sistem siap dioperasikan, dipantau, dan diintegrasikan.

Roadmap merupakan acuan milestone produk, bukan daftar pekerjaan harian. Detail teknis dan task implementasi dibuat terpisah berdasarkan phase yang sedang berjalan.

Seluruh perubahan urutan, ruang lingkup, atau prioritas roadmap harus mendapat persetujuan Project Owner.

---

# Referensi

Seluruh implementasi phase wajib mengacu pada sumber resmi berikut.

- `00-overview.md`
- `00-glossary.md`
- `01-business.md`
- `02-workflow.md`
- `03-role-permission.md`
- `04-database.md`
- `05-api.md`
- `06-routing.md`
- `07-status.md`
- `08-notification.md`
- `09-ui-ux.md`
- `10-design-system.md`
- `11-folder-structure.md`
- `12-development-rules.md`
- `14-brand-guideline.md`

Roadmap tidak mendefinisikan ulang role, status, workflow, struktur database, atau kontrak API.

---

# Visi Produk

PHC System dikembangkan sebagai platform operasional terintegrasi untuk mengelola seluruh proses layanan pengurusan Halal, HACCP, ISO 22000, dan ISO 45001.

Target utama:

- Mengurangi pekerjaan manual dan penggunaan spreadsheet terpisah.
- Mempercepat perpindahan pekerjaan antar divisi.
- Memudahkan monitoring Project dan SLA.
- Menyediakan histori aktivitas yang lengkap.
- Menjaga keamanan serta konsistensi data.
- Menjadi Single Source of Truth bagi seluruh divisi.

---

# Prinsip Pengembangan

- Business First
- Project-Centric
- Workflow Driven
- Incremental Development
- Security by Design
- Backward Compatible
- Observable
- User Feedback Driven

Fitur dengan dampak bisnis terbesar dan dependency paling mendasar dikerjakan lebih dahulu.

---

# Status Roadmap

| Status | Keterangan |
|---|---|
| Planned | Belum dimulai |
| Ready | Scope dan dependency siap dikerjakan |
| In Progress | Sedang dikembangkan |
| In Review | Sedang melalui review, QA, atau UAT |
| Completed | Selesai dan memenuhi exit criteria |
| On Hold | Ditunda sementara |
| Cancelled | Dibatalkan dengan persetujuan Project Owner |

Status awal seluruh phase pada dokumen ini adalah **Planned**.

Status Roadmap adalah status delivery pengembangan, bukan status data PHC System. Status bisnis dan resource aplikasi tetap mengikuti `07-status.md`.

---

# Aturan Eksekusi

- Satu phase menghasilkan output yang dapat diuji atau digunakan.
- Phase berikutnya hanya dimulai jika dependency wajib telah tersedia.
- Beberapa phase dapat berjalan paralel apabila tidak memiliki dependency langsung.
- Perubahan status, role, workflow, database, dan API harus memperbarui dokumen sumber resminya.
- Fitur di luar scope phase dipindahkan ke backlog, bukan disisipkan tanpa persetujuan.
- Setiap akhir milestone wajib dilakukan demo, evaluasi risiko, dan persetujuan Project Owner.

---

# Milestone A — Fondasi Produk

## Phase 1 — Product Discovery dan Scope Baseline

**Target:** Menyamakan kebutuhan bisnis, ruang lingkup MVP, terminologi, dan batasan sistem.

**Fitur/aktivitas:**

- Validasi business flow end-to-end.
- Validasi aktor, role, status, dan modul.
- Penetapan scope MVP dan backlog.
- Penetapan acceptance criteria tingkat produk.

**Output:** Product scope baseline disetujui.

**Dependency:** Tidak ada.

**File terkait:** `00-overview.md`, `00-glossary.md`, `01-business.md`, `02-workflow.md`, `13-roadmap.md`.

---

## Phase 2 — Arsitektur Aplikasi dan Environment

**Target:** Menyiapkan kerangka teknis yang konsisten untuk pengembangan.

**Fitur/aktivitas:**

- Struktur project dan modularisasi.
- Version gate PHP 8.4.23, Laravel 13.8.0, Filament 5.x, Livewire 4.x, dan Tailwind CSS 4.1+.
- Konfigurasi environment development, staging, dan production.
- Konfigurasi database, cache, queue, storage, mail, dan realtime.
- Standar migration, seeder, logging, serta error handling.

**Output:** Aplikasi dapat dijalankan pada environment development dan staging.

**Dependency:** Phase 1.

**File terkait:** `04-database.md`, `05-api.md`, `11-folder-structure.md`, `12-development-rules.md`; area source `app/Filament/`, `app/Support/`, `app/Providers/`, dan konfigurasi environment.

---

## Phase 3 — Design System dan Application Shell

**Target:** Menyediakan fondasi UI yang konsisten dan responsif.

**Fitur/aktivitas:**

- Token warna, tipografi, spacing, dan icon.
- Komponen form, table, badge, modal, drawer, dan feedback state.
- Header, sidebar, breadcrumb, content area, dan navigation.
- Empty, loading, success, serta error state.

**Output:** Application shell dan reusable UI components siap digunakan.

**Dependency:** Phase 2.

**File terkait:** `09-ui-ux.md`, `10-design-system.md`, `14-brand-guideline.md`; area source `resources/views/components/`, `resources/views/layouts/`, `resources/css/`, dan `resources/`.

---

## Phase 4 — Authentication dan Session

**Target:** Menyediakan akses sistem yang aman.

**Fitur/aktivitas:**

- Login dan logout.
- Lupa serta reset password.
- Session management.
- Rate limiting dan proteksi brute force.
- Pengelolaan profil serta perubahan password.

**Output:** User dapat mengakses sistem melalui autentikasi yang aman.

**Dependency:** Phase 2 dan Phase 3.

**File terkait:** `03-role-permission.md`, `05-api.md`, `06-routing.md`, `database/users.md`, `ui/settings.md`; area source `app/Domain/Auth/`, `app/Domain/Auth/Services/`, `app/Providers/`, dan `app/Http/Middleware/`.

---

## Phase 5 — Role dan Permission

**Target:** Menerapkan hak akses sesuai tanggung jawab pengguna.

**Fitur/aktivitas:**

- Role sesuai `03-role-permission.md`.
- Permission untuk menu, halaman, record, dan action.
- Policy dan authorization pada backend.
- Penyembunyian navigasi serta action berdasarkan akses.

**Output:** Setiap role hanya dapat melihat dan melakukan aksi yang diizinkan.

**Dependency:** Phase 4.

**File terkait:** `03-role-permission.md`, `05-api.md`, `06-routing.md`, `07-status.md`, `database/users.md`; area source `app/Domain/Users/`, `app/Enums/`, `app/Enums/`, `app/Policies/`, dan `app/Http/Middleware/`.

---

## Phase 6 — User Management dan System Settings

**Target:** Memungkinkan administrator mengelola pengguna dan konfigurasi dasar.

**Fitur/aktivitas:**

- CRUD User.
- Aktivasi dan deaktivasi User.
- Assignment role.
- Aksi **Buat Akun** untuk membuat akun login Klien secara otomatis tanpa form manual.
- Email akun Klien otomatis dengan pola `{user}@primahalalcendekia.com`.
- Pengaturan profil perusahaan.
- Pengaturan nomor dokumen, nilai default, dan konfigurasi aplikasi.

**Output:** Administrasi pengguna dan pengaturan dasar dapat dilakukan dari sistem.

**Dependency:** Phase 5.

**File terkait:** `03-role-permission.md`, `05-api.md`, `06-routing.md`, `database/users.md`, `ui/settings.md`; area source `app/Domain/Users/`, `app/Domain/Settings/`, dan `app/Filament/Pages/`.

---

# Milestone B — Akuisisi dan Data Utama

## Phase 7 — Master Client

**Target:** Membentuk sumber data utama untuk seluruh klien.

**Fitur/aktivitas:**

- Client dibuat otomatis dari Lead Deal; staf hanya melihat atau memperbarui sesuai permission.
- ID Client otomatis dan unik dengan format `PHC-HAL-YYYY-XXXX`.
- Relasi tepat satu Client dengan satu Project.
- Tipe Client Langsung atau Mitra.
- Master Partner dan relasi satu Partner ke banyak Client.
- Data perusahaan dan kontak utama.
- Validasi data unik.
- Pencarian dan filter Client.
- Histori perubahan data penting.

**Output:** Data Client terpusat dan siap digunakan oleh modul lain.

**Dependency:** Phase 5 dan Phase 6.

**File terkait:** `04-database.md`, `05-api.md`, `06-routing.md`, `database/clients.md`, `database/partners.md`, `ui/klien.md`; area source `app/Domain/Clients/` dan `app/Filament/Resources/`.

---

## Phase 8 — Lead Management

**Target:** Mendigitalisasi proses pencatatan dan tindak lanjut prospek.

**Fitur/aktivitas:**

- Create, view, dan update Lead tanpa Delete.
- Assignment Marketing.
- Tipe Client, Partner, Nominal Client, dan Nominal Mitra.
- Status Draft, Deal, dan Batal.
- Catatan follow-up.
- Filter, sorting, dan ringkasan Lead.

**Output:** Marketing dapat mengelola Lead hingga keputusan Deal atau Batal.

**Dependency:** Phase 7.

**File terkait:** `01-business.md`, `02-workflow.md`, `07-status.md`, `workflow/marketing.md`, `database/leads.md`, `database/clients.md`, `database/partners.md`, `ui/leads.md`; area source `app/Domain/Leads/` dan `app/Filament/Resources/`.

---

## Phase 9 — Lead Conversion dan Project Initiation

**Target:** Mengubah Lead Deal menjadi Client dan Project tanpa duplikasi data.

**Fitur/aktivitas:**

- Konversi Lead menjadi Client.
- Pembuatan Project otomatis.
- Pembuatan ID Client otomatis sebagai identitas bisnis utama dengan format `PHC-HAL-YYYY-XXXX`.
- Project hanya menggunakan UUID internal tanpa Business ID.
- Snapshot Tipe Client, Partner, Nominal Client, dan Nominal Mitra.
- Draft Invoice tunggal untuk Langsung atau pasangan Invoice untuk Mitra.
- Snapshot data komersial awal.
- Status awal Menunggu Aktivasi.

**Output:** Lead Deal menghasilkan Project yang siap masuk proses aktivasi.

**Dependency:** Phase 8.

**File terkait:** `01-business.md`, `02-workflow.md`, `07-status.md`, `workflow/marketing.md`, `database/clients.md`, `database/projects.md`; area source `app/Domain/Leads/`, `app/Domain/Clients/`, dan `app/Domain/Projects/`.

---

## Phase 10 — Client dan Project Workspace Dasar

**Target:** Menyediakan pusat informasi untuk setiap Project.

**Fitur/aktivitas:**

- Client list dan detail Project tunggalnya.
- Seluruh staf internal dapat melihat detail; action mengikuti permission dan Assignment.
- Ringkasan status utama serta status modul.
- Informasi Client, PIC, Jenis Pengurusan, dan Jenis Paket.
- Tab workflow, pembayaran, dokumen, dan aktivitas.
- Pembatasan record berdasarkan role.

**Output:** Seluruh informasi Project dapat diakses melalui satu workspace.

**Dependency:** Phase 9.

**File terkait:** `02-workflow.md`, `03-role-permission.md`, `06-routing.md`, `07-status.md`, `database/projects.md`, `ui/klien.md`; area source `app/Domain/Projects/` dan halaman detail Project.

---

# Milestone C — Aktivasi dan Keuangan Awal

Seluruh fitur Invoice dan transaksi Payment pada milestone ini dibangun dalam satu source module `app/Domain/Payments/`. Pemisahan phase menunjukkan urutan delivery fitur, bukan pemisahan modul.

## Phase 11 — Invoice Aktivasi

**Target:** Mendigitalisasi penerbitan tagihan awal Project.

**Fitur/aktivitas:**

- Pembuatan draft Invoice Aktivasi otomatis dari event Lead Deal.
- Audience Invoice Client dan Partner.
- Billing group untuk memasangkan dua Invoice Mitra sebagai satu transaksi.
- Discount Mitra selalu nol.
- Nomor Invoice otomatis.
- Draft, penerbitan, dan pembatalan Invoice.
- Rincian nilai, pajak, jatuh tempo, dan catatan.
- Dokumen Invoice siap cetak.

**Output:** Finance dapat menerbitkan Invoice Aktivasi yang tervalidasi.

**Dependency:** Phase 9 dan Phase 10.

**File terkait:** `01-business.md`, `02-workflow.md`, `07-status.md`, `workflow/finance.md`, `database/invoices.md`, `ui/invoice.md`, `ui/pembayaran.md`; area source `app/Domain/Payments/`.

---

## Phase 12 — Penerimaan dan Verifikasi Pembayaran

**Target:** Mencatat pembayaran serta memastikan validitas bukti bayar.

**Fitur/aktivitas:**

- Upload bukti pembayaran.
- Pencatatan nilai dan tanggal pembayaran.
- Verifikasi atau penolakan oleh Finance.
- Dukungan pembayaran sebagian.
- Payment history dan rekonsiliasi terhadap Invoice.

**Output:** Pembayaran terlacak dan status Invoice dihitung secara konsisten.

**Dependency:** Phase 11.

**File terkait:** `02-workflow.md`, `07-status.md`, `workflow/finance.md`, `workflow/pembayaran.md`, `database/invoices.md`, `database/payments.md`, `ui/pembayaran.md`; area source `app/Domain/Payments/`.

---

## Phase 13 — Aktivasi Project

**Target:** Mengaktifkan Project secara otomatis setelah syarat pembayaran terpenuhi.

**Fitur/aktivitas:**

- Validasi rule aktivasi.
- Transisi Menunggu Aktivasi menjadi Aktif.
- Pencegahan transisi status ilegal.
- Pencatatan waktu dan pelaku aktivasi.
- Trigger tugas awal operasional.

**Output:** Project terverifikasi siap memasuki proses operasional.

**Dependency:** Phase 12.

**File terkait:** `02-workflow.md`, `07-status.md`, `08-notification.md`, `workflow/finance.md`, `database/projects.md`, `database/logs.md`; area source `app/Domain/Projects/`, `app/Domain/Workflow/`, dan service aktivasi.

---

## Phase 14 — Assignment dan Work Queue

**Target:** Mendistribusikan pekerjaan ke divisi dan pengguna yang tepat.

**Fitur/aktivitas:**

- PIC role Admin Perusahaan, Entry, SPV Entry, Pendamping Auditor, Auditor, dan Finance yang terbentuk saat Task mulai dikerjakan.
- Daftar tugas per User.
- Menu Tugas per jenis pekerjaan untuk Admin Perusahaan, Entry, SPV Entry, Auditor, Pendamping Auditor, dan Finance.
- Kolom default No., Timestamp Masuk, ID Klien, Nama Klien, Tugas, Penanggung Jawab, Status, dan Action.
- Badge jumlah tugas belum selesai pada navigation menu.
- Tanpa Create, Delete, dan Bulk Action.
- Prioritas dan due date.
- Reassignment dengan histori.
- Ringkasan beban kerja.

**Output:** Setiap Project aktif memiliki antrean kerja yang jelas; PIC tiap role terbentuk saat tugas role tersebut mulai dikerjakan.

**Dependency:** Phase 13.

**File terkait:** `02-workflow.md`, `03-role-permission.md`, `07-status.md`, `database/projects.md`, `database/project-assignments.md`, `database/tasks.md`, `ui/tugas.md`; area source `app/Domain/Projects/`, `app/Domain/Workflow/`, dan halaman tugas.

---

# Milestone D — Workflow Operasional Paralel

## Phase 15 — Administrasi Dokumen

**Target:** Mengelola kelengkapan dokumen Project.

**Fitur/aktivitas:**

- Checklist dokumen wajib.
- Upload, preview, download, dan versi file.
- Status Belum Mulai, Proses, Lengkap, dan Revisi.
- Catatan kekurangan serta permintaan revisi.
- Validasi jenis, ukuran, dan keamanan file.

**Output:** Dokumen Project lengkap dan siap digunakan oleh proses Entry.

**Dependency:** Phase 14.

**File terkait:** `02-workflow.md`, `07-status.md`, `workflow/admin.md`, `database/documents.md`, `ui/klien.md`; area source `app/Domain/Documents/` dan service storage.

---

## Phase 16 — Akun SIHALAL dan Persiapan Entry

**Target:** Menyiapkan data akses serta kebutuhan awal Entry SIHALAL.

**Fitur/aktivitas:**

- Pencatatan akun SIHALAL secara aman.
- Checklist kesiapan Entry.
- Serah terima Admin ke Entry.
- Validasi kelengkapan dokumen.
- Pencatatan tanggal mulai.

**Output:** Project siap dikerjakan oleh role Entry.

**Dependency:** Phase 15.

**File terkait:** `02-workflow.md`, `03-role-permission.md`, `workflow/admin.md`, `workflow/entry.md`, `database/documents.md`, `database/projects.md`, `database/sihalal-credentials.md`, `ui/tugas.md`; area source `app/Domain/Documents/` dan `app/Domain/Workflow/`.

---

## Phase 17 — Workflow Entry SIHALAL

**Target:** Mendigitalisasi progres pekerjaan Entry.

**Fitur/aktivitas:**

- Status Belum Mulai, Proses, Review, Revisi, dan Selesai.
- Checklist pekerjaan Entry.
- Catatan pekerjaan dan kendala.
- Submit hasil ke SPV Entry.
- Riwayat perubahan dan durasi proses.

**Output:** Hasil Entry dapat diajukan untuk review.

**Dependency:** Phase 16.

**File terkait:** `02-workflow.md`, `07-status.md`, `workflow/entry.md`, `database/documents.md`, `database/projects.md`, `ui/tugas.md`; area source `app/Domain/Workflow/` dan modul tugas Entry.

---

## Phase 18 — Review SPV Entry

**Target:** Menjamin hasil Entry melalui proses review dan approval.

**Fitur/aktivitas:**

- Review hasil Entry.
- Approve atau revisi.
- Catatan revisi wajib.
- Siklus resubmit.
- Finalisasi Workflow A.

**Output:** Workflow A selesai dan memiliki bukti persetujuan SPV Entry.

**Dependency:** Phase 17.

**File terkait:** `02-workflow.md`, `03-role-permission.md`, `07-status.md`, `workflow/spv-entry.md`, `database/projects.md`, `database/logs.md`, `ui/tugas.md`; area source `app/Domain/Workflow/` dan modul review SPV Entry.

---

## Phase 19 — Perencanaan Audit

**Target:** Menyiapkan jadwal dan kebutuhan audit.

**Fitur/aktivitas:**

- Assignment Pendamping Auditor dan Auditor.
- Jadwal, lokasi, serta metode audit.
- Checklist persiapan audit.
- Perubahan jadwal dengan histori.
- Status Belum Dijadwalkan dan Terjadwal.

**Output:** Audit terjadwal dengan personel serta informasi yang lengkap.

**Dependency:** Phase 14.

**File terkait:** `02-workflow.md`, `03-role-permission.md`, `07-status.md`, `workflow/audit.md`, `database/projects.md`, `ui/tugas.md`; area source `app/Domain/Workflow/` dan modul audit.

---

## Phase 20 — Pelaksanaan Pendampingan Audit

**Target:** Mencatat proses pendampingan dan hasil audit lapangan.

**Fitur/aktivitas:**

- Status Audit Berjalan.
- Checklist audit.
- Catatan temuan.
- Upload bukti pendukung.
- Submit hasil ke Auditor.

**Output:** Hasil pendampingan audit siap direview oleh Auditor.

**Dependency:** Phase 19.

**File terkait:** `02-workflow.md`, `07-status.md`, `workflow/audit.md`, `database/documents.md`, `database/projects.md`, `ui/tugas.md`; area source `app/Domain/Workflow/`, `app/Domain/Documents/`, dan modul audit.

---

## Phase 21 — Review Auditor

**Target:** Menjamin hasil audit melalui review, revisi, dan approval.

**Fitur/aktivitas:**

- Review hasil audit.
- Approve atau revisi.
- Catatan temuan serta tindak lanjut.
- Siklus resubmit.
- Finalisasi Workflow B.

**Output:** Workflow B selesai dan memiliki bukti persetujuan Auditor.

**Dependency:** Phase 20.

**File terkait:** `02-workflow.md`, `03-role-permission.md`, `07-status.md`, `workflow/audit.md`, `database/projects.md`, `database/logs.md`, `ui/tugas.md`; area source `app/Domain/Workflow/` dan modul review Auditor.

---

## Phase 22 — Sinkronisasi Workflow A dan B

**Target:** Mengontrol kelanjutan Project berdasarkan dua workflow paralel.

**Fitur/aktivitas:**

- Evaluasi otomatis status Workflow A dan Workflow B.
- Pencegahan proses lanjutan jika salah satu workflow belum selesai.
- Progress gabungan.
- Transisi ke Menunggu Invoice Negara.
- Penanganan revisi setelah sinkronisasi.

**Output:** Project hanya berlanjut ketika Workflow A dan Workflow B telah selesai.

**Dependency:** Phase 18 dan Phase 21.

**File terkait:** `01-business.md`, `02-workflow.md`, `07-status.md`, `08-notification.md`, `database/projects.md`, `database/logs.md`; area source `app/Domain/Workflow/`, service sinkronisasi status, dan event workflow.

---

# Milestone E — Sertifikat, Pelunasan, dan Penutupan

## Phase 23 — Invoice Negara

**Target:** Mencatat proses biaya negara setelah workflow operasional selesai.

**Fitur/aktivitas:**

- Pencatatan Invoice Negara.
- Nomor, tanggal, nilai, dan jatuh tempo.
- Upload dokumen Invoice Negara.
- Tracking status proses.
- Transisi Project menuju Menunggu Sertifikat.

**Output:** Invoice Negara tercatat dan dapat dipantau.

**Dependency:** Phase 22.

**File terkait:** `01-business.md`, `02-workflow.md`, `07-status.md`, `workflow/sertifikat.md`, `database/invoices.md`, `ui/invoice.md`, `ui/pembayaran.md`; area source `app/Domain/Payments/` dan `app/Domain/Workflow/`.

---

## Phase 24 — Penerbitan Sertifikat

**Target:** Mencatat sertifikat halal yang telah terbit.

**Fitur/aktivitas:**

- Nomor dan tanggal Sertifikat.
- Masa berlaku.
- Upload dan preview file Sertifikat.
- Validasi kelengkapan metadata.
- Transisi menjadi Sertifikat Terbit.

**Output:** Sertifikat tersimpan aman dan terhubung dengan Project.

**Dependency:** Phase 23.

**File terkait:** `02-workflow.md`, `07-status.md`, `workflow/sertifikat.md`, `database/certificates.md`, `database/projects.md`, `ui/klien.md`; area source `app/Domain/Projects/`, `app/Domain/Certificates/`, dan modul Sertifikat.

---

## Phase 25 — Invoice Termin dan Pelunasan

**Target:** Mengelola seluruh tagihan lanjutan hingga pembayaran akhir.

**Fitur/aktivitas:**

- Invoice Termin.
- Invoice Pelunasan.
- Jadwal termin.
- Verifikasi pembayaran lanjutan.
- Payment summary dan sisa tagihan.

**Output:** Seluruh kewajiban pembayaran Project dapat dihitung dan ditelusuri.

**Dependency:** Phase 12 dan Phase 24.

**File terkait:** `01-business.md`, `02-workflow.md`, `07-status.md`, `workflow/finance.md`, `workflow/pembayaran.md`, `database/invoices.md`, `database/payments.md`, `ui/invoice.md`, `ui/pembayaran.md`; area source `app/Domain/Payments/`.

---

## Phase 26 — Penyelesaian dan Penutupan Project

**Target:** Menutup Project yang telah memenuhi seluruh kewajiban.

**Fitur/aktivitas:**

- Checklist penyelesaian.
- Validasi Sertifikat dan pelunasan.
- Transisi Menunggu Pelunasan menjadi Selesai.
- Penguncian data kritis setelah selesai.
- Prosedur pembatalan Project dengan alasan dan approval.

**Output:** Project selesai atau dibatalkan dengan jejak audit yang lengkap.

**Dependency:** Phase 25.

**File terkait:** `01-business.md`, `02-workflow.md`, `07-status.md`, `workflow/pembayaran.md`, `database/projects.md`, `database/logs.md`; area source `app/Domain/Projects/`, `app/Domain/Workflow/`, dan service penutupan Project.

---

## Phase 27 — Dokumen Final dan Arsip Project

**Target:** Menyediakan arsip akhir Project yang mudah ditemukan.

**Fitur/aktivitas:**

- Pengelompokan dokumen final.
- Paket arsip Project.
- Kebijakan retensi file.
- Hak akses arsip.
- Pencarian dokumen berdasarkan Project dan Client.

**Output:** Seluruh artefak akhir Project tersimpan terstruktur.

**Dependency:** Phase 26.

**File terkait:** `04-database.md`, `05-api.md`, `12-development-rules.md`, `database/documents.md`, `database/projects.md`, `ui/klien.md`; area source `app/Domain/Documents/`, `app/Domain/Projects/`, dan service storage.

---

# Milestone F — Kontrol, Monitoring, dan Produktivitas

## Phase 28 — Activity Log dan Audit Trail

**Target:** Mencatat aktivitas penting dan perubahan data secara menyeluruh.

**Fitur/aktivitas:**

- Actor, waktu, action, dan subject.
- Before/after untuk perubahan kritis.
- Filter berdasarkan User, Project, modul, dan waktu.
- Proteksi log dari perubahan pengguna biasa.
- Audit trail untuk status, assignment, pembayaran, dan approval.

**Output:** Aktivitas sistem dapat ditelusuri untuk operasional dan audit.

**Dependency:** Phase 10; diterapkan bertahap ke semua phase berikutnya.

**File terkait:** `03-role-permission.md`, `04-database.md`, `05-api.md`, `12-development-rules.md`, `database/logs.md`; area source modul activity log, audit service, dan logging middleware.

---

## Phase 29 — Notification Center

**Target:** Memberi tahu pengguna mengenai tugas dan event penting.

**Fitur/aktivitas:**

- In-app notification sesuai `08-notification.md`.
- Notification dropdown dan halaman semua notifikasi.
- Read, unread, mark as read, dan deep link.
- Trigger berbasis event workflow.
- Preferensi notifikasi yang diperbolehkan.

**Output:** Pengguna menerima notifikasi relevan pada waktu yang tepat.

**Dependency:** Phase 14 dan event dari modul terkait.

**File terkait:** `05-api.md`, `06-routing.md`, `08-notification.md`, `database/notifications.md`, `ui/dashboard.md`; area source `app/Domain/Notifications/`, `app/Notifications/`, dan notification components.

---

## Phase 30 — Dashboard Personal dan Workload

**Target:** Memberi Klien portal read-only, menyediakan workload, dan membuat beranda administrasi khusus Super Admin.

**Fitur/aktivitas:**

- My Tasks.
- Tugas terlambat dan mendekati due date.
- Ringkasan Project per status.
- Workload per User.
- Quick action sesuai role.
- Dashboard Klien sebagai satu-satunya protected route untuk role Klien.
- Detail Client, progress Project, dokumen publik, Invoice, Payment, Sertifikat, Timeline publik, dan notifikasi milik Klien.
- Satu Project per Client tanpa selector Project atau ID Project.
- Ownership scope berdasarkan `users.client_id`.
- Dashboard Administrasi Sistem khusus Super Admin: User, permission, queue, scheduler, storage, backup, health, Activity Log, dan versi runtime.

**Output:** Klien dapat memantau seluruh data miliknya dan Super Admin dapat memantau kesehatan sistem dari `/dashboard`.

**Dependency:** Phase 27, Phase 28, dan Phase 29.

**File terkait:** `03-role-permission.md`, `05-api.md`, `06-routing.md`, `09-ui-ux.md`, `database/users.md`, `database/clients.md`, `database/projects.md`, `database/documents.md`, `database/logs.md`, `ui/dashboard.md`, `ui/tugas.md`; area source halaman dashboard, modul tugas, Client Dashboard query/service, policy ownership, dan dashboard components.

---

## Phase 31 — Dashboard Operasional

**Target:** Memberi seluruh staf internal selain Super Admin satu Dashboard Progres Operasional lintas divisi.

**Fitur/aktivitas:**

- Project per status dan tahap.
- KPI Total Klien, Proses Entry, Menunggu Audit, Sertifikat Terbit, Audit 7 Hari, Proses Revisi, Perlu Follow Up, dan Kritis lebih dari tujuh hari.
- Status dan progress terpisah untuk Entry, Pendamping, dan Auditor.
- Dropdown status manual sesuai role; persentase otomatis dari mapping resmi.
- Ringkasan tahap dan Panduan Cepat.
- Bar chart distribusi tahap sertifikasi dan donut chart kondisi pembaruan data.
- Bottleneck per divisi.
- Aging Project.
- Drill-down ke daftar Project.

**Output:** Seluruh staf internal non–Super Admin melihat kondisi progres organisasi yang konsisten; perubahan status dapat diaudit dan angka progress tidak dapat menjadi nilai liar.

**Dependency:** Phase 22 dan Phase 28.

**File terkait:** `02-workflow.md`, `03-role-permission.md`, `07-status.md`, `09-ui-ux.md`, `database/projects.md`, `database/logs.md`, `ui/dashboard.md`; area source halaman dashboard dan modul reporting operasional.

---

## Phase 32 — Dashboard Finance

**Target:** Menyediakan visibilitas terhadap Invoice dan pembayaran.

**Fitur/aktivitas:**

- Invoice diterbitkan, jatuh tempo, sebagian, dan lunas.
- Pemisahan Invoice Client dan Invoice Partner.
- Transaction count berdasarkan Project unik.
- Nominal Client, Nominal Mitra, dan selisih tanpa discount.
- Pembayaran menunggu verifikasi.
- Outstanding dan aging receivable.
- Ringkasan pendapatan per periode.
- Drill-down ke Invoice dan Project.

**Output:** Finance dapat memonitor arus tagihan serta pembayaran.

**Dependency:** Phase 25 dan Phase 28.

**File terkait:** `03-role-permission.md`, `07-status.md`, `workflow/finance.md`, `database/invoices.md`, `database/payments.md`, `ui/dashboard.md`, `ui/invoice.md`, `ui/pembayaran.md`; area source halaman dashboard dan modul reporting Finance.

---

## Phase 33 — Dashboard Direksi dan Management Reporting

**Target:** Menyediakan ringkasan eksekutif untuk pengambilan keputusan.

**Fitur/aktivitas:**

- KPI Lead, Project, operasional, dan keuangan.
- Conversion rate.
- Cycle time dan completion rate.
- Tren periodik.
- Filter periode, Jenis Pengurusan, Jenis Paket, Marketing, dan status.

**Output:** Direksi memperoleh ringkasan performa bisnis yang konsisten.

**Dependency:** Phase 31 dan Phase 32.

**File terkait:** `01-business.md`, `03-role-permission.md`, `09-ui-ux.md`, `database/clients.md`, `database/projects.md`, `database/invoices.md`, `database/payments.md`, `ui/dashboard.md`, `ui/laporan.md`; area source `app/Domain/Reports/` dan dashboard Direksi.

---

## Phase 34 — Reporting dan Export

**Target:** Menyediakan laporan operasional yang dapat didistribusikan.

**Fitur/aktivitas:**

- Laporan Lead, Project, workflow, Invoice, dan pembayaran.
- Filter Tipe Client serta Partner.
- Pasangan Invoice Mitra ditampilkan sebagai satu transaction group.
- Export Excel.
- Export PDF.
- Filter dan kolom laporan.
- Pencatatan waktu serta pembuat export.

**Output:** Data utama dapat diekspor sesuai hak akses.

**Dependency:** Phase 31, Phase 32, dan Phase 33.

**File terkait:** `03-role-permission.md`, `05-api.md`, `09-ui-ux.md`, `ui/laporan.md`, serta seluruh file `database/*.md` sesuai jenis laporan; area source `app/Domain/Reports/`, `app/Support/`, dan export service.

---

## Phase 35 — Search dan Productivity Tools

**Target:** Mempercepat pekerjaan rutin pengguna.

**Fitur/aktivitas:**

- Global Search.
- Advanced filter dan saved filter.
- Sorting serta configurable columns.
- Context action yang aman tanpa Bulk Action.
- Shortcut keyboard dan recent items.

**Output:** Waktu pencarian dan pengelolaan data berulang berkurang.

**Dependency:** Modul utama telah stabil.

**File terkait:** `05-api.md`, `06-routing.md`, `09-ui-ux.md`, `10-design-system.md`, `ui/leads.md`, `ui/klien.md`, `ui/invoice.md`, `ui/tugas.md`; area source shared table, search, filter, pagination, dan shortcut components.

---

## Phase 36 — SLA, Reminder, dan Escalation

**Target:** Mengurangi keterlambatan proses operasional.

**Fitur/aktivitas:**

- Definisi SLA per tahap.
- Due date otomatis.
- Reminder tugas.
- Escalation untuk pekerjaan terlambat.
- Laporan kepatuhan SLA.

**Output:** Keterlambatan dapat dideteksi dan ditindaklanjuti lebih awal.

**Dependency:** Phase 29, Phase 30, dan Phase 31.

**File terkait:** `02-workflow.md`, `07-status.md`, `08-notification.md`, `database/notifications.md`, `database/projects.md`, `ui/dashboard.md`, `ui/tugas.md`; area source `app/Domain/Workflow/`, `app/Domain/Notifications/`, scheduled jobs, dan SLA service.

---

# Milestone G — Interoperabilitas dan Otomasi

## Phase 37 — Template, Numbering, dan Automation

**Target:** Mengurangi input manual dan menjaga konsistensi dokumen.

**Fitur/aktivitas:**

- Template dokumen.
- Auto-generate ID Client format `PHC-HAL-YYYY-XXXX` dan nomor Invoice.
- Rule nilai default.
- Scheduled job untuk reminder dan maintenance.
- Idempotency untuk proses otomatis.

**Output:** Proses administratif berulang berjalan lebih cepat dan konsisten.

**Dependency:** Modul yang akan diotomasi telah stabil.

**File terkait:** `04-database.md`, `05-api.md`, `11-folder-structure.md`, `12-development-rules.md`, `database/projects.md`, `database/invoices.md`; area source `app/Domain/Settings/`, template service, numbering service, dan scheduled jobs.

---

## Phase 38 — Import, Export Data, dan Public API

**Target:** Menyediakan pertukaran data yang aman serta terkontrol.

**Fitur/aktivitas:**

- Import dengan template, preview, validasi, dan error report.
- Export terstruktur.
- REST API berversi.
- API authentication, authorization, rate limit, dan audit log.
- Dokumentasi kontrak API.

**Output:** Data dapat dipertukarkan tanpa merusak integritas sistem.

**Dependency:** Phase 34, Phase 35, dan data model stabil.

**File terkait:** `04-database.md`, `05-api.md`, `06-routing.md`, `11-folder-structure.md`, `12-development-rules.md`, serta seluruh file `database/*.md` yang datanya dibuka; area source module API, import service, export service, dan API middleware.

---

## Phase 39 — Webhook dan Integrasi Eksternal

**Target:** Menghubungkan PHC System dengan layanan eksternal yang disetujui.

**Fitur/aktivitas:**

- Webhook dengan signature, retry, dan delivery log.
- Integrasi BPJPH jika API resmi tersedia.
- Integrasi Payment Gateway jika disetujui.
- Mapping data dan penanganan kegagalan.
- Monitoring status integrasi.

**Output:** Integrasi eksternal berjalan aman, dapat diulang, dan dapat diaudit.

**Dependency:** Phase 38 dan ketersediaan API pihak ketiga.

**File terkait:** `02-workflow.md`, `05-api.md`, `07-status.md`, `12-development-rules.md`, `workflow/sertifikat.md`, `workflow/pembayaran.md`; area source integration module, webhook service, queue jobs, dan delivery log.

---

# Milestone H — Quality, Release, dan Scale

## Phase 40 — Security Hardening, QA, Release, dan Optimization

**Target:** Menjadikan sistem layak produksi, stabil, terpantau, dan siap ditingkatkan.

**Fitur/aktivitas:**

- Security review, dependency audit, secret management, dan backup-restore test.
- Unit, feature, integration, authorization, dan end-to-end test.
- Performance test untuk halaman serta query kritis.
- UAT lintas role dan perbaikan defect.
- CI/CD, migration strategy, rollback plan, health check, queue monitor, serta log viewer.
- Production release, hypercare, evaluasi KPI, dan backlog optimization.

**Output:** PHC System dirilis ke production dengan bukti pengujian, monitoring, dan prosedur pemulihan.

**Dependency:** Seluruh phase yang masuk scope release.

**File terkait:** `03-role-permission.md`, `04-database.md`, `05-api.md`, `06-routing.md`, `11-folder-structure.md`, `12-development-rules.md`, `13-roadmap.md`; area source seluruh module dalam scope release, `__tests__/`, konfigurasi CI/CD, environment, monitoring, backup, dan deployment.

---

# Ringkasan Urutan Prioritas

| Milestone | Phase | Fokus | Exit Milestone |
|---|---:|---|---|
| A | 1–6 | Fondasi Produk | Sistem dasar, UI, autentikasi, RBAC, dan User Management siap |
| B | 7–10 | Akuisisi dan Data Utama | Lead dapat menjadi Project dan dikelola dalam Project Workspace |
| C | 11–14 | Aktivasi dan Keuangan Awal | Project berbayar dapat aktif dan ditugaskan |
| D | 15–22 | Workflow Operasional Paralel | Workflow A dan B selesai serta tersinkronisasi |
| E | 23–27 | Sertifikat, Pelunasan, dan Penutupan | Sertifikat, pelunasan, penutupan, dan arsip selesai |
| F | 28–36 | Kontrol, Monitoring, dan Produktivitas | Aktivitas, notifikasi, dashboard, laporan, dan SLA tersedia |
| G | 37–39 | Interoperabilitas dan Otomasi | Otomasi, API, import/export, dan integrasi tersedia |
| H | 40 | Quality, Release, dan Scale | Sistem tervalidasi dan siap production |

---

# Daftar Dependency

Dependency pada roadmap dibagi menjadi dua jenis:

1. **Dependency antar-phase** — phase atau kondisi yang harus tersedia sebelum phase berikutnya dapat dimulai.
2. **Dependency teknis** — platform, service, atau package yang diperlukan untuk mengimplementasikan fitur.

## Dependency Antar-Phase

| Phase | Dependency Wajib | Alasan |
|---:|---|---|
| 1 | Tidak ada | Titik awal penetapan scope produk |
| 2 | Phase 1 | Arsitektur mengikuti scope yang telah disetujui |
| 3 | Phase 2 | Design System dibangun pada application foundation yang tersedia |
| 4 | Phase 2 dan 3 | Authentication memerlukan environment dan UI dasar |
| 5 | Phase 4 | Authorization diterapkan setelah identitas User tersedia |
| 6 | Phase 5 | Pengelolaan User memerlukan role dan permission |
| 7 | Phase 5 dan 6 | Master Client memerlukan administrator serta kontrol akses |
| 8 | Phase 7 | Lead menggunakan referensi data Client |
| 9 | Phase 8 | Hanya Lead Deal yang dapat dikonversi |
| 10 | Phase 9 | Project Workspace memerlukan Project hasil konversi |
| 11 | Phase 9 dan 10 | Invoice Aktivasi harus terhubung ke Project |
| 12 | Phase 11 | Pembayaran harus direkonsiliasi terhadap Invoice |
| 13 | Phase 12 | Aktivasi hanya terjadi setelah pembayaran valid |
| 14 | Phase 13 | Assignment hanya dilakukan pada Project aktif |
| 15 | Phase 14 | Administrasi dokumen memerlukan penanggung jawab |
| 16 | Phase 15 | Persiapan Entry memerlukan dokumen lengkap |
| 17 | Phase 16 | Entry dimulai setelah data dan akun SIHALAL siap |
| 18 | Phase 17 | SPV hanya mereview hasil yang telah disubmit Entry |
| 19 | Phase 14 | Perencanaan Audit memerlukan Project aktif dan assignment |
| 20 | Phase 19 | Pelaksanaan Audit memerlukan jadwal dan personel |
| 21 | Phase 20 | Auditor mereview hasil pelaksanaan Audit |
| 22 | Phase 18 dan 21 | Sinkronisasi memerlukan Workflow A dan B selesai |
| 23 | Phase 22 | Invoice Negara diproses setelah workflow paralel selesai |
| 24 | Phase 23 | Sertifikat diproses setelah tahap Invoice Negara |
| 25 | Phase 12 dan 24 | Pelunasan menggunakan mesin pembayaran dan data Sertifikat |
| 26 | Phase 25 | Project ditutup setelah kewajiban pembayaran selesai |
| 27 | Phase 26 | Arsip final dibuat setelah Project ditutup |
| 28 | Phase 10 | Audit trail memerlukan entity Project; diterapkan bertahap pada phase selanjutnya |
| 29 | Phase 14 dan event modul terkait | Notifikasi memerlukan penerima, assignment, serta event workflow |
| 30 | Phase 27, 28, dan 29 | Dashboard personal dan Client Dashboard menggunakan data Project final, log, serta notifikasi |
| 31 | Phase 22 dan 28 | Dashboard operasional menggunakan data workflow serta log |
| 32 | Phase 25 dan 28 | Dashboard Finance menggunakan Invoice, Payment, serta log |
| 33 | Phase 31 dan 32 | Dashboard Direksi menggabungkan KPI operasional dan Finance |
| 34 | Phase 31, 32, dan 33 | Reporting menggunakan dataset dashboard yang telah tervalidasi |
| 35 | Modul utama yang diberi search/filter telah stabil | Productivity tools tidak boleh mengubah kontrak modul yang masih bergerak |
| 36 | Phase 29, 30, dan 31 | SLA menggunakan notification, work queue, dan data operasional |
| 37 | Modul yang akan diotomasi telah stabil | Automation bergantung pada business rule final |
| 38 | Phase 34, 35, dan data model stabil | Import/API memerlukan kontrak data dan validasi yang stabil |
| 39 | Phase 38 dan API pihak ketiga tersedia | Webhook serta integrasi memerlukan Public API dan kontrak eksternal |
| 40 | Seluruh phase dalam scope release | QA dan release memvalidasi satu paket release lengkap |

## Dependency Teknis

| Dependency | Digunakan Pada | Phase Utama | Keterangan |
|---|---|---|---|
| PHP 8.4.23 | Seluruh runtime, CLI, queue, scheduler, test, dan deployment | 2–40 | Runtime wajib tepat PHP 8.4.23 |
| Laravel 13.8.0 | Application framework | 2–40 | Framework wajib tepat Laravel 13.8.0 dan dikunci oleh `composer.lock` |
| Database | Seluruh data transaksional dan konfigurasi | 2, 6–40 | Schema wajib mengacu pada `04-database.md` dan `database/*.md` |
| Cache | Session, permission, query berat, dan dashboard | 2, 4–6, 30–40 | Strategi invalidation harus ditetapkan sebelum digunakan |
| Queue | Notifikasi, export, reminder, webhook, dan pekerjaan berat | 2, 29, 34, 36–40 | Job harus idempotent, memiliki retry, timeout, dan failure log |
| File Storage | Bukti bayar, dokumen Project, Sertifikat, dan arsip | 2, 12, 15, 20, 23–27 | Wajib memiliki validation, authorization, backup, dan retention rule |
| Mail Service | Reset password serta komunikasi sistem yang disetujui | 2 dan 4 | Notifikasi operasional utama tetap mengikuti `08-notification.md` |
| Scheduler | Reminder, SLA, maintenance, dan automation | 2, 36, 37, dan 40 | Scheduler membutuhkan monitoring serta pencegahan proses ganda |
| Realtime Service | Notification Center dan dashboard live | 29–33 | Gunakan hanya jika kebutuhan realtime telah disetujui |
| Filament 5.x | Application/admin foundation | 2–6 | Wajib menggunakan API dan generator Filament 5; versi sebelumnya dilarang |
| Livewire 4.x | Reactive UI Filament 5 dan komponen aplikasi | 3–40 | Major dikunci melalui `^4.0` |
| Tailwind CSS 4.1+ | Styling dan token UI | 3–40 | Wajib tetap pada major 4 dan dikunci oleh lockfile frontend |
| Shield | Permission integration pada Filament 5 | 5 dan 6 | Melengkapi policy; bukan pengganti business authorization |
| Breezy | Authentication dan profile flow | 4 dan 6 | Digunakan jika sesuai kebutuhan autentikasi final |
| Filament Profile | Profile page | 4 dan 6 | Kandidat pengganti atau pendamping Breezy jika kebutuhan profile lebih sesuai |
| Spatie Permission | Role dan permission | 5, 6, dan seluruh protected module | Role tetap mengacu pada `03-role-permission.md` |
| Spatie Media Library | Upload dan pengelolaan media | 12, 15, 20, 23, 24, dan 27 | Digunakan untuk file yang membutuhkan collection dan metadata |
| Spatie Activity Log | Activity log aplikasi | 9–40, terutama 28 | Event penting harus memiliki actor, subject, dan timestamp |
| Filament Activity Log | UI Activity Log di panel | 28 dan 30-33 | Tetap menggunakan Spatie Activity Log sebagai sumber data |
| Spatie Settings | System settings | 6 dan 37 | Nilai konfigurasi tidak boleh di-hardcode |
| Model States | State machine Lead, Project, dan modul | 8–26 dan 36 | State serta transisi tetap mengacu pada `07-status.md` |
| Queue Monitor | Monitoring background job | 29, 34, 36–40 | Memantau retry, failure, durasi, dan throughput job |
| Health | Application health check | 2 dan 40 | Mencakup service kritis yang dibutuhkan production |
| Log Viewer | Pemeriksaan application log | 2, 28, 39, dan 40 | Akses log dibatasi untuk role berwenang |
| Backup Monitor | Monitoring backup | 30 dan 40 | Memantau freshness backup dan hasil restore drill |
| Laravel Reverb | Realtime notification/dashboard | 29–33 | Dipasang hanya jika realtime diaktifkan |
| Notifications Tabs | UI notifikasi bertab | 29 dan 30 | Tab tidak mengubah sumber data Notification |
| DomPDF | Dokumen dan laporan PDF | 11, 23, 24, dan 34 | Template output wajib melalui visual QA |
| Laravel Excel | Import dan export spreadsheet | 34 dan 38 | Import wajib memiliki preview, validation, dan error report |
| Filament Excel | UI export/import Excel pada table | 34 dan 38 | Tetap tunduk pada permission, audit, dan export log |
| Apex Charts | Visualisasi dashboard | 30–33 dan 36 | Data agregat harus sama dengan sumber laporan |
| FullCalendar | Jadwal Audit dan calendar view | 19 dan Future Enhancement | Penggunaan lanjutan tetap mengikuti prioritas roadmap |
| Column Filters | Filter tabel Filament | 3, 30-35 | Filter harus memakai allowlist dan tidak membuka data lintas permission |
| Table Repeater | Input detail berulang | 11, 15, 20, 23, dan 24 | Digunakan hanya jika lebih tepat daripada relation manager |
| Aureus ERP Table Repeater | Input detail berulang alternatif | 11, 15, 20, 23, dan 24 | Alternatif Table Repeater; pilih salah satu setelah evaluasi |

Dependency teknis pada tabel ini adalah kandidat yang telah tercatat dalam roadmap. Package hanya boleh dipasang ketika phase terkait berstatus **Ready**, kebutuhannya telah terkonfirmasi, dan evaluasi keamanan serta lisensinya telah selesai.

---

# Dependency Kritis

Alur dependency utama:

`Lead → Project → Invoice Aktivasi → Verifikasi Pembayaran → Project Aktif → Assignment`

Setelah Assignment, pekerjaan berjalan paralel:

- `Dokumen → Entry → Review SPV Entry → Workflow A Selesai`
- `Perencanaan Audit → Pendampingan Audit → Review Auditor → Workflow B Selesai`

Kedua jalur kemudian bergabung:

`Workflow A + Workflow B → Invoice Negara → Sertifikat → Pelunasan → Project Selesai`

---

# Release Strategy

Roadmap dapat dikemas ke beberapa release tanpa mengubah nomor phase.

| Release | Cakupan Minimum | Tujuan |
|---|---|---|
| Internal Alpha | Phase 1–14 dan Phase 28 dasar | Validasi fondasi, Lead, aktivasi, dan assignment |
| Operational Beta | Phase 15–29 | Uji workflow end-to-end dengan pengguna internal |
| MVP Production | Phase 1–34 dan Phase 40 | Menjalankan proses bisnis utama di production |
| Productivity Release | Phase 35–37 | Meningkatkan kecepatan serta kontrol operasional |
| Integration Release | Phase 38–39 | Menghubungkan sistem dengan sumber eksternal |

Isi release dapat berubah berdasarkan hasil evaluasi dan persetujuan Project Owner.

---

# Future Enhancement

Fitur berikut berada di backlog setelah kebutuhan inti stabil dan tidak otomatis menjadi bagian MVP:

- Progressive Web App (PWA).
- Mobile Application.
- Multi Company.
- Multi Branch.
- Multi Language.
- Dark Mode.
- AI Assistant.
- OCR Dokumen.
- Digital Signature.
- Calendar View lanjutan.
- Advanced Data Warehouse dan Business Intelligence.

Setiap Future Enhancement harus dibuat menjadi phase baru apabila telah disetujui.

---

# Breaking Change

Perubahan besar harus mempertimbangkan dampaknya terhadap:

- Database dan data migration.
- Workflow serta status.
- Role dan permission.
- API dan integrasi.
- UI dan pengalaman pengguna.
- Laporan.
- Dokumentasi.

Breaking Change wajib memiliki impact analysis, migration plan, backward compatibility plan, test plan, rollback plan, dan persetujuan Project Owner.

---

# Evaluasi Roadmap

Roadmap dievaluasi pada akhir setiap milestone berdasarkan:

- Kebutuhan dan dampak bisnis.
- Feedback pengguna.
- Perubahan regulasi.
- Ketersediaan resource.
- Risiko keamanan dan teknis.
- Hasil implementasi serta metrik penggunaan.
- Dependency pihak ketiga.

Hasil evaluasi dapat mengubah scope atau jadwal, tetapi perubahan nomor dan dependency phase harus tetap terdokumentasi.

---

# Definition of Ready

Sebuah phase dapat berstatus **Ready** apabila:

- Target dan scope telah disetujui.
- Acceptance criteria tersedia.
- Dependency wajib telah selesai atau tersedia.
- Desain UI/UX tersedia jika diperlukan.
- Dampak database, API, role, status, dan notifikasi telah dianalisis.
- Risiko serta test scenario utama telah diidentifikasi.

---

# Definition of Done

Sebuah phase dianggap **Completed** apabila:

- Seluruh scope dan acceptance criteria telah terpenuhi.
- Authorization dan validation telah diterapkan.
- Unit/feature test yang relevan lulus.
- Integration atau end-to-end test lulus jika diperlukan.
- Tidak terdapat bug Critical atau High yang belum diterima risikonya.
- Activity log, notification, dan monitoring diterapkan jika relevan.
- Dokumentasi sumber resmi diperbarui.
- Perubahan telah direview dan didemonstrasikan.
- Disetujui oleh Project Owner.

---

# Third Party Packages

Package dipilih berdasarkan kebutuhan phase dan wajib melalui evaluasi keamanan, lisensi, kompatibilitas, serta maintenance.

| Kategori | Package |
|---|---|
| Authentication | Filament 5, Shield, Breezy |
| Authorization | Spatie Permission, Filament Shield |
| Media | Spatie Media Library |
| Activity | Spatie Activity Log, Filament Activity Log |
| Audit | Spatie Activity Log, Filament Activity Log |
| Settings | Spatie Settings |
| State | Model States |
| Monitoring | Queue Monitor, Health, Log Viewer, Backup Monitor |
| Realtime | Laravel Reverb |
| Reporting | DomPDF, Laravel Excel, Filament Excel |
| UI | Apex Charts, FullCalendar, Notifications Tabs, Column Filters, Table Repeater, Aureus ERP Table Repeater, Filament Profile |
| Backup | Spatie Laravel Backup, Backup Monitor |

Package bukan scope otomatis. Package hanya dipasang ketika phase terkait membutuhkannya.

---

# Catatan

Roadmap merupakan dokumen yang terus berkembang.

Penambahan, pengurangan, perubahan urutan, atau perubahan prioritas harus dicatat pada dokumen ini agar Project Owner, developer, dan seluruh pengguna memiliki acuan yang sama.

========== D:\docs\14-brand-guideline.md ==========
# Brand Guideline

## Tujuan

Dokumen ini menjadi acuan identitas visual PHC System.

Seluruh halaman aplikasi harus mengikuti pedoman ini agar tampilan konsisten.

---

# Filosofi Logo

Logo terdiri dari tiga elemen utama.

## Pena

Melambangkan:

- Edukasi
- Pendampingan
- Profesionalisme

---

## Buku

Melambangkan:

- Pengetahuan
- Dokumentasi
- Sertifikasi

---

## Lengkungan Emas

Melambangkan:

- Pertumbuhan
- Kepercayaan
- Nilai Premium

---

# Brand Personality

PHC System memiliki karakter:

- Modern
- Professional
- Friendly
- Clean
- Elegant
- Bright

Bukan:

- Dark
- Futuristic Neon
- Cyberpunk

---

# Color Palette

## Primary

Purple

HEX

#6D28D9

---

## Primary Dark

#5B21B6

---

## Primary Light

#A855F7

---

## Secondary

Gold

#FBBF24

---

## Gold Dark

#D97706

---

## Background

#FFFFFF

---

## Surface

#FAFAFA

---

## Border

#E5E7EB

---

## Success

#22C55E

---

## Warning

#F59E0B

---

## Danger

#EF4444

---

## Info

#3B82F6

---

# Theme

Gunakan:

Bright Theme

Background putih.

Card abu muda.

Accent ungu.

Highlight emas.

---

# Typography

Heading

Poppins

Body

Inter

Monospace

JetBrains Mono

---

# Border Radius

Gunakan radius medium.

8px

Card besar

12px

Button

8px

---

# Shadow

Gunakan shadow ringan.

Tidak menggunakan shadow berlebihan.

---

# Icon

Gunakan hanya:

- Heroicons
- Lucide

Outline lebih diutamakan.

---

# Button

Primary

Ungu

Secondary

Putih

Warning

Emas

Danger

Merah

---

# Badge

Status menggunakan:

Success

Hijau

Warning

Kuning

Danger

Merah

Info

Biru

Primary

Ungu

---

# Card

Background putih.

Border abu.

Shadow kecil.

---

# Table

Header abu muda.

Hover ungu sangat muda.

Selected menggunakan ungu.

---

# Sidebar

Background putih.

Menu aktif menggunakan ungu.

Icon aktif menggunakan emas.

---

# Navbar

Putih.

Border bawah tipis.

---

# Chart

Dominan ungu.

Aksen emas.

Hindari terlalu banyak warna.

---

# Empty State

Menggunakan ilustrasi sederhana.

Background putih.

---

# Dark Mode

Tidak digunakan pada versi pertama.

Apabila ditambahkan di masa depan:

Dark Mode harus tetap mempertahankan identitas ungu dan emas.

---

# Consistency

Seluruh halaman harus mengikuti:

- Design System
- Color Palette
- Typography
- Component Library

========== D:\docs\start-here.md ==========
# 🚀 START HERE - PHC System Development Guide

> **WAJIB dibaca sebelum membaca file dokumentasi lainnya.**

Dokumen ini menjadi panduan awal untuk Developer, AI Assistant, maupun Contributor agar memahami cara membaca dokumentasi Prima Halal Cendekia System.

---

# Tujuan Dokumentasi

Dokumentasi ini dibuat sebagai **Single Source of Truth** untuk seluruh pengembangan PHC System.

Seluruh keputusan mengenai:

- Business Process
- Database
- Workflow
- UI
- API
- Status
- Permission
- Development Rules

harus mengacu pada dokumentasi ini.

Apabila implementasi berbeda dengan dokumentasi, maka dokumentasi harus diperbarui terlebih dahulu.

---

# Prinsip Utama

## 1. Documentation First

Seluruh fitur baru harus dimulai dari dokumentasi.

Bukan langsung membuat kode.

Urutan yang benar:

Requirement

↓

Dokumentasi

↓

Review

↓

Implementasi

↓

Testing

↓

Deployment

---

## 2. Single Source of Truth

Tidak boleh ada penjelasan yang sama di dua file berbeda.

Contoh:

Status hanya dijelaskan pada:

```
07-status.md
```

Role hanya dijelaskan pada:

```
03-role-permission.md
```

Workflow hanya dijelaskan pada folder:

```
workflow/
```

Database hanya dijelaskan pada folder:

```
database/
```

Peta sumber kebenaran:

| Konsep | Sumber Resmi |
|---|---|
| Istilah bisnis dan penamaan | `00-glossary.md` |
| Aturan bisnis | `01-business.md` |
| Alur lintas modul | `02-workflow.md` |
| Alur operasional rinci | `workflow/` |
| Role dan permission | `03-role-permission.md` |
| Model dan relasi data | `04-database.md` dan `database/` |
| Kontrak endpoint | `05-api.md` |
| URL aplikasi | `06-routing.md` |
| Status, kode enum, dan label UI | `07-status.md` |
| Event dan penerima notifikasi | `08-notification.md` |
| Pola UI/UX | `09-ui-ux.md` dan `ui/` |
| Komponen UI | `10-design-system.md` |
| Token visual dan identitas brand | `14-brand-guideline.md` |
| Keamanan, efisiensi, quality gate, observability, dan SLA teknis | `engineering/` |

Jika dokumen turunan memerlukan detail yang sama, dokumen tersebut harus merujuk ke sumber resmi dan tidak membuat nilai baru.

## 2.1 Kontrak Database Tertutup

Sebelum membuat migration, model, request, resource, atau query, Developer dan AI wajib membaca seluruh file pada `database/` tanpa pengecualian.

- Daftar kolom pada bagian **Kontrak Kolom** setiap file database adalah schema resmi.
- Dilarang menambah kolom, tabel, enum, relasi, index bisnis, atau media collection karena asumsi implementasi.
- Bagian **Keputusan Bisnis Terbuka** menandai detail yang belum diputuskan. Implementasi untuk detail tersebut harus berhenti dan meminta keputusan Project Owner.
- Perubahan pada kontrak database harus disinkronkan ke workflow, role, status, API, routing, UI, roadmap, dan dokumen ini dalam perubahan yang sama.

---

## 3. Modular

Setiap modul berdiri sendiri.

Misalnya:

Lead

Client

Project

Payment (termasuk Invoice)

Workflow

Notification

Masing-masing memiliki dokumentasi sendiri.

Invoice bukan modul terpisah. Invoice merupakan fitur dan resource di dalam modul Payment.

---

# Cara Membaca Dokumentasi

Urutan membaca yang disarankan:

```
start-here.md
        │
        ▼
00-overview.md
        │
        ▼
00-glossary.md
        │
        ▼
01-business.md
        │
        ▼
02-workflow.md
        │
        ▼
03-role-permission.md
        │
        ▼
04-database.md
        │
        ▼
05-api.md
        │
        ▼
06-routing.md
        │
        ▼
07-status.md
        │
        ▼
08-notification.md
        │
        ▼
09-ui-ux.md
        │
        ▼
10-design-system.md
        │
        ▼
11-folder-structure.md
        │
        ▼
12-development-rules.md
        │
        ▼
13-roadmap.md
        │
        ▼
14-brand-guideline.md
        │
        ▼
Folder workflow/
        │
        ▼
Folder database/
        │
        ▼
Folder ui/
        │
        ▼
Folder engineering/
```

---

# Struktur Dokumentasi

```
docs/

Root
│
├── Overview
├── Glossary
├── Business
├── Workflow
├── Database
├── API
├── Routing
├── Status
├── Notification
├── UI
├── Design System
├── Folder Structure
├── Development Rules
├── Roadmap
└── Brand Guideline

workflow/

database/

ui/

assets/

engineering/
```

---

# Arsitektur Sistem

PHC menggunakan arsitektur berikut:

Lead

↓

Deal

↓

Klien

↓

Project

↓

Workflow Operasional

↓

Pembayaran

(Invoice → Payment)

↓

Sertifikat

↓

Selesai

Project menjadi pusat seluruh sistem.

Bukan Client.

Bukan Lead.

Khusus Role Klien, seluruh data miliknya ditampilkan secara read-only melalui `/dashboard`. Role Klien tidak mengakses route operasional internal.

---

# Tech Stack

Backend

- Laravel 13.8.0
- PHP 8.4.23

Admin Panel

- Filament 5.x

Frontend

- Livewire 4.x
- Volt
- Tailwind CSS 4.1+
- Alpine.js

Realtime

- Laravel Reverb

Database

- MySQL

Cache

- Redis

Queue

- Redis Queue

---

# Standard Libraries

Library berikut merupakan standar project.

## Core

- filament/filament `^5.0`
- livewire/livewire `^4.0`

## Permission

- spatie/laravel-permission
- bezhansalleh/filament-shield

## Activity

- spatie/laravel-activitylog

## Media

- spatie/laravel-medialibrary
- spatie/image

## Settings

- spatie/laravel-settings

## State Machine

- spatie/laravel-model-states

## Cache

- spatie/laravel-responsecache

## Queue

- romanzipp/laravel-queue-monitor

## Monitoring

- spatie/laravel-health

## Backup

- spatie/laravel-backup

## Export

- maatwebsite/excel

## PDF

- barryvdh/laravel-dompdf

## Slug

- spatie/laravel-sluggable

## Tags

- spatie/laravel-tags

## Sitemap

- spatie/laravel-sitemap

## Realtime

- Laravel Reverb

## Log

- opcodesio/log-viewer

## Icons

- Heroicons
- Lucide

## UI

- Filament 5 component system
- Blade, Livewire, dan Volt

## Filament Plugins

Plugin kandidat standar:

| Kebutuhan | Plugin | Referensi |
|---|---|---|
| Permission | Filament Shield | `https://filamentphp.com/plugins/bezhansalleh-shield` |
| Excel import/export | Filament Excel | `https://filamentphp.com/plugins/pxlrbt-excel` |
| Activity Log UI | Filament Activity Log + Laravel Activity Log | `https://filamentphp.com/plugins/pxlrbt-activity-log` |
| Notification UI | Notifications Tabs | `https://filamentphp.com/plugins/zvizvi-notifications-tabs` |
| Profile | Filament Profile | `https://filamentphp.com/plugins/mrthito-filament-profile` |
| Column Filter | Column Filters | `https://filamentphp.com/plugins/zvizvi-column-filters` |
| Calendar | FullCalendar | `https://filamentphp.com/plugins/saade-fullcalendar` |
| Table Repeater | Table Repeater | `https://filamentphp.com/plugins/awcodes-table-repeater` |
| ERP Table Repeater | Aureus ERP Table Repeater | `https://filamentphp.com/plugins/aureus-erp-table-repeater` |
| Chart | Apex Charts | `https://filamentphp.com/plugins/leandrocfe-apex-charts` |
| Backup Monitor | Backup Monitor | `https://filamentphp.com/plugins/brimham-backup-monitor` |
| Spatie Backup UI | Spatie Laravel Backup | `https://filamentphp.com/plugins/shuvroroy-spatie-laravel-backup` |

Seluruh plugin hanya boleh dipasang jika release yang dipilih secara eksplisit kompatibel dengan Filament 5.x, Laravel 13.8.0, Livewire 4.x, dan PHP 8.4.23.

Plugin pada tabel ini adalah kandidat standar, bukan izin pemasangan otomatis. Sebelum install wajib ada review kompatibilitas, lisensi, maintenance, dependency transitive, security advisory, dan kebutuhan phase.

## Arsitektur Aplikasi

PHC adalah Laravel monolith. Filament, Livewire, Volt, Blade, dan Alpine.js adalah satu-satunya layer UI internal. REST API berversi hanya untuk integrasi eksternal yang disetujui; UI internal tidak memakai React, TypeScript SPA, Axios, atau HTTP request ke API PHC sendiri.

Struktur source resmi dan batas layer dijelaskan pada `11-folder-structure.md`.

---

# Version Lock

Baseline teknologi wajib:

| Komponen | Versi |
|---|---|
| PHP | `8.4.23` |
| Laravel | `13.8.0` |
| Filament | `5.x` |
| Livewire | `4.x` |
| Tailwind CSS | `4.1+` dalam major `4.x` |

Constraint wajib:

```json
{
  "require": {
    "php": "8.4.23",
    "laravel/framework": "13.8.0",
    "filament/filament": "^5.0",
    "livewire/livewire": "^4.0"
  }
}
```

Resolved patch version wajib dikunci melalui `composer.lock` dan lockfile package manager frontend.

Aturan:

- Dilarang menggunakan dokumentasi, generator, contoh, namespace, API, komponen, atau pola kode Filament 2, 3, atau 4.
- Referensi Filament hanya menggunakan dokumentasi resmi jalur `/docs/5.x/`.
- Dilarang menggunakan syntax atau API yang membutuhkan PHP di atas 8.4.23.
- Dilarang menulis compatibility layer untuk PHP di bawah 8.4.23.
- Seluruh environment development, CI, staging, queue worker, scheduler, dan production wajib menggunakan PHP 8.4.23.
- Laravel wajib berada tepat pada versi 13.8.0 sampai Project Owner menyetujui perubahan versi.
- `composer install` wajib menggunakan lockfile; `composer update` tidak dilakukan tanpa review dependency dan pembaruan lockfile.
- Plugin yang belum terverifikasi kompatibel tidak boleh dipasang.

---

# Aturan Pengembangan

Developer **tidak diperbolehkan**:

❌ membuat role sendiri

❌ membuat status baru tanpa dokumentasi

❌ membuat tabel duplicate

❌ membuat upload file manual

❌ membuat permission manual

❌ membuat dashboard tanpa Filament 5

❌ membuat admin panel custom

❌ menggunakan package lain tanpa review

---

# AI Development Rules

AI wajib mengikuti aturan berikut.

## Jangan Mengubah

- Business Process
- Workflow
- Database Relationship
- Status
- Role
- Permission

tanpa instruksi eksplisit.

---

## Selalu Gunakan

- Repository Pattern (jika digunakan)
- Service Layer
- Form Request
- Policy
- Resource
- Enum
- DTO (bila ada)
- Queue
- Event
- Notification

---

## Jangan Mengulang Logic

Business Rule hanya berada di satu tempat.

Hindari duplicate logic.

---

# Development Phases

Roadmap pengembangan resmi berada pada:

`13-roadmap.md`

Roadmap menetapkan tepat **40 Development Phases** dalam delapan milestone:

| Milestone | Phase | Fokus |
|---|---:|---|
| A | 1–6 | Fondasi Produk |
| B | 7–10 | Akuisisi dan Data Utama |
| C | 11–14 | Aktivasi dan Keuangan Awal |
| D | 15–22 | Workflow Operasional Paralel |
| E | 23–27 | Sertifikat, Pelunasan, dan Penutupan |
| F | 28–36 | Kontrol, Monitoring, dan Produktivitas |
| G | 37–39 | Interoperabilitas dan Otomasi |
| H | 40 | Quality, Release, dan Scale |

Judul, target, fitur, output, dependency, file terkait, status, Definition of Ready, dan Definition of Done setiap phase hanya didefinisikan pada `13-roadmap.md`.

Aturan eksekusi:

- Phase hanya boleh dimulai apabila dependency wajibnya telah tersedia.
- Phase dapat berjalan paralel apabila tidak memiliki dependency langsung.
- Urutan atau scope tidak boleh diubah tanpa persetujuan Project Owner dan pembaruan `13-roadmap.md`.
- Fitur di luar scope phase dipindahkan ke backlog.
- Status phase menggunakan Planned, Ready, In Progress, In Review, Completed, On Hold, atau Cancelled sesuai `13-roadmap.md`.
- Future Enhancement bukan bagian dari 40 phase dan harus dibuat menjadi phase baru setelah disetujui.

---

# Checklist Sebelum Coding

Pastikan sudah membaca:

- [ ] start-here.md
- [ ] 00-overview.md
- [ ] 00-glossary.md
- [ ] 01-business.md
- [ ] 02-workflow.md
- [ ] 03-role-permission.md
- [ ] 04-database.md
- [ ] 05-api.md
- [ ] 06-routing.md
- [ ] 07-status.md
- [ ] 08-notification.md
- [ ] 09-ui-ux.md
- [ ] 10-design-system.md
- [ ] 11-folder-structure.md
- [ ] 12-development-rules.md
- [ ] 13-roadmap.md
- [ ] 14-brand-guideline.md
- [ ] Seluruh dokumen detail pada folder `workflow/`, `database/`, `ui/`, dan `engineering/` tanpa pengecualian

Pastikan memahami:

- [ ] Business Process
- [ ] Workflow
- [ ] Database
- [ ] Status
- [ ] Dependency dan scope phase aktif
- [ ] Definition of Ready dan Definition of Done
- [ ] Permission
- [ ] UI
- [ ] Development Rules

---

# Goal

Target utama project ini adalah menghasilkan sistem yang:

- Mudah dikembangkan
- Mudah dipelihara
- Konsisten
- Modular
- Scalable
- Testable
- AI Friendly
- Enterprise Ready

Seluruh implementasi harus mengacu pada dokumentasi ini.

---

> **Jika Anda adalah AI Assistant atau Developer baru, hentikan proses coding dan baca dokumentasi sesuai urutan di atas sebelum membuat perubahan apa pun pada project.**

========== D:\docs\assets\README.md ==========
# Assets Documentation

Folder ini berisi seluruh diagram yang digunakan pada dokumentasi PHC System.

## Diagram

- erd.png
- workflow.png
- sitemap.png
- ui-flow.png

## Source

Setiap diagram memiliki file Mermaid (.mmd) agar dapat diubah kembali.

Contoh:

erd.mmd → erd.png

workflow.mmd → workflow.png

Diagram dapat dirender menggunakan:

- Mermaid Live Editor
- VSCode Mermaid Preview
- GitHub Mermaid
- Mermaid CLI

Diagram PNG tidak boleh diedit secara langsung.

Perubahan dilakukan pada file .mmd kemudian dirender ulang.

========== D:\docs\database\certificates.md ==========
# Database - Certificates

## Tujuan

Entitas **Certificates** menyimpan metadata Sertifikat Halal milik Project.

Satu Project memiliki maksimal satu Sertifikat aktif.

---

# Struktur Data

Minimal terdiri dari:

- `id` — UUID
- `project_id`
- `certificate_number`
- `issued_at`
- `valid_until` (nullable)
- `uploaded_by`
- `created_at`
- `updated_at`

File Sertifikat disimpan melalui Spatie Media Library pada collection `certificate`. Tabel Certificates tidak menyimpan path, MIME type, atau ukuran file.

## Kontrak Kolom

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `project_id` | UUID | Tidak | FK ke `projects.id`; satu Sertifikat aktif per Project |
| `certificate_number` | string | Tidak | Nomor Sertifikat resmi dan unik |
| `issued_at` | date | Tidak | Tanggal penerbitan Sertifikat |
| `valid_until` | date | Ya | Masa berlaku bila tercantum pada Sertifikat |
| `uploaded_by` | UUID | Tidak | FK ke `users.id`; Admin Perusahaan yang mengunggah |
| `created_at` | timestamp | Tidak | Waktu record dibuat |
| `updated_at` | timestamp | Tidak | Waktu record terakhir diperbarui |

**Constraint:** unique `project_id`; unique `certificate_number`.

---

# Business Rule

- unique `project_id`
- unique `certificate_number`
- Sertifikat hanya dapat diterbitkan setelah syarat workflow dan Invoice Negara terpenuhi.
- File aktif wajib tersedia sebelum Status Modul Sertifikat menjadi Terbit.
- Metadata dan file tidak disalin ke Projects atau Documents.

========== D:\docs\database\clients.md ==========
# Database - Clients

## Tujuan

Dokumen ini menjelaskan entitas **Clients** pada PHC System.

Client merupakan representasi badan usaha atau organisasi yang menggunakan layanan PHC.

Entitas ini menyimpan informasi administratif klien dan menjadi induk dari tepat satu Project.

Dokumen ini hanya menjelaskan struktur dan aturan data Client.

Arsitektur database dijelaskan pada:

- 04-database.md

---

# Referensi

Dokumen terkait

- 01-business.md
- 04-database.md
- 07-status.md

Workflow

- workflow/marketing.md
- workflow/finance.md

UI

- ui/klien.md

---

# Tujuan Entitas

Clients digunakan untuk:

- menyimpan data perusahaan
- menyimpan identitas klien
- menghubungkan Project
- menyimpan informasi kontak
- menjadi referensi administrasi
- menentukan Tipe Klien Langsung atau Mitra

Clients tidak menyimpan progress workflow.

Clients tidak menyimpan invoice.

Clients tidak menyimpan status operasional Project.

---

# Tanggung Jawab

Entitas Client bertanggung jawab menyimpan:

- identitas perusahaan
- informasi kontak
- data legal dasar
- informasi PIC

---

# Struktur Data

## Primary Key

id

UUID

---

## Business Identifier

Wajib menggunakan:

PHC-HAL-YYYY-XXXX

Contoh:

PHC-HAL-2026-0001

Prefix `PHC-HAL` adalah prefix identitas Klien resmi dan tidak berubah berdasarkan Jenis Pengurusan.

Business ID dibuat otomatis ketika Lead berubah menjadi Deal. Nilai ini menjadi identitas utama pada UI, tugas, pencarian, Invoice, laporan, dan komunikasi bisnis.

Business ID tidak dapat diisi atau diubah secara manual.

---

## Informasi Perusahaan

Minimal terdiri dari:

- nama perusahaan
- tipe klien
- partner_id (khusus Mitra)
- bentuk usaha
- bidang usaha
- alamat
- kota
- provinsi
- kode pos

---

## Informasi PIC

Minimal terdiri dari:

- nama PIC
- nomor HP
- email

PIC dapat berubah tanpa mengubah identitas Client.

---

## Informasi Legal

Opsional sesuai kebutuhan bisnis.

Contoh:

- NIB
- NPWP
- Nomor Akta
- Nama Direktur

Dokumen legal disimpan pada modul Documents, bukan langsung pada tabel Client.

---

## Tipe Klien

| Kode | Label UI |
|---|---|
| `DIRECT` | Langsung |
| `PARTNER` | Mitra |

Rule:

- `DIRECT` berarti Client menghubungi PHC tanpa perantara.
- `PARTNER` berarti Client masuk ke PHC melalui Mitra/perantara.
- `client_type` hanya mengatur sumber akuisisi dan skema komersial; nilai ini tidak mengubah workflow operasional atau pihak yang memproses sertifikasi.
- Seluruh workflow sertifikasi untuk kedua tipe tetap dikerjakan oleh PHC.
- `partner_id` wajib kosong untuk `DIRECT`.
- `partner_id` wajib tersedia untuk `PARTNER`.
- Tipe Klien dan Partner tidak dapat diubah setelah salah satu Invoice diterbitkan.

---

# Relasi

Client

1

↓

1

Users dengan Role Klien

---

Client

1

↓

1

Projects

---

# Cardinality

Client

1

↓

1

User Klien

Setiap User dengan Role Klien wajib terhubung ke tepat satu Client.

---

Client

1

↓

1

Project

Satu Client memiliki tepat satu Project. Layanan, perpanjangan, atau perubahan proses dicatat dalam Project yang sama sesuai workflow yang berlaku.

---

# Soft Delete

Client menggunakan Soft Delete.

Client tidak boleh dihapus apabila telah memiliki Project.

---

# Audit Trail

Catat perubahan berikut.

- dibuat
- diubah
- perubahan PIC
- perubahan alamat
- perubahan informasi legal
- dinonaktifkan

---

# Business Rule

Lead yang berstatus Deal menghasilkan satu Client apabila Client belum ada.

Apabila perusahaan yang sama sudah terdaftar.

↓

Gunakan Client yang sudah ada.

↓

Jangan membuat Client baru.

Client memiliki tepat satu Project.

Project wajib memiliki satu Client.

Pembuatan Client dan Project harus berada dalam satu transaksi ketika Lead menjadi Deal agar relasi 1:1 tidak pernah terputus.

---

# Akun Login Klien

Akun login Klien bukan data Client.

Super Admin membuat akun melalui aksi **Buat Akun** pada detail Client tanpa mengisi data manual.

Sistem:

- memastikan Client belum memiliki akun login
- membuat User dengan Role Klien
- mengisi `client_id` secara otomatis
- membuat `{user}` yang unik dari identitas Client
- membuat email dengan format `{user}@primahalalcendekia.com`
- mencatat aktivitas pada Activity Log

Aksi harus idempotent dan tidak boleh menghasilkan akun ganda.

---

# Validasi

Nama perusahaan wajib diisi.

PIC wajib tersedia.

Nomor HP harus valid.

Email mengikuti format email.

Nama perusahaan sebaiknya unik.

Tipe Klien wajib dipilih.

Partner wajib tersedia jika Tipe Klien = Mitra dan harus kosong jika Tipe Klien = Langsung.

---

# Index

Direkomendasikan:

- business_id
- company_name
- phone
- email
- deleted_at

---

# Integritas Data

Menghapus Client tidak menghapus:

- Project
- Invoice
- Payment
- Activity Log
- Notification

Data historis harus tetap tersedia.

---

## Kontrak Kolom

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `business_id` | string | Tidak | ID Klien unik `PHC-HAL-YYYY-XXXX` |
| `client_type` | enum | Tidak | `DIRECT` atau `PARTNER` |
| `partner_id` | UUID | Ya | FK ke `partners.id`; wajib untuk `PARTNER` |
| `company_name` | string | Tidak | Nama perusahaan/organisasi |
| `company_type` | string | Tidak | Bentuk usaha |
| `business_sector` | string | Tidak | Bidang usaha |
| `address` | text | Tidak | Alamat |
| `city` | string | Tidak | Kota |
| `province` | string | Tidak | Provinsi |
| `postal_code` | string | Tidak | Kode pos |
| `pic_name` | string | Tidak | Nama PIC Klien |
| `pic_phone` | string | Tidak | Nomor HP PIC |
| `pic_email` | string | Tidak | Email PIC |
| `created_at` | timestamp | Tidak | Waktu Client dibuat |
| `updated_at` | timestamp | Tidak | Waktu Client terakhir diperbarui |
| `deleted_at` | timestamp | Ya | Soft delete |

# Migration Recommendation

Contoh struktur minimal.

clients

- id
- business_id
- client_type
- partner_id
- company_name
- company_type
- business_sector
- address
- city
- province
- postal_code
- pic_name
- pic_phone
- pic_email
- created_at
- updated_at
- deleted_at

Constraint yang direkomendasikan:

- unique `business_id`
- unique `projects.client_id`
- unique `users.client_id`
- index `client_type`
- index `partner_id`

---

# Future Enhancement

Mendukung:

- Multi PIC
- Banyak Cabang
- Banyak Alamat
- Banyak Kontak
- Banyak NPWP
- Multi Company Group
- Integrasi CRM

---

# Hubungan Dokumen

Workflow

- workflow/marketing.md

Status

- 07-status.md

Arsitektur

- 04-database.md

========== D:\docs\database\documents.md ==========
# Database - Documents

## Tujuan

Dokumen ini menjelaskan entitas **Documents** pada PHC System.

Documents digunakan untuk menyimpan metadata bisnis dokumen persyaratan dan hasil audit Project.

Bukti pembayaran terhubung langsung ke Payment melalui Media Library. File Sertifikat terhubung langsung ke Certificate. Keduanya tidak diduplikasi sebagai Document.

Dokumen ini hanya menjelaskan struktur dan aturan data Documents.

Arsitektur database dijelaskan pada:

- 04-database.md

---

# Referensi

Dokumen terkait

- 04-database.md
- 07-status.md

Workflow

- workflow/admin.md
- workflow/entry.md
- workflow/audit.md
- workflow/sertifikat.md

UI

- ui/klien.md

---

# Tujuan Entitas

Documents digunakan untuk:

- menyimpan file Project
- mengelompokkan jenis dokumen
- menyimpan versi dokumen
- menyimpan histori upload
- menjadi referensi workflow

Documents tidak menyimpan status Project.

Documents tidak menyimpan status Workflow.

---

# Tanggung Jawab

Entitas Documents bertanggung jawab menyimpan:

- jenis dokumen
- versi dokumen
- informasi uploader
- visibility dan lifecycle bisnis

File fisik disimpan pada media penyimpanan melalui Spatie Media Library.

Metadata fisik file disimpan oleh tabel `media`. Model Document hanya menyimpan metadata bisnis dan memiliki satu media aktif pada collection `document-file`.

---

# Struktur Data

## Primary Key

id

UUID

---

## Business Identifier

Tidak diperlukan.

Documents menggunakan UUID.

---

## Informasi Dasar

Minimal terdiri dari:

- project_id
- document_type_id
- version
- is_client_visible

---

## Informasi Upload

Minimal terdiri dari:

- uploaded_by
- uploaded_at

---

## Status

## Kontrak Kolom `documents`

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `project_id` | UUID | Tidak | FK ke `projects.id` |
| `document_type_id` | UUID | Tidak | FK ke `document_types.id` |
| `version` | unsigned integer | Tidak | Nomor versi, dimulai dari `1` untuk kombinasi Project dan jenis dokumen |
| `is_client_visible` | boolean | Tidak | Default `false`; menentukan visibilitas Dashboard Klien |
| `uploaded_by` | UUID | Tidak | FK ke `users.id` |
| `uploaded_at` | timestamp | Tidak | Waktu file diunggah |
| `status` | enum | Tidak | `UPLOADED`, `REPLACED`, atau `ARCHIVED` sesuai `07-status.md` |
| `created_at` | timestamp | Tidak | Waktu record dibuat |
| `updated_at` | timestamp | Tidak | Waktu record terakhir diperbarui |
| `deleted_at` | timestamp | Ya | Soft delete |

**Constraint:** unique (`project_id`, `document_type_id`, `version`). Media aktif disimpan pada collection `document-file`, bukan sebagai kolom tabel.

Status mengikuti:

07-status.md

Nilai enum:

- UPLOADED
- REPLACED
- ARCHIVED

Status ini adalah lifecycle satu record dokumen, bukan Status Modul Dokumen.

---

# Jenis Dokumen

Jenis dokumen tidak disimpan sebagai enum.

Gunakan tabel referensi:

document_types

Contoh:

- NIB
- KTP.M
- KTP.P
- DD
- SO
- PM
- BAHAN
- MENU
- SH.A
- SH.D
- SH.T
- SLHS

Setiap jenis Document Type dapat memiliki lebih dari satu file upload pada Project yang sama apabila kebutuhan bisnis memerlukannya.

---

# Relasi

Document

N

↓

1

Project

---

Document

N

↓

1

Document Type

---

Document

N

↓

1

User

(Uploader)

---

Document

1

↓

N

Activity Log

---

# Cardinality

Project

1

↓

N

Document

---

Document Type

1

↓

N

Document

---

User

1

↓

N

Document

---

# Versioning

Setiap dokumen dapat memiliki lebih dari satu versi.

Contoh

NIB

↓

Versi 1

↓

Versi 2

↓

Versi 3

Versi terbaru menjadi versi aktif.

Versi sebelumnya tetap disimpan.

---

# Soft Delete

Documents menggunakan Soft Delete.

Dokumen yang pernah digunakan pada workflow tidak boleh dihapus permanen.

---

# Audit Trail

Catat aktivitas berikut.

- upload
- replace
- download
- archive
- restore
- delete

---

# Business Rule

Project wajib tersedia.

Jenis dokumen wajib tersedia.

Uploader wajib tersedia.

Versi dimulai dari 1.

Mengganti file tidak menghapus versi sebelumnya.

Dokumen wajib mengikuti kebutuhan workflow.

Dokumen hanya dapat ditampilkan pada Dashboard Klien apabila `is_client_visible = true` dan `project_id` berelasi dengan `users.client_id`.

---

# Validasi

Project harus aktif.

Ukuran file mengikuti konfigurasi sistem.

Tipe file mengikuti whitelist.

Nama file tidak boleh kosong.

`is_client_visible` wajib berupa boolean dan default `false`.

---

# Index

Direkomendasikan

- project_id
- document_type_id
- uploaded_by
- is_client_visible
- uploaded_at
- deleted_at

---

# Integritas Data

Menghapus Document tidak menghapus:

- Activity Log

Versi lama tetap tersedia sebagai histori.

---

# Migration Recommendation

Contoh struktur minimal.

documents

- id
- project_id
- document_type_id
- version
- is_client_visible
- uploaded_by
- uploaded_at
- status
- created_at
- updated_at
- deleted_at

Media collection:

- `document-file`

---

# Tabel Referensi

document_types

- id
- code
- name
- category
- is_required
- sort_order
- is_active

## Kontrak Kolom `document_types`

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `code` | string | Tidak | Kode resmi, misalnya `NIB`, `KTP.M`, atau `SLHS` |
| `name` | string | Tidak | Nama label dokumen |
| `category` | string | Tidak | Kategori dokumen untuk pengelompokan UI dan workflow |
| `is_required` | boolean | Tidak | Menandai Dokumen Wajib |
| `sort_order` | unsigned integer | Tidak | Urutan tampilan dokumen |
| `is_active` | boolean | Tidak | Menentukan apakah jenis dokumen dapat dipakai untuk upload baru |

**Constraint:** unique `code`. Tidak ada batas jumlah `documents` untuk kombinasi Project dan `document_type_id`; setiap upload tambahan dibuat sebagai record/versi yang dapat diaudit.

## Keputusan Bisnis Terbuka

- Daftar nilai resmi `category` belum ditetapkan. Jangan membuat enum atau nilai kategori baru sampai Project Owner menetapkannya.

---

# Future Enhancement

Mendukung:

- Version Control
- Preview PDF
- Preview Gambar
- OCR
- Digital Signature
- Virus Scan
- Expired Document Monitoring
- Watermark
- File Encryption

---

# Hubungan Dokumen

Workflow

- workflow/admin.md
- workflow/entry.md
- workflow/audit.md
- workflow/sertifikat.md

Status

- 07-status.md

Database

- 04-database.md

========== D:\docs\database\invoices.md ==========
# Database - Invoices

## Tujuan

Dokumen ini menjelaskan entitas **Invoices** di dalam modul Payment pada PHC System.

Invoice merupakan dokumen penagihan yang diterbitkan untuk suatu Project.

Satu Project dapat memiliki satu atau lebih Invoice sesuai skema pembayaran yang disepakati.

Invoice bukan modul terpisah. Dokumen ini hanya menjelaskan struktur dan aturan entitas Invoice di dalam modul Payment.

Arsitektur database dijelaskan pada:

- 04-database.md

---

# Referensi

Dokumen terkait

- 01-business.md
- 04-database.md
- 07-status.md

Workflow

- workflow/finance.md
- workflow/pembayaran.md
- workflow/sertifikat.md

UI

- ui/invoice.md

---

# Tujuan Entitas

Invoices digunakan untuk:

- mencatat tagihan Project
- mengelompokkan pembayaran
- menghitung piutang
- menghasilkan nomor invoice
- menjadi dasar laporan keuangan

Invoice tidak menyimpan histori pembayaran.

Invoice hanya dapat ditampilkan pada Dashboard Klien apabila Project Invoice berelasi dengan `users.client_id`.

Invoice tidak menyimpan bukti transfer.

---

# Tanggung Jawab

Invoice bertanggung jawab menyimpan:

- informasi tagihan
- jenis invoice
- nominal
- jatuh tempo
- status invoice

Detail pembayaran disimpan pada tabel Payments.

---

# Struktur Data

## Primary Key

id

UUID

---

## Business Identifier

Format:

INV/PHC/YYYY/XXXX-XX-A

Contoh

INV/PHC/2026/0001-01-C

INV/PHC/2026/0001-01-P

Keterangan:

- XXXX = nomor urut dari ID Client
- XX = urutan invoice milik Client
- A = audience Invoice: `C` untuk Client atau `P` untuk Partner

Contoh

Client

PHC-HAL-2026-0001

Invoice Client

INV/PHC/2026/0001-01-C

Invoice Partner

INV/PHC/2026/0001-01-P

Business ID wajib unik.

---

## Informasi Dasar

Minimal terdiri dari:

- project_id
- billing_group_id
- invoice_number
- invoice_type
- audience
- partner_id (nullable)
- billing_snapshot (JSON)
- sequence
- subtotal
- discount_total
- total
- due_date
- issued_at

---

## Kontrak Kolom

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `project_id` | UUID | Tidak | FK ke `projects.id` |
| `invoice_number` | string | Tidak | Nomor Invoice unik |
| `invoice_type` | enum | Tidak | `ACTIVATION`, `INSTALLMENT`, `GOVERNMENT`, atau `SETTLEMENT` |
| `billing_group_id` | UUID | Tidak | Identifier aman untuk pasangan Invoice event komersial |
| `audience` | enum | Tidak | `CLIENT` atau `PARTNER` |
| `partner_id` | UUID | Ya | FK ke `partners.id`; hanya untuk audience `PARTNER` |
| `billing_snapshot` | JSON | Tidak | Snapshot penerima saat Invoice diterbitkan |
| `sequence` | unsigned integer | Tidak | Urutan Invoice dalam Project untuk jenis dan audience terkait |
| `subtotal` | decimal | Tidak | Nilai sebelum diskon |
| `discount_total` | decimal | Tidak | Nilai diskon; wajib nol pada Project Mitra |
| `total` | decimal/generated | Tidak | `subtotal - discount_total`; bukan input request |
| `status` | enum | Tidak | `DRAFT`, `PUBLISHED`, `PARTIAL`, `PAID`, atau `CANCELLED` |
| `issued_at` | timestamp | Tidak | Waktu Invoice dibuat/ditagihkan |
| `due_date` | date | Tidak | Tanggal jatuh tempo |
| `published_at` | timestamp | Ya | Waktu Invoice diterbitkan ke penerima |
| `cancelled_at` | timestamp | Ya | Waktu Invoice dibatalkan |
| `created_at` | timestamp | Tidak | Waktu record dibuat |
| `updated_at` | timestamp | Tidak | Waktu record terakhir diperbarui |
| `deleted_at` | timestamp | Ya | Soft delete |

**Constraint:** unique `invoice_number`; unique (`project_id`, `invoice_type`, `sequence`, `audience`).

## Jenis Invoice

Menggunakan enum.

| Kode Enum | Label UI |
|---|---|
| `ACTIVATION` | Invoice Aktivasi |
| `INSTALLMENT` | Invoice Termin |
| `GOVERNMENT` | Invoice Negara |
| `SETTLEMENT` | Invoice Pelunasan |

Referensi:

workflow/pembayaran.md

---

## Audience Invoice

| Kode | Label UI | Rule |
|---|---|---|
| `CLIENT` | Klien | Wajib untuk semua Tipe Klien |
| `PARTNER` | Mitra | Hanya untuk Client bertipe Mitra |

Rule:

- `partner_id` wajib kosong untuk audience Client.
- `partner_id` wajib tersedia dan sama dengan `clients.partner_id` untuk audience Partner.
- Client Langsung hanya menghasilkan audience Client.
- Client Mitra menghasilkan pasangan audience Client dan Partner pada `billing_group_id` yang sama.
- `billing_snapshot` menyimpan nama, alamat, PIC, dan kontak penerima pada saat Invoice diterbitkan agar dokumen historis tidak berubah ketika master diperbarui.

Dengan demikian, setiap commercial billing event Client Mitra memiliki tepat dua record: satu Invoice Client dan satu Invoice Partner.

Rule pasangan berlaku untuk `ACTIVATION`, `INSTALLMENT`, dan `SETTLEMENT`. Invoice `GOVERNMENT` merupakan dokumen eksternal resmi dan tidak otomatis digandakan menjadi Invoice Partner.

---

## Status

Status mengikuti:

07-status.md

Nilai enum:

- DRAFT
- PUBLISHED
- PARTIAL
- PAID
- CANCELLED

Label UI mengikuti pemetaan pada `07-status.md`.

---

# Relasi

Invoice

N

↓

1

Project

---

Invoice

N

↓

1

Partner

(Khusus audience Partner)

---

Invoice

1

↓

N

Payments

---

Invoice

1

↓

N

Activity Logs

---

# Cardinality

Project

1

↓

N

Invoice

---

Invoice

1

↓

N

Payment

---

# Nomor Invoice

Nomor Invoice dibuat otomatis.

Format mengikuti standar perusahaan.

Nomor Invoice tidak boleh berubah setelah diterbitkan.

---

# Nominal

Invoice menyimpan:

- subtotal
- discount_total
- total

`total = subtotal - discount_total`.

`total` menggunakan generated column atau dihitung oleh domain service dan tidak pernah diterima sebagai input request. `subtotal` dan `discount_total` menjadi sumber perhitungan.

Untuk Client Mitra:

- Invoice Client menggunakan `projects.client_nominal`.
- Invoice Partner menggunakan `projects.partner_nominal`.
- `discount_total` wajib `0` pada kedua Invoice.
- Selisih nilai tidak dicatat sebagai diskon.

Untuk Client Langsung, discount dapat digunakan hanya apabila kebijakan bisnis mengizinkan.

---

# Payment

Invoice tidak menyimpan:

- payment_date
- payment_method
- payment_reference
- payment_proof

Seluruh data pembayaran disimpan pada:

database/payments.md

## Keputusan Bisnis Terbuka

- Upload file Invoice Negara diwajibkan oleh workflow, tetapi collection Media Library yang menjadi tempat file tersebut belum ditetapkan pada kontrak Invoice. Jangan menambahkan path/file column atau collection baru sampai Project Owner memutuskan lokasi penyimpanannya.

---

# Soft Delete

Invoice menggunakan Soft Delete.

Invoice yang telah memiliki Payment tidak boleh dihapus.

Invoice yang sudah Published tidak boleh dihapus permanen.

---

# Audit Trail

Catat aktivitas berikut.

- dibuat
- diterbitkan
- diubah
- dibatalkan
- lunas

---

# Business Rule

Invoice harus memiliki Project.

Invoice harus memiliki nominal.

Invoice yang telah Published tidak dapat mengubah nomor invoice.

Invoice yang telah Paid tidak dapat diubah.

Invoice yang Cancelled tidak menerima Payment.

Invoice Government hanya dapat dibuat setelah Workflow Operasional selesai.

Pasangan Invoice Mitra wajib memiliki `project_id`, `billing_group_id`, `invoice_type`, dan `sequence` yang sama tetapi audience berbeda.

Jumlah transaksi tidak dihitung dari jumlah Invoice. KPI transaction count menggunakan jumlah Project unik.

Status billing group dihitung dari seluruh Invoice wajib di dalamnya. Billing group Mitra hanya Lunas apabila Invoice audience Client dan Partner sama-sama `PAID`.

---

# Validasi

Project wajib tersedia.

Nominal lebih dari nol.

Tanggal jatuh tempo wajib tersedia.

Jenis Invoice wajib dipilih.

Audience Invoice wajib dipilih.

Sequence unik berdasarkan kombinasi Project, jenis, sequence, dan audience.

`discount_total` wajib nol untuk Client Mitra.

---

# Index

Direkomendasikan

- invoice_number
- project_id
- invoice_type
- status
- due_date
- deleted_at

---

# Integritas Data

Menghapus Invoice tidak menghapus:

- Payment
- Activity Log

Invoice yang memiliki Payment tidak boleh dihapus.

---

# Migration Recommendation

Contoh struktur minimal.

invoices

- id
- project_id
- invoice_number
- invoice_type
- billing_group_id
- audience
- partner_id
- billing_snapshot
- sequence
- subtotal
- discount_total
- total
- status
- issued_at
- due_date
- published_at
- cancelled_at
- created_at
- updated_at
- deleted_at

Constraint yang direkomendasikan:

- unique `invoice_number`
- unique (`project_id`, `invoice_type`, `sequence`, `audience`)
- index `billing_group_id`
- index `partner_id`

Invariant `discount_total = 0` untuk Project bertipe Mitra divalidasi oleh domain service karena bergantung pada relasi Client.

---

# Future Enhancement

Mendukung:

- Tax
- Credit Note
- Debit Note
- Multi Currency
- PDF Generator
- Digital Signature
- Payment Gateway

---

# Hubungan Dokumen

Workflow

- workflow/finance.md
- workflow/pembayaran.md

Status

- 07-status.md

Database

- 04-database.md

========== D:\docs\database\leads.md ==========
# Database - Leads

## Tujuan

Entitas **Leads** menyimpan calon Client sebelum Deal.

Lead merupakan satu-satunya resource operasional yang dapat dibuat manual.

---

# Struktur Data

Minimal terdiri dari:

- `id` — UUID
- `company_name`
- `business_sector`
- `address`
- `pic_name`
- `pic_phone`
- `pic_email`
- `client_type` — `DIRECT` atau `PARTNER`
- `partner_id` — nullable untuk Partner yang sudah terdaftar
- `partner_name` — nullable untuk Partner baru
- `partner_pic_name` — nullable
- `partner_phone` — nullable
- `partner_email` — nullable
- `service_type` — `HALAL`, `HACCP`, `ISO_22000`, atau `ISO_45001`
- `package_type` — `REGULAR` atau `EXPRESS`
- `client_nominal`
- `partner_nominal` — nullable
- `payment_scheme`
- `installment_count`
- `marketing_id`
- `status`
- `created_at`
- `updated_at`

---

## Kontrak Kolom

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `company_name` | string | Tidak | Nama perusahaan calon Klien |
| `business_sector` | string | Tidak | Bidang usaha |
| `address` | text | Tidak | Alamat calon Klien |
| `pic_name` | string | Tidak | Nama PIC calon Klien |
| `pic_phone` | string | Tidak | Nomor HP PIC |
| `pic_email` | string | Tidak | Email PIC |
| `client_type` | enum | Tidak | `DIRECT` atau `PARTNER` |
| `partner_id` | UUID | Ya | FK ke `partners.id` bila Mitra sudah ada |
| `partner_name` | string | Ya | Data Mitra baru sebelum Deal |
| `partner_pic_name` | string | Ya | PIC Mitra baru |
| `partner_phone` | string | Ya | Kontak Mitra baru |
| `partner_email` | string | Ya | Email Mitra baru |
| `service_type` | enum | Tidak | `HALAL`, `HACCP`, `ISO_22000`, atau `ISO_45001` |
| `package_type` | enum | Tidak | `REGULAR` atau `EXPRESS` |
| `client_nominal` | decimal | Tidak | Nominal komersial Klien, lebih dari nol |
| `partner_nominal` | decimal | Ya | Nominal Mitra, wajib dan lebih dari nol untuk `PARTNER` |
| `payment_scheme` | string | Tidak | Skema pembayaran yang disetujui |
| `installment_count` | unsigned integer | Tidak | Jumlah termin yang disetujui |
| `marketing_id` | UUID | Tidak | FK ke `users.id` untuk Marketing pemilik Lead |
| `status` | enum | Tidak | `DRAFT`, `DEAL`, atau `CANCELLED` |
| `created_at` | timestamp | Tidak | Waktu Lead dibuat |
| `updated_at` | timestamp | Tidak | Waktu Lead terakhir diperbarui |

## Keputusan Bisnis Terbuka

- Nilai resmi `payment_scheme` belum ditetapkan sebagai enum. Migration menggunakan string tervalidasi sampai Project Owner menetapkan daftar resmi.

# Business Rule

- `DIRECT` dipilih jika calon Client menghubungi PHC tanpa perantara.
- `PARTNER` dipilih jika calon Client dibawa atau dihubungkan ke PHC oleh Mitra/perantara.
- Pilihan tipe tidak mengubah workflow sertifikasi; PHC tetap memproses seluruh Project.
- `partner_id` dan `partner_nominal` wajib kosong untuk `DIRECT`.
- Untuk `PARTNER`, pilih `partner_id` yang tersedia atau isi data Partner baru.
- Jika data Partner baru diisi, proses Deal melakukan pencarian duplikat lalu membuat Partner secara otomatis bila belum tersedia.
- `partner_nominal` wajib tersedia untuk `PARTNER`.
- `client_nominal` wajib lebih dari nol.
- `partner_nominal` wajib lebih dari nol untuk `PARTNER`.
- `service_type` wajib menggunakan pilihan resmi Jenis Pengurusan pada `00-glossary.md`.
- `package_type` wajib menggunakan pilihan resmi Jenis Paket pada `00-glossary.md`.
- Lead Deal dikonversi tepat satu kali dalam satu transaksi database menjadi Client, Project, dan draft Invoice Aktivasi. Assignment/PIC operasional baru dibuat atau diperbarui ketika User mulai mengerjakan Task role terkait.
- Lead tidak menggunakan Delete; status Batal menghentikan proses.

---

# Index dan Constraint

- index `status`
- index `marketing_id`
- index `client_type`
- index `partner_id`
- index `company_name`

========== D:\docs\database\logs.md ==========
# Database - Activity Log

## Tujuan

Activity Log mencatat seluruh aktivitas bisnis penting sebagai audit trail append-only.

Implementasi menggunakan `spatie/laravel-activitylog` dan tabel standar `activity_log`. Sistem tidak membuat tabel `logs` kedua dan tidak menjalankan package audit lain untuk event yang sama.

---

# Referensi

- `03-role-permission.md`
- `04-database.md`
- `05-api.md`
- `12-development-rules.md`
- `workflow/*`

---

# Struktur Data

Gunakan struktur package dengan penambahan kolom query bisnis yang diperlukan:

- `id`
- `log_name`
- `description`
- `event`
- `subject_type`
- `subject_id`
- `causer_type`
- `causer_id`
- `project_id` (nullable)
- `is_client_visible` (default `false`)
- `properties` (JSON)
- `batch_uuid` (nullable)
- `created_at`
- `updated_at`

Perubahan nilai disimpan satu kali di dalam `properties` menggunakan key `old` dan `attributes`. Tidak ada kolom `old_value` atau `new_value` terpisah.

---

## Kontrak Kolom

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key dari package |
| `log_name` | string | Tidak | Nama kelompok log bisnis |
| `description` | text | Tidak | Deskripsi aktivitas |
| `event` | string | Tidak | Kode event bisnis |
| `subject_type` | string | Tidak | Tipe model subject |
| `subject_id` | UUID | Tidak | Identifier subject |
| `causer_type` | string | Ya | Tipe actor; kosong untuk proses sistem |
| `causer_id` | UUID | Ya | Identifier actor; kosong untuk proses sistem |
| `project_id` | UUID | Ya | FK ke `projects.id` bila aktivitas terkait Project |
| `is_client_visible` | boolean | Tidak | Default `false`; filter Timeline Klien |
| `properties` | JSON | Tidak | Hanya `old` dan `attributes`, tanpa data sensitif |
| `batch_uuid` | UUID | Ya | Korelasi batch operasi terkait |
| `created_at` | timestamp | Tidak | Waktu aktivitas |
| `updated_at` | timestamp | Tidak | Waktu record terakhir diperbarui oleh package |

# Business Rule

- Log dibuat otomatis oleh service atau event domain.
- Log tidak dapat diedit atau dihapus.
- Satu event bisnis menghasilkan satu Activity Log kanonik.
- Login, perubahan status, assignment, approval, revisi, upload, penerbitan Invoice, verifikasi Payment, dan penerbitan Sertifikat wajib dicatat.
- Aksi yang memproses pasangan Invoice Mitra dapat menggunakan `batch_uuid` yang sama tetapi tetap mencatat setiap subject Invoice secara jelas.
- Kredensial, password, token, isi file, dan data sensitif tidak boleh masuk ke `properties`.
- Timeline Klien hanya membaca log dengan `is_client_visible = true` dari Project miliknya.

---

# Pemisahan Tanggung Jawab

- Activity Log: histori bisnis dan perubahan data.
- Application Log: error, warning, debugging, serta observability teknis.
- Notification: pesan kepada User.
- Workflow History: histori transisi status langkah.

Keempatnya tidak saling menggantikan dan tidak boleh menyimpan payload yang sama tanpa kebutuhan eksplisit.

---

# Index

- `log_name`
- `event`
- (`subject_type`, `subject_id`)
- (`causer_type`, `causer_id`)
- `project_id`
- `is_client_visible`
- `created_at`
- `batch_uuid`

========== D:\docs\database\notifications.md ==========
# Database - Notifications

## Tujuan

Dokumen ini menjelaskan entitas **Notifications** pada PHC System.

Notifications digunakan untuk mengirim informasi kepada pengguna mengenai perubahan workflow, penugasan, pembayaran, maupun aktivitas penting lainnya.

Dokumen ini hanya menjelaskan struktur dan aturan data Notification.

Arsitektur database dijelaskan pada:

- 04-database.md

---

# Referensi

Dokumen terkait

- 04-database.md
- 07-status.md
- 08-notification.md

Workflow

- workflow/marketing.md
- workflow/finance.md
- workflow/admin.md
- workflow/entry.md
- workflow/spv-entry.md
- workflow/audit.md
- workflow/sertifikat.md
- workflow/pembayaran.md

---

# Tujuan Entitas

Notifications digunakan untuk:

- memberitahu pengguna mengenai aktivitas baru
- mengirim penugasan
- mengirim pengingat
- menginformasikan perubahan status
- menghubungkan pengguna dengan Project terkait

Notification bukan Audit Trail.

Notification bukan histori aktivitas.

---

# Tanggung Jawab

Notification bertanggung jawab menyimpan:

- penerima
- judul
- isi pesan
- tipe notifikasi
- status baca
- waktu pengiriman
- referensi objek

---

# Struktur Data

## Primary Key

id

UUID

---

## Informasi Dasar

Minimal terdiri dari:

- recipient_id
- project_id (opsional)
- type
- title
- message
- priority
- read_at (opsional)
- archived_at (opsional)
- sent_at

---

## Kontrak Kolom

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `recipient_id` | UUID | Tidak | FK ke `users.id` |
| `project_id` | UUID | Ya | FK ke `projects.id` bila notifikasi terkait Project |
| `entity` | string | Ya | Nama entitas rujukan |
| `entity_id` | UUID/string aman | Ya | UUID/ULID atau Business ID rujukan; bukan angka berurutan |
| `route` | string | Ya | Route aman tujuan notifikasi |
| `type` | enum | Tidak | Kode event yang ditetapkan pada `08-notification.md` |
| `priority` | enum | Tidak | `LOW`, `MEDIUM`, atau `HIGH` |
| `title` | string | Tidak | Judul pesan |
| `message` | text | Tidak | Isi pesan |
| `read_at` | timestamp | Ya | Dasar status turunan `READ`/`UNREAD` |
| `archived_at` | timestamp | Ya | Waktu pengguna mengarsipkan |
| `sent_at` | timestamp | Tidak | Waktu notifikasi dikirim |
| `created_at` | timestamp | Tidak | Waktu record dibuat |
| `updated_at` | timestamp | Tidak | Waktu record terakhir diperbarui |
| `deleted_at` | timestamp | Ya | Soft delete |

## Referensi Objek

Untuk memudahkan navigasi, notification dapat menyimpan:

- entity
- entity_id
- route

Contoh:

entity

Invoice

entity_id

UUID Invoice

route

/payments/invoices/{invoiceId}

`invoiceId` wajib berupa UUID/ULID atau identifier aman, bukan angka berurutan.

Untuk penerima dengan Role Klien, route wajib menggunakan anchor Dashboard, misalnya:

`/dashboard?section=payments&invoice={invoiceId}`

---

## Prioritas

Nilai enum:

- LOW
- MEDIUM
- HIGH

Prioritas digunakan untuk pengurutan tampilan.

---

## Status

Status baca tidak disimpan sebagai kolom terpisah:

- `read_at IS NULL` → `UNREAD`
- `read_at IS NOT NULL` → `READ`

Kode status pada API dan UI diturunkan dari `read_at`.

---

# Relasi

Notification

N

↓

1

User

---

Notification

N

↓

1

Project

(Opsional)

---

Notification

N

↓

1

Entity

(Opsional)

---

# Cardinality

User

1

↓

N

Notification

---

Project

1

↓

N

Notification

---

# Jenis Notification

Nilai `type` mengikuti daftar event pada `08-notification.md`.

Nama kode menggunakan `UPPER_SNAKE_CASE` dari nama event, misalnya:

- `LEAD_DEAL`
- `INVOICE_CREATED`
- `PAYMENT_VERIFIED`
- `DOCUMENTS_COMPLETED`
- `ENTRY_REVISION_REQUESTED`
- `AUDIT_SCHEDULED`
- `CERTIFICATE_UPLOADED`
- `PAYMENT_COMPLETED`

Jenis baru tidak boleh ditambahkan hanya pada database; `08-notification.md` harus diperbarui terlebih dahulu beserta trigger dan penerimanya.

---

# Delivery Channel

Versi awal:

- In App

Pengembangan berikutnya:

- Email
- WhatsApp
- Push Notification
- SMS
- Webhook

---

# Soft Delete

Notification menggunakan Soft Delete.

Notification yang telah dihapus pengguna tidak benar-benar dihapus dari database.

---

# Audit Trail

Catat aktivitas berikut.

- dikirim
- dibaca
- diarsipkan
- dipulihkan
- dihapus

---

# Business Rule

Notification memiliki minimal satu penerima.

Notification dibuat otomatis oleh sistem.

Notification tidak dapat dibuat manual oleh User.

Notification tidak boleh diubah setelah dikirim.

Notification boleh diarsipkan oleh pengguna.

Arsip tidak mengubah Status Notification (`UNREAD` atau `READ`); visibilitas arsip ditentukan oleh `archived_at`.

Notification untuk role Klien hanya boleh mereferensikan resource milik `users.client_id` dan tidak boleh mengarahkan ke route operasional.

---

# Validasi

Recipient wajib tersedia.

Title wajib tersedia.

Message wajib tersedia.

Type wajib dipilih.

Priority wajib tersedia.

---

# Index

Direkomendasikan:

- recipient_id
- project_id
- entity
- entity_id
- read_at
- archived_at
- priority
- sent_at
- deleted_at

---

# Integritas Data

Menghapus User tidak menghapus Notification.

Notification tetap tersedia sebagai histori komunikasi.

---

# Migration Recommendation

Contoh struktur minimal.

notifications

- id
- recipient_id
- project_id
- entity
- entity_id
- route
- type
- priority
- title
- message
- read_at
- archived_at
- sent_at
- created_at
- updated_at
- deleted_at

---

# Future Enhancement

Mendukung:

- Email Notification
- WhatsApp Gateway
- Push Notification
- Notification Template
- Scheduled Notification
- Notification Digest
- User Preference
- Multi Channel Delivery

---

# Hubungan Dokumen

Workflow

- workflow/*

Notification

- 08-notification.md

Status

- 07-status.md

Database

- 04-database.md

========== D:\docs\database\partners.md ==========
# Database - Partners

## Tujuan

Entitas **Partners** menyimpan identitas Mitra/perantara yang membawa atau menghubungkan Client bertipe Mitra kepada PHC.

Satu Partner dapat berelasi dengan banyak Client. Satu Client bertipe Mitra wajib terhubung ke tepat satu Partner.

Partner bukan pelaksana sertifikasi dan tidak menggantikan staf PHC. Seluruh workflow Project tetap dilaksanakan oleh PHC.

---

# Struktur Data

Minimal terdiri dari:

- `id` — UUID
- `partner_code` — Business ID unik
- `name`
- `pic_name`
- `phone`
- `email`
- `address` (opsional)
- `created_at`
- `updated_at`
- `deleted_at`

Format Business ID:

`PARTNER-YYYY-XXXX`

## Kontrak Kolom

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `partner_code` | string | Tidak | Business ID unik dengan format `PARTNER-YYYY-XXXX` |
| `name` | string | Tidak | Nama resmi Mitra |
| `pic_name` | string | Tidak | Nama PIC Mitra |
| `phone` | string | Tidak | Nomor kontak Mitra |
| `email` | string | Tidak | Email Mitra |
| `address` | text | Ya | Alamat Mitra bila tersedia |
| `created_at` | timestamp | Tidak | Waktu record dibuat |
| `updated_at` | timestamp | Tidak | Waktu record terakhir diperbarui |
| `deleted_at` | timestamp | Ya | Soft delete |

**Constraint:** unique `partner_code`.

---

# Relasi

- Partner 1 → N Client
- Partner 1 → N Invoice dengan audience Mitra

Invoice tetap terhubung langsung ke Project. `partner_id` menunjukkan master Partner, sedangkan identitas penerima saat penerbitan dibekukan dalam `invoices.billing_snapshot`.

---

# Business Rule

- Partner tidak sama dengan Client dan tidak memakai ID Client.
- Partner tidak memiliki Project.
- Partner tidak dihitung sebagai transaksi.
- Partner hanya menjadi sumber akuisisi/perantara dan pihak dalam skema komersial Mitra.
- Assignment operasional hanya diberikan kepada staf internal PHC sesuai role dan workflow.
- Partner dibuat atau digunakan kembali secara otomatis pada proses Lead Deal; tidak tersedia Create generik di menu lain.
- Sebelum membuat Partner baru, sistem mencari kecocokan berdasarkan nama ternormalisasi dan kontak untuk mencegah duplikasi.
- Partner tidak dapat dihapus permanen apabila telah digunakan oleh Client atau Invoice.
- Nama dan kontak Partner tidak disalin ke Client.

---

# Index dan Constraint

- unique `partner_code`
- index `name`
- index `email`
- index `deleted_at`

========== D:\docs\database\payments.md ==========
# Database - Payments

## Tujuan

Dokumen ini menjelaskan entitas **Payments** pada modul Payment PHC System.

Payment merupakan transaksi pembayaran terhadap suatu Invoice.

Satu Invoice dapat memiliki satu atau lebih Payment.

Modul Payment mencakup entitas Invoice dan Payment. Dokumen ini hanya menjelaskan struktur dan aturan entitas Payment; struktur Invoice dijelaskan pada `database/invoices.md`.

Arsitektur database dijelaskan pada:

- 04-database.md

---

# Referensi

Dokumen terkait

- 04-database.md
- 07-status.md

Workflow

- workflow/finance.md
- workflow/pembayaran.md

UI

- ui/pembayaran.md

---

# Tujuan Entitas

Payments digunakan untuk:

- mencatat transaksi pembayaran
- menyimpan bukti pembayaran
- mencatat proses verifikasi
- menghitung total pembayaran Invoice
- menjadi dasar laporan keuangan

Payment tidak menentukan status Project secara langsung.

Payment memengaruhi status Invoice setelah diverifikasi.

Payment hanya dapat ditampilkan pada Dashboard Klien apabila Invoice dan Project terkait berelasi dengan `users.client_id`.

---

# Tanggung Jawab

Payment bertanggung jawab menyimpan:

- transaksi pembayaran
- nominal pembayaran
- tanggal pembayaran
- bukti pembayaran
- hasil verifikasi

---

# Struktur Data

## Primary Key

id

UUID

---

## Business Identifier

Opsional.

Apabila digunakan disarankan:

PAY/YYYY/XXXXXX

Contoh:

PAY/2026/000001

Identifier digunakan untuk pencarian dan audit.

---

## Informasi Dasar

Minimal terdiri dari:

- invoice_id
- payment_number
- payment_date
- amount
- payment_method
- reference_number
- notes

---

## Kontrak Kolom

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `invoice_id` | UUID | Tidak | FK ke `invoices.id` |
| `payment_number` | string | Tidak | Identifier pembayaran bila diaktifkan |
| `payment_date` | date | Tidak | Tanggal pembayaran |
| `amount` | decimal | Tidak | Nominal pembayaran, lebih dari nol |
| `payment_method` | string | Tidak | Metode pembayaran yang dikonfigurasi |
| `reference_number` | string | Ya | Referensi transfer/transaksi bila tersedia |
| `notes` | text | Ya | Catatan pembayaran |
| `status` | enum | Tidak | `PENDING`, `VERIFIED`, atau `REJECTED` |
| `verification_notes` | text | Ya | Catatan hasil verifikasi |
| `verified_by` | UUID | Ya | FK ke `users.id`; wajib bila `VERIFIED` |
| `verified_at` | timestamp | Ya | Waktu verifikasi |
| `created_at` | timestamp | Tidak | Waktu record dibuat |
| `updated_at` | timestamp | Tidak | Waktu record terakhir diperbarui |
| `deleted_at` | timestamp | Ya | Soft delete |

**Constraint:** `payment_number` unik bila fitur identifier pembayaran diaktifkan. Bukti pembayaran berada pada collection Media Library `payment-proofs`.

## Keputusan Bisnis Terbuka

- Daftar metode resmi `payment_method` belum ditetapkan. Jangan menjadikannya enum database sampai Project Owner menetapkan master data.

## Bukti Pembayaran

Payment dapat memiliki:

- file bukti transfer
- foto bukti pembayaran
- dokumen pendukung

File disimpan melalui Spatie Media Library pada collection `payment-proofs`. Tabel Payments tidak menyimpan path atau metadata fisik file.

---

## Verifikasi

Minimal terdiri dari:

- verified_by
- verified_at
- verification_notes

---

## Status

Status mengikuti:

07-status.md

Nilai enum:

- PENDING
- VERIFIED
- REJECTED

Label UI mengikuti pemetaan pada `07-status.md`.

---

# Relasi

Payment

N

↓

1

Invoice

---

Payment

N

↓

1

User (Verifier)

---

Payment

1

↓

N

Activity Logs

---

# Cardinality

Invoice

1

↓

N

Payment

---

User

1

↓

N

Payment Verification

---

# Payment Method

Contoh:

- Bank Transfer
- Virtual Account
- Cash
- QRIS
- Payment Gateway

Daftar metode dapat dikonfigurasi.

---

# Partial Payment

Satu Invoice dapat menerima beberapa Payment.

Contoh:

Invoice

15.000.000

↓

Payment

5.000.000

↓

Payment

5.000.000

↓

Payment

5.000.000

↓

Invoice Paid

---

# Verifikasi

Payment baru tidak langsung dianggap sah.

Workflow:

Payment

↓

Pending

↓

Finance Review

↓

Verified

atau

↓

Rejected

---

# Soft Delete

Payment menggunakan Soft Delete.

Payment yang telah diverifikasi tidak boleh dihapus permanen.

---

# Audit Trail

Catat aktivitas berikut.

- dibuat
- upload bukti
- diverifikasi
- ditolak
- diperbarui

---

# Business Rule

Payment wajib memiliki Invoice.

Payment wajib memiliki nominal.

Payment wajib memiliki tanggal pembayaran.

Payment yang telah Verified tidak boleh diubah.

Payment yang Rejected tidak dihitung sebagai pembayaran.

Invoice dianggap lunas berdasarkan total Payment berstatus Verified.

---

# Validasi

Invoice wajib tersedia.

Nominal lebih dari nol.

Tanggal pembayaran wajib diisi.

Status wajib tersedia.

Bukti pembayaran wajib tersedia.

Verifier wajib tersedia ketika status menjadi Verified.

---

# Index

Direkomendasikan

- invoice_id
- payment_date
- status
- verified_by
- payment_method
- deleted_at

---

# Integritas Data

Menghapus Payment tidak mengubah histori Invoice.

Payment yang telah diverifikasi tidak boleh dihapus.

Activity Log harus tetap tersedia.

---

# Migration Recommendation

Contoh struktur minimal.

payments

- id
- invoice_id
- payment_number
- payment_date
- amount
- payment_method
- reference_number
- status
- verification_notes
- verified_by
- verified_at
- created_at
- updated_at
- deleted_at

Media collection:

- `payment-proofs`

---

# Future Enhancement

Mendukung:

- Payment Gateway
- Auto Verification
- Virtual Account
- QRIS
- Refund
- Multi Currency
- Rekonsiliasi Bank
- Integrasi ERP

---

# Hubungan Dokumen

Workflow

- workflow/finance.md
- workflow/pembayaran.md

Status

- 07-status.md

Database

- 04-database.md

========== D:\docs\database\project-assignments.md ==========
# Database - Project Assignments

## Tujuan

Entitas **Project Assignments** menyimpan staf internal yang terlibat pada satu Project.

Client dan akun Klien tidak disimpan sebagai Assignment karena sudah diperoleh melalui `projects.client_id`.

---

# Struktur Data

Minimal terdiri dari:

- `id` — UUID
- `project_id`
- `user_id`
- `assignment_role`
- `assigned_by`
- `assigned_at`
- `ended_at` (nullable)
- `created_at`
- `updated_at`

## Kontrak Kolom

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `project_id` | UUID | Tidak | FK ke `projects.id` |
| `user_id` | UUID | Tidak | FK ke `users.id`; hanya User internal |
| `assignment_role` | string | Tidak | Role User saat menjadi PIC; harus sesuai `03-role-permission.md` |
| `assigned_by` | UUID | Tidak | FK ke `users.id`; actor yang menetapkan atau mengubah PIC |
| `assigned_at` | timestamp | Tidak | Waktu PIC mulai aktif |
| `ended_at` | timestamp | Ya | Waktu PIC tidak lagi aktif; `NULL` berarti aktif |
| `created_at` | timestamp | Tidak | Waktu record dibuat |
| `updated_at` | timestamp | Tidak | Waktu record terakhir diperbarui |

---

# Business Rule

- Hanya User internal yang dapat menjadi Assignment.
- Satu Project memiliki maksimal satu Assignment aktif per role.
- Assignment PIC role dibuat atau diperbarui saat User mulai mengerjakan tugas role tersebut, bukan wajib ditentukan sejak awal Project.
- Apabila tugas role belum pernah dikerjakan, PIC role tersebut ditampilkan sebagai **Belum Ditentukan**.
- Reassignment menutup record lama melalui `ended_at` dan membuat record baru.
- Assignment tidak dihapus agar histori PIC tetap tersedia.
- PIC Client diturunkan dari Client dan User Klien, bukan diduplikasi ke tabel ini.

---

# Index dan Constraint

- index `project_id`
- index `user_id`
- index `assignment_role`
- composite index (`project_id`, `assignment_role`, `ended_at`)

========== D:\docs\database\projects.md ==========
# Database - Projects

## Tujuan

Dokumen ini menjelaskan entitas **Projects** pada PHC System.

Project merupakan entitas utama (Core Entity) yang mewakili satu Jenis Pengurusan yang dikerjakan oleh PHC.

Seluruh proses operasional, workflow, pembayaran, dokumen, dan monitoring berpusat pada Project.

Dokumen ini hanya menjelaskan struktur dan aturan data Project.

Arsitektur database dijelaskan pada:

- 04-database.md

---

# Referensi

Dokumen terkait

- 01-business.md
- 02-workflow.md
- 04-database.md
- 07-status.md

Workflow

- workflow/marketing.md
- workflow/finance.md
- workflow/admin.md
- workflow/entry.md
- workflow/spv-entry.md
- workflow/audit.md
- workflow/sertifikat.md
- workflow/pembayaran.md

UI

- ui/klien.md

---

# Tujuan Entitas

Project digunakan untuk:

- menyimpan informasi pekerjaan
- menghubungkan Client
- menghubungkan Workflow
- menghubungkan Invoice
- menghubungkan Payment
- menghubungkan Document
- menghubungkan Assignment
- menghubungkan Activity Log
- menghubungkan Notification

Project merupakan pusat relasi seluruh modul.

---

# Tanggung Jawab

Project bertanggung jawab menyimpan:

- identitas Project
- jenis pengurusan
- jenis paket
- status Project
- tanggal penting
- relasi Client

Project tidak menyimpan detail workflow.

Project tidak menyimpan histori pembayaran.

Project tidak menyimpan file dokumen.

---

# Struktur Data

## Primary Key

id

UUID

---

## Business Identifier

Project tidak memiliki Business ID terpisah.

Project menggunakan UUID internal sebagai Primary Key dan Foreign Key. ID yang ditampilkan pada UI, tugas, Dashboard, Invoice, laporan, dan pencarian adalah `clients.business_id`.

---

## Informasi Umum

Minimal terdiri dari:

- client_id
- project_name
- service_type
- package_type
- client_nominal
- partner_nominal (nullable)
- payment_scheme

---

## Informasi Waktu

Minimal:

- created_at
- activated_at
- completed_at
- cancelled_at

---

## Status

Menggunakan status yang didefinisikan pada:

07-status.md

Nilai enum:

- WAITING_ACTIVATION
- ACTIVE
- OPERATIONAL
- WAITING_GOVERNMENT_INVOICE
- WAITING_CERTIFICATE
- CERTIFICATE_ISSUED
- WAITING_SETTLEMENT
- COMPLETED
- CANCELLED

Label UI mengikuti pemetaan pada `07-status.md`.

Role Klien hanya dapat membaca Project tunggal yang memiliki `client_id` sama dengan `users.client_id`, dan hanya melalui `/dashboard`.

---

## Progress

Project tidak menyimpan tiga status tracker sebagai kolom terpisah. Status Entry, Pendamping, dan Auditor disimpan pada `workflow_steps` agar tidak terjadi duplikasi sumber kebenaran.

Pengguna berwenang memilih status tracker secara manual. Persentase setiap tracker tidak dapat diedit dan diturunkan dari mapping `07-status.md`.

Progress Project keseluruhan dihitung dari milestone wajib workflow, Sertifikat, dan pembayaran. Apabila progress atau agregat disimpan sebagai cache untuk performa Dashboard, cache wajib dapat dibangun ulang dan diperbarui setiap status tracker atau milestone berubah.

`last_progress_updated_at` juga merupakan nilai turunan dari `workflow_histories` terbaru pada tiga tracker, bukan kolom profil Client yang diedit manual.

---

# Relasi

Project

1

↓

1

Client

---

Project

1

↓

N

Invoice

---

Project

1

↓

N

Payment

(melalui Invoice)

---

Project

1

↓

N

Documents

---

Project

1

↓

N

Workflow Steps

---

Project

1

↓

N

Workflow History

---

Project

1

↓

N

Project Assignment

---

Project

1

↓

N

Activity Log

---

Project

1

↓

N

Notification

---

Project

1

↓

1

Certificate

---

Project

1

↓

1

SIHALAL Credential

---

# Cardinality

Client

1

↓

1

Project

---

Project

1

↓

N

Invoice

---

Project

1

↓

N

Document

---

Project

1

↓

N

Assignment

---

Project

1

↓

N

Workflow History

---

# Workflow

Project tidak menyimpan setiap langkah workflow.

Workflow dipisahkan ke tabel:

- workflow_steps
- workflow_histories

Project hanya mengetahui status akhirnya.

---

# Assignment

User tidak disimpan langsung pada Project.

Gunakan tabel:

project_assignments

Contoh

Project

↓

Marketing

↓

Finance

↓

Admin

↓

Entry

↓

SPV Entry

↓

Pendamping Auditor

↓

Auditor

---

# Soft Delete

Project menggunakan Soft Delete.

Project yang telah memiliki transaksi tidak boleh dihapus permanen.

---

# Audit Trail

Catat perubahan berikut.

- dibuat
- aktif
- selesai
- dibatalkan
- perubahan Jenis Pengurusan
- perubahan Jenis Paket
- perubahan nilai pengurusan
- perubahan assignment

---

# Business Rule

Project hanya dibuat dari Lead yang berstatus Deal.

Project selalu memiliki Client.

Project memiliki tepat satu Client dan `client_id` wajib unik pada tabel Projects.

Project dapat belum memiliki Assignment saat baru aktif. Assignment/PIC untuk sebuah role dibuat atau diperbarui ketika User mulai mengerjakan Task role tersebut. Tidak ada Assignment awal massal.

Client tidak disimpan sebagai Assignment karena sudah ditentukan oleh `projects.client_id`.

Project memiliki minimal satu Workflow.

Satu Project merupakan satu transaction group. Untuk Client Mitra, dua Invoice pada event yang sama tetap dihitung sebagai satu transaksi berdasarkan `project_id`.

Project tidak dapat selesai apabila:

- Workflow belum selesai.
- Invoice belum lunas.

Project tidak boleh dihapus setelah memiliki Invoice.

---

# Validasi

Client wajib tersedia.

Jenis Pengurusan wajib dipilih dan menggunakan pilihan resmi pada `00-glossary.md`.

Jenis Paket wajib dipilih dan menggunakan pilihan resmi pada `00-glossary.md`.

Nominal Client lebih dari nol.

Nominal Mitra wajib lebih dari nol jika Client bertipe Mitra dan harus kosong jika Client bertipe Langsung.

Status wajib tersedia.

Business ID wajib unik.

---

# Index

Direkomendasikan

- client_id
- status
- service_type
- package_type
- created_at
- deleted_at

---

# Integritas Data

Menghapus Project tidak menghapus:

- Invoice
- Payment
- Document
- Notification
- Activity Log
- Workflow History

Data historis harus tetap tersedia.

---

## Kontrak Kolom

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `client_id` | UUID | Tidak | FK unik ke `clients.id` |
| `project_name` | string | Tidak | Nama pekerjaan Project |
| `service_type` | enum | Tidak | `HALAL`, `HACCP`, `ISO_22000`, atau `ISO_45001` |
| `package_type` | enum | Tidak | `REGULAR` atau `EXPRESS` |
| `client_nominal` | decimal | Tidak | Nominal Klien, lebih dari nol |
| `partner_nominal` | decimal | Ya | Wajib untuk Client Mitra; kosong untuk Langsung |
| `payment_scheme` | string | Tidak | Skema pembayaran dari Lead |
| `status` | enum | Tidak | Status Project resmi dari `07-status.md` |
| `activated_at` | timestamp | Ya | Waktu aktivasi terverifikasi |
| `completed_at` | timestamp | Ya | Waktu Project selesai |
| `cancelled_at` | timestamp | Ya | Waktu Project dibatalkan |
| `created_at` | timestamp | Tidak | Waktu Project dibuat |
| `updated_at` | timestamp | Tidak | Waktu Project terakhir diperbarui |
| `deleted_at` | timestamp | Ya | Soft delete |

## Keputusan Bisnis Terbuka

- Nilai resmi `payment_scheme` sama dengan Lead dan belum ditetapkan sebagai enum.
- Sumber dan pola pembentukan `project_name` belum ditetapkan. Jangan membuat generator atau meminta input field baru sampai Project Owner menetapkannya.

# Migration Recommendation

Contoh struktur minimal.

projects

- id
- client_id
- project_name
- service_type
- package_type
- client_nominal
- partner_nominal
- payment_scheme
- status
- activated_at
- completed_at
- cancelled_at
- created_at
- updated_at
- deleted_at

Constraint yang direkomendasikan:

- unique `client_id`

---

# Future Enhancement

Mendukung:

- Multi Service
- Multi Branch
- Parent Project
- Renewal Project
- Clone Project
- Template Workflow
- SLA Monitoring
- Digital Signature

---

# Hubungan Dokumen

Workflow

- workflow/*

Status

- 07-status.md

Database

- 04-database.md

========== D:\docs\database\sihalal-credentials.md ==========
# Database - SIHALAL Credentials

## Tujuan

Entitas **SIHALAL Credentials** menyimpan kredensial eksternal milik Client secara terpisah dan terenkripsi.

Kredensial SIHALAL bukan akun login PHC System.

---

# Struktur Data

Minimal terdiri dari:

- `id` — UUID
- `project_id`
- `email_encrypted`
- `password_encrypted`
- `created_by`
- `updated_by`
- `last_used_at` (nullable)
- `created_at`
- `updated_at`

## Kontrak Kolom

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `project_id` | UUID | Tidak | FK ke `projects.id`; satu record per Project |
| `email_encrypted` | text terenkripsi | Tidak | Email akun SIHALAL; tidak pernah dikirim pada response umum |
| `password_encrypted` | text terenkripsi | Tidak | Password akun SIHALAL; tidak pernah dicatat pada log atau response |
| `created_by` | UUID | Tidak | FK ke `users.id`; Admin Perusahaan yang menginput |
| `updated_by` | UUID | Tidak | FK ke `users.id`; actor perubahan terakhir |
| `last_used_at` | timestamp | Ya | Waktu kredensial terakhir diakses oleh proses berizin |
| `created_at` | timestamp | Tidak | Waktu record dibuat |
| `updated_at` | timestamp | Tidak | Waktu record terakhir diperbarui |

**Constraint:** unique `project_id`.

---

# Business Rule

- unique `project_id`
- Nilai email dan password wajib dienkripsi menggunakan application encryption.
- Kredensial tidak boleh ditulis ke Activity Log, audit properties, Notification, exception, atau response umum.
- Hanya Role yang berwenang dapat mendekripsi.
- Akses baca wajib dicatat tanpa merekam nilai rahasia.

========== D:\docs\database\tasks.md ==========
# Database - Tasks

## Tujuan

Dokumen ini menjelaskan entitas **Tasks** pada PHC System.

Task merupakan antrean pekerjaan yang dibuat otomatis oleh event workflow. User tidak dapat membuat, menghapus, atau memproses Task secara massal.

---

# Referensi

- `02-workflow.md`
- `03-role-permission.md`
- `04-database.md`
- `07-status.md`
- `06-routing.md`
- `ui/tugas.md`

---

# Struktur Data

## Primary Key

`id`

UUID.

## Informasi Dasar

Minimal terdiri dari:

- `project_id`
- `assigned_to` (nullable sampai tugas mulai dikerjakan)
- `responsible_role`
- `task_type`
- `title`
- `description`
- `priority`
- `status`
- `entered_at`
- `deadline`
- `started_at`
- `completed_at`
- `created_at`
- `updated_at`

`entered_at` merupakan Timestamp Masuk, yaitu waktu Task masuk ke antrean role atau User yang ditugaskan.

Task tidak menyimpan ID Klien secara duplikat. ID Klien diperoleh melalui relasi `tasks.project_id → projects.client_id → clients.business_id`.

---

## Kontrak Kolom `tasks`

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `project_id` | UUID | Tidak | FK ke `projects.id` |
| `assigned_to` | UUID | Ya | FK ke `users.id`; kosong ketika status `TODO` belum dikerjakan |
| `responsible_role` | string | Tidak | Role pemilik antrean sesuai `task_type` |
| `task_type` | enum | Tidak | Salah satu kode task resmi pada tabel dokumen ini |
| `title` | string | Tidak | Label tugas yang ditampilkan |
| `description` | text | Ya | Instruksi kerja tambahan bila workflow menyediakannya |
| `priority` | enum | Tidak | `LOW`, `MEDIUM`, `HIGH`, atau `CRITICAL` |
| `status` | enum | Tidak | `TODO`, `IN_PROGRESS`, atau `COMPLETED` |
| `entered_at` | timestamp | Tidak | Timestamp Masuk antrean |
| `deadline` | timestamp | Ya | Deadline bila ditetapkan oleh workflow/SLA |
| `started_at` | timestamp | Ya | Waktu pertama dikerjakan |
| `completed_at` | timestamp | Ya | Waktu tugas selesai |
| `created_at` | timestamp | Tidak | Waktu record dibuat |
| `updated_at` | timestamp | Tidak | Waktu record terakhir diperbarui |

# Status dan Prioritas

Jenis Task (`task_type`) resmi:

| Kode | Label UI | Role Utama |
|---|---|---|
| `DOCUMENT_UPLOAD` | Upload Dokumen | Admin Perusahaan |
| `SIHALAL_CREDENTIAL_ENTRY` | Input Akun SIHALAL | Admin Perusahaan |
| `SIHALAL_ENTRY` | Entry SIHALAL | Entry |
| `SPV_ENTRY_REVIEW` | Review Entry | SPV Entry |
| `AUDIT_SCHEDULING` | Jadwal Audit | Pendamping Auditor |
| `AUDIT_ASSISTANCE` | Pendampingan Audit | Pendamping Auditor |
| `AUDITOR_REVIEW` | Review Auditor | Auditor |
| `GOVERNMENT_INVOICE` | Invoice Negara | Admin Perusahaan |
| `CERTIFICATE_UPLOAD` | Upload Sertifikat | Admin Perusahaan |
| `PAYMENT_FOLLOW_UP` | Pembayaran | Finance |

Status mengikuti `07-status.md`:

- `TODO`
- `IN_PROGRESS`
- `COMPLETED`

Prioritas:

- `LOW`
- `MEDIUM`
- `HIGH`
- `CRITICAL`

---

# Relasi

- Satu Project memiliki banyak Task.
- Satu Task ditugaskan kepada satu User aktif pada satu waktu setelah tombol **Kerjakan** ditekan.
- `assigned_to` boleh kosong saat status `TODO`.
- Ketika User menekan **Kerjakan**, sistem menetapkan `assigned_to`, mengisi `started_at`, mengubah status menjadi `IN_PROGRESS`, dan membuat atau memperbarui PIC role terkait pada `project_assignments`.
- PIC internal diperoleh dari `project_assignments`, bukan disalin ke Task.
- PIC Client diperoleh dari `projects.client_id` dan akun Klien terkait.
- Histori pergantian PIC disimpan agar Timestamp Masuk setiap antrean dapat diaudit.

PIC yang ditampilkan minimal mencakup Klien dari relasi Client, serta Entry, Admin Perusahaan, Finance, Auditor, Pendamping Auditor, SPV Entry, Admin, dan role internal lain dari Assignment.

---

# Business Rule

- Task hanya dibuat oleh event workflow.
- Task tidak menyediakan Create manual.
- Task tidak menyediakan Delete.
- Task tidak menyediakan Bulk Action.
- Task yang selesai tetap tampil pada menu jenis tugas terkait dengan status `COMPLETED`.
- Tugas selesai tidak dapat diedit, tetapi tetap dapat dibuka read-only.
- Satu Client/Project hanya dapat memiliki satu PIC aktif untuk setiap role pada satu waktu.
- PIC setiap role ditentukan ketika User mulai mengerjakan tugas role tersebut, bukan wajib ditentukan dari awal Project.
- Reassignment wajib menyimpan actor, PIC sebelumnya, PIC baru, alasan, dan timestamp.
- Satu Client memiliki satu Project; UI menampilkan `clients.business_id`, bukan ID Project.
- Badge menu setiap jenis tugas menghitung Task milik User yang statusnya bukan `COMPLETED`.
- Badge diperbarui setelah pembuatan, reassignment, perubahan status, atau penyelesaian Task.

---

# Index

Direkomendasikan:

- `project_id`
- `assigned_to`
- `status`
- `priority`
- `entered_at`
- `deadline`
- composite (`assigned_to`, `status`)

## Keputusan Bisnis Terbuka

- Rumus penetapan `deadline` per `task_type` belum ditetapkan sebagai aturan bisnis. Kolom tetap nullable dan tidak boleh diisi dengan asumsi SLA.

---

# Audit Trail

Catat aktivitas berikut:

- Task dibuat otomatis
- Task masuk antrean
- Task dimulai
- Task dipindahkan
- Task dikirim untuk review workflow
- Task mendapat catatan revisi workflow
- Task diselesaikan

Task tidak menggunakan penghapusan permanen. Histori harus tetap tersedia untuk audit dan perhitungan SLA.

Histori PIC disimpan pada tabel `task_assignment_histories`.

Minimal terdiri dari:

- `id`
- `task_id`
- `from_user_id` (nullable)
- `to_user_id`
- `changed_by`
- `reason` (nullable)
- `entered_at`
- `ended_at` (nullable)
- `created_at`

---

## Kontrak Kolom `task_assignment_histories`

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `task_id` | UUID | Tidak | FK ke `tasks.id` |
| `from_user_id` | UUID | Ya | FK ke `users.id`; kosong pada penetapan pertama |
| `to_user_id` | UUID | Tidak | FK ke `users.id`; PIC baru |
| `changed_by` | UUID | Tidak | FK ke `users.id`; actor perubahan |
| `reason` | text | Ya | Alasan reassignment bila ada |
| `entered_at` | timestamp | Tidak | Waktu PIC menerima antrean |
| `ended_at` | timestamp | Ya | Waktu PIC berhenti menangani antrean |
| `created_at` | timestamp | Tidak | Waktu histori dibuat |

# Migration Recommendation

```text
tasks

- id
- project_id
- assigned_to
- responsible_role
- task_type
- title
- description
- priority
- status
- entered_at
- deadline
- started_at
- completed_at
- created_at
- updated_at
```

```text
task_assignment_histories

- id
- task_id
- from_user_id
- to_user_id
- changed_by
- reason
- entered_at
- ended_at
- created_at
```

========== D:\docs\database\users.md ==========
# Database - Users

## Tujuan

Dokumen ini menjelaskan entitas **Users** pada PHC System.

Entitas Users menyimpan seluruh akun yang dapat mengakses sistem, baik pengguna internal maupun eksternal.

Dokumen ini hanya menjelaskan struktur dan aturan data pengguna. Arsitektur database dijelaskan pada:

- 04-database.md

Hak akses dijelaskan pada:

- 03-role-permission.md

---

# Referensi

Dokumen terkait

- 03-role-permission.md
- 04-database.md
- 07-status.md

Workflow

- workflow/marketing.md
- workflow/finance.md
- workflow/admin.md
- workflow/entry.md
- workflow/spv-entry.md
- workflow/audit.md
- workflow/sertifikat.md

---

# Tujuan Entitas

Tabel Users digunakan untuk:

- autentikasi
- identifikasi pengguna
- kepemilikan data
- assignment pekerjaan
- activity log
- notification

Users tidak menyimpan data bisnis Project.

---

# Tanggung Jawab

Users bertanggung jawab menyimpan informasi:

- identitas pengguna
- informasi login
- status akun
- relasi Role melalui Spatie Permission
- relasi Client untuk role Klien
- metadata akun

---

# Struktur Data

## Primary Key

id

UUID

Tidak menggunakan auto-increment integer.

---

## Business Identifier

Tidak memiliki Business ID.

Users hanya menggunakan UUID.

---

## Informasi Identitas

Minimal terdiri dari:

- nama
- email
- nomor HP
- foto profil melalui Media Library (opsional)

---

## Informasi Login

Minimal terdiri dari:

- email
- password
- email_verified_at
- last_login_at

Password wajib disimpan dalam bentuk hash.

---

## Status Akun

Menggunakan status yang didefinisikan pada:

07-status.md

Nilai enum:

- ACTIVE
- INACTIVE

---

## Role

Setiap User memiliki tepat satu Role.

Role mengikuti:

03-role-permission.md

Role disimpan hanya melalui tabel standar Spatie Permission. Tabel Users tidak memiliki kolom `role`.

Contoh:

- Super Admin
- Direktur
- Manager Operasional
- Marketing
- Finance
- Admin
- Entry
- SPV Entry
- Pendamping Auditor
- Auditor
- Admin Perusahaan
- Klien

---

## Relasi Client

Minimal terdiri dari:

- client_id (nullable)

Rule:

- `client_id` wajib tersedia apabila Role = Klien.
- `client_id` harus kosong untuk role internal.
- User Klien hanya boleh membaca data yang berelasi dengan `client_id` tersebut.
- Scope tidak boleh diambil dari query parameter atau request body.

---

## Kontrak Kolom

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `name` | string | Tidak | Nama pengguna |
| `email` | string | Tidak | Email login unik |
| `phone` | string | Tidak | Nomor HP pengguna |
| `password` | string hash | Tidak | Password yang sudah di-hash |
| `email_verified_at` | timestamp | Ya | Waktu email diverifikasi |
| `last_login_at` | timestamp | Ya | Waktu login terakhir |
| `status` | enum | Tidak | `ACTIVE` atau `INACTIVE` |
| `client_id` | UUID | Ya | FK ke `clients.id`; wajib hanya untuk Role Klien |
| `created_at` | timestamp | Tidak | Waktu akun dibuat |
| `updated_at` | timestamp | Tidak | Waktu akun terakhir diperbarui |
| `deleted_at` | timestamp | Ya | Soft delete bila diterapkan oleh lifecycle User |

Role tidak menjadi kolom `users`; role berada pada tabel standar Spatie Permission. Foto profil berada pada tabel `media`.

# Pembuatan User Klien

User dengan Role Klien dibuat oleh Super Admin melalui tombol **Buat Akun** pada detail Client.

Tidak ada form input manual. Sistem mengambil data yang diperlukan dari Client, mengisi `client_id`, menetapkan Role Klien, dan membuat email:

`{user}@primahalalcendekia.com`

Nilai `{user}` dibuat otomatis dari identitas Client, dinormalisasi agar valid sebagai local-part email, dan diberi suffix apabila diperlukan untuk menjamin keunikan.

Satu Client hanya memiliki satu akun login utama yang dibuat melalui aksi tersebut. Tombol dinonaktifkan setelah akun berhasil dibuat.

Sistem membuat kredensial awal secara aman tanpa input Super Admin, lalu menyediakan mekanisme aktivasi atau reset password. Password sementara, jika digunakan, hanya boleh ditampilkan satu kali dan wajib diganti saat login pertama.

---

# Relasi

Users berelasi dengan:

Clients

↓

Portal Klien

Projects

↓

Assignment

Invoices

↓

Created By

Payments

↓

Verified By

Documents

↓

Uploaded By

Notifications

↓

Recipient

Activity Logs

↓

Actor

Workflow Reviews

↓

Reviewer

---

# Cardinality

Users

1

↓

N

Projects Assignment

---

Users

1

↓

N

Documents

---

Users

1

↓

N

Invoices

---

Users

1

↓

N

Payments

---

Users

1

↓

N

Notifications

---

Users

1

↓

N

Activity Logs

---

# Soft Delete

Users menggunakan Soft Delete.

Akun tidak boleh dihapus permanen apabila:

- pernah membuat Project
- pernah membuat Invoice
- pernah melakukan Approval
- pernah muncul pada Activity Log

---

# Audit Trail

Setiap perubahan data User dicatat.

Minimal:

- dibuat
- diubah
- login
- logout
- reset password
- perubahan role
- perubahan status

---

# Business Rule

Email harus unik.

Nomor HP sebaiknya unik.

Password tidak boleh disimpan dalam bentuk plain text.

Role tidak boleh ditentukan dari Frontend.

Status User menentukan hak akses.

User yang dinonaktifkan tidak dapat login.

Pembuatan akun Klien harus idempotent dan wajib menghasilkan Activity Log.

---

# Validasi

Nama wajib diisi.

Email wajib valid.

Password mengikuti kebijakan keamanan.

Role wajib tersedia.

Status wajib tersedia.

`client_id` wajib diisi untuk Role Klien dan harus merujuk ke Client aktif.

---

# Index

Direkomendasikan:

- email
- status
- client_id
- deleted_at

---

# Integritas Data

Apabila User dinonaktifkan.

↓

Assignment tetap ada.

↓

Activity Log tetap ada.

↓

Notification tetap ada.

Data historis tidak boleh hilang.

---

# Migration Recommendation

Contoh struktur minimal.

users

- id
- name
- email
- phone
- password
- client_id
- status
- last_login_at
- email_verified_at
- created_at
- updated_at
- deleted_at

Media collection:

- `profile-avatar`

Constraint yang direkomendasikan:

- unique `email`
- unique `client_id` untuk akun Role Klien; nilai null tetap diperbolehkan bagi User internal

---

# Future Enhancement

Mendukung:

- Multi Role
- Multi Company
- Multi Branch
- Two Factor Authentication
- OAuth
- Single Sign On

---

# Hubungan Dokumen

Role:

03-role-permission.md

Status:

07-status.md

Arsitektur:

04-database.md

========== D:\docs\database\workflows.md ==========
# Database - Workflows

## Tujuan

Dokumen ini mendefinisikan penyimpanan keadaan workflow, status progress manual, dan histori transisi Project.

---

# Workflow Steps

`workflow_steps` menyimpan keadaan aktif setiap langkah atau jalur. Satu record merupakan sumber kebenaran keadaan saat ini.

Minimal terdiri dari:

- `id` — UUID
- `project_id`
- `step_code`
- `workflow_lane` — `A`, `B`, atau `FINAL`
- `track_code` — nullable; `ENTRY`, `COMPANION`, atau `AUDITOR`
- `status`
- `is_required`
- `started_at`
- `completed_at`
- `last_changed_by`
- `created_at`
- `updated_at`

Constraint:

- unique (`project_id`, `step_code`)
- unique (`project_id`, `track_code`) untuk tiga record tracker utama
- `track_code` nullable untuk langkah biasa
- `status` harus valid terhadap `track_code` dan mapping `07-status.md`

Tiga record tracker utama:

| `track_code` | `step_code` | Nilai awal |
|---|---|---|
| `ENTRY` | `ENTRY_PROGRESS` | `ENTRY_NOT_STARTED` |
| `COMPANION` | `COMPANION_PROGRESS` | `COMPANION_NOT_PROCESSED` |
| `AUDITOR` | `AUDITOR_PROGRESS` | `AUDITOR_NOT_PROCESSED` |

Database tidak perlu menyimpan `progress_percent` pada tracker. Persentase berasal dari mapping enum di domain/service. Jika angka disimpan untuk cache laporan, nilai itu bukan sumber kebenaran, harus dapat dibangun ulang, dan diperbarui atomik bersama transisi.

---

## Kontrak Kolom `workflow_steps`

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `project_id` | UUID | Tidak | FK ke `projects.id` |
| `step_code` | string | Tidak | Kode langkah unik dalam Project |
| `workflow_lane` | enum | Tidak | `A`, `B`, atau `FINAL` |
| `track_code` | enum | Ya | `ENTRY`, `COMPANION`, atau `AUDITOR`; kosong untuk langkah biasa |
| `status` | string | Tidak | Status valid untuk `track_code` menurut `07-status.md` |
| `is_required` | boolean | Tidak | Menentukan apakah langkah wajib untuk kelulusan workflow |
| `started_at` | timestamp | Ya | Waktu langkah dimulai |
| `completed_at` | timestamp | Ya | Waktu langkah selesai |
| `last_changed_by` | UUID | Ya | FK ke `users.id`; actor perubahan status terakhir |
| `created_at` | timestamp | Tidak | Waktu record dibuat |
| `updated_at` | timestamp | Tidak | Waktu record terakhir diperbarui |

# Workflow Histories

`workflow_histories` merupakan histori append-only.

Minimal terdiri dari:

- `id` — UUID
- `project_id`
- `workflow_step_id`
- `from_status`
- `to_status`
- `actor_id`
- `reason` (nullable)
- `metadata` (JSON, opsional)
- `created_at`

Metadata status progress minimal dapat memuat:

- `source` — `CLIENT_DETAIL`, `DASHBOARD`, `TASK`, atau `SYSTEM`
- `from_progress`
- `to_progress`
- `assignment_id`
- `override` — boolean
- `auditor_name` — wajib saat Auditor melakukan review atau approve audit
- `lph_name` — wajib saat Auditor melakukan review atau approve audit

Nilai `lph_name` wajib berasal dari daftar LPH resmi pada `00-glossary.md`.

Histori tidak menyimpan nilai sensitif yang tidak diperlukan. Histori tidak dapat diedit atau dihapus dari UI.

---

## Kontrak Kolom `workflow_histories`

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `project_id` | UUID | Tidak | FK ke `projects.id` |
| `workflow_step_id` | UUID | Tidak | FK ke `workflow_steps.id` |
| `from_status` | string | Ya | Status sebelum transisi; kosong saat inisialisasi bila diperlukan |
| `to_status` | string | Tidak | Status tujuan valid menurut `07-status.md` |
| `actor_id` | UUID | Ya | FK ke `users.id`; kosong hanya untuk transisi sistem |
| `reason` | text | Ya | Wajib ketika aturan status mewajibkan alasan |
| `metadata` | JSON | Ya | Metadata yang secara eksplisit diizinkan pada daftar dokumen ini |
| `created_at` | timestamp | Tidak | Waktu transisi |

# Transaksi Perubahan Status

Perubahan status harus dilakukan dalam satu database transaction:

1. lock record `workflow_steps` terkait
2. validasi role, permission, Assignment, dan prasyarat bisnis
3. validasi enum sesuai jalur
4. minta alasan apabila progress mundur atau Super Admin melakukan override
5. ubah status aktif dan `last_changed_by`
6. append `workflow_histories`
7. append Activity Log
8. perbarui cache/agregat Dashboard
9. dispatch notification setelah commit jika diperlukan

Persentase dari request diabaikan dengan error validasi; server selalu menghitungnya dari status.

---

# Business Rule

- `workflow_steps` adalah sumber status langkah dan tracker saat ini.
- `workflow_histories` adalah sumber histori transisi.
- `projects.status` merupakan agregat bisnis tingkat Project, bukan salinan status tracker.
- status tracker dipilih manual oleh pemilik jalur sesuai `03-role-permission.md`
- progress tracker diturunkan otomatis dari `07-status.md`
- Progress Project keseluruhan dihitung dari milestone wajib dan dapat disimpan hanya sebagai cache
- `last_progress_updated_at` untuk Dashboard berasal dari histori tracker terbaru
- satu Client/Project hanya memiliki satu tracker aktif per jalur
- perubahan Status Auditor ke `HALAL_CERTIFICATE_ISSUED` harus berelasi dengan Sertifikat yang valid
- perubahan Status Auditor oleh Auditor pada rentang review wajib menyimpan `auditor_name` dan `lph_name`
- setiap transisi menghasilkan Activity Log bisnis

---

# Query Dashboard

Query Dashboard harus:

- menggunakan Project unik sebagai basis hitung
- join ke satu tracker per `track_code`
- menggunakan `MAX(workflow_histories.created_at)` dari tiga tracker untuk pembaruan progress terakhir
- menghindari duplikasi akibat banyak Assignment, Invoice pasangan Mitra, atau banyak dokumen
- menghitung chart dan KPI dari dataset dasar yang sama

Index minimum:

- (`project_id`, `track_code`)
- (`project_id`, `step_code`)
- (`workflow_step_id`, `created_at`)
- (`project_id`, `created_at`)

========== D:\docs\engineering\01-security.md ==========
# Security Engineering

## Tujuan

Menetapkan kontrol keamanan minimum untuk aplikasi, API, data, file, Queue, dan operasional PHC System.

## Model Ancaman Utama

- User Klien mencoba membaca Client lain.
- User internal menjalankan action di luar Role, Permission, atau Assignment.
- Kredensial SIHALAL, password, token, atau data pembayaran bocor melalui log.
- File berbahaya diunggah sebagai dokumen atau bukti pembayaran.
- Request diulang untuk membuat Invoice, Payment, akun Klien, atau transisi status ganda.
- Query, filter, export, atau login disalahgunakan untuk menghabiskan resource.
- Dependency, secret, backup, webhook, atau konfigurasi environment disusupi.

## Authentication

- Gunakan authentication Filament 5/Laravel dan password hashing bawaan yang aman.
- Terapkan rate limit pada login, forgot password, reset password, dan endpoint sensitif.
- Rotasi session setelah login dan perubahan privilege.
- Invalidasi session saat User dinonaktifkan atau password di-reset.
- Cookie menggunakan `Secure`, `HttpOnly`, dan kebijakan `SameSite` yang sesuai.
- Aktifkan MFA untuk Super Admin dan role berisiko tinggi saat kebutuhan disetujui.

## Authorization

- Setiap endpoint melewati authentication, policy/permission, business rule, dan ownership scope.
- Role Klien selalu di-scope dari `users.client_id`; `client_id` atau `project_id` request tidak dipercaya.
- Resource di luar scope dikembalikan sebagai 404 pada API.
- Action internal memeriksa Permission dan Assignment aktif.
- Super Admin override wajib meminta alasan dan menulis Activity Log.
- UI yang menyembunyikan action bukan pengganti pemeriksaan backend.

## Data dan Secret

- Password hanya disimpan sebagai hash.
- Kredensial SIHALAL dienkripsi menggunakan application encryption.
- Secret hanya berasal dari secret manager atau environment, tidak masuk source control.
- Log, notification, exception, Queue payload, dan Activity Log tidak boleh memuat password, token, cookie, bukti identitas penuh, atau kredensial SIHALAL.
- Data sensitif pada response menggunakan allowlist field, bukan penghapusan field setelah serialisasi.
- Backup dienkripsi, aksesnya dibatasi, dan proses restore diuji berkala.

## Upload File

- Gunakan Spatie Media Library.
- Validasi ekstensi, MIME hasil inspeksi server, ukuran, dan collection tujuan.
- Nama file disanitasi dan nama storage dibuat oleh sistem.
- File tidak boleh dieksekusi dari storage publik.
- Download memakai authorization dan URL berumur pendek jika storage mendukung.
- Antivirus/virus scan menjadi gate sebelum file tersedia apabila infrastructure telah disiapkan.

## API dan Request

- Validasi dengan Form Request atau schema setara.
- Tolak mass assignment di luar allowlist.
- Gunakan CSRF untuk web session dan CORS allowlist untuk API.
- Endpoint create/transition penting mendukung idempotency.
- Batasi ukuran body, kedalaman JSON, jumlah filter, jumlah sorting, dan page size.
- Error publik tidak menampilkan stack trace, SQL, path server, atau secret.

## Database

- User database aplikasi menggunakan privilege minimum.
- Query parameterized melalui ORM/query builder.
- Perubahan status dan transaksi keuangan memakai database transaction serta row lock saat diperlukan.
- Foreign key, unique constraint, check constraint, dan index mengikuti `../database/*.md`.
- Data historis tidak dihapus melalui cascade yang tidak disetujui.

## Queue, Scheduler, dan Webhook

- Job harus idempotent, memiliki timeout, retry terbatas, backoff, dan failure log.
- Data sensitif tidak dimasukkan ke payload jika dapat direferensikan melalui ID.
- Scheduler memakai mutex agar proses tidak berjalan ganda.
- Webhook memverifikasi signature dan timestamp, menolak replay, serta menyimpan delivery status.

## Security Gate

Perubahan tidak boleh dirilis jika:

- terdapat vulnerability Critical/High tanpa risk acceptance;
- test lintas Client gagal;
- endpoint baru belum memiliki policy dan validation;
- secret terdeteksi dalam commit atau artifact;
- migration dapat merusak data tanpa backup/rollback plan;
- dependency baru belum ditinjau lisensi, maintenance, dan kompatibilitasnya.

## Klasifikasi Data

| Kelas | Contoh PHC | Penyimpanan | Logging | Akses |
|---|---|---|---|---|
| Public | aset publik dan informasi produk yang disetujui | storage/CDN publik | diperbolehkan secara terbatas | publik |
| Internal | assignment, catatan operasional umum, konfigurasi nonrahasia | database/storage privat | ID dan metadata aman | staf berwenang |
| Confidential | data Client, Invoice, Payment, dokumen legal, Nominal Mitra | database/storage privat terenkripsi sesuai kebutuhan | masking dan minimisasi | Permission + scope |
| Restricted | password, token, kredensial SIHALAL, encryption key | secret store/encrypted field | dilarang | akses khusus dan tercatat |

Klasifikasi ditentukan sebelum field atau file baru dibuat. Perubahan klasifikasi harus meninjau API Resource, cache, Queue payload, export, backup, notification, dan retention.

## Trust Boundary

```text
Browser / Client eksternal
        ↓ TLS
Reverse Proxy / WAF / Rate Limit
        ↓
Laravel Authentication + Authorization + Validation
        ↓
Domain Service + Transaction
        ↓
Database / Redis / Storage / Queue
        ↓
Integrasi eksternal terotorisasi
```

Setiap perpindahan boundary wajib memiliki autentikasi/identitas, validasi format, pembatasan ukuran, timeout, dan structured audit yang sesuai. Data dari Queue, cache, webhook, dan service internal tetap dianggap tidak tepercaya sampai divalidasi terhadap kontraknya.

## Matriks Kontrol

| Risiko | Preventif | Detektif | Recovery |
|---|---|---|---|
| Akses lintas Client | ownership query scope dan policy | authorization anomaly log | revoke session dan audit impact |
| Duplicate Payment | idempotency, transaction, unique constraint | reconciliation alert | correction workflow resmi |
| Credential leak | encryption, redaction, secret scanning | log/DLP review | rotate secret dan invalidate session |
| Malicious upload | MIME inspection, size limit, isolated storage | malware scan failure metric | quarantine dan revoke URL |
| Brute force | rate limit, MFA, lockout policy | auth failure alert | temporary block dan investigation |
| Dependency compromise | lockfile, review, minimal package | vulnerability scan | pin/rollback/patch |
| Data loss | constraint, backup, least privilege | integrity/backup check | tested restore dan reconciliation |

## Security Header dan Transport

- TLS wajib untuk seluruh environment yang dapat diakses jaringan tidak tepercaya.
- HSTS diaktifkan setelah seluruh subdomain siap HTTPS.
- Content Security Policy menggunakan allowlist dan dievaluasi bersama Filament/Livewire/Reverb.
- `X-Content-Type-Options: nosniff`, frame protection, dan referrer policy ditetapkan terpusat.
- WebSocket hanya menggunakan `wss` di production dan origin Reverb menggunakan allowlist eksplisit.
- Proxy meneruskan IP/protocol hanya dari trusted proxy yang dikonfigurasi.

## Key dan Credential Lifecycle

1. Secret dibuat menggunakan generator aman.
2. Secret disimpan di secret manager/environment terkontrol.
3. Akses secret mengikuti least privilege.
4. Penggunaan dan kegagalan akses dicatat tanpa nilainya.
5. Rotasi memiliki overlap window jika dependency memerlukan.
6. Secret lama dicabut setelah verifikasi.
7. Insiden kebocoran memicu rotasi darurat dan impact analysis.

Application encryption key tidak dirotasi tanpa rencana re-encryption data. Backup key dipisahkan dari backup data.

## Incident Response Minimum

| Tahap | Output |
|---|---|
| Detect | alert dengan waktu, service, scope, dan evidence |
| Triage | severity, owner, data/Client terdampak |
| Contain | blok token, endpoint, User, integration, atau release |
| Eradicate | perbaikan akar masalah dan rotasi credential |
| Recover | restore service/data dan verifikasi kontrol |
| Learn | timeline, root cause, action item, owner, due date |

Evidence tidak boleh diubah atau dihapus. Akses terhadap evidence dibatasi dan chain of custody dicatat apabila dibutuhkan.

## Test Matrix

- unauthenticated request untuk setiap protected route;
- Role tanpa Permission dan User tanpa Assignment;
- User Klien mencoba ID Client/Project lain melalui path, query, body, dan nested relation;
- mass assignment field sensitif;
- replay idempotency key dengan payload sama dan berbeda;
- upload dengan ekstensi palsu, MIME salah, ukuran berlebih, dan nama berbahaya;
- log redaction untuk exception, Queue, Notification, dan Activity Log;
- session fixation, reset password, deaktivasi User, dan perubahan Role;
- webhook signature invalid, timestamp kedaluwarsa, dan duplicate delivery;
- backup restore dan kehilangan dependency utama.

## Definition of Ready

- data classification dan threat scenario tersedia;
- actor, scope, Permission, dan Assignment telah dipetakan;
- secret, upload, integration, serta retention impact dianalisis;
- negative test dan recovery scenario ditentukan.

## Definition of Done

- preventif, detektif, dan recovery control diterapkan;
- test matrix relevan lulus;
- log/metric/alert tidak membocorkan data;
- runbook dan owner tersedia;
- vulnerability scan lulus;
- risk residual terdokumentasi dan disetujui sesuai severity.

========== D:\docs\engineering\02-code-efficiency.md ==========
# Code Efficiency

## Tujuan

Menjaga kode mudah dibaca, hemat resource, mudah diuji, dan tidak memiliki kompleksitas yang tidak diperlukan.

## Urutan Optimasi

1. Pastikan hasil business rule benar.
2. Hilangkan pekerjaan atau request yang tidak diperlukan.
3. Perbaiki algoritma dan query.
4. Kurangi serialisasi, alokasi, dan transfer data.
5. Tambahkan cache hanya dengan aturan invalidation yang jelas.
6. Tambahkan concurrency atau infrastructure setelah bottleneck terbukti.

## Aturan Implementasi

- Business rule berada pada domain/service, bukan Component UI.
- Controller, Action, atau Livewire component dibuat tipis.
- Hindari query di loop dan pemanggilan service yang sama berulang dalam satu request.
- Gunakan eager loading selektif dan pilih kolom yang diperlukan.
- Gunakan iterator/chunk/cursor untuk dataset besar.
- Export, import, notifikasi massal, render PDF besar, dan integrasi eksternal berjalan di Queue.
- Enum, DTO, Form Request, Policy, dan service digunakan sesuai kebutuhan nyata.
- Jangan membuat abstraction sebelum terdapat pola berulang yang stabil.
- Jangan menambah compatibility layer untuk versi runtime di luar version lock.

## Batas Kompleksitas

Indikator refactor:

- method memiliki lebih dari satu tujuan bisnis;
- branch authorization/business rule tersebar di banyak layer;
- query yang sama disalin ke dashboard dan laporan;
- satu perubahan status membutuhkan modifikasi di banyak lokasi;
- dependency circular atau module mengakses internal module lain secara langsung.

## Cache

- Cache hanya untuk read-heavy data yang dapat dibangun ulang.
- Setiap key memiliki owner, TTL, scope tenant/Client, dan trigger invalidation.
- Permission, setting, master data, dan agregat Dashboard boleh di-cache sesuai risiko.
- Status workflow, saldo Invoice, dan data authorization tetap divalidasi dari sumber kebenaran.
- Cache miss harus aman dan menghasilkan data benar.

## Review Efisiensi

Review wajib memeriksa:

- jumlah query dan potensi N+1;
- payload dan field response;
- pekerjaan sinkron yang dapat dipindahkan ke Queue;
- operasi berulang dan duplikasi logic;
- kebutuhan index;
- invalidation cache;
- penggunaan memory pada import/export;
- adanya benchmark sebelum dan sesudah optimasi material.

## Arsitektur Eksekusi

```text
HTTP / Livewire Action
        ↓
Form Request / Input DTO
        ↓
Policy + Ownership + Assignment
        ↓
Application/Domain Service
        ↓
Repository/Query Object bila benar-benar dibutuhkan
        ↓
Model + Database Transaction
        ↓
Event/Job setelah commit
```

Layer tidak boleh melompati authorization atau menulis database dari presentation helper. Query object dipakai untuk query kompleks yang digunakan ulang, bukan sebagai wrapper kosong atas setiap model.

## Complexity Budget

Angka berikut adalah indikator review, bukan target untuk memecah kode secara mekanis:

| Indikator | Tindakan review |
|---|---|
| Method > 40 baris logika | periksa pemisahan tanggung jawab |
| Branch bersarang > 3 level | gunakan guard clause/state transition |
| Constructor dependency > 7 | periksa tanggung jawab service |
| Query > 3 lokasi | bentuk query object/base dataset |
| Business rule muncul > 1 layer | pindahkan ke satu domain service |
| Satu class berubah untuk banyak alasan | pecah berdasarkan capability |

Pengecualian wajib dijelaskan dalam review. Class kecil yang hanya meneruskan call tanpa memberi boundary atau nilai tidak perlu dibuat.

## Data Structure dan Algorithm

- Gunakan map/set untuk lookup berulang, bukan pencarian linear di loop besar.
- Hindari nested loop terhadap dataset database; pindahkan join/agregasi ke query yang terukur.
- Jangan memuat Collection penuh hanya untuk mengambil count, exists, min, atau max.
- Gunakan operasi bulk/upsert hanya jika business rule, event, dan audit tetap benar.
- Hindari serialisasi model graph; gunakan DTO/Resource dengan field eksplisit.
- Ubah data satu kali di boundary, bukan format ulang berulang pada setiap komponen.

## Profiling Workflow

1. Tetapkan endpoint/use case dan dataset representatif.
2. Rekam baseline latency, CPU, memory, query count, query time, dan payload.
3. Identifikasi bottleneck terbesar melalui profiler/trace.
4. Ubah satu kelompok penyebab.
5. Jalankan correctness dan performance test yang sama.
6. Bandingkan p50/p95/p99 serta resource cost.
7. Simpan hasil dan rollback jika tradeoff tidak layak.

Optimasi tanpa baseline tidak boleh menjadi alasan menambah cache, Queue, Octane, read replica, atau service baru.

## Memory dan Long-Running Worker

- Job tidak menyimpan model/collection besar lebih lama dari diperlukan.
- Lepaskan file handle, stream, dan temporary resource.
- Chunk size ditentukan melalui pengukuran memory dan query cost.
- Worker memiliki memory limit dan recycle policy.
- Singleton tidak menyimpan state request/User.
- Static cache lokal worker hanya untuk data immutable dan memiliki invalidation/restart strategy.

## Dependency Efficiency

Package baru harus menjawab:

- capability apa yang tidak layak dibuat dengan framework/core package;
- ukuran dependency tree dan autoload impact;
- maintenance, security, lisensi, dan compatibility;
- runtime boot/query/asset impact;
- cara menghapus atau menggantinya.

Satu helper kecil tidak membenarkan package besar. Package yang tidak digunakan mengikuti `12-codebase-hygiene.md`.

## Test dan Gate

- characterization test tersedia sebelum refactor berisiko;
- output business rule sebelum/sesudah identik;
- query-count test melindungi dari N+1;
- benchmark menggunakan warm dan cold cache;
- memory test mencakup dataset besar;
- static analysis tidak menambah error/baseline debt;
- perubahan mencatat keuntungan dan biaya kompleksitasnya.

## Definition of Done

- boundary dan ownership logika jelas;
- tidak ada duplikasi rule material;
- bottleneck yang ditargetkan memiliki bukti perbaikan;
- test fungsional dan performa relevan lulus;
- tidak ada dependency/abstraction baru tanpa alasan;
- observability cukup untuk mendeteksi regression.

========== D:\docs\engineering\03-api-gateway-efficiency.md ==========
# API Gateway Efficiency

## Tujuan

Menetapkan lapisan masuk yang aman, ringan, dan konsisten untuk web/API tanpa menambah infrastructure sebelum diperlukan.

## Arsitektur Bertahap

### Tahap Awal

Gunakan middleware Laravel sebagai application gateway untuk:

- authentication dan authorization;
- request ID;
- rate limiting;
- CORS/CSRF;
- ukuran request;
- version routing;
- structured access log;
- timeout dan error normalization.

### Tahap Integrasi

API gateway/reverse proxy terpisah dipertimbangkan pada Phase 38–39 hanya jika diperlukan untuk public API, banyak consumer, webhook, routing beberapa service, WAF, atau quota terpusat.

Keputusan menggunakan gateway terpisah wajib memiliki data trafik, model ancaman, biaya operasional, dan rollback plan.

## Rate Limit Class

Nilai final ditetapkan melalui load test dan konfigurasi environment.

| Kelas | Contoh | Kebijakan awal |
|---|---|---|
| Auth | Login/reset | Ketat per IP dan identitas |
| Read | List/detail/dashboard | Per User/token dan endpoint |
| Write | Update/upload | Lebih rendah dari read |
| Critical | Payment/status/account | Sangat ketat dan idempotent |
| Export | PDF/Excel | Quota rendah, diproses Queue |
| Webhook | Callback eksternal | Per provider, signature, dan replay guard |

Response limit menggunakan HTTP 429 dan header retry yang konsisten.

## Idempotency

Wajib untuk:

- konversi Lead menjadi Client/Project;
- pembuatan akun Klien;
- pembuatan Invoice otomatis;
- pencatatan Payment eksternal;
- perubahan status akibat callback;
- webhook masuk dan keluar.

Idempotency key diikat pada actor/consumer, endpoint, dan payload hash serta memiliki masa simpan yang ditentukan.

## Resilience

- Tetapkan timeout koneksi dan response; jangan menunggu tanpa batas.
- Retry hanya untuk operasi aman atau idempotent.
- Gunakan exponential backoff dengan jitter.
- Circuit breaker diterapkan hanya pada integrasi eksternal yang terbukti membutuhkan.
- Request eksternal yang tidak harus sinkron dipindahkan ke Queue.
- Gateway tidak menyimpan business rule PHC.

## Payload dan Kompresi

- Gunakan JSON ringkas dengan field allowlist.
- Aktifkan kompresi response teks di reverse proxy bila ukurannya menguntungkan.
- Jangan meneruskan upload besar melalui banyak hop tanpa kebutuhan.
- Terapkan pagination dan batas page size.
- Gunakan cache header/ETag hanya pada resource read-only yang aman.

## Request Pipeline

```text
TLS termination
  → trusted proxy validation
  → request ID
  → size/method/path validation
  → global/IP rate limit
  → authentication
  → token/Role/Permission limit
  → route policy dan ownership
  → schema validation
  → domain service
  → response normalization/compression
  → access metric dan audit yang sesuai
```

Urutan menempatkan pemeriksaan murah sebelum operasi database mahal tanpa mengurangi authorization pada resource.

## Routing dan Versioning

- Public API menggunakan prefix versi yang terdokumentasi.
- Versi menunjukkan perubahan contract, bukan versi deployment internal.
- Route lama memiliki deprecation date, usage metric, dan removal gate.
- Gateway tidak melakukan rewrite field bisnis tersembunyi yang membuat contract berbeda dari Laravel.
- Route internal dan public dipisahkan pada authentication, quota, dan observability.

## Quota Dimensions

Rate limit dapat disusun dari:

- IP untuk abuse sebelum authentication;
- User/session untuk web action;
- token/consumer untuk public API;
- endpoint class untuk operasi mahal;
- Client/Project untuk action idempotent tertentu;
- provider/event type untuk webhook.

Key tidak boleh hanya berdasarkan IP setelah authentication karena NAT dapat menghukum banyak User sah. Limit harus atomik dan response menyertakan informasi retry yang aman.

## Timeout Budget

Total timeout request dibagi ke setiap hop:

| Hop | Aturan |
|---|---|
| Proxy ke Laravel | lebih besar dari budget aplikasi dengan margin kecil |
| Laravel ke database/cache | timeout eksplisit dan lebih kecil dari total request |
| Laravel ke service eksternal | connect dan total timeout terpisah |
| Queue integration | timeout/retry independen dari request User |

Proxy timeout yang sangat panjang tidak boleh menutupi endpoint lambat. Export/import dipindahkan ke Queue dan mengembalikan job ID/status.

## Failure Contract

| Kondisi | Response/aksi |
|---|---|
| Rate limit | 429 dan retry metadata |
| Payload terlalu besar | 413 |
| Unsupported media | 415 |
| Validation | 422 dengan field error aman |
| Resource di luar scope | 404 |
| Version conflict | 409 |
| Dependency sementara gagal | 503 bila request tidak dapat dipenuhi |
| Timeout gateway | 504 dengan correlation ID |

Error body menggunakan format API resmi dan tidak membocorkan topology, exception, atau secret.

## WebSocket Gateway

- Endpoint Reverb dipisahkan dari HTTP biasa tetapi berada di bawah TLS/origin policy yang sama ketat.
- Reverse proxy mendukung upgrade header dan connection timeout panjang.
- Authentication channel dilakukan Laravel; gateway hanya melindungi transport.
- Connection limit dibedakan dari HTTP request rate.
- Monitor connection count, handshake rejection, message rate, disconnect, dan memory per connection.

## Observability dan Capacity

Per route/consumer catat request rate, accepted/rejected, latency upstream, response size, timeout, retry, dan status code. Capacity test mencakup burst, sustained traffic, slow client, large header/body, dan WebSocket connection target.

## Gateway Decision Record

Gateway terpisah hanya disetujui jika dokumen keputusan memuat:

- masalah dan bukti bottleneck/risk;
- alternatif middleware/reverse proxy yang ditolak;
- throughput dan connection target;
- availability, scaling, dan failure mode;
- biaya, owner, skill operasional, dan rollback;
- security boundary dan observability.

## Test Matrix

- bypass authentication/authorization melalui route alternatif;
- spoofed proxy header dan origin;
- rate limit concurrency dan counter atomik;
- duplicate idempotency key;
- body/header terlalu besar;
- timeout dan retry storm;
- malformed compression/content type;
- WebSocket unauthorized channel dan connection flood;
- graceful degradation ketika Redis/gateway/upstream gagal.

========== D:\docs\engineering\04-request-efficiency.md ==========
# Request Efficiency

## Tujuan

Mengurangi latency, bandwidth, query, dan pekerjaan sinkron pada setiap request.

## Performance Budget Awal

Budget ini adalah target teknis awal dan harus dikalibrasi melalui baseline production-like.

| Jenis operasi | Target p95 server-side |
|---|---:|
| Health/readiness | 100 ms |
| Detail sederhana | 300 ms |
| List terfilter | 500 ms |
| Dashboard agregat | 1.000 ms |
| Write/transisi status | 750 ms |
| Penerimaan upload | 1.500 ms di luar waktu transfer |

Proses yang konsisten melebihi 2 detik dan tidak harus langsung selesai dipindahkan ke Queue.

## Daftar dan Pencarian

- Pagination default 25 dan maksimum 100 record, kecuali endpoint khusus.
- Sorting hanya pada kolom allowlist yang memiliki dukungan index bila dibutuhkan.
- Filter memiliki jumlah, format, dan rentang tanggal maksimum.
- Search menggunakan kolom yang terdokumentasi; wildcard bebas pada banyak kolom dihindari.
- Response list menggunakan summary resource, bukan detail lengkap.
- Count mahal dipisahkan atau di-cache jika tidak wajib real-time.

## Dashboard

- Semua KPI/chart pada scope sama berasal dari base query/dataset yang sama.
- Hitung Project unik untuk mencegah duplikasi Assignment, Document, atau pasangan Invoice Mitra.
- Agregat mahal dapat diprecompute setelah event dan dibangun ulang.
- Gunakan lazy loading per panel, tetapi hindari waterfall request.
- Refresh otomatis memiliki interval wajar, berhenti saat tab tidak aktif, dan menggunakan backoff saat gagal.

## Write Request

- Validasi murah dilakukan sebelum query/lock mahal.
- Transaction dibuat sesingkat mungkin.
- Notification dan integrasi dikirim setelah commit.
- Request tidak menunggu pengiriman email, export, atau webhook.
- Response mengembalikan resource yang diperlukan, bukan reload seluruh halaman tanpa alasan.

## Frontend

- Debounce search dan batalkan request lama.
- Deduplicate request identik yang masih berjalan.
- Hindari refetch setelah mutation bila response telah membawa data final.
- Gunakan Laravel Reverb untuk server push; polling berkala bukan mekanisme utama pembaruan data.
- Event realtime membawa versi terbaru atau sinyal invalidasi sehingga browser hanya melakukan satu refetch bila diperlukan.
- Gunakan skeleton per bagian, bukan blocking spinner satu halaman.
- Prefetch hanya pada navigasi yang memiliki probabilitas tinggi dan tidak sensitif.

## Pengukuran

Setiap endpoint kritis mencatat:

- route name dan method;
- status code;
- latency;
- jumlah/durasi query;
- ukuran request/response;
- cache hit/miss;
- User/Client dalam bentuk ID aman bila diperlukan;
- request/correlation ID.

Aturan concurrency, reconnect, dan fallback dijelaskan pada `10-concurrency-and-realtime.md`.

## End-to-End Budget

Latency User dibagi menjadi:

```text
DNS/TLS + network upload + gateway + Laravel boot/middleware
+ authorization/validation + database/cache + serialization
+ network download + browser render
```

Server-side p95 saja tidak cukup. Halaman kritis juga mengukur TTFB, LCP, interaction latency, jumlah request, total transfer, dan waktu Livewire round trip.

## Request Inventory

Setiap halaman memiliki daftar request resmi:

| Item | Wajib dicatat |
|---|---|
| Initial page | route, payload, query count, cache behavior |
| Widget | trigger, dependency, lazy/realtime behavior |
| Search/filter | debounce, cancellation, page reset |
| Mutation | idempotency, conflict, response patch |
| Download/export | sync/Queue, ukuran maksimum, authorization |
| Realtime | channel, event, version, resync rule |

Request baru yang menduplikasi data existing harus dihapus atau digabung.

## Conditional Request

- Resource read-only dapat mengirim ETag/version.
- Client mengirim `If-None-Match`; server dapat mengembalikan 304 tanpa body.
- ETag User/Client-specific tidak boleh dipakai lintas scope.
- Mutation menggunakan concurrency token terpisah sesuai `10-concurrency-and-realtime.md`.
- Realtime event tidak selalu membutuhkan refetch jika patch aman dan version lengkap.

## Retry dari Client

- GET dapat di-retry terbatas untuk network failure dengan backoff/jitter.
- POST/PATCH hanya di-retry otomatis jika memiliki idempotency key dan contract mendukung.
- 4xx validation/authorization/conflict tidak di-retry tanpa perubahan input/state.
- Retry berhenti ketika tab offline, request dibatalkan, atau total retry budget habis.
- Banyak component tidak boleh melakukan retry storm terhadap dependency yang sama.

## Batching dan Coalescing

- Gabungkan request untuk data yang selalu tampil bersama jika authorization dan cache scope sama.
- Pisahkan payload besar/opsional agar initial render tidak tertahan.
- Burst perubahan filter hanya mengeksekusi request terakhir.
- Burst domain event pada satu agregat menghasilkan satu recompute job.
- Jangan membuat endpoint serba besar yang menggabungkan module dengan lifecycle berbeda.

## Upload dan Download

- Validasi ukuran sebelum transfer bila browser mengetahui ukuran file.
- Gunakan streaming untuk download besar.
- Signed URL berumur pendek dapat digunakan untuk storage yang mendukung setelah authorization.
- Progress upload berasal dari transfer event, bukan polling status terlalu rapat.
- Processing pasca-upload berjalan Queue dan statusnya didorong melalui Reverb.

## Failure Budget

| Masalah | Perilaku |
|---|---|
| Cache miss | satu recompute, request lain menunggu/serve stale |
| Database lambat | timeout, trace, dan circuit protection di layer yang sesuai |
| Reverb putus | reconnect lalu satu resync; polling fallback terkontrol |
| Request duplicate | deduplicate/idempotent response |
| Partial widget gagal | widget error state; halaman lain tetap berfungsi |
| Export lama | Queue dan progress event |

## Performance Test Scenario

- cold cache dan warm cache;
- list halaman pertama/terakhir dengan filter kombinasi;
- search saat User mengetik cepat;
- dashboard dengan data dan Assignment/Invoice banyak;
- upload maksimum dan koneksi lambat;
- concurrent mutation pada resource sama;
- Reverb disconnect/reconnect;
- degraded Redis/database/Queue;
- mobile network dan payload compression.

## Acceptance Criteria

- jumlah request initial page dan transfer size memiliki baseline;
- endpoint kritis memenuhi p95/p99 yang disetujui;
- tidak ada polling ketika WebSocket sehat;
- mutation tidak melakukan full-page refetch tanpa alasan;
- request duplicate dan retry tidak menggandakan side effect;
- trace dapat menghubungkan browser, HTTP, query, job, dan broadcast.

========== D:\docs\engineering\05-database-efficiency.md ==========
# Database Efficiency

## Tujuan

Menjaga integritas dan performa database tanpa menduplikasi sumber kebenaran.

## Prinsip

- Schema dan constraint mengikuti `../04-database.md` serta `../database/*.md`.
- Foreign key dan unique constraint menjaga invariant utama.
- Index dibuat dari pola query nyata, bukan dugaan.
- Query memilih kolom yang diperlukan dan menggunakan pagination.
- Status tracker bersumber dari `workflow_steps`; histori bersifat append-only di `workflow_histories`.
- Activity bisnis hanya melalui Spatie Activity Log.
- Metadata file hanya melalui Spatie Media Library.

## Index Strategy

Setiap index baru harus mencatat:

- query/endpoint pemakai;
- kolom filter, join, dan sort;
- urutan kolom composite;
- selectivity dan ukuran tabel;
- hasil `EXPLAIN` sebelum/sesudah;
- dampak terhadap write dan storage.

Hindari index duplikat, index pada kolom selectivity rendah tanpa kombinasi yang berguna, serta fungsi pada kolom terindeks di bagian filter.

## Query Rule

- Larang N+1 pada list, dashboard, export, dan notification recipient.
- Gunakan eager loading terbatas.
- Gunakan `exists` untuk pemeriksaan keberadaan.
- Agregasi memakai Project unik sebagai grain utama.
- Query laporan dan Dashboard berbagi definisi dataset agar angka konsisten.
- Dataset besar diproses dengan chunk/cursor dan tidak dimuat sekaligus ke memory.
- Query lambat wajib memiliki trace dan execution plan sebelum dioptimalkan.

## Transaction dan Concurrency

Gunakan transaction untuk:

- Lead Deal menjadi Partner/Client/Project/Invoice;
- verifikasi Payment dan pembaruan Invoice/billing group;
- perubahan workflow step dan append histori;
- pembuatan akun Klien;
- numbering unik.

Gunakan row lock atau mekanisme atomic ketika dua request dapat mengubah saldo, status, sequence, atau resource yang sama. Side effect eksternal dilakukan setelah commit.

## Connection dan Read Load

- Tetapkan connection pool sesuai kapasitas database dan worker.
- Queue worker tidak boleh membuka koneksi tanpa batas.
- Read replica hanya dipertimbangkan setelah bottleneck read terbukti dan aturan replication lag aman.
- Cache bukan pengganti index atau query yang benar.

## Migration Gate

Migration production harus:

- backward compatible selama deployment bergulir;
- memiliki estimasi waktu dan lock impact;
- memiliki backup serta rollback/forward-fix plan;
- diuji dengan volume data representatif;
- tidak menghapus kolom/data dalam release yang sama dengan penghentian penggunaannya;
- diverifikasi constraint dan index-nya setelah deploy.

## Data Grain dan Ownership

Sebelum membuat tabel/query, definisikan satu baris mewakili apa. Grain utama PHC:

- satu Client memiliki tepat satu Project;
- transaksi bisnis dihitung per Project unik;
- Invoice Mitra berpasangan dalam billing group tetapi bukan dua transaksi bisnis;
- satu `workflow_steps` per Project/step dan satu tracker per Project/track;
- histori bersifat append-only.

Query yang menggabungkan tabel one-to-many wajib menjaga grain agar count/sum tidak berlipat.

## Schema Review Checklist

- primary key dan business identifier dipisahkan;
- nullability mempunyai makna bisnis;
- default tidak menyembunyikan data wajib;
- enum/reference table mengikuti sumber resmi;
- money memakai tipe fixed precision dan satuan yang konsisten;
- timestamp UTC dan lifecycle jelas;
- foreign key delete/update behavior eksplisit;
- unique/check constraint melindungi invariant;
- data turunan tidak disimpan tanpa invalidation/rebuild rule;
- data sensitif memiliki encryption/access strategy.

## Query Plan Acceptance

Untuk query kritis simpan:

- SQL/query builder shape;
- dataset dan parameter representatif;
- output `EXPLAIN`/`EXPLAIN ANALYZE` yang sesuai environment;
- estimated/actual rows;
- index yang dipilih;
- sort/temp table/filesort behavior;
- waktu p50/p95 dan rows examined;
- alasan jika full scan memang layak.

Index dianggap berhasil jika memperbaiki query target tanpa biaya write/storage yang tidak sebanding.

## Deadlock dan Retry

- Lock resource selalu dalam urutan konsisten.
- Transaction tidak melakukan network I/O atau rendering.
- Deadlock dicatat dengan correlation dan entity ID aman.
- Retry transaction terbatas hanya jika operasi idempotent.
- Setelah retry habis, response mengembalikan conflict/service error yang dapat ditindaklanjuti.
- Dashboard menampilkan deadlock rate dan lock wait.

## Aggregate dan Reporting

- Query dasar mendefinisikan Project scope sekali.
- Agregat Finance tidak menjumlahkan Invoice Client dan Partner sebagai transaction count.
- Snapshot/materialized aggregate memiliki source event, version, calculated_at, dan rebuild command.
- Rebuild dapat dijalankan per periode/scope, tidak selalu seluruh data.
- Perbedaan dashboard dan laporan memicu reconciliation alert/test.

## Retention dan Archiving

Retention ditentukan per klasifikasi dan kebutuhan hukum/bisnis. Archive tidak sama dengan delete.

- Data aktif tetap pada primary storage sesuai kebutuhan query.
- Histori lama dapat dipindah hanya dengan lookup/audit tetap tersedia.
- Partitioning dipertimbangkan setelah ukuran dan query pattern membuktikan manfaat.
- Soft delete tidak menjadi alasan tabel dibiarkan tumbuh tanpa capacity plan.
- Purge data wajib melalui policy, approval, backup, dan evidence.

## Backup, Restore, dan Integrity

- Backup database konsisten dengan media/storage dan encryption key.
- Verifikasi backup bukan hanya keberhasilan job; lakukan restore drill.
- RPO/RTO disetujui dan diukur.
- Setelah restore, jalankan foreign key/orphan check, billing reconciliation, workflow invariant, dan media reference check.
- Hasil restore drill disimpan pada Dashboard Sistem.

## Capacity Planning

Pantau:

- pertumbuhan row dan index per tabel;
- storage/free space;
- connection utilization;
- buffer/cache hit;
- slow query dan rows examined;
- write rate, lock wait, dan deadlock;
- backup duration dan restore duration.

Capacity review menghasilkan threshold warning/critical dan proyeksi waktu menuju batas.

## Database Test Matrix

- duplicate business ID/Invoice number pada concurrency;
- satu Client tidak dapat memiliki dua Project;
- Partner/Direct constraint;
- Payment parallel dan billing group completion;
- workflow transition parallel dan history ordering;
- migration forward, rollback/forward-fix, serta data backfill;
- query count dan execution plan dataset besar;
- backup restore dan orphan detection;
- cache aggregate rebuild menghasilkan angka identik.

## Definition of Done

- grain dan invariant terdokumentasi;
- constraint dan index diterapkan;
- transaction/concurrency test lulus;
- query kritis memiliki plan dan budget;
- migration serta recovery diuji;
- metric kapasitas dan alert tersedia;
- dokumentasi `../database/*.md` terkait telah diperbarui.

========== D:\docs\engineering\06-quality-gates.md ==========
# Quality Gates

## Tujuan

Menetapkan pemeriksaan wajib dari requirement sampai production.

## Gate 0 — Documentation Ready

- Scope, acceptance criteria, dan dependency jelas.
- Dampak business, workflow, role, status, database, API, UI, dan notification dianalisis.
- Phase resmi terkait telah Ready.

## Gate 1 — Local Development

- Formatter dan static analysis lulus.
- Unit test business rule lulus.
- Tidak ada secret, debug output, atau kode mati.
- Migration dan seeder dapat dijalankan pada database bersih.

## Gate 2 — Review

- Minimal satu reviewer untuk perubahan biasa.
- Perubahan authorization, payment, credential, migration, dan deployment mendapat security/data review yang sesuai.
- Reviewer memeriksa correctness, permission, Assignment, transaction, query, cache, log, dan dokumentasi.

## Gate 3 — CI

- Runtime tepat PHP 8.4.23 dan Laravel 13.8.0.
- Major Filament 5, Livewire 4, dan Tailwind 4 sesuai lock.
- Build, lint, static analysis, unit, feature, integration, dan authorization test lulus sesuai scope.
- Dependency dan secret scan lulus.
- Coverage tidak boleh turun pada business rule kritis; target angka ditetapkan setelah baseline.

## Gate 4 — Staging

- Migration diuji dengan data representatif.
- Smoke test dan alur end-to-end utama lulus.
- Performance budget endpoint terdampak lulus.
- Queue, scheduler, storage, email, backup, dan observability tervalidasi.
- UAT role terkait disetujui.

## Gate 5 — Release

- Release note, deployment plan, rollback plan, dan owner tersedia.
- Tidak ada defect Critical/High terbuka tanpa risk acceptance.
- Backup terbaru valid.
- Dashboard monitoring dan alert siap.
- Perubahan Breaking Change memiliki persetujuan Project Owner.

## Gate 6 — Post-Release

- Smoke test production lulus.
- Error rate, latency, queue, database, dan log dipantau selama hypercare.
- Regression atau rollback dicatat.
- Hasil dibandingkan dengan baseline dan dimasukkan ke evaluasi phase.

## Gate 7 — Safe Cleanup

- Kandidat penghapusan memiliki owner, alasan, dan bukti tidak digunakan.
- Referensi statis, dinamis, config, route, event, Queue, scheduler, dan deployment telah diperiksa.
- Public contract telah melewati deprecation.
- Migration historis, data transaksi, audit trail, upload User, dan backup tidak dihapus.
- Build, test, cache generation, dan smoke test lulus setelah penghapusan.
- Daftar penghapusan dan rollback path tersedia.

Referensi: `12-codebase-hygiene.md`.

## Severity

| Severity | Definisi | Release |
|---|---|---|
| Critical | Kebocoran data, akses lintas Client, kehilangan data, sistem utama mati | Block |
| High | Fungsi utama/keuangan salah atau security control gagal | Block kecuali risk acceptance |
| Medium | Fungsi nonkritis terganggu dengan workaround | Keputusan owner |
| Low | Kosmetik atau dampak kecil | Dapat masuk backlog |

## Evidence Matrix

| Gate | Evidence minimum | Owner utama |
|---|---|---|
| Documentation | requirement, acceptance criteria, impact analysis | Product/Tech Lead |
| Local | lint/static analysis/test output | Developer |
| Review | approval dan resolved comment | Reviewer |
| CI | immutable pipeline result dan artifact checksum | CI/Developer |
| Staging | migration, smoke, E2E, performance, UAT | QA/Owner phase |
| Release | change set, backup, deployment/rollback plan | Release owner |
| Post-release | health snapshot, error/performance comparison | On-call/Release owner |
| Cleanup | inventory, proof unused, build/test, recovery | Module owner |

Evidence harus dapat dilacak ke commit/build/release yang sama. Screenshot tanpa identifier build bukan evidence yang cukup untuk gate otomatis.

## Change Risk Classification

| Level | Contoh | Gate tambahan |
|---|---|---|
| R1 Rendah | copy, style, dokumentasi tanpa rule | lint/build/review |
| R2 Sedang | form, query list, notification template | feature test, permission review |
| R3 Tinggi | workflow, payment, cache, queue, migration | integration, concurrency, staging, rollback |
| R4 Kritis | authentication, ownership, credential, destructive migration, release infra | security review, restore proof, owner approval, hypercare |

Perubahan yang menyentuh beberapa area mengambil risk level tertinggi.

## Branch dan Artifact Integrity

- Build artifact berasal dari commit yang telah lolos CI.
- Artifact production tidak dibangun ulang secara manual dengan dependency berbeda.
- Lockfile dan checksum disimpan bersama build metadata.
- Environment configuration divalidasi tanpa mencetak secret.
- Migration version, application version, dan asset manifest dapat dicocokkan.
- Rollback tidak menggunakan artifact yang belum pernah diuji.

## Exception dan Risk Acceptance

Gate hanya dapat dikecualikan dengan catatan:

- gate yang gagal;
- alasan bisnis/teknis;
- dampak dan probabilitas;
- compensating control;
- owner risiko;
- batas waktu;
- rencana remediasi;
- approver sesuai severity.

Critical security/data integrity tidak boleh dilewati hanya karena target jadwal. Risk acceptance yang kedaluwarsa otomatis kembali menjadi blocker.

## Release Checklist Detail

### Sebelum Deployment

- scope commit dan artifact diverifikasi;
- backup serta restore evidence terbaru tersedia;
- migration lock/duration telah diuji;
- feature flag/default aman;
- worker/Reverb/Octane restart plan tersedia;
- monitoring, alert, dan on-call siap;
- komunikasi maintenance tersedia jika dibutuhkan.

### Saat Deployment

- catat waktu mulai dan operator;
- jalankan step melalui automation yang dapat diaudit;
- hentikan jika health/readiness gagal;
- jangan melanjutkan migration lain saat status belum jelas;
- verifikasi cache/version dan worker memakai release baru.

### Setelah Deployment

- smoke test auth, Dashboard, Lead, Payment, workflow, dan Klien scope;
- bandingkan error rate serta p95/p99;
- cek Queue age, failed job, Reverb, cache, dan database lock;
- verifikasi event/broadcast setelah commit;
- tutup hypercare hanya setelah observation window selesai.

## Gate Metrics

Pantau lead time, failure rate per gate, flaky test, escaped defect, rollback rate, time to restore, security finding age, dan persentase risk acceptance kedaluwarsa. Gate yang lambat diperbaiki tooling-nya; pemeriksaannya tidak dihapus tanpa analisis risiko.

## Definition of Done Quality System

- seluruh gate memiliki owner dan automation level;
- evidence terhubung ke build/release;
- threshold dan exception workflow terdokumentasi;
- pipeline dapat memblokir pelanggaran;
- hasil gate terlihat pada Dashboard Sistem;
- post-release learning memperbarui test atau gate yang kurang.

========== D:\docs\engineering\07-time-and-sla.md ==========
# Time, Timeout, and SLA

## Tujuan

Menetapkan aturan waktu teknis agar request, Queue, scheduler, dan workflow dapat diprediksi serta diaudit.

## Waktu Sistem

- Simpan timestamp database dalam UTC.
- Tampilkan waktu menggunakan timezone aplikasi/User yang dikonfigurasi.
- Gunakan tipe waktu immutable pada domain logic bila tersedia.
- Semua log, histori, dan event menyertakan timestamp dan timezone/UTC yang tidak ambigu.
- Deadline bisnis dihitung oleh service khusus dan mempertimbangkan hari kerja/libur jika kebijakan tersebut disetujui.

## Timeout

- Database query, HTTP client, Queue job, lock, dan upload memiliki timeout eksplisit.
- Timeout HTTP eksternal dibagi menjadi connect timeout dan total timeout.
- Request web tidak menunggu job berat.
- Lock memiliki masa berlaku dan owner yang dapat dilacak.
- Nilai final timeout ditetapkan dari baseline p99 dan karakteristik dependency, bukan satu angka global.

## Retry

- Retry hanya untuk kegagalan sementara dan operasi idempotent.
- Gunakan exponential backoff dengan jitter.
- Tetapkan maksimum percobaan dan batas waktu total.
- Validation error, authorization error, dan business conflict tidak di-retry.
- Job yang gagal permanen masuk failed queue dan menghasilkan alert sesuai severity.

## SLA Teknis

SLA/SLO final disetujui sebelum production. Minimal mencakup:

- availability aplikasi;
- latency p95/p99 endpoint kritis;
- error rate;
- waktu tunggu Queue;
- keberhasilan scheduler;
- RPO dan RTO backup/restore;
- waktu deteksi dan respons insiden.

## SLA Workflow

- `entered_at`, deadline, started_at, completed_at, dan assignment history menjadi dasar perhitungan.
- Perpindahan Assignment menutup rentang sebelumnya dan membuka rentang baru.
- Pause SLA harus memiliki alasan, actor, waktu mulai, dan waktu selesai.
- Reminder dan escalation dijalankan scheduler yang idempotent.
- Perhitungan SLA tidak memakai `updated_at` umum sebagai pengganti event bisnis.

## Clock Safety

- Server menggunakan sinkronisasi waktu.
- Idempotency, signature webhook, dan token expiry memberi toleransi clock skew yang terbatas.
- Test mencakup pergantian tanggal, akhir bulan/tahun, leap year, dan timezone boundary.

## Jenis Waktu

| Istilah | Definisi | Sumber |
|---|---|---|
| Event time | waktu kejadian bisnis terjadi | server/domain event |
| Processing time | waktu event diproses worker | Queue worker |
| Entered time | waktu Task masuk antrean | workflow transition |
| Started time | waktu pekerjaan dimulai | action User |
| Completed time | waktu selesai tervalidasi | domain service |
| Deadline | batas waktu bisnis hasil kalkulasi | SLA service |
| Observed time | waktu metric/log diterima | telemetry collector |

Perbedaan event time dan processing time digunakan untuk mengukur Queue delay. Jangan mengganti event time asli saat retry.

## Deadline Calculation

Input kalkulasi deadline:

- `entered_at` yang tervalidasi;
- kebijakan SLA berdasarkan task/step/service;
- kalender kerja, hari libur, jam operasional, dan timezone yang disetujui;
- pause interval yang sah;
- escalation level.

Output menyertakan deadline UTC, timezone tampilan, policy version, dan calculation trace. Perubahan policy tidak diam-diam mengubah deadline historis; recalculation harus eksplisit dan dicatat.

## Pause dan Resume

- Pause hanya melalui reason code resmi dan catatan.
- `paused_at`, actor, scope, dan expected resume tersedia.
- Resume menutup interval pause secara append-only.
- Total elapsed, paused, dan active duration dapat direkonsiliasi.
- User tanpa Permission tidak dapat menghentikan SLA.
- Project selesai/cancelled menutup timer sesuai business rule.

## SLI dan SLO Teknis

Contoh definisi awal:

| SLI | Perhitungan | Window |
|---|---|---|
| Availability | successful eligible requests / eligible requests | rolling 28 hari |
| Latency | persentase request di bawah threshold | rolling 28 hari |
| Queue freshness | job selesai sebelum age limit | harian/rolling |
| Scheduler reliability | successful expected runs / expected runs | harian |
| Realtime delivery | event diterima/diresync dalam threshold | rolling |
| Backup freshness | backup valid dalam umur maksimum | harian |

Validation 4xx, authorization denial yang benar, health probe, dan intentional cancellation didefinisikan apakah termasuk denominator sebelum SLO disahkan.

## Error Budget

- Error budget = toleransi kegagalan yang tersisa dari SLO.
- Burn rate cepat memicu alert segera; burn rate lambat memicu review.
- Saat budget hampir habis, prioritas beralih ke reliability dan regression prevention.
- Deployment berisiko tinggi dapat ditunda bila budget habis.
- Error budget tidak membenarkan pelanggaran keamanan atau integritas data.

## Timeout Hierarchy

Timeout luar harus sedikit lebih besar dari timeout dalam agar kegagalan dapat dikontrol:

```text
Client timeout
  > Reverse proxy timeout
    > Laravel request budget
      > external/database/cache operation timeout
```

Queue `timeout` harus lebih kecil dari `retry_after`/visibility timeout dengan margin aman. Nilai mismatch dapat menyebabkan job yang sama diproses paralel.

## Escalation Timeline

| Severity | Acknowledgement | Update cadence | Target tindakan awal |
|---|---|---|---|
| Critical | segera sesuai on-call policy | rapat | containment/rollback |
| High | cepat pada jam dukungan/on-call | berkala | mitigasi dan owner |
| Medium | dalam backlog/SLA tim | sesuai milestone | workaround/fix plan |
| Low | triage periodik | tidak wajib realtime | backlog |

Angka final ditetapkan Project Owner/operasional sesuai kesiapan support.

## Test Matrix

- deadline melewati tengah malam dan timezone berbeda;
- weekend/hari libur dan perubahan kalender;
- pause bertumpuk/invalid;
- reassignment dan `entered_at` baru;
- Queue retry mempertahankan event time;
- scheduler terlambat atau berjalan ganda;
- clock skew pada webhook;
- expired token/idempotency key boundary;
- SLO denominator dan maintenance window;
- heartbeat kedaluwarsa menjadi `UNKNOWN`.

## Definition of Done

- semua timestamp memiliki semantics dan timezone;
- deadline dapat dijelaskan melalui calculation trace;
- timeout hierarchy konsisten;
- retry tidak melebihi total time budget;
- SLI/SLO memiliki query dan owner;
- alert serta escalation diuji;
- Dashboard Sistem menampilkan freshness dan last successful run.

========== D:\docs\engineering\08-observability.md ==========
# Observability

## Tujuan

Membuat keamanan, performa, kegagalan, dan kapasitas sistem dapat dilihat serta ditindaklanjuti.

## Pilar

- Metrics untuk tren dan alert.
- Structured logs untuk investigasi.
- Trace/correlation ID untuk perjalanan request dan job.
- Health checks untuk dependency kritis.
- Activity Log untuk aktivitas bisnis; terpisah dari application log.

## Metrik Minimum

### HTTP

- request count dan rate;
- p50, p95, p99 latency;
- error rate per route/status;
- request/response size;
- rate-limit rejection.

### Database

- query count dan slow query;
- connection utilization;
- lock wait/deadlock;
- replication lag jika digunakan.

### Queue dan Scheduler

- queue depth dan oldest job age;
- processing duration;
- retry dan failed job;
- scheduler success/missed run.

### Business

- Lead Deal berhasil/gagal;
- Project activation;
- Payment verification;
- workflow transition;
- Invoice/billing group completion;
- Certificate issuance.

Business metric harus menggunakan grain Project unik agar pasangan Invoice Mitra tidak menggandakan transaksi.

## Logging

- Gunakan JSON/structured log pada environment terkelola.
- Sertakan timestamp, level, environment, request ID, route/job, dan error code.
- Jangan mencatat credential, token, password, cookie, isi dokumen, atau bukti pembayaran.
- Gunakan sampling untuk log volume tinggi; error dan security event kritis tidak disampling.
- Retention dan akses log mengikuti klasifikasi data.

## Alert

Alert harus actionable dan memiliki owner, severity, threshold, runbook, serta jalur escalation.

Contoh kondisi:

- error rate/latency melewati SLO;
- failed job atau oldest job age tinggi;
- database connection/lock bermasalah;
- storage hampir penuh;
- backup atau scheduler gagal;
- login abuse, signature invalid, atau authorization anomaly.

## Dashboard Sistem dan Cache

- Browser mengambil satu snapshot lalu menerima perubahan melalui Laravel Reverb.
- Collector health berjalan server-side; browser tidak polling setiap service.
- Cache dan agregat diperbarui hanya setelah perubahan efektif.
- Heartbeat dengan hasil sama tidak menghasilkan broadcast berulang.
- Pantau cache hit/miss, invalidation, recompute duration, stale serve, eviction, dan lock contention.
- Detail event-driven cache dan Dashboard Sistem mengikuti `13-event-driven-cache-and-system-dashboard.md`.

## Runbook

Setiap alert Critical/High memiliki langkah:

1. konfirmasi dampak;
2. batasi kerusakan;
3. identifikasi release/dependency terkait;
4. rollback atau mitigasi;
5. verifikasi pemulihan;
6. catat timeline dan tindak lanjut.

## Telemetry Contract

Setiap telemetry record menggunakan field konsisten:

- timestamp UTC;
- environment dan service;
- release/build version;
- request/correlation/trace ID;
- route, command, job, atau event name;
- severity/status;
- duration dan outcome;
- actor/entity ID aman bila dibutuhkan;
- error code stabil;
- sampling indicator.

Nama field tidak boleh berbeda-beda antar module untuk konsep yang sama.

## Correlation Flow

```text
Browser action
  → HTTP request_id / trace_id
  → database transaction
  → domain event event_id
  → queued job dengan parent trace
  → broadcast/webhook delivery_id
  → client acknowledgement/resync
```

Trace lintas Queue tidak menyimpan session/token. Correlation ID bukan secret dan tidak menggantikan authorization.

## Log Level

| Level | Penggunaan |
|---|---|
| Debug | development/troubleshooting sementara; nonaktif atau sampling ketat di production |
| Info | lifecycle penting yang normal |
| Notice/Warning | kondisi tidak ideal tetapi service masih berjalan |
| Error | operasi gagal dan membutuhkan tindak lanjut |
| Critical | keamanan, integritas data, atau availability utama terdampak |

Business Activity Log tidak digandakan ke application log dengan payload lengkap.

## Metric Design

- Counter hanya naik, misalnya request/error/event total.
- Gauge untuk nilai saat ini, misalnya Queue depth atau connection count.
- Histogram untuk latency/size agar p50/p95/p99 dapat dihitung.
- Label dibatasi; jangan memakai User ID, Client ID, URL bebas, atau exception message sebagai label metric berkardinalitas tinggi.
- Detail entity berada di log/trace terkontrol, bukan metric label.

## Dashboard Layer

| Dashboard | Audience | Fokus |
|---|---|---|
| Executive health | Super Admin/Direktur terbatas | availability, incident, capacity, release |
| Application | Engineering | HTTP, error, PHP worker, dependency |
| Database | Engineering/DB owner | connection, slow query, lock, growth |
| Queue/Reverb | Engineering/Operations | age, failure, throughput, connection/message |
| Security | authorized security/admin | auth abuse, denial, secret/dependency finding |
| Business flow | owner operasional | event success/failure tanpa data sensitif |

Dashboard UI aplikasi mengikuti `13-event-driven-cache-and-system-dashboard.md`; telemetry backend dapat memakai collector/metric store khusus sesuai phase.

## Alert Quality

Alert yang baik memiliki:

- dampak User/bisnis;
- threshold dan observation window;
- evidence link/query;
- owner/on-call;
- runbook;
- deduplication fingerprint;
- recovery condition.

Hindari alert untuk setiap error tunggal yang tidak actionable. Gunakan rate, burn rate, age, atau state transition sesuai kasus.

## Retention

Retention dibedakan berdasarkan telemetry type, volume, klasifikasi data, kebutuhan audit, dan biaya. Security/audit evidence tidak mengikuti retention debug log. Penghapusan telemetry berjalan sebagai job terkontrol dan terukur.

## Observability Failure

- Telemetry pipeline gagal tidak boleh menjatuhkan request bisnis kecuali audit wajib tidak dapat dipenuhi pada action kritis.
- Buffer/retry memiliki batas agar memory/disk tidak penuh.
- Drop/sampling telemetry dicatat sebagai metric.
- Health collector yang hilang membuat status `UNKNOWN`.
- Alert jalur utama memiliki fallback channel untuk kegagalan monitoring kritis.

## Verification

- synthetic request menghasilkan trace lengkap;
- error sengaja menghasilkan alert sesuai threshold;
- log redaction diuji otomatis;
- label cardinality dan volume diuji;
- Queue trace terhubung ke request/event asal;
- release version muncul pada metric/log;
- monitoring failure tidak menyebabkan cascade;
- runbook drill menghasilkan recovery evidence.

## Definition of Done

- SLI dan telemetry contract tersedia;
- metric/log/trace cukup untuk menjelaskan kegagalan;
- data sensitif tidak terekam;
- dashboard dan alert memiliki owner;
- retention serta capacity telemetry ditetapkan;
- runbook diuji dan diperbarui dari incident/drill.

========== D:\docs\engineering\09-implementation-phases.md ==========
# Engineering Implementation Phases

## Tujuan

Menyusun urutan penerapan keamanan dan efisiensi teknis tanpa mengubah 40 Development Phases resmi pada `../13-roadmap.md`.

Kode `E` di bawah adalah engineering workstream. Pekerjaan dijalankan di dalam phase produk terkait dan bukan phase produk baru.

## Status

Gunakan status Planned, Ready, In Progress, In Review, Completed, On Hold, atau Cancelled sesuai roadmap resmi.

## E0 — Baseline dan Risk Register

**Target:** Menentukan data awal dan risiko prioritas.

**Aktivitas:** inventaris endpoint/data sensitif, threat model, baseline latency/query/error, klasifikasi data, serta risk register.

**Output:** baseline terukur dan daftar risiko dengan owner.

**Masuk pada:** Phase 1–2.

## E1 — Secure Foundation

**Target:** Menyiapkan default keamanan dan observability dasar.

**Aktivitas:** environment/secret policy, security headers, request ID, structured log, health check, backup awal, timeout, dan configuration validation.

**Output:** application foundation aman dan dapat dipantau.

**Dependency:** E0.

**Masuk pada:** Phase 2–4.

## E2 — Identity dan Authorization Gate

**Target:** Menjamin akses sesuai Role, Permission, Assignment, dan ownership.

**Aktivitas:** authentication hardening, policy, scope Klien, session invalidation, rate limit auth, test lintas Client, serta audit privilege.

**Output:** authorization suite lulus tanpa kebocoran lintas Client.

**Dependency:** E1.

**Masuk pada:** Phase 4–6.

## E3 — Data Integrity dan Transaction Safety

**Target:** Menjamin invariant Client/Project, Invoice, Payment, workflow, dan akun Klien.

**Aktivitas:** constraint/index, transaction boundary, optimistic/pessimistic lock, HTTP 409 conflict handling, idempotency, migration gate, encryption SIHALAL, dan media authorization.

**Output:** proses kritis tahan request ganda dan concurrency.

**Dependency:** E2 dan data model phase terkait.

**Masuk pada:** Phase 7–14 dan dilanjutkan Phase 15–27.

## E4 — Request dan Query Efficiency

**Target:** Memenuhi performance budget modul operasional.

**Aktivitas:** pagination, filter allowlist, N+1 test, query plan, payload trimming, Queue untuk proses berat, cache terukur, frontend request deduplication, serta baseline performa Laravel/Filament/Livewire.

**Output:** endpoint kritis memenuhi target p95 pada data representatif.

**Dependency:** Modul utama tersedia dan E3.

**Masuk pada:** Phase 10–27.

## E5 — Quality Gate Automation

**Target:** Menjadikan pemeriksaan berulang otomatis di CI/staging.

**Aktivitas:** lint, static analysis, test matrix, secret/dependency scan, migration test, artifact check, performance smoke test, dan release checklist.

**Output:** pipeline memblokir perubahan yang melanggar gate.

**Dependency:** E1–E4 sesuai scope.

**Masuk pada:** dimulai Phase 2, diperluas setiap phase, dimatangkan Phase 40.

## E6 — Dashboard, Reporting, dan SLA Efficiency

**Target:** Menjaga agregasi konsisten dan reminder tepat waktu.

**Aktivitas:** base dataset bersama, Project-unique grain, cache/precompute agregat, scheduler mutex, Queue monitoring, Laravel Reverb server push, reconnect/resync, deadline engine, serta alert SLA.

**Output:** KPI konsisten, tidak double count, dan SLA dapat diaudit.

**Dependency:** E3–E5 dan workflow stabil.

**Masuk pada:** Phase 28–36.

## E7 — Public API dan Gateway Hardening

**Target:** Menyediakan integrasi yang aman dan efisien.

**Aktivitas:** API versioning, token scope, quota, idempotency key, webhook signature/replay guard, retry policy, circuit breaker berbasis kebutuhan, serta gateway evaluation.

**Output:** public API/webhook memiliki kontrak, limit, audit, dan resilience test.

**Dependency:** E2–E6 dan kontrak data stabil.

**Masuk pada:** Phase 38–39.

## E8 — Production Readiness dan Continuous Optimization

**Target:** Membuktikan kesiapan release dan membangun siklus optimasi.

**Aktivitas:** load/security test termasuk concurrent write dan WebSocket, restore drill, failure simulation, capacity plan, SLO/alert/runbook, evaluasi Octane berbasis benchmark, rollback rehearsal, production hypercare, dan review baseline berkala.

**Output:** bukti release gate dan backlog optimasi berbasis data.

**Dependency:** seluruh engineering workstream dalam scope release.

**Masuk pada:** Phase 40 dan setiap release berikutnya.

## E9 — Codebase Hygiene dan Safe Cleanup

**Target:** Menghapus file, kode, dependency, asset, konfigurasi, dan artifact yang terbukti tidak digunakan tanpa merusak fitur atau histori.

**Aktivitas:** inventaris kandidat, pencarian referensi statis/dinamis, unused analysis, deprecation contract, cleanup dependency/asset, production build, regression test, pengukuran artifact, dan rollback verification.

**Output:** codebase lebih kecil dan mudah dirawat, disertai daftar penghapusan, bukti tidak digunakan, hasil test, serta jalur pemulihan.

**Dependency:** Modul terkait stabil, quality gate E5 tersedia, dan kandidat cleanup telah memiliki owner.

**Masuk pada:** dijalankan kecil pada akhir setiap phase; audit menyeluruh pada Phase 40 dan setiap release berikutnya.

**Larangan:** tidak menghapus migration historis, data produksi, upload User, backup, Activity Log, Workflow History, Invoice, Payment, atau file yang belum selesai diverifikasi.

## E10 — Event-Driven Cache dan System Monitoring

**Target:** Menjaga cache dan Dashboard Sistem tetap mutakhir tanpa recompute atau request berulang ketika tidak ada perubahan.

**Aktivitas:** dependency map cache, versioned key, dirty/no-op detection, invalidation setelah commit, debounced aggregate projection, stampede lock, Reverb push, system health snapshot, server-side heartbeat, alert deduplication, dan reconnect/resync.

**Output:** perubahan data memperbarui cache serta dashboard yang tepat; kondisi tanpa perubahan tidak menghasilkan invalidation, recompute, broadcast, atau polling browser.

**Dependency:** E1 observability, E3 transaction safety, E4 request efficiency, E5 quality gate, dan E6 dashboard/realtime dasar.

**Masuk pada:** fondasi cache dimulai Phase 2; event projection pada Phase 28–33; monitoring/SLA pada Phase 36; production hardening pada Phase 40.

**Catatan:** heartbeat health tetap server-side dan terjadwal karena service yang diam/mati tidak menghasilkan event. Hasil identik tidak dibroadcast ulang.

## Definition of Done Workstream

Setiap workstream selesai apabila:

- acceptance criteria terukur terpenuhi;
- test fungsional, authorization, resilience, dan performa relevan lulus;
- metrik serta alert tersedia;
- dokumentasi dan runbook diperbarui;
- tidak ada risiko Critical/High tanpa keputusan resmi;
- hasil direview bersama phase produk terkait.

## Dependency Map

```text
E0 Baseline
 ├─→ E1 Secure Foundation
 │    ├─→ E2 Identity/Authorization
 │    │    └─→ E3 Data Integrity/Concurrency
 │    │          ├─→ E4 Request/Query Efficiency
 │    │          │    └─→ E6 Dashboard/SLA
 │    │          └─→ E7 Public API/Gateway
 │    └─→ E5 Quality Automation
 │           ├─→ E8 Production Readiness
 │           └─→ E9 Safe Cleanup
 └────────────────────────→ E10 Cache/System Monitoring
```

E10 juga membutuhkan E3, E4, dan E6. Diagram menunjukkan dependency utama; setiap workstream tetap mengikuti dependency phase produk yang menaunginya.

## Deliverable Matrix

| Workstream | Dokumen/konfigurasi | Test/evidence | Metric utama |
|---|---|---|---|
| E0 | inventory, threat/risk register, baseline | baseline report | latency, error, risk count |
| E1 | environment/security defaults, health | configuration/smoke test | health coverage |
| E2 | policy/scope matrix | authorization cross-Client | denial correctness |
| E3 | transaction/lock/idempotency design | concurrent write test | conflict/duplicate rate |
| E4 | request/query budget | load/query-count test | p95/p99, query, payload |
| E5 | pipeline/gate config | immutable CI evidence | gate failure/lead time |
| E6 | dashboard dataset/SLA rule | KPI reconciliation | freshness, SLA accuracy |
| E7 | API/webhook contract | quota/replay/resilience test | rate, timeout, delivery |
| E8 | release/runbook/capacity | restore/load/failure drill | SLO, RTO/RPO |
| E9 | deletion manifest | build/regression/recovery | artifact/dependency reduction |
| E10 | cache dependency/health snapshot | no-op, invalidation, reconnect test | hit, recompute, freshness |

## Entry Criteria Bersama

- phase produk terkait berstatus Ready;
- scope dan owner jelas;
- baseline tersedia atau rencana pengukurannya disetujui;
- dependency upstream tersedia;
- data/security/business impact dianalisis;
- acceptance criteria dan rollback tersedia;
- environment test representatif tersedia.

## Exit Criteria Bersama

- deliverable dan evidence matrix terpenuhi;
- tidak ada defect Critical/High tanpa keputusan resmi;
- metric serta alert dapat membuktikan outcome;
- dokumentasi sumber resmi diperbarui;
- operational owner menerima runbook;
- hasil demo/review mendapat persetujuan owner phase.

## Rollout Wave

| Wave | Scope | Strategi |
|---|---|---|
| Development | developer/internal test | feature flag dan synthetic data |
| Staging | seluruh integration dependency | migration, load, security, recovery test |
| Canary | subset internal/traffic jika infrastructure mendukung | metric comparison dan fast rollback |
| Production | scope release disetujui | monitoring dan hypercare |
| Expansion | enable capability tambahan | berdasarkan SLO dan feedback |

Security control wajib tidak dinonaktifkan hanya untuk mempermudah canary. Feature flag tidak boleh menjadi bypass authorization.

## Workstream Status Report

Setiap update status minimal memuat:

- status sebelumnya dan baru;
- output yang selesai;
- evidence link/path;
- metric terhadap baseline;
- risiko/blocker;
- dependency berikutnya;
- keputusan yang dibutuhkan;
- target review selanjutnya.

## Change Control

- Penambahan E-workstream baru tidak otomatis menambah phase produk.
- Perubahan business workflow/status/role/database/API memperbarui dokumen resmi sebelum workstream.
- Perubahan dependency atau scope material mendapat persetujuan Project Owner.
- Workstream yang On Hold mencatat kondisi resume.
- Cancelled tidak menghapus evidence atau keputusan historis.

## Maturity Level

| Level | Karakteristik |
|---|---|
| 0 Ad Hoc | kontrol manual dan tidak terukur |
| 1 Defined | rule dan owner terdokumentasi |
| 2 Automated | test/gate/metric otomatis tersedia |
| 3 Measured | SLO, trend, dan capacity dipantau |
| 4 Adaptive | threshold, cache, dan scaling dioptimalkan dari data |

Target minimum MVP Production adalah Defined untuk semua scope dan Automated untuk security, authorization, payment, workflow, migration, backup, serta release gate kritis.

========== D:\docs\engineering\10-concurrency-and-realtime.md ==========
# Concurrency and Realtime

## Tujuan

Menjamin perubahan data oleh beberapa User, request, Queue worker, atau integrasi pada waktu bersamaan tidak saling menimpa dan seluruh layar aktif menerima pembaruan tanpa polling terus-menerus.

## Prinsip Utama

- Database tetap menjadi sumber kebenaran.
- Server memvalidasi ulang state pada saat write; state yang tampil di browser dapat sudah kedaluwarsa.
- Data kritis tidak menggunakan last-write-wins.
- Commit database harus selesai sebelum event, Notification, atau broadcast dikirim.
- Realtime memperbarui tampilan, bukan memindahkan business rule ke browser.
- Satu koneksi WebSocket dapat membawa banyak channel/event; jangan membuat koneksi per widget.

## Jenis Konflik

| Skenario | Risiko | Mekanisme |
|---|---|---|
| Dua User mengedit profil Client | Perubahan terakhir menimpa perubahan awal | Optimistic locking dengan `version` atau nilai `updated_at` |
| Dua Finance memverifikasi Payment | Nilai terbayar dihitung ganda | Transaction, row lock, status check, dan idempotency |
| Dua request membuat nomor Invoice | Nomor ganda | Unique constraint, atomic numbering, dan retry terbatas |
| Dua action mengubah workflow | Transisi tidak valid atau histori lompat | Lock `workflow_steps`, validasi state terkini, append history dalam satu transaction |
| Scheduler/job berjalan ganda | Notification atau Invoice ganda | Atomic lock, unique job, idempotency key |
| Browser offline lalu mengirim data lama | Data baru tertimpa | Version check dan HTTP 409 Conflict |

## Optimistic Locking

Digunakan untuk form edit yang konflik bersamaan jarang terjadi, seperti data profil Client atau master data.

Aturan:

1. Response detail mengirim `version` atau `updated_at` sebagai concurrency token.
2. Request update wajib mengirim token yang terakhir dibaca.
3. Server membandingkan token di dalam operasi update atomik.
4. Jika token berbeda, server tidak menyimpan perubahan dan mengembalikan HTTP 409.
5. Response konflik mengirim versi server terbaru dan field yang berubah tanpa membuka data terlarang.
6. UI menawarkan **Muat Data Terbaru** dan, jika aman, **Terapkan Ulang Perubahan**.

Force overwrite hanya tersedia sebagai action khusus dengan Permission, alasan wajib, dan Activity Log.

## Pessimistic Locking dan Transaction

Digunakan untuk Payment, billing group, status workflow, sequence Invoice, konversi Lead, dan invariant penting lainnya.

Urutan minimum:

1. mulai database transaction;
2. lock record terkecil yang menjadi sumber keputusan;
3. baca ulang state terkini;
4. validasi Permission, Assignment, status, nominal, dan prasyarat;
5. tulis perubahan serta histori;
6. commit;
7. dispatch event/job/broadcast setelah commit.

Transaction harus singkat. Upload file, HTTP eksternal, render PDF, dan pengiriman notifikasi tidak dijalankan saat row lock masih ditahan.

## Atomic Lock

Redis/cache atomic lock digunakan untuk pekerjaan lintas request yang tidak cukup dilindungi satu row database, misalnya scheduler singleton, generation report yang sama, atau sinkronisasi integrasi.

- Lock key memiliki scope resource yang spesifik.
- TTL harus lebih panjang dari durasi normal tetapi tetap terbatas.
- Owner token digunakan ketika melepas lock.
- Lock dilepas pada blok `finally`.
- Kegagalan memperoleh lock menghasilkan retry/backoff atau HTTP 409/423 sesuai kontrak, bukan proses paralel paksa.
- Database constraint tetap menjadi perlindungan terakhir.

## Arsitektur Server Push

Laravel Reverb menjadi transport realtime utama melalui WebSocket aman (`wss`).

Alur:

```text
User A melakukan perubahan
        ↓
Laravel memvalidasi dan commit database
        ↓
Event dibroadcast setelah commit melalui Queue
        ↓
Laravel Reverb mendorong event ke private channel
        ↓
Browser User B memperbarui state atau mengambil satu snapshot terbaru
```

Browser tidak melakukan GET berkala hanya untuk mencari perubahan.

## Desain Channel

Gunakan channel privat yang diotorisasi server:

- `user.{userId}` untuk Notification dan Task personal;
- `project.{projectId}` untuk detail Project internal;
- `client.{clientId}` untuk Dashboard Klien miliknya;
- channel agregat dashboard hanya jika audience dan volumenya jelas.

Role Klien hanya boleh subscribe ke channel yang `clientId`-nya sama dengan `users.client_id`. Nama channel bukan authorization; callback authorization channel tetap wajib.

## Desain Event

Event membawa data minimum:

- `event_id` unik;
- `event_type` dan `occurred_at`;
- entity type dan ID;
- `version` terbaru;
- field ringkas yang aman atau instruksi invalidasi;
- correlation ID bila diperlukan.

Jangan broadcast credential, password, token, Nominal Mitra kepada Klien, file mentah, atau catatan internal ke channel yang tidak berwenang.

Untuk data sensitif/kompleks, event hanya memberi sinyal bahwa resource berubah. Browser lalu melakukan satu GET terotorisasi untuk snapshot terbaru.

## Reconnect dan Event Hilang

- Client melakukan reconnect dengan exponential backoff dan jitter.
- Setelah reconnect, client mengirim versi/cursor event terakhir.
- Jika delta masih tersedia, server mengirim perubahan yang tertinggal.
- Jika delta tidak tersedia, client melakukan satu resync snapshot.
- Event duplicate diabaikan berdasarkan `event_id` atau `version`.
- UI menampilkan status koneksi: tersambung, menyambung ulang, atau offline.

## Fallback

Polling hanya boleh digunakan ketika WebSocket tidak tersedia:

- interval awal minimum 30 detik;
- exponential backoff sampai maksimum yang dikonfigurasi;
- berhenti saat tab tidak aktif atau browser offline;
- gunakan ETag/`If-None-Match` atau cursor agar response dapat 304/kecil;
- kembali ke WebSocket segera setelah koneksi pulih.

Long polling per widget dan refresh seluruh halaman dilarang.

## Event Delivery

- Broadcast dan Notification dikirim setelah database commit.
- Event handler harus idempotent.
- Event penting memiliki retry, failure log, dan dead-letter/failed queue handling.
- Jika jaminan event tidak boleh hilang dibutuhkan, gunakan transactional outbox: simpan event dalam transaction yang sama, lalu worker menerbitkannya.
- Urutan event dinilai per entity berdasarkan `version`, bukan hanya waktu tiba di browser.

## Test Wajib

- dua update dengan version sama: satu berhasil, satu mendapat 409;
- dua verifikasi Payment paralel tidak menggandakan saldo;
- dua nomor Invoice paralel tetap unik;
- workflow tidak melewati transisi yang tidak valid;
- event hanya terkirim setelah commit dan tidak terkirim setelah rollback;
- channel lintas Client ditolak;
- reconnect, duplicate event, out-of-order event, dan fallback diuji;
- load test mencakup jumlah koneksi WebSocket dan broadcast rate target.

## Concurrency Token Contract

Response resource yang dapat diedit mengirim:

```json
{
  "id": "resource-uuid",
  "version": 7,
  "updated_at": "2026-08-01T10:00:00Z"
}
```

Request mutation mengirim token yang sama melalui body atau header contract resmi. Version integer lebih disukai untuk urutan yang eksplisit; `updated_at` harus memiliki presisi yang cukup jika digunakan.

Response 409 minimum:

```json
{
  "success": false,
  "error": {
    "code": "RESOURCE_VERSION_CONFLICT",
    "message": "Data telah berubah. Muat versi terbaru.",
    "current_version": 8
  }
}
```

Payload konflik tidak mengirim data yang tidak boleh dilihat actor.

## Conflict UX

| Data | Perilaku UI |
|---|---|
| Profil/master nonkritis | tampilkan field berubah dan opsi apply ulang |
| Workflow/status | tutup action, muat state baru, jelaskan transisi terbaru |
| Payment/Invoice | jangan merge otomatis; tampilkan hasil server dan reconciliation action |
| Dokumen | simpan sebagai versi baru bila rule mengizinkan, bukan overwrite file lama |
| Setting/Permission | minta reload dan approval ulang |

Merge otomatis hanya untuk field independen yang telah dianalisis. Keuangan, status, permission, dan credential tidak di-merge di browser.

## Lock Ordering

Untuk mengurangi deadlock, resource dikunci dalam urutan konsisten, misalnya:

```text
Project → Billing Group → Invoice → Payment
Project → Workflow Step → Task
Client → User Klien
```

Jika operasi membutuhkan lebih dari satu Project, urutkan berdasarkan UUID/string canonical. Lock order final dicatat di service terkait dan diuji concurrency.

## Transactional Outbox

Untuk event yang tidak boleh hilang antara commit database dan Queue/broadcast, gunakan outbox.

Struktur minimum:

- `id`/event ID;
- aggregate type dan ID;
- aggregate version;
- event type;
- payload aman;
- occurred_at;
- available_at;
- attempts;
- published_at;
- last_error yang telah disanitasi.

Record outbox dibuat dalam transaction bisnis yang sama. Worker mengambil record dengan locking aman, menerbitkan secara idempotent, lalu menandai `published_at`. Consumer tetap deduplicate karena exactly-once end-to-end tidak diasumsikan.

## Event Ordering

- Urutan dinilai per aggregate/entity menggunakan version.
- Event version lebih kecil/sama dari state lokal diabaikan.
- Lompatan version memicu delta fetch atau snapshot resync.
- Clock/timestamp tidak digunakan sebagai satu-satunya ordering karena clock skew dan Queue delay.
- Event lintas aggregate tidak dijanjikan memiliki urutan global.

## Presence dan Connection Lifecycle

- Presence channel hanya digunakan jika daftar User online benar-benar dibutuhkan.
- Disconnect tidak dianggap logout; session authentication tetap sumber identitas.
- Connection heartbeat mendeteksi koneksi mati.
- Browser background dapat mengalami throttling; reconnect/resync harus toleran.
- Deploy Reverb melakukan graceful restart dan client reconnect.

## Capacity Model Realtime

Perkirakan:

- concurrent connected browser;
- channel subscription per browser;
- event per second normal dan burst;
- average/max payload;
- fan-out recipient per event;
- memory/file descriptor per connection;
- Queue latency broadcast;
- reconnect storm setelah deploy/outage.

Load test harus mencakup reconnect storm dan authorization channel, bukan hanya koneksi idle.

## Failure Runbook

### Conflict Meningkat

1. identifikasi entity/action;
2. periksa duplicate UI submit/retry;
3. periksa transaction/lock duration;
4. verifikasi version token dan event ordering;
5. mitigasi tanpa menonaktifkan integrity check.

### Reverb Tidak Tersedia

1. UI menandai reconnecting;
2. aktifkan fallback terkontrol;
3. periksa proxy, process, Redis, connection limit;
4. restart graceful bila diperlukan;
5. client melakukan satu resync setelah pulih.

### Outbox Menumpuk

1. ukur oldest unpublished event;
2. hentikan retry storm;
3. periksa publisher/Queue/Reverb;
4. proses ulang secara idempotent;
5. reconciliation version memastikan tidak ada state terlewat.

## Definition of Done

- concurrency strategy ditetapkan per mutation;
- lock order dan transaction boundary terdokumentasi;
- 409 contract serta UX tersedia;
- event dikirim setelah commit/outbox sesuai criticality;
- channel authorization dan data minimization lulus;
- reconnect/resync/duplicate/out-of-order test lulus;
- capacity dan alert threshold tersedia.

========== D:\docs\engineering\11-laravel-performance.md ==========
# Laravel Performance

## Tujuan

Menjadikan aplikasi Laravel cepat pada request web, Livewire/Filament, Queue, database, dan realtime dengan optimasi yang terukur serta aman.

## Performance Budget

Target awal pada environment production-like:

| Area | Target |
|---|---:|
| Time to First Byte halaman umum p95 | ≤ 500 ms |
| Endpoint detail p95 | ≤ 300 ms |
| List/filter p95 | ≤ 500 ms |
| Dashboard agregat p95 | ≤ 1.000 ms |
| Write/transisi p95 | ≤ 750 ms |
| Error rate aplikasi | < 1% di luar validation/authorization expected |
| Query list normal | Target ≤ 15 query, diverifikasi per halaman |

Target final ditetapkan setelah baseline dengan volume data dan concurrency representatif. Optimasi dinilai menggunakan p95/p99, bukan hanya pengujian satu request lokal.

## Request Lifecycle

- Production menggunakan `APP_ENV=production` dan `APP_DEBUG=false`.
- Cache configuration, route, event, dan view melalui command optimasi Laravel yang kompatibel dengan versi terkunci.
- Composer autoloader dibuat optimized dan dependency development tidak dipasang di production.
- PHP OPcache wajib aktif dan dikonfigurasi berdasarkan memory serta ukuran codebase.
- Middleware global dijaga minimum; middleware mahal hanya pada route yang membutuhkan.
- Service provider tidak melakukan query database atau I/O berat saat boot.
- Container binding, config, dan translation tidak dibaca berulang dari disk pada hot path.

## Filament dan Livewire

- Table selalu memakai pagination dan eager loading selektif.
- Kolom, badge, accessor, dan policy tidak boleh memicu query per record.
- Search di-debounce dan request lama dibatalkan.
- Widget Dashboard dimuat bertahap tanpa request waterfall.
- Polling bawaan widget dinonaktifkan ketika data telah menggunakan Reverb.
- Payload state Livewire dijaga kecil; file dan dataset besar tidak disimpan sebagai component state.
- Drawer hanya mengambil detail ketika dibuka dan menggunakan summary data dari table untuk tampilan awal.

## Database

- Aktifkan slow query monitoring pada threshold yang ditetapkan dari baseline.
- Gunakan index berdasarkan filter/join/sort dan hasil `EXPLAIN`.
- Hilangkan N+1 melalui test query count pada halaman kritis.
- Dashboard dan laporan memakai base dataset/agregat yang sama.
- Connection limit worker web, Queue, scheduler, dan Reverb dihitung terhadap kapasitas database.
- Transaction dan row lock dibuat sesingkat mungkin.

## Redis, Cache, dan Session

- Redis digunakan untuk cache, Queue, rate limit, lock, dan dapat digunakan untuk session sesuai arsitektur environment.
- Namespace/prefix key memisahkan environment dan fungsi.
- Cache User/Client selalu memiliki scope yang aman.
- Cache stampede dicegah dengan atomic lock atau stale-while-revalidate pada data yang sesuai.
- TTL diberi jitter untuk mencegah banyak key kedaluwarsa bersamaan.
- Session blocking hanya digunakan pada route yang benar-benar membutuhkan serialisasi request session yang sama.
- Queue Redis menggunakan blocking wait yang wajar agar worker tidak terus-menerus melakukan polling kosong.
- Cache diinvalidasi berdasarkan domain event setelah commit, bukan refresh interval tetap.
- Dirty/no-op update tidak memicu invalidation, recompute, atau broadcast.
- Agregat Dashboard yang menerima burst event memakai debounce/coalescing dan unique job.
- Detail dependency map serta Dashboard Sistem mengikuti `13-event-driven-cache-and-system-dashboard.md`.

## Queue

- Email, broadcast, Notification, export, import, render PDF besar, webhook, dan integrasi eksternal diproses Queue.
- Job dikirim setelah commit jika bergantung pada data transaction.
- Pisahkan Queue berdasarkan karakteristik, misalnya `critical`, `default`, `broadcast`, `notifications`, `exports`, dan `integrations`.
- Worker memiliki concurrency, memory limit, timeout, retry, dan `retry_after` yang konsisten.
- Priority Queue mencegah export besar menahan broadcast atau Payment event.
- Deployment me-restart Queue worker agar memuat kode baru.

## Reverb

- Gunakan satu koneksi WebSocket per browser/application context.
- Private channel authorization dibuat ringan dan di-cache secara aman bila perlu.
- Broadcast payload kecil dan tidak membawa model graph lengkap.
- Broadcast masuk Queue prioritas agar response write tidak menunggu fan-out.
- Monitor connection count, message rate, memory, event loop lag, disconnect, dan reconnect.
- Reverse proxy mendukung WebSocket upgrade, timeout koneksi panjang, TLS, dan batas koneksi yang telah diuji.
- Scale horizontal Reverb hanya setelah load test menunjukkan kebutuhan; semua node memakai Redis/pub-sub yang konsisten sesuai arsitektur resmi.

## Response dan Asset

- Aktifkan Brotli/gzip untuk HTML, CSS, JavaScript, JSON, dan SVG yang layak dikompresi.
- Static asset menggunakan fingerprint/hash dan cache-control jangka panjang.
- Gambar diubah ke ukuran/format yang sesuai dan lazy-loaded.
- CDN dipertimbangkan untuk static/media setelah pola trafik jelas.
- Endpoint read-only publik atau scope aman dapat memakai response cache/ETag.
- Response berisi field yang diperlukan; relasi besar memakai endpoint/pagination tersendiri.

## Laravel Octane

Octane bukan syarat awal. Gunakan hanya jika profiling menunjukkan bootstrap/request lifecycle PHP-FPM menjadi bottleneck setelah query, payload, cache, dan Queue sudah dibenahi.

Sebelum mengaktifkan Octane:

- lakukan benchmark PHP-FPM versus Octane;
- audit singleton dan state mutable agar tidak bocor antar-request;
- audit memory growth dan worker recycling;
- pastikan package kompatibel dengan Laravel/PHP terkunci;
- sediakan restart dan rollback procedure;
- jalankan concurrency serta isolation test.

## Deployment Cepat dan Aman

- Build artifact dilakukan di CI, bukan pada request pertama production.
- Deployment bersifat atomic atau zero-downtime sesuai infrastructure.
- Warm cache setelah release.
- Restart/reload PHP worker, Queue worker, Reverb, dan Octane jika digunakan.
- Health/readiness baru hijau setelah migration, cache, worker, dan dependency siap.
- Pantau error, p95/p99, slow query, Queue age, memory, dan WebSocket setelah release.

## Performance Gate

Release diblokir apabila:

- endpoint kritis melewati budget secara material tanpa risk acceptance;
- terjadi N+1 pada halaman utama;
- query baru tidak memiliki index/plan yang layak;
- polling tetap aktif pada fitur yang sudah menerima event Reverb;
- proses berat masih menahan request sinkron;
- cache menyimpan data lintas scope User/Client;
- worker panjang tidak memiliki restart, memory limit, atau monitoring.

## Codebase Hygiene

File, package, provider, route, listener, component, asset, dan konfigurasi yang tidak digunakan menambah waktu discovery, install, build, cache, serta risiko maintenance. Audit cleanup dilakukan pada akhir phase dan sebelum release besar sesuai `12-codebase-hygiene.md`.

## Production Topology Baseline

```text
Client
  → TLS Reverse Proxy
    → PHP-FPM Laravel/Filament/Livewire
      → MySQL/MariaDB
      → Redis Cache/Lock/Queue
      → Object/Local Storage
    → Queue Workers
    → Scheduler singleton
    → Laravel Reverb
```

Jumlah instance, CPU, memory, worker, dan connection limit ditentukan melalui capacity test. Setiap process type memiliki health check, log, restart policy, dan resource limit.

## PHP-FPM Tuning

- Process manager dipilih sesuai pola traffic dan memory per worker.
- `pm.max_children` dihitung dari memory tersedia, memory non-PHP, dan peak worker memory.
- Request timeout/recycle mencegah worker macet atau memory leak tanpa memotong request normal.
- OPcache memory dan max accelerated files cukup untuk codebase.
- Realpath cache disesuaikan dengan deployment layout.
- Development extension/profiler tidak aktif di production kecuali sampling terkontrol.

Konfigurasi tidak disalin dari internet tanpa benchmark pada artifact dan server target.

## Laravel Boot Audit

Audit waktu boot mencakup:

- jumlah service provider;
- package discovery;
- event/listener discovery;
- route count/cache;
- config read;
- view compilation;
- container binding mahal;
- filesystem/network/database access saat boot.

Command deployment membangun cache resmi framework dan smoke test memastikan tidak ada config closure/dynamic behavior yang rusak.

## Benchmark Methodology

### Dataset

- jumlah Client/Project representatif;
- distribusi status/workflow;
- banyak Assignment, Document, Invoice, dan Payment;
- Client Mitra dengan pasangan Invoice;
- histori panjang dan filter periode.

### Traffic Model

- read/write ratio;
- concurrent User per Role;
- ramp-up bertahap;
- sustained load;
- burst Dashboard/login/event;
- WebSocket connection dan fan-out;
- background Queue bersamaan.

### Hasil

Catat throughput, p50/p95/p99, error, CPU, memory, DB/Redis connection, query, lock, Queue age, cache hit, dan Reverb delivery. Benchmark yang mengabaikan Queue/realtime bukan representasi beban produksi.

## Page Budget Filament

| Komponen | Budget review |
|---|---|
| Table initial | pagination, summary field, query count |
| Filter/search | index, debounce, cancellation |
| Drawer | lazy detail, no duplicate full table query |
| Widget | shared aggregate, no polling jika realtime |
| Form | validation round trip minimal dan scoped |
| Action | transaction singkat, side effect Queue |

Setiap resource kritis memiliki query-count assertion atau profiling evidence.

## Cache Warmup

- Warm hanya key yang pasti digunakan dan aman.
- Jangan melakukan full-table warmup yang memperlambat deploy.
- Versioned key mencegah serving schema/payload lama.
- Warmup failure tidak boleh menandai release sehat tanpa fallback teruji.
- Recompute agregat besar dapat dilakukan sebelum traffic switch jika version baru terisolasi.

## Capacity Threshold

Warning/critical ditetapkan untuk CPU, memory, disk, DB connection, Redis memory/eviction, Queue age, Reverb connection, file descriptor, error rate, dan p95/p99. Threshold memiliki hysteresis agar alert tidak flapping.

## Regression Policy

- Bandingkan perubahan terhadap baseline build sebelumnya.
- Regression material pada endpoint kritis memblokir release atau membutuhkan risk acceptance.
- Perbaikan satu percentile tidak boleh menyembunyikan error/timeout meningkat.
- Kemenangan cache warm tetap diuji bersama cold cache.
- Hasil benchmark disimpan dengan commit, config, dataset, dan tool version.

## Performance Incident Runbook

1. tentukan scope route/User/release;
2. lihat saturation CPU/memory/connection;
3. pecah latency ke gateway, Laravel, query/cache, Queue, dan client;
4. periksa deploy/config/cache terbaru;
5. mitigasi melalui rollback, traffic protection, atau menonaktifkan fitur nonkritis;
6. verifikasi recovery terhadap SLO;
7. buat regression test dan capacity action.

## Definition of Done

- topology dan resource budget terdokumentasi;
- production config/caches tervalidasi;
- halaman kritis memenuhi p95/p99 dan query budget;
- Queue/realtime diuji bersama HTTP load;
- cold/warm cache serta failure mode diuji;
- metric, threshold, dan runbook tersedia;
- optimasi dapat diulang dari benchmark evidence.

========== D:\docs\engineering\12-codebase-hygiene.md ==========
# Codebase Hygiene and Safe Cleanup

## Tujuan

Menjaga repository tetap kecil, jelas, cepat dibangun, dan bebas dari file, kode, dependency, asset, route, migration sementara, serta konfigurasi yang tidak digunakan.

Pembersihan wajib dilakukan berdasarkan bukti. File tidak boleh dihapus hanya karena nama atau lokasinya terlihat tidak terpakai.

## Ruang Lingkup

- file source yang tidak memiliki pemakai;
- class, method, import, variable, component, view, route, event, listener, job, policy, dan test mati;
- package Composer/NPM yang tidak digunakan;
- asset duplikat atau tidak direferensikan;
- konfigurasi, feature flag, dan environment variable lama;
- cache, artifact build, file sementara, debug output, dan generated file yang tidak perlu disimpan;
- dokumentasi usang atau duplikat;
- endpoint dan compatibility layer yang telah melalui proses deprecation.

## Bukan Target Penghapusan Otomatis

- migration yang pernah dijalankan di environment bersama;
- data produksi, backup, upload User, dokumen Project, bukti pembayaran, dan Sertifikat;
- Activity Log, Workflow History, Payment, Invoice, atau data audit;
- file yang dimuat secara dinamis melalui reflection, convention, service discovery, Blade/Livewire/Filament registration, config, route, Queue, scheduler, atau deployment;
- file legal, lisensi, security policy, dan runbook;
- dokumentasi sumber kebenaran yang masih berlaku.

## Klasifikasi Kandidat

| Kelas | Contoh | Tindakan |
|---|---|---|
| Aman | import/variable mati yang dibuktikan static analysis | Hapus dalam PR kecil |
| Perlu verifikasi | component, asset, route, listener, config | Cari referensi statis dan dinamis lalu uji |
| Berisiko tinggi | migration, public API, event contract, job, data historis | Deprecation dan migration plan |
| Dilarang otomatis | upload User, backup, audit trail, data transaksi | Retention policy dan persetujuan khusus |

## Proses Safe Cleanup

### 1. Inventaris

- Buat daftar kandidat beserta path, jenis, ukuran, dan alasan.
- Catat owner module dan phase/release terakhir yang menggunakannya.
- Pisahkan source, generated artifact, cache, dependency, dan data.

### 2. Pembuktian Tidak Digunakan

- Cari import, reference, route, config key, view name, event name, command, scheduler, Queue, dan asset URL.
- Jalankan static analysis dan unused dependency analysis.
- Periksa registration Filament, Livewire, service provider, Composer autoload, build manifest, dan deployment script.
- Periksa penggunaan dinamis yang tidak terdeteksi pencarian teks.
- Verifikasi observability/log untuk endpoint atau feature yang akan dihentikan jika relevan.

Satu hasil pencarian kosong bukan bukti yang cukup untuk file berisiko tinggi.

### 3. Deprecation

Untuk public API, route, event contract, config, atau fitur yang pernah dirilis:

1. tandai deprecated;
2. beri replacement dan batas waktu;
3. pantau penggunaan;
4. komunikasikan dampak;
5. hapus pada release yang telah disetujui.

### 4. Penghapusan

- Lakukan dalam commit/PR kecil dan terpisah dari perubahan fitur besar.
- Hapus referensi, test obsolete, config, dan dependency terkait secara konsisten.
- Jangan menghapus migration lama; gunakan migration baru untuk perubahan schema.
- Jangan menjalankan recursive delete terhadap path yang belum di-resolve dan diverifikasi.
- Pastikan penghapusan dapat dipulihkan melalui version control atau backup yang sesuai.

### 5. Verifikasi

- install dependency dari lockfile;
- build production;
- lint dan static analysis;
- unit, feature, integration, authorization, dan end-to-end test sesuai dampak;
- route/config/view/event cache build;
- smoke test seluruh role dan flow terkait;
- periksa bundle size, dependency count, image size, dan deployment artifact;
- monitor error setelah release.

## Generated File dan Cache

File berikut tidak disimpan dalam repository kecuali aturan tool menyatakan lain:

- runtime cache;
- log lokal;
- temporary upload;
- coverage output;
- hasil build yang dapat dibuat ulang;
- IDE/user-specific file;
- dependency vendor hasil install.

Daftar final mengikuti `.gitignore`, deployment strategy, dan kebutuhan artifact CI.

Pembersihan runtime dilakukan oleh scheduler/retention job terkontrol, bukan recursive delete bebas.

## Dependency Cleanup

Package boleh dihapus apabila:

- tidak digunakan oleh source, config, command, provider, build, test, atau deployment;
- bukan transitive requirement yang masih diperlukan;
- lockfile diperbarui secara sengaja;
- build dan test lulus;
- license/security tooling tidak bergantung padanya;
- rollback tetap tersedia.

## Asset Cleanup

- Gunakan hash manifest atau pencarian referensi untuk asset source.
- Periksa referensi dari Markdown, Blade, CSS, JavaScript, email, PDF, dan database template.
- Asset Media Library milik User bukan asset source dan tidak boleh dihapus menggunakan proses ini.
- Variant hasil transformasi dapat dibangun ulang hanya jika source asli dan aturan transformasi tersedia.

## Dokumentasi Cleanup

- Dokumen duplikat digabung ke sumber kebenaran dan semua link diperbarui.
- Dokumen historis yang masih diperlukan diberi label archived/deprecated, bukan langsung dihapus.
- Perubahan istilah memperbarui `../00-glossary.md` terlebih dahulu.
- Perubahan struktur folder memperbarui `../11-folder-structure.md`.

## Cleanup Gate

Penghapusan diblokir apabila:

- owner atau alasan penghapusan tidak jelas;
- masih ada referensi statis/dinamis yang belum dijelaskan;
- file termasuk data, audit, upload, atau migration historis;
- test/build tidak dapat dijalankan;
- tidak ada rollback/recovery path;
- public contract belum melewati deprecation;
- observability menunjukkan resource masih digunakan.

## Output Wajib

Setiap cleanup menghasilkan:

- daftar file/kode/dependency yang dihapus;
- alasan dan bukti tidak digunakan;
- hasil build/test;
- perubahan ukuran repository/bundle/artifact;
- risiko dan rollback plan;
- pembaruan dokumentasi terkait.

## Deletion Manifest

Setiap batch cleanup memiliki manifest:

| Field | Keterangan |
|---|---|
| Candidate | path/symbol/package/config key |
| Category | source, test, asset, dependency, config, artifact |
| Owner | module owner |
| Evidence | pencarian, static analysis, usage metric |
| Dynamic check | provider, reflection, route, event, scheduler, deployment |
| Risk | low/medium/high/forbidden |
| Replacement | jika deprecated/migrated |
| Recovery | git revert, artifact, backup, restore procedure |
| Verification | build/test/smoke/monitoring result |

Manifest masuk review dan release evidence.

## Detection Layers

### Static

- unused import/variable/method/class;
- unreachable code;
- duplicate symbol/asset;
- Composer/NPM dependency usage;
- route/view/component reference;
- config/environment key reference.

### Dynamic

- route/access metric;
- event/listener/job execution;
- feature flag usage;
- scheduler/command invocation;
- reflection/convention registration;
- production error after canary removal.

### Operational

- deployment script dan CI;
- backup/restore tool;
- monitoring/alert/runbook;
- manual finance/admin process;
- external consumer/API/webhook.

Ketiga layer diperiksa sesuai risk class.

## Staged Removal

Untuk kandidat medium/high:

1. tambahkan telemetry penggunaan;
2. tandai deprecated;
3. hentikan pembuatan referensi baru;
4. nonaktifkan di staging;
5. canary/feature flag di production jika aman;
6. observasi window;
7. hapus source/config/dependency;
8. observasi dan tutup manifest.

Feature flag lama ikut dihapus setelah rollout stabil agar tidak menjadi dead branch permanen.

## Database Cleanup Detail

- Migration lama tetap tersimpan.
- Kolom dihentikan melalui expand/migrate/contract lintas release.
- Writer berhenti menulis sebelum reader berhenti membaca bila compatibility diperlukan.
- Data backfill/reconciliation selesai sebelum constraint/column removal.
- Drop operation memiliki lock/duration analysis dan backup.
- Model, Resource, validation, export, cache, dan report diperiksa bersama schema.

## Asset dan Bundle Budget

Catat sebelum/sesudah:

- total source asset;
- JavaScript/CSS compressed size;
- font/icon variant;
- image source/derivative;
- Composer package/autoload class;
- container/deployment artifact size;
- install dan build duration.

Pengurangan ukuran bukan alasan menghapus accessibility, license, atau fallback yang masih diperlukan.

## False Positive Checklist

Sebelum menghapus kandidat yang tampak unused, periksa:

- string-based class/view/event name;
- Filament auto-discovery;
- Livewire component registration;
- Blade dynamic include;
- config-driven provider/driver;
- polymorphic relation;
- serialization/unserialization class;
- Queue job tertunda;
- scheduler/Artisan manual;
- webhook/public API consumer;
- test fixture/factory/seeder;
- deployment/restore script.

## Cleanup Metrics

- candidate ditemukan/diverifikasi/dihapus/ditolak;
- dependency count;
- source dan artifact size;
- build/install duration;
- static analysis warning;
- regression/rollback akibat cleanup;
- deprecated contract age;
- stale feature flag count.

## Definition of Ready

- manifest dan owner tersedia;
- risk class ditentukan;
- dynamic/operational usage dapat diperiksa;
- recovery path tersedia;
- observation window ditentukan untuk contract berisiko.

## Definition of Done

- referensi terkait dihapus konsisten;
- lockfile/config/dokumentasi diperbarui;
- build, test, cache build, dan smoke lulus;
- metric tidak menunjukkan penggunaan/regression;
- artifact delta tercatat;
- recovery tetap dapat dilakukan selama observation window;
- manifest ditutup reviewer.

========== D:\docs\engineering\13-event-driven-cache-and-system-dashboard.md ==========
# Event-Driven Cache and System Dashboard

## Tujuan

Menetapkan cache yang hanya berubah ketika data sumber benar-benar berubah serta Dashboard Sistem yang menerima pembaruan melalui server push tanpa browser melakukan request berulang.

## Prinsip Cache

- Cache adalah salinan yang dapat dibangun ulang, bukan sumber kebenaran.
- Tidak ada perubahan data berarti tidak ada invalidation, recompute, job, atau broadcast.
- Perubahan yang menghasilkan nilai sama dianggap no-op dan tidak memicu cache/event.
- Invalidation dilakukan setelah database transaction berhasil commit.
- Invalidation harus spesifik terhadap entity, scope, dan agregat yang terdampak.
- TTL menjadi safety net, bukan mekanisme utama sinkronisasi.
- `cache:clear`/flush seluruh cache tidak digunakan pada alur aplikasi normal.

## Jenis Cache

| Jenis | Contoh | Strategi |
|---|---|---|
| Reference | Role, Permission, Settings, Document Type | Invalidasi saat master berubah |
| Entity | Ringkasan satu Client/Project/Invoice | Invalidasi berdasarkan entity ID dan version |
| Query | Daftar Client per filter | Versioned namespace per module/scope |
| Aggregate | KPI Dashboard dan chart | Recompute hanya untuk dimensi/periode terdampak |
| Response | Endpoint read-only yang aman | ETag/version dan scope User/Client |
| Session | Data sementara User | Terisolasi per session dan tidak dipakai sebagai data bisnis |

## Alur Perubahan

```text
Write Request
    ↓
Validasi dan transaction database
    ↓
Dirty check: apakah nilai efektif berubah?
    ├── Tidak → response, tanpa event dan tanpa cache refresh
    └── Ya
         ↓
       Commit
         ↓
       Domain Event setelah commit
         ↓
       Invalidasi key/version yang terdampak
         ↓
       Update agregat terdampak melalui Queue
         ↓
       Broadcast versi/snapshot baru melalui Reverb
```

## Dirty Check

Sebelum menulis dan mengirim event:

- normalisasi input;
- bandingkan field bisnis yang diizinkan;
- abaikan perubahan teknis yang tidak mengubah hasil, kecuali dibutuhkan audit;
- jangan mengubah `updated_at` jika tidak ada perubahan efektif;
- jangan membuat Workflow History atau Activity Log perubahan jika state sama;
- endpoint idempotent mengembalikan hasil existing tanpa side effect baru.

## Cache Key dan Version

Format minimum:

```text
{environment}:{module}:{scope}:{resource}:{resourceId}:{version}
```

`resourceId` wajib UUID/ULID atau identifier aman yang disetujui; tidak boleh angka berurutan.

Contoh scope:

- `global` untuk master non-sensitif;
- `user:{userId}` untuk data personal;
- `client:{clientId}` untuk Dashboard Klien;
- `project:{projectId}` untuk Project internal;
- `dashboard:operational:{filterHash}` untuk agregat organisasi.

Version dapat berasal dari counter namespace atau versi entity. Mengubah version membuat key lama tidak lagi dibaca tanpa harus mencari wildcard key. Key lama dibersihkan melalui TTL/retention job.

## Dependency Map

Setiap cache memiliki dependency yang terdokumentasi.

| Perubahan | Cache yang terdampak |
|---|---|
| Client | Entity Client, list Client terkait, Dashboard operasional |
| Workflow tracker | Entity Project, Task, KPI/chart operasional, Dashboard Klien terkait |
| Invoice/Payment | Entity Invoice, billing group, Dashboard Finance, Dashboard Klien terkait |
| Assignment | Task/User workload dan detail Project |
| Certificate | Project, Dashboard operasional/Klien, laporan Sertifikat |
| User/Permission | User session/permission cache sesuai kebijakan keamanan |

Invalidasi tidak boleh menyentuh scope Client lain yang tidak terdampak.

## Recompute

- Cache-aside: request pertama setelah invalidation menghitung nilai baru.
- Write-through/event projection: agregat kritis diperbarui oleh Queue setelah event.
- Banyak perubahan beruntun pada agregat yang sama menggunakan debounce/coalescing agar hanya job terakhir yang menghitung ulang.
- Job recompute menggunakan unique job/atomic lock untuk mencegah stampede.
- Jika cache stale masih aman, stale-while-revalidate boleh digunakan dengan fresh/stale window yang jelas.
- Nilai keuangan, authorization, dan prasyarat workflow selalu divalidasi dari sumber kebenaran sebelum write.

## Event dan Broadcast

Event invalidation minimum membawa:

- event ID;
- entity type dan ID;
- old/new version;
- changed fields yang aman;
- affected scopes/dimensions;
- occurred_at dan correlation ID.

Browser menerima event Reverb. Jika payload aman dan lengkap, state lokal diperbarui. Jika tidak, browser melakukan satu GET terotorisasi terhadap resource yang berubah.

Tidak ada broadcast jika nilai efektif tidak berubah. Event duplikat diabaikan menggunakan event ID/version.

## Dashboard Sistem

Dashboard Administrasi Sistem Super Admin memantau:

- application health dan versi runtime;
- HTTP request rate, p95/p99, dan error rate;
- database connection, slow query, lock, dan deadlock;
- Redis availability, memory, eviction, hit/miss ratio, dan lock failure;
- Queue depth, oldest job age, retry, dan failed job;
- scheduler last success dan missed run;
- Reverb connection, message rate, disconnect, dan event loop health;
- cache hit ratio, invalidation rate, recompute duration, stale serve, dan stampede prevention;
- storage usage dan upload failure;
- backup terakhir, umur backup, dan restore test terakhir;
- security event dan rate-limit rejection;
- release/build version serta waktu deployment.

Dashboard ini tidak menampilkan data bisnis sensitif yang tidak diperlukan untuk health monitoring.

## Cara Dashboard Memperoleh Data

Browser tidak memanggil endpoint health secara berkala.

1. Saat halaman dibuka, browser mengambil satu snapshot awal.
2. Server collector memperbarui `system_health_snapshot` atau metric store.
3. Hanya perubahan status atau nilai material yang dibroadcast melalui Reverb.
4. Browser menerapkan patch berdasarkan version.
5. Setelah reconnect, browser meminta satu delta/snapshot jika ada event terlewat.

## Heartbeat Infrastruktur

Health check server tetap memerlukan heartbeat terjadwal karena service yang mati tidak dapat mengirim event.

- Heartbeat dijalankan server-side, bukan polling dari setiap browser.
- Interval disesuaikan dengan kritikalitas, misalnya lebih rapat untuk database/Redis dan lebih jarang untuk backup/storage capacity.
- Hasil yang sama tidak menyebabkan broadcast berulang.
- Broadcast hanya ketika status berubah, threshold terlewati, atau summary window diperbarui.
- Jika heartbeat terlambat, status menjadi `UNKNOWN`, bukan dianggap sehat.

## Status Health

| Status | Keterangan |
|---|---|
| `HEALTHY` | Service memenuhi threshold |
| `DEGRADED` | Service tersedia tetapi mendekati/melewati warning |
| `CRITICAL` | Service gagal atau melewati threshold kritis |
| `UNKNOWN` | Heartbeat/metric tidak tersedia atau kedaluwarsa |

Status health adalah status teknis dan tidak ditambahkan ke enum bisnis `../07-status.md`.

## Alert Deduplikasi

- Alert dikirim ketika status berubah atau escalation timer tercapai.
- Kondisi sama tidak mengirim Notification berulang pada setiap heartbeat.
- Recovery menghasilkan satu event pemulihan.
- Alert memiliki fingerprint, first_seen_at, last_seen_at, count, owner, severity, dan acknowledgement.
- Flapping dikendalikan dengan hysteresis dan cooldown.

## Cache Security

- Jangan cache response antar-User tanpa scope yang benar.
- Key tidak memuat password, token, atau data rahasia mentah.
- Nominal Mitra dan Invoice Partner tidak masuk cache Dashboard Klien.
- Permission cache diinvalidasi segera setelah perubahan privilege.
- Data sensitif tidak menggunakan cache publik/CDN.
- Serialization hanya mengizinkan tipe yang telah ditinjau.

## Failure Mode

- Cache down: read yang aman jatuh ke database dengan rate/concurrency protection.
- Recompute gagal: simpan stale value jika aman, tandai degraded, dan retry terbatas.
- Reverb down: UI menampilkan reconnecting dan fallback polling terkontrol.
- Metric collector down: status menjadi unknown dan alert dikirim melalui jalur terpisah.
- Event terlambat/terbalik: terapkan hanya version yang lebih baru.

## Test Wajib

- update no-op tidak mengubah version dan tidak memicu invalidation/broadcast;
- perubahan satu Project hanya menginvalidasi scope terkait;
- perubahan Payment memperbarui Dashboard Finance dan Client yang benar;
- burst event menghasilkan satu recompute agregat melalui debounce;
- dua cache miss paralel tidak menyebabkan stampede;
- event setelah rollback tidak mengubah cache;
- Dashboard Klien tidak menerima cache/event Client lain;
- browser tidak melakukan polling saat WebSocket sehat;
- heartbeat yang sama tidak menghasilkan broadcast berulang;
- status health berubah menjadi unknown ketika heartbeat kedaluwarsa.

## Cache Record Contract

Setiap cache material minimal memiliki metadata konseptual:

```json
{
  "schema_version": 1,
  "source_version": 42,
  "generated_at": "2026-08-01T10:00:00Z",
  "expires_at": "2026-08-01T10:15:00Z",
  "scope": "client:uuid",
  "payload": {}
}
```

`schema_version` mencegah aplikasi baru membaca format cache lama. `source_version` mencegah event terlambat mengganti nilai baru.

## Invalidation Algorithm

```text
on DomainEvent after commit:
  validate event schema and version
  load dependency map for event type
  for each affected scope:
    atomically bump namespace/entity version
    enqueue unique/debounced projection job if aggregate is materialized
  broadcast CacheProjectionUpdated only after projection succeeds
```

Jika hanya invalidasi dilakukan tanpa projection, broadcast event entity dapat membuat browser mengambil snapshot baru. Consumer wajib idempotent.

## Projection State

Projection/agregat dapat menyimpan:

- projection name dan scope;
- source/event version terakhir;
- status `READY`, `BUILDING`, `STALE`, atau `FAILED`;
- started_at/completed_at;
- generated_at;
- failure count dan error code aman;
- payload/cache key aktif.

Status projection adalah status teknis dan bukan enum bisnis.

## Consistency Level

| Data | Tingkat konsistensi |
|---|---|
| Authorization/ownership | strong; selalu verifikasi sumber kebenaran |
| Payment/Invoice balance | strong untuk write dan final decision |
| Workflow transition | strong untuk state/transisi |
| Entity detail read | read-through/cache dengan version check |
| Dashboard KPI | eventual dengan freshness indicator |
| Telemetry health | eventual/time-window dengan `UNKNOWN` jika stale |

Dashboard selalu menampilkan `generated_at`/freshness. Eventual consistency tidak boleh disamarkan sebagai data real-time tanpa indikator.

## Dashboard Metric Catalog

| Domain | Metric | Type | Refresh source |
|---|---|---|---|
| HTTP | rate, error, p95/p99 | counter/histogram | request telemetry |
| DB | connections, slow query, locks | gauge/counter | collector/driver |
| Redis | memory, eviction, hit ratio | gauge/counter | collector |
| Queue | depth, oldest age, failed | gauge/counter | Queue events/collector |
| Reverb | connections, messages, disconnect | gauge/counter | Reverb telemetry |
| Cache | hit/miss, invalidation, recompute | counter/histogram | cache events |
| Scheduler | last success, missed | state/counter | scheduler event/heartbeat |
| Storage | usage, upload failure | gauge/counter | storage collector/event |
| Backup | freshness, restore drill | state/gauge | backup event/collector |
| Security | auth rejection, rate limit, anomaly | counter/state | security event |

## Heartbeat Policy

| Check class | Contoh | Pola |
|---|---|---|
| Critical dependency | database, Redis | interval pendek server-side |
| Worker | Queue, scheduler, Reverb | heartbeat dan event lifecycle |
| Capacity | disk/storage growth | interval menengah |
| Recovery | backup/restore proof | interval panjang berbasis jadwal |

Nilai interval ditentukan dari SLO dan biaya. Browser count tidak mengalikan jumlah check.

## Freshness dan Staleness

- `fresh_until`: data dianggap terkini.
- `stale_until`: data boleh disajikan dengan label stale sambil refresh.
- setelah `stale_until`: jangan tampilkan sebagai healthy; gunakan unknown/error.
- Perubahan status penting dapat bypass debounce.
- Nilai identik dapat memperbarui heartbeat timestamp internal tanpa broadcast payload ke browser.

## Stampede Protection

1. request melihat cache miss/stale;
2. satu owner memperoleh atomic lock;
3. owner menghitung projection;
4. request lain serve stale jika aman atau menunggu singkat;
5. owner menyimpan value/version lalu melepas lock;
6. failure tidak menghapus stale value yang masih dalam safety window.

Lock key, TTL, owner, wait limit, dan failure metric wajib tersedia.

## Dashboard Authorization

- Dashboard Sistem utama hanya untuk Super Admin.
- Direktur/Manager hanya menerima panel yang secara eksplisit diizinkan.
- Metric tidak memuat query text/data Client mentah jika tidak diperlukan.
- Link drill-down ke log/resource tetap melewati Permission dan scope.
- Channel Reverb health menggunakan private authorization.
- Export telemetry mengikuti classification dan retention.

## Reconciliation

Secara terjadwal dan setelah incident:

- hitung ulang projection dari database sumber;
- bandingkan nilai cache/materialized aggregate;
- catat mismatch dan scope;
- perbaiki atomik dengan version baru;
- telusuri event hilang/duplikat/out-of-order;
- tambah test atau control.

Reconciliation server-side bukan refresh browser dan tidak membroadcast bila hasil identik.

## Operational Runbook

### Hit Ratio Turun

1. identifikasi key/scope dan release;
2. cek invalidation terlalu luas atau TTL terlalu pendek;
3. cek schema/version churn;
4. verifikasi memory eviction;
5. perbaiki dependency map tanpa melakukan global flush rutin.

### Projection Tertinggal

1. cek Queue age/failed job;
2. cek debounce/unique lock macet;
3. ukur source version versus projection version;
4. jalankan rebuild scoped;
5. broadcast satu version terbaru setelah sukses.

### Dashboard Tidak Update

1. cek source event dan outbox;
2. cek projection/cache version;
3. cek Queue broadcast dan Reverb;
4. cek authorization channel;
5. lakukan resync snapshot;
6. jangan mengaktifkan polling agresif sebagai perbaikan permanen.

## Definition of Ready

- data source dan consistency level ditentukan;
- dependency map serta scope keamanan tersedia;
- metric freshness dan failure mode ditentukan;
- Reverb channel/event contract tersedia;
- rebuild/reconciliation strategy tersedia.

## Definition of Done

- no-op tidak memicu pekerjaan;
- invalidation tepat scope dan setelah commit;
- stampede/debounce/ordering test lulus;
- snapshot, push, reconnect, dan resync berfungsi;
- Dashboard menampilkan freshness dan unknown state;
- heartbeat server-side tidak menggandakan request browser;
- metric, alert, runbook, dan rebuild command tersedia.

========== D:\docs\engineering\README.md ==========
# Engineering Quality

## Tujuan

Folder ini menjadi sumber acuan lintas modul untuk keamanan, efisiensi teknis, quality gate, observability, dan anggaran waktu PHC System.

Dokumen ini tidak mengubah business process, role, permission, status, workflow, struktur data, kontrak API, atau 40 Development Phases resmi. Jika aturan di folder ini berdampak pada salah satu sumber resmi tersebut, sumber resmi wajib diperbarui dan disetujui terlebih dahulu.

## Urutan Baca

1. `01-security.md`
2. `02-code-efficiency.md`
3. `03-api-gateway-efficiency.md`
4. `04-request-efficiency.md`
5. `05-database-efficiency.md`
6. `06-quality-gates.md`
7. `07-time-and-sla.md`
8. `08-observability.md`
9. `09-implementation-phases.md`
10. `10-concurrency-and-realtime.md`
11. `11-laravel-performance.md`
12. `12-codebase-hygiene.md`
13. `13-event-driven-cache-and-system-dashboard.md`

## Prinsip

- Security by design, least privilege, dan deny by default.
- Ukur sebelum mengoptimalkan.
- Benahi query dan alur data sebelum menambah cache atau infrastruktur.
- Proses berat dijalankan melalui Queue.
- Semua operasi otomatis harus idempotent.
- Perubahan data bersamaan tidak boleh memakai last-write-wins untuk data kritis.
- Pembaruan UI menggunakan server push; polling berkala hanya fallback terkontrol.
- Satu aturan memiliki satu sumber kebenaran.
- Optimasi tidak boleh mengubah hasil business rule.
- Penghapusan file atau kode wajib memiliki bukti tidak digunakan dan jalur pemulihan.
- Cache hanya diinvalidasi/recompute setelah perubahan efektif; tanpa perubahan tidak ada pekerjaan cache.
- Semua target performa diverifikasi dengan metrik p50, p95, dan p99.

## Sumber Resmi Terkait

- Role dan permission: `../03-role-permission.md`
- Database: `../04-database.md` dan `../database/`
- API: `../05-api.md`
- Status: `../07-status.md`
- Development rules: `../12-development-rules.md`
- Roadmap produk: `../13-roadmap.md`

## Definition of Healthy

Sistem dinyatakan sehat apabila:

- tidak ada kerentanan Critical atau High yang belum diterima risikonya;
- authorization lintas Client lulus;
- error rate, latency, queue, database, storage, dan backup terpantau;
- endpoint kritis memenuhi performance budget;
- perubahan lolos quality gate yang berlaku;
- prosedur rollback dan pemulihan telah diuji.

## Hirarki Keputusan

Apabila terdapat perbedaan aturan, gunakan urutan:

1. aturan bisnis, role, status, database, dan API pada dokumen sumber resmi;
2. security dan data integrity;
3. correctness dan auditability;
4. availability dan recoverability;
5. performance dan cost efficiency;
6. kemudahan implementasi.

Optimasi tidak boleh melemahkan security, authorization, workflow, histori, atau ketepatan nilai keuangan.

## Ownership

| Area | Owner minimum | Reviewer tambahan |
|---|---|---|
| Security/identity | Security/Tech Lead | owner module |
| Database/migration | Data/Backend owner | owner workflow/Finance bila terkait |
| Gateway/public API | Backend/Integration owner | Security |
| Cache/realtime | Backend/Platform owner | owner Dashboard/UI |
| Performance | owner module | Platform/Database sesuai bottleneck |
| Quality/release | Release owner | QA dan on-call |
| Cleanup | owner module | reviewer dependency/data |

Nama individu dan escalation path ditetapkan pada project management/runbook, bukan di-hardcode pada dokumen teknis.

## Engineering Decision Record

Keputusan material seperti Octane, gateway terpisah, read replica, cache projection, retention, atau perubahan SLO wajib mencatat:

- konteks dan masalah;
- data baseline;
- opsi yang dipertimbangkan;
- keputusan dan alasan;
- risiko/tradeoff;
- security/data impact;
- rollout, metric keberhasilan, dan rollback;
- tanggal review ulang.

## Review Cycle

- Review per phase untuk rule yang digunakan phase tersebut.
- Review per release untuk performance budget, risk, dan gate.
- Review berkala untuk dependency, capacity, SLO, backup, serta retention.
- Review setelah incident untuk menambah kontrol/test/runbook.
- Nilai threshold dapat berubah berdasarkan baseline, tetapi perubahan wajib terdokumentasi.

========== D:\docs\ui\dashboard.md ==========
# UI - Dashboard

## Tujuan

Dashboard adalah halaman pertama setelah login dan menggunakan route `/dashboard`.

Dashboard memiliki tiga mode:

1. **Dashboard Progres Operasional** untuk seluruh staf internal selain Super Admin.
2. **Dashboard Administrasi Sistem** khusus Super Admin.
3. **Dashboard Klien** sebagai portal read-only khusus role Klien.

Dashboard menggunakan komponen dan API yang kompatibel dengan Filament 5, PHP 8.4.23, dan Laravel 13.8.0. Kode atau pola implementasi dari Filament, PHP, atau Laravel versi lama tidak boleh digunakan.

Referensi:

- `03-role-permission.md`
- `05-api.md`
- `06-routing.md`
- `07-status.md`
- `08-notification.md`
- `database/workflows.md`

---

# Dashboard Progres Operasional

## Pengguna

Tampilan yang sama digunakan oleh:

- Direktur
- Manager Operasional
- Marketing
- Finance
- Admin
- Entry
- SPV Entry
- Pendamping Auditor
- Auditor
- Admin Perusahaan

Dashboard ini menampilkan kondisi seluruh Client dan Project secara organisasi, bukan hanya Assignment pengguna. Seluruh staf internal boleh membuka detail Client dan Project tunggalnya. Data keuangan sensitif, Nominal Mitra, Invoice Mitra, kredensial, dan catatan internal tetap mengikuti permission masing-masing.

Super Admin tidak menggunakan tampilan ini sebagai beranda.

## Header

Header mengikuti struktur visual referensi:

- Judul: **PHC Halal Progress Dashboard**
- Subjudul: **Pantau progres entry, pendampingan audit, auditor, dan penerbitan sertifikat dalam satu tampilan**
- tanggal pembaruan data terakhir
- filter periode, Jenis Pengurusan, Jenis Paket, tipe Client, PIC, dan status

Filter hanya mengubah agregat dan daftar drill-down. Filter tidak mengubah data Project.

## KPI Baris Pertama

| KPI | Definisi |
|---|---|
| Total Klien | Jumlah Client unik pada scope filter |
| Proses Entry | Project dengan Progress Entry di atas 0% dan di bawah 100% |
| Menunggu Audit | Project pada tahap menunggu atau mempersiapkan audit |
| Sertifikat Terbit | Project dengan Status Auditor `HALAL_CERTIFICATE_ISSUED` |

## KPI Baris Kedua

| KPI | Definisi |
|---|---|
| Audit 7 Hari | Audit terjadwal dari hari ini sampai tujuh hari ke depan |
| Proses Revisi | Project yang sedang revisi Entry, perbaikan pendampingan, ketidaksesuaian, atau bukti perbaikan |
| Perlu Follow Up | Deadline mendekat/terlewati atau status sedang menunggu dokumen, jadwal, maupun bukti dari pihak lain |
| Kritis > 7 Hari | Project belum selesai dan tidak mengalami pembaruan progress lebih dari tujuh hari kalender |

Klik KPI membuka daftar Client yang membentuk angka tersebut. ID yang ditampilkan adalah **ID Klien**, bukan ID Project.

## Ringkasan Tahap

Tabel ringkas menggunakan kolom:

1. Tahap
2. Jumlah
3. Keterangan

Tahap agregat:

- Belum/Proses Entry
- Menunggu/Persiapan Audit
- Audit/Revisi
- Sidang Fatwa/BPJPH
- Sertifikat Terbit

Satu Project hanya dihitung pada satu tahap, yaitu tahap terjauh yang sudah dicapai:

1. Sertifikat Terbit jika status Auditor 100%.
2. Sidang Fatwa/BPJPH jika Progress Auditor 82%–95%.
3. Audit/Revisi jika Progress Pendamping minimal 75% atau Progress Auditor 10%–75%.
4. Menunggu/Persiapan Audit jika Progress Pendamping 15%–55%.
5. Belum/Proses Entry untuk kondisi lainnya.

## Panduan Cepat

Panel **Panduan Cepat** berisi:

1. Marketing membuat Lead dan mengubahnya menjadi Deal; sistem otomatis membuat Client, ID Klien, dan satu Project.
2. Entry memperbarui Status Entry; persentase mengikuti status secara otomatis.
3. Pendamping Auditor memperbarui Status Pendamping, jadwal audit, dan catatan.
4. Auditor memperbarui Status Auditor; Admin Perusahaan memperbarui milestone pasca-audit yang menjadi tanggung jawabnya.
5. Manajemen memantau Dashboard; data merah atau Kritis wajib segera ditindaklanjuti.

## Visualisasi

Dashboard menampilkan:

- bar chart **Distribusi Tahap Sertifikasi**
- donut chart **Kondisi Pembaruan Data**

Kondisi pembaruan dibagi menjadi:

- **Terkini**: pembaruan terakhir maksimal tujuh hari
- **Perlu Follow Up**: deadline atau status memerlukan tindak lanjut
- **Kritis**: tidak ada pembaruan lebih dari tujuh hari dan Project belum selesai
- **Selesai**: sertifikat telah terbit atau Project telah selesai

Klik batang, bagian donut, atau legenda membuka daftar Client yang sesuai. Nilai chart dan KPI harus berasal dari query agregat yang sama agar tidak berbeda.

## Daftar Prioritas

Di bawah chart ditampilkan daftar ringkas Project Kritis dan Perlu Follow Up:

- ID Klien
- Nama Client
- Tahap
- Status Entry
- Status Pendamping
- Status Auditor
- pembaruan terakhir
- PIC
- deadline
- aksi **Buka Detail**

Dashboard tidak menyediakan Bulk Action, Create, atau Delete.

---

# Dropdown Progress Manual

## Lokasi

Tiga dropdown ditampilkan:

- pada detail Client internal, tab **Workflow**
- pada drawer detail dari KPI/chart Dashboard
- pada detail Tugas apabila pengguna memiliki permission perubahan

Dropdown yang tidak boleh diubah oleh pengguna ditampilkan sebagai badge/read-only. Action yang tidak berizin tidak dirender. Request langsung tanpa izin diarahkan ke `/dashboard` untuk web atau diperlakukan sebagai resource tidak tersedia untuk API sesuai `05-api.md`; pengguna tidak melihat halaman 403.

## Aturan

- Pengguna memilih **status**, bukan mengetik persentase.
- Persentase bersifat read-only dan diturunkan dari mapping resmi di `07-status.md`.
- Request API tidak menerima `progress_percent`.
- Perubahan boleh dilakukan manual selama sesuai pemilik jalur dan permission.
- Perubahan mundur atau penurunan progress wajib meminta catatan alasan dan konfirmasi.
- Setiap perubahan menyimpan status sebelum/sesudah, aktor, waktu, catatan, dan metadata sumber.
- Perubahan menulis `workflow_histories`, Activity Log, waktu pembaruan terakhir, dan memperbarui cache Dashboard.
- Status final yang memiliki prasyarat bisnis tetap divalidasi server; dropdown tidak boleh melewati prasyarat sertifikat atau workflow.

## Pemilik Perubahan

| Jalur | Pengubah Utama | Pengubah Tambahan |
|---|---|---|
| Entry | Entry yang ditugaskan | SPV Entry untuk review/koreksi |
| Pendamping | Pendamping Auditor yang ditugaskan | Tidak ada |
| Auditor | Auditor yang ditugaskan | Admin Perusahaan hanya untuk milestone pasca-audit |
| Seluruh jalur | — | Super Admin dapat override dengan alasan wajib |

Milestone pasca-audit milik Admin Perusahaan:

- Menunggu Sidang Fatwa
- Sidang Fatwa Selesai
- Menunggu Penerbitan BPJPH
- Sertifikat Halal Terbit

Role Direktur, Manager Operasional, Marketing, Finance, dan Admin hanya membaca ketiga status kecuali mendapat permission eksplisit tambahan.

## Tampilan Nilai

Setiap jalur menampilkan:

- label status
- persentase otomatis
- progress bar
- waktu pembaruan terakhir
- nama pengubah terakhir
- catatan terakhir
- tombol histori

---

# Dashboard Administrasi Sistem

Dashboard khusus Super Admin berfokus pada kesehatan dan administrasi sistem:

- jumlah User aktif/nonaktif
- Role dan permission
- queue, failed job, dan scheduler
- storage dan backup terakhir
- application health
- Activity Log terbaru
- versi runtime: PHP 8.4.23, Laravel 13.8.0, Filament 5.x
- shortcut User Management dan Settings

Pembaruan Dashboard Administrasi Sistem menggunakan pola berikut:

- satu snapshot awal ketika halaman dibuka;
- perubahan metric/status didorong oleh server melalui Laravel Reverb;
- browser tidak melakukan polling health endpoint secara terus-menerus;
- health collector dan heartbeat berjalan server-side;
- hasil heartbeat yang tidak berubah tidak dibroadcast ulang;
- heartbeat yang terlambat menghasilkan status **Tidak Diketahui**;
- cache Dashboard hanya diinvalidasi atau dihitung ulang apabila dependency berubah.

Monitoring tambahan mencakup HTTP latency/error, database, Redis/cache, Queue, scheduler, Reverb, storage, backup, security event, dan versi release.

Referensi:

- `../engineering/08-observability.md`
- `../engineering/10-concurrency-and-realtime.md`
- `../engineering/13-event-driven-cache-and-system-dashboard.md`

Super Admin tetap dapat membuka laporan atau halaman Client untuk melihat dashboard operasional dan melakukan override, tetapi beranda `/dashboard` miliknya bukan Dashboard Progres Operasional.

---

# Dashboard Klien

Role Klien hanya mengakses `/dashboard`. Semua informasi bersifat read-only dan dibatasi oleh `users.client_id`.

Dashboard Klien menampilkan:

- detail Client
- ID Klien dan Project tunggal tanpa ID Project
- status Project
- Status dan Progress Entry, Pendamping, serta Auditor
- tahap saat ini dan pembaruan terakhir
- dokumen dengan `is_client_visible = true`
- Invoice audience Client dan histori Payment
- Sertifikat
- Timeline dengan `is_client_visible = true`
- notifikasi milik User

Status publik menggunakan label yang sama, tetapi catatan internal, Assignment internal, alasan revisi internal, Nominal Mitra, dan Invoice Partner tidak ditampilkan.

Jika akun belum terhubung ke Client, tampilkan empty state aman tanpa data. Request role Klien tidak boleh menerima `client_id` atau `project_id` sebagai penentu scope.

---

# Loading, Empty, dan Error State

- Gunakan skeleton loader, bukan spinner satu halaman.
- Widget tanpa data menampilkan empty state yang menjelaskan scope filter.
- Kegagalan query menampilkan pesan ringkas dan tombol **Muat Ulang**.
- Data terakhir yang berhasil dimuat boleh ditampilkan dengan penanda bahwa pembaruan gagal.

---

# Responsive dan Aksesibilitas

- Desktop: KPI empat kolom, ringkasan dan panduan dua kolom, chart dua kolom.
- Tablet: dua kolom.
- Mobile: satu kolom dan tabel menjadi card list.
- Warna bukan satu-satunya pembeda status; selalu sertakan label dan angka.
- Chart harus memiliki legenda, tooltip, dan ringkasan tekstual.
- Dropdown dapat dioperasikan dengan keyboard dan menampilkan konfirmasi perubahan mundur.

---

# Business Rule

- Satu Client sama dengan satu Project.
- Dashboard dan seluruh drill-down menggunakan ID Klien sebagai identitas tampilan.
- Seluruh staf internal non–Super Admin melihat dataset progres organisasi yang sama; action tetap mengikuti permission dan Assignment.
- Dashboard tidak menampilkan action yang tidak diizinkan.
- Penyembunyian UI bukan pengganti policy, middleware, dan query scope.
- Dashboard tidak menyediakan Create, Delete, atau Bulk Action.
- Tanggal pembaruan progress berasal dari histori transisi terbaru, bukan dari perubahan profil Client.
- Query agregat harus menghindari penghitungan ganda akibat Invoice pasangan Mitra atau banyak Assignment.

---

# Future Enhancement

- real-time refresh
- saved filter
- export dashboard sesuai permission
- SLA trend
- comparison period
- dashboard builder setelah struktur utama stabil

========== D:\docs\ui\invoice.md ==========
# UI Detail - Invoice pada Modul Pembayaran

## Tujuan

Dokumen ini menjelaskan tab dan subroute **Invoice** di dalam modul Pembayaran pada PHC System.

Halaman ini digunakan untuk membuat, melihat, menerbitkan, dan mengelola seluruh Invoice Project.

Invoice selalu berhubungan dengan satu Project.

Invoice bukan modul atau menu sidebar terpisah. Dokumen ini hanya menjelaskan detail UI Invoice; shell halaman, navigasi utama, dan pengalaman modul dijelaskan pada `ui/pembayaran.md`.

Route:

- Parent: `/payments`
- Daftar Invoice: `/payments/invoices`
- Detail Invoice: `/payments/invoices/{invoiceId}`

Routing dijelaskan pada:

- 06-routing.md

Hak akses dijelaskan pada:

- 03-role-permission.md

Workflow dijelaskan pada:

- workflow/finance.md
- workflow/pembayaran.md

---

# Referensi

Dokumen terkait

- 03-role-permission.md
- 04-database.md
- 06-routing.md
- 07-status.md

Workflow

- workflow/finance.md
- workflow/pembayaran.md

Database

- database/invoices.md
- database/payments.md

---

# Tujuan Halaman

Halaman Invoice digunakan untuk:

- melihat daftar Invoice
- memeriksa Invoice yang dibuat otomatis
- menerbitkan Invoice
- mencetak Invoice
- melihat pembayaran
- memonitor status pembayaran

Halaman ini tidak digunakan untuk verifikasi pembayaran.

---

# Hak Akses

Role yang dapat mengakses:

- Finance
- Super Admin

Read Only:

- Direktur
- Manager Operasional
- Marketing
- Admin Perusahaan

Role Klien tidak mengakses subroute Invoice; data Invoice miliknya ditampilkan melalui `/dashboard`.

---

# Struktur Halaman

Halaman terdiri dari:

1. Header
2. Toolbar
3. Filter
4. Invoice Table
5. Drawer Detail
6. Form Invoice

---

# Header

Menampilkan:

- Judul Halaman
- Total Invoice

---

# Toolbar

Berisi:

- Search
- Filter
- Export
- Refresh

---

# Filter

Filter yang tersedia:

- Status
- Jenis Invoice
- Audience Invoice
- Tipe Klien
- Mitra
- Periode
- Project
- Client
- Jatuh Tempo

---

# Search

Pencarian berdasarkan:

- Nomor Invoice
- ID Klien
- Nama Perusahaan
- Nama PIC

---

# Invoice Table

Kolom utama:

- Nomor Invoice
- Project
- Client
- Tipe Klien
- Audience
- Jenis Invoice
- Total Tagihan
- Total Dibayar
- Sisa Tagihan
- Due Date
- Status
- Action

---

# Action

Setiap baris memiliki aksi:

- Lihat
- Cetak PDF
- Edit
- Publish
- Batalkan

Action mengikuti status Invoice.

---

# Drawer Detail

Drawer terdiri dari beberapa tab.

---

## Tab Ringkasan

Menampilkan:

- Nomor Invoice
- Project
- Client
- Tipe Klien
- Audience Invoice
- Mitra, untuk audience Mitra
- Billing Group
- Jenis Invoice
- Nominal
- Status

---

## Tab Pembayaran

Menampilkan:

- Histori Payment
- Total Dibayar
- Sisa Tagihan
- Status Verifikasi

Tombol:

- Lihat Pembayaran

---

## Tab Timeline

Menampilkan:

- Invoice Dibuat
- Invoice Publish
- Pembayaran Masuk
- Invoice Lunas

---

## Tab Activity

Menampilkan Audit Trail terkait Invoice.

---

# Form Invoice

Minimal terdiri dari:

## Informasi Project

- Project
- Client

---

## Informasi Invoice

- Jenis Invoice
- Audience Invoice
- Mitra, jika audience Mitra
- Nominal
- Discount, hanya untuk Client Langsung jika diizinkan
- Tanggal Terbit
- Jatuh Tempo

---

## Catatan

- Keterangan

---

# Status Badge

Menggunakan label badge sesuai:

- Draft
- Diterbitkan
- Sebagian
- Lunas
- Dibatalkan

Referensi status terdapat pada:

07-status.md

---

# Empty State

Belum ada Invoice.

---

# Loading State

Gunakan Skeleton Table.

Drawer menggunakan Skeleton Detail.

---

# Error State

Tampilkan:

- pesan kesalahan
- tombol Muat Ulang

---

# Responsive

Desktop

Table + Drawer.

Tablet

Drawer Full Width.

Mobile

Card List.

---

# UX Guideline

Invoice dibuka menggunakan Drawer.

Nomor Invoice selalu terlihat.

Status menggunakan Badge.

Nominal menggunakan format mata uang.

Invoice yang telah Published tidak dapat diedit.

Halaman tidak menyediakan Create, Delete, atau Bulk Action. Invoice dibuat otomatis oleh workflow; Finance menggunakan context action untuk memeriksa dan menerbitkan.

Untuk penagihan komersial Client Mitra, tampilkan Invoice Client dan Invoice Mitra sebagai pasangan dalam satu billing group. Field Discount disembunyikan dan nilainya selalu nol. Invoice Negara tidak dipasangkan.

---

# Business Rule

Invoice dibuat dari Project.

Nomor Invoice dibuat otomatis.

Invoice Published tidak dapat diubah.

Invoice Paid tidak dapat dibatalkan.

Status Invoice dihitung dari Payment yang telah diverifikasi.

---

# Future Enhancement

Mendukung:

- PDF Preview
- Email Invoice
- WhatsApp Invoice
- Digital Signature
- Tax
- Credit Note
- Multi Currency
- Payment Gateway

---

# Hubungan Dokumen

Workflow

- workflow/finance.md
- workflow/pembayaran.md

Database

- database/invoices.md
- database/payments.md

UI

- ui/klien.md
- ui/pembayaran.md

========== D:\docs\ui\klien.md ==========
# UI - Klien

## Tujuan

Dokumen ini menjelaskan halaman **Klien** pada PHC System.

Halaman Klien merupakan pusat operasional Project tunggal setelah Lead berhasil dikonversi.

Semua aktivitas operasional dilakukan dari halaman ini tanpa berpindah ke halaman detail terpisah.

Halaman ini menggunakan pola:

Table → Drawer → Action

Dokumen ini hanya menjelaskan perilaku antarmuka (UI) dan pengalaman pengguna (UX).

Routing dijelaskan pada:

- 06-routing.md

Hak akses dijelaskan pada:

- 03-role-permission.md

Workflow dijelaskan pada:

- workflow/*

---

# Referensi

Dokumen terkait

- 01-business.md
- 02-workflow.md
- 03-role-permission.md
- 06-routing.md
- 07-status.md
- 09-ui-ux.md

Workflow

- workflow/admin.md
- workflow/entry.md
- workflow/spv-entry.md
- workflow/audit.md
- workflow/sertifikat.md
- workflow/pembayaran.md

---

# Tujuan Halaman

Halaman Klien digunakan untuk:

- melihat seluruh Project
- menjalankan workflow
- melihat status Project
- mengelola dokumen
- mengelola pembayaran
- melihat aktivitas
- melihat timeline
- melihat assignment

Halaman ini merupakan pusat pekerjaan seluruh divisi operasional.

Halaman ini khusus role internal. Role Klien melihat data miliknya melalui `/dashboard`.

---

# Hak Akses

Role yang dapat mengakses:

- Super Admin
- Marketing
- Finance
- Admin
- Entry
- SPV Entry
- Pendamping Auditor
- Auditor
- Admin Perusahaan
- Direktur
- Manager Operasional

Data yang ditampilkan mengikuti Role dan Assignment.

Seluruh staf internal dapat melihat detail Client beserta Project tunggalnya. Action tetap mengikuti Role, Permission, dan Assignment.

Role Klien tidak dapat mengakses `/clients`, `/projects`, atau halaman ini.

---

# Struktur Halaman

Halaman terdiri dari:

1. Header
2. Toolbar
3. Filter
4. Project Table
5. Drawer Detail
6. Timeline
7. Activity
8. Workflow Panel

---

# Header

Menampilkan:

- Judul Halaman
- Total Project
- Tombol Refresh

---

# Toolbar

Berisi:

- Search
- Filter
- Export
- Refresh

---

# Filter

Filter yang tersedia:

- Status Project
- Tipe Klien
- Mitra
- Workflow
- Marketing
- Admin
- Entry
- Auditor
- Finance
- Kota
- Tanggal
- Jenis Pengurusan
- Jenis Paket

Filter dapat dikombinasikan.

---

# Project Table

Kolom utama:

- ID Klien
- Nama Perusahaan
- Tipe Klien
- Mitra (jika ada)
- PIC
- Jenis Pengurusan
- Jenis Paket
- Status
- Workflow
- Assigned To
- Deadline
- Updated At
- Action

Kolom tambahan dapat diaktifkan sesuai kebutuhan.

---

# Search

Pencarian berdasarkan:

- ID Klien
- Nama Perusahaan
- Nama PIC
- Nomor Sertifikat
- Nomor Invoice

---

# Sorting

Mendukung:

- ID Klien
- Nama Perusahaan
- Deadline
- Status
- Tanggal Dibuat
- Terakhir Diubah

---

# Drawer Detail

Klik satu Project membuka Drawer.

Drawer terdiri dari beberapa tab.

---

## Tab Ringkasan

Menampilkan:

- ID Klien
- Informasi Project tunggal
- Informasi Client
- Tipe Klien: Langsung atau Mitra
- Mitra, jika Tipe Klien = Mitra
- Nominal Client
- Nominal Mitra, jika Tipe Klien = Mitra
- PIC
- Status
- Assignment

Keterangan Tipe Klien:

- **Langsung** berarti Client menghubungi PHC tanpa perantara.
- **Mitra** berarti Client masuk melalui Mitra/perantara.

Keterangan ini hanya menjelaskan jalur akuisisi dan skema komersial. Seluruh workflow pada kedua tipe tetap dikerjakan oleh PHC.

---

## Tab Workflow

Menampilkan tiga tracker utama:

| Tracker | Tampilan |
|---|---|
| Status Entry | Dropdown bagi Entry/SPV Entry berwenang; selain itu badge read-only |
| Progress Entry | Persentase otomatis dari Status Entry |
| Status Pendamping | Dropdown bagi Pendamping Auditor berwenang; selain itu badge read-only |
| Progress Pendamping | Persentase otomatis dari Status Pendamping |
| Status Auditor | Dropdown bagi Auditor atau Admin Perusahaan pada rentang kewenangannya; selain itu badge read-only |
| Progress Auditor | Persentase otomatis dari Status Auditor |
| Nama Auditor | Diisi oleh Auditor saat review audit |
| Asal LPH | Dipilih oleh Auditor dari daftar LPH resmi |

Setiap tracker juga menampilkan pengubah terakhir, waktu pembaruan, catatan terakhir, progress bar, dan tombol histori. Mapping status dan persentase mengikuti `07-status.md`.

Perubahan status bersifat manual melalui dropdown, tetapi persentase tidak dapat diketik. Perubahan mundur meminta konfirmasi serta alasan. Action yang tidak berizin tidak dirender.

Stepper proses keseluruhan tetap menampilkan:

Marketing

↓

Finance

↓

Admin Perusahaan

↓

Entry

↓

SPV Entry

↓

Audit

↓

Invoice Negara

↓

Certificate

↓

Pelunasan

↓

Finished

Workflow menggunakan Stepper.

---

## Tab Dokumen

Menampilkan:

- Daftar Dokumen
- Status
- Upload
- Download
- Preview
- Version

Action mengikuti hak akses.

---

## Tab Pembayaran

Menampilkan:

- Daftar Invoice
- Audience Invoice: Client atau Mitra
- Pasangan Invoice Mitra dalam satu billing group
- Status
- Nominal
- Sisa Tagihan
- Due Date
- Histori Payment
- Bukti Transfer
- Status Verifikasi

Action:

- Lihat
- Cetak
- Bayar
- Verifikasi
- Upload
- Tolak

Untuk penagihan komersial Client Mitra, tampilkan dua kartu atau baris Invoice yang dikelompokkan sebagai satu transaksi:

- Invoice Client — Nominal Client
- Invoice Mitra — Nominal Mitra

Jangan menampilkan field diskon pada skema Mitra. Ringkasan transaksi tidak menjumlahkan kedua Invoice sebagai dua transaksi.

Invoice Negara ditampilkan sendiri dan tidak memiliki pasangan Invoice Mitra.

---

## Tab Timeline

Menampilkan seluruh aktivitas Project berdasarkan waktu.

Contoh:

Lead Deal

↓

Invoice Aktivasi

↓

Dokumen Upload

↓

Entry

↓

Audit

↓

Invoice Negara

↓

Certificate

↓

Finished

---

## Tab Activity Log

Menampilkan Audit Trail.

Informasi:

- User
- Action
- Waktu
- Modul

---

## Tab Assignment

Menampilkan:

- Marketing
- Finance
- Admin
- Entry
- SPV
- Auditor

Super Admin dapat mengganti Assignment.

---

## Tab Sertifikat

Menampilkan:

- Nomor Sertifikat
- File Sertifikat
- Upload
- Download
- Tanggal Terbit

---

# Quick Action

Action yang muncul mengikuti kondisi Project.

Contoh:

Admin Perusahaan

- Upload Dokumen
- Upload Sertifikat

Entry

- Input SIHALAL

SPV

- Approve

Finance

- Verifikasi Payment

Audit

- Jadwalkan Audit

Manager Operasional

- Lihat Laporan

Super Admin

- Buat Akun

Aksi **Buat Akun** hanya muncul apabila Client belum memiliki akun login. Tidak ada form manual; sistem membuat User Role Klien, relasi `client_id`, dan email `{user}@primahalalcendekia.com` secara otomatis.

---

# Empty State

Belum ada Project.

---

# Loading State

Gunakan Skeleton Table.

Drawer menggunakan Skeleton Detail.

---

# Error State

Tampilkan:

- pesan kesalahan
- tombol Muat Ulang

---

# Responsive

Desktop

Table + Drawer.

Tablet

Drawer Full Width.

Mobile

Card List.

Drawer menjadi halaman penuh.

---

# UX Guideline

Project tidak membuka halaman baru.

Gunakan Drawer.

Semua informasi utama berada dalam satu workspace.

Status menggunakan Badge.

Workflow menggunakan Stepper.

Action utama selalu berada di kanan atas Drawer.

---

# Business Rule

Setiap Client memiliki tepat satu Project dan satu Drawer workspace.

ID Klien dibuat otomatis saat Lead menjadi Deal dan menjadi identitas utama pada tabel serta Drawer. ID Project tidak ditampilkan.

Action mengikuti:

- Role
- Status
- Assignment

Workflow tidak dapat dilompati.

Invoice Negara hanya muncul setelah Workflow Operasional selesai.

Pelunasan hanya muncul setelah Sertifikat tersedia.

Halaman tidak menyediakan Bulk Action atau Delete. Create manual hanya tersedia pada menu Leads. Aksi **Buat Akun** adalah context action khusus Super Admin, bukan Create generik.

Tipe Klien dan Partner terkunci setelah salah satu Invoice diterbitkan.

Nominal Mitra hanya ditampilkan pada detail internal dan tidak dikirim ke portal Klien.

---

# Future Enhancement

Mendukung:

- Split View
- Multi Drawer
- Live Collaboration
- Internal Comment
- Mention User
- AI Summary
- AI Recommendation
- Workflow Automation
- Timeline Filter
- Keyboard Shortcut

---

# Hubungan Dokumen

Workflow

- workflow/*

Role

- 03-role-permission.md

Status

- 07-status.md

UI

- ui/dashboard.md
- ui/invoice.md
- ui/pembayaran.md

========== D:\docs\ui\laporan.md ==========
# UI - Laporan

## Tujuan

Dokumen ini menjelaskan halaman **Laporan (Reports & Analytics)** pada PHC System.

Halaman ini digunakan untuk melihat data analitik, KPI, statistik, dan laporan operasional dari seluruh proses bisnis.

Halaman ini tidak digunakan untuk melakukan perubahan data.

Semua informasi berasal dari data Project, Invoice, Payment, Workflow, dan Activity Log.

Dokumen ini hanya menjelaskan antarmuka (UI) dan pengalaman pengguna (UX).

Routing dijelaskan pada:

- 06-routing.md

Hak akses dijelaskan pada:

- 03-role-permission.md

---

# Referensi

Dokumen terkait

- 01-business.md
- 02-workflow.md
- 03-role-permission.md
- 04-database.md
- 06-routing.md

Database

- database/projects.md
- database/invoices.md
- database/payments.md
- database/logs.md

---

# Tujuan Halaman

Halaman Laporan digunakan untuk:

- melihat KPI
- memonitor performa operasional
- melihat statistik bisnis
- melihat statistik keuangan
- melihat performa tim
- melakukan ekspor laporan

Halaman ini tidak digunakan untuk menjalankan workflow.

---

# Hak Akses

Role yang dapat mengakses:

- Manager Operasional
- Direktur
- Super Admin

Role operasional tidak memiliki akses penuh.

---

# Struktur Halaman

Halaman terdiri dari:

1. Header
2. Global Filter
3. KPI Cards
4. Charts
5. Report Table
6. Export Panel

---

# Header

Menampilkan:

- Judul Halaman
- Periode Aktif
- Tombol Export

---

# Global Filter

Filter berlaku untuk seluruh widget.

Filter meliputi:

- Periode
- Marketing
- Admin
- Auditor
- Jenis Pengurusan
- Jenis Paket
- Tipe Klien
- Mitra
- Kota
- Status Project

---

# KPI Cards

Menampilkan ringkasan:

- Total Lead
- Total Client
- Total Project
- Project Aktif
- Project Selesai
- Project Terlambat
- Invoice Aktif
- Invoice Lunas
- Outstanding Payment
- Sertifikat Terbit

Klik KPI membuka detail laporan terkait.

---

# Dashboard Chart

## Dashboard Progres Operasional

Dataset ini juga digunakan oleh `/dashboard` untuk seluruh staf internal selain Super Admin:

- KPI operasional sesuai `ui/dashboard.md`
- distribusi tahap sertifikasi
- kondisi pembaruan data
- Status/Progress Entry
- Status/Progress Pendamping
- Status/Progress Auditor
- Nama Auditor
- Asal LPH
- daftar Kritis dan Perlu Follow Up

Agregat menghitung Project/Client unik. Pasangan Invoice Mitra, banyak Assignment, dan banyak dokumen tidak boleh menggandakan jumlah transaksi atau Client.

Chart Dashboard dan laporan drill-down harus menggunakan definisi filter serta query dasar yang sama.

## Lead Conversion

Menampilkan:

- Lead
- Deal
- Conversion Rate

Visualisasi:

- Funnel
- Bar Chart

---

## Project Status

Menampilkan distribusi seluruh Status Project:

- Menunggu Aktivasi
- Aktif
- Operasional
- Menunggu Invoice Negara
- Menunggu Sertifikat
- Sertifikat Terbit
- Menunggu Pelunasan
- Selesai
- Dibatalkan

Visualisasi:

- Donut Chart

---

## Workflow Performance

Menampilkan jumlah Project pada setiap tahapan workflow.

Visualisasi:

- Horizontal Bar Chart

---

## Revenue

Menampilkan:

- Nilai Invoice
- Pembayaran
- Outstanding

Visualisasi:

- Line Chart
- Area Chart

---

## Payment Status

Menampilkan:

- Menunggu Verifikasi
- Terverifikasi
- Ditolak

Visualisasi:

- Pie Chart

---

## Certificate

Menampilkan:

- Sudah Terbit
- Belum Terbit

Visualisasi:

- Progress Chart

---

# Report Table

Tabel dapat berubah sesuai laporan yang dipilih.

Kolom umum:

- ID Klien
- Client
- Workflow
- Status
- PIC
- Marketing
- Nilai Invoice
- Total Payment
- Deadline

---

# Detail Report

Klik salah satu baris membuka Drawer.

Drawer menampilkan:

- Ringkasan Project
- Timeline
- Workflow
- Invoice
- Payment

---

# Export

Mendukung:

- Excel
- CSV
- PDF

Export mengikuti filter yang aktif.

---

# Empty State

Belum ada data.

---

# Loading State

Gunakan Skeleton untuk:

- KPI
- Chart
- Table

---

# Error State

Tampilkan:

- pesan kesalahan
- tombol Muat Ulang

---

# Responsive

Desktop

Semua widget ditampilkan.

Tablet

Chart menjadi satu kolom.

Mobile

KPI menjadi Card Scroll.

Chart ditampilkan vertikal.

---

# UX Guideline

Gunakan warna yang konsisten.

Semua chart dapat diklik.

Filter berlaku global.

Perubahan filter memperbarui seluruh widget secara bersamaan.

---

# Business Rule

Laporan hanya menampilkan data yang telah tersimpan.

Tidak boleh mengubah data operasional.

Perhitungan KPI dilakukan oleh backend.

Export menggunakan data hasil filter.

Jumlah transaksi dihitung dengan `COUNT(DISTINCT project_id)`, bukan jumlah Invoice.

Untuk Client Mitra:

- Invoice Client dan Invoice Mitra ditampilkan sebagai dua dokumen dalam satu transaction group.
- Nilai Client dan Nilai Mitra dilaporkan pada kolom terpisah.
- Keduanya tidak dijumlahkan sebagai dua transaksi.
- Selisih dapat dihitung dari Nominal Client dikurangi Nominal Mitra dan bukan dari discount.

---

# Future Enhancement

Mendukung:

- Dashboard Personal
- Saved Filter
- Scheduled Report
- Email Report
- Drill Down Analytics
- AI Insight
- Forecast Revenue
- SLA Dashboard
- Productivity Dashboard
- Real-time Dashboard

---

# Hubungan Dokumen

Database

- database/projects.md
- database/invoices.md
- database/payments.md

Workflow

- workflow/*

UI

- ui/dashboard.md
- ui/klien.md

========== D:\docs\ui\leads.md ==========
# UI - Leads

## Tujuan

Dokumen ini menjelaskan halaman **Lead Management** pada PHC System.

Halaman Lead digunakan oleh tim Marketing untuk mengelola calon pelanggan sebelum menjadi Client dan Project.

Lead merupakan titik awal seluruh proses bisnis.

Perubahan status Lead menjadi **Deal** akan membuat Client dan Project secara otomatis.

Dokumen ini hanya menjelaskan antarmuka (UI) dan pengalaman pengguna (UX).

Routing dijelaskan pada:

- 06-routing.md

Hak akses dijelaskan pada:

- 03-role-permission.md

Workflow dijelaskan pada:

- workflow/marketing.md

---

# Referensi

Dokumen terkait

- 01-business.md
- 03-role-permission.md
- 06-routing.md
- 07-status.md

Workflow

- workflow/marketing.md

---

# Tujuan Halaman

Halaman Lead digunakan untuk:

- melihat daftar Lead
- membuat Lead baru
- memperbarui informasi Lead
- mengubah status Lead
- mengonversi Lead menjadi Project

Halaman ini tidak digunakan untuk operasional Project.

---

# Hak Akses

Role yang dapat mengakses:

- Marketing
- Super Admin

Read Only:

- Direktur
- Manager Operasional

---

# Struktur Halaman

Halaman terdiri dari:

1. Header
2. Toolbar
3. Filter
4. Data Table
5. Pagination
6. Drawer Detail
7. Form Lead

---

# Header

Menampilkan:

- Judul Halaman
- Jumlah Lead
- Tombol Tambah Lead

---

# Toolbar

Berisi:

- Search
- Filter
- Export
- Refresh

---

# Filter

Filter yang tersedia:

- Status
- Marketing
- Tanggal
- Sumber Lead
- Kota

Filter dapat digunakan bersamaan.

---

# Data Table

Kolom yang ditampilkan:

- Lead ID
- Nama Perusahaan
- PIC
- Nomor HP
- Email
- Kota
- Sumber Lead
- Marketing
- Status
- Created At
- Action

---

# Action

Setiap baris memiliki aksi:

- Lihat
- Edit
- Ubah Status
- Deal
- Batal

Action mengikuti hak akses pengguna.

---

# Drawer Detail

Drawer menampilkan:

## Informasi Lead

- Nama Perusahaan
- PIC
- Kontak
- Alamat
- Catatan

## Aktivitas

- Riwayat perubahan
- Riwayat komunikasi

## Timeline

- Dibuat
- Follow Up
- Deal
- Batal

---

# Form Lead

Minimal terdiri dari:

## Informasi Perusahaan

- Nama Perusahaan
- Bentuk Usaha
- Bidang Usaha
- Tipe Klien: Langsung atau Mitra
- Pilih Mitra yang tersedia atau isi data Mitra baru, jika Tipe Klien = Mitra

Helper text wajib ditampilkan:

- **Langsung** — Client menghubungi PHC tanpa perantara.
- **Mitra** — Client dibawa atau dihubungkan ke PHC oleh Mitra/perantara.

Form harus menjelaskan bahwa kedua tipe tetap diproses sepenuhnya oleh PHC; pilihan ini bukan pilihan siapa yang mengerjakan sertifikasi.

## Kontak

- Nama PIC
- Nomor HP
- Email

## Lokasi

- Alamat
- Kota
- Provinsi

## Informasi Marketing

- Marketing
- Sumber Lead
- Jenis Pengurusan: Halal, HACCP, ISO 22000, atau ISO 45001
- Jenis Paket: Reguler atau Kilat
- Nominal Client
- Nominal Mitra, jika Tipe Klien = Mitra
- Catatan

---

# Search

Pencarian berdasarkan:

- Nama Perusahaan
- PIC
- Nomor HP
- Email

---

# Sorting

Mendukung:

- Nama Perusahaan
- Tanggal Dibuat
- Status
- Marketing

---

# Empty State

Apabila belum ada Lead.

Tampilkan:

Belum ada Lead.

Tambahkan Lead pertama Anda.

---

# Loading State

Gunakan Skeleton Table.

---

# Error State

Tampilkan:

- pesan kesalahan
- tombol Muat Ulang

---

# Responsive

Desktop

Tabel penuh.

Tablet

Tabel dengan kolom prioritas.

Mobile

Card List.

Detail dibuka menggunakan Drawer penuh.

---

# UX Guideline

Form dibagi menjadi beberapa section.

Field wajib diberi indikator.

Status menggunakan Badge.

Action utama menggunakan warna primer.

Konfirmasi diperlukan sebelum mengubah status menjadi:

- Deal
- Batal

---

# Business Rule

Lead hanya memiliki satu status aktif.

Status Deal:

- membuat Client
- membuat ID Klien otomatis
- membuat satu Project
- mengirim notifikasi ke Finance

Status Batal:

- menghentikan proses Lead

Lead yang telah Deal tidak dapat diedit. Koreksi data dilakukan pada Klien atau Project oleh role yang berwenang.

Leads merupakan satu-satunya menu operasional yang menyediakan tombol Create. Bulk Action dan Delete tidak tersedia.

---

# Validasi

Nama Perusahaan wajib diisi.

PIC wajib tersedia.

Nomor HP wajib valid.

Marketing wajib dipilih.

Status wajib tersedia.

Untuk Tipe Mitra, Partner existing atau data Partner baru, Nominal Client, dan Nominal Mitra wajib tersedia. Field Discount tidak ditampilkan.

---

# Future Enhancement

Mendukung:

- Import Excel
- Integrasi CRM
- WhatsApp Follow Up
- Reminder Follow Up
- Lead Scoring
- Attachment
- Riwayat Komunikasi
- AI Lead Qualification

---

# Hubungan Dokumen

Workflow

- workflow/marketing.md

Role

- 03-role-permission.md

Status

- 07-status.md

UI

- ui/dashboard.md
- ui/klien.md

========== D:\docs\ui\pembayaran.md ==========
# UI - Pembayaran (Invoice & Payment)

## Tujuan

Dokumen ini menjelaskan modul tunggal **Pembayaran (Payment)** pada PHC System.

Modul ini digunakan untuk membuat serta mengelola Invoice, kemudian mencatat, memverifikasi, dan memonitor transaksi pembayarannya.

Setiap Payment selalu terkait dengan satu Invoice.

Dokumen ini hanya menjelaskan antarmuka (UI) dan pengalaman pengguna (UX).

Routing dijelaskan pada:

- 06-routing.md

Hak akses dijelaskan pada:

- 03-role-permission.md

Workflow dijelaskan pada:

- workflow/finance.md
- workflow/pembayaran.md

---

# Referensi

Dokumen terkait

- 03-role-permission.md
- 04-database.md
- 06-routing.md
- 07-status.md

Workflow

- workflow/finance.md
- workflow/pembayaran.md

Database

- database/payments.md
- database/invoices.md

---

# Tujuan Halaman

Halaman Pembayaran digunakan untuk:

- melihat, membuat, dan menerbitkan Invoice
- memonitor status serta nilai Invoice
- melihat daftar pembayaran
- mengunggah bukti pembayaran
- memverifikasi pembayaran
- menolak pembayaran
- melihat histori pembayaran
- memonitor pembayaran yang menunggu verifikasi

Invoice bukan halaman atau modul navigasi terpisah; Invoice tersedia sebagai tab dan subroute di dalam halaman Pembayaran.

---

# Hak Akses

Role yang dapat mengakses:

- Finance
- Super Admin

Hak akses:

Finance

- Membuat dan menerbitkan Invoice
- Mengelola termin
- Upload Payment
- Verifikasi
- Reject

Direktur dan Manager Operasional

- View Only

Super Admin

- Full Access

Marketing dan Admin Perusahaan

- View Only pada tab Invoice

Role Klien tidak mengakses halaman ini; ringkasan Invoice dan Payment miliknya ditampilkan melalui `/dashboard`.

---

# Struktur Halaman

Halaman terdiri dari:

1. Header
2. Tab Invoice
3. Tab Transaksi Payment
4. Toolbar
5. Filter
6. Invoice Table atau Payment Table sesuai tab aktif
7. Drawer Detail
8. Form Invoice atau Verification Panel sesuai konteks

---

# Navigasi Tab

Modul menggunakan dua tab:

- Invoice — `/payments/invoices`
- Transaksi Payment — `/payments/transactions`

Perpindahan tab tidak berpindah modul dan menu sidebar Pembayaran tetap aktif.

---

# Header

Menampilkan:

- Judul Halaman
- Total Invoice
- Total Outstanding
- Total Payment
- Total Pending
- Total Verified

---

# Toolbar

Berisi:

- Search
- Filter
- Refresh
- Export

Modul tidak menampilkan Create, Delete, atau Bulk Action. Invoice dibuat otomatis oleh workflow.

---

# Filter

Filter yang tersedia:

- Status
- Audience Invoice
- Tipe Klien
- Mitra
- Metode Pembayaran
- Finance
- Periode
- Project
- Client

---

# Search

Pencarian berdasarkan:

- Nomor Payment
- Nomor Invoice
- ID Klien
- Nama Perusahaan
- Nomor Referensi

---

# Payment Table

Kolom utama:

- Payment ID
- Invoice
- Project
- Client
- Nominal
- Metode
- Payment Date
- Status
- Verified By
- Action

---

# Action

Setiap baris memiliki aksi:

- Lihat
- Verifikasi
- Tolak
- Download Bukti

Action mengikuti Status.

---

# Drawer Detail

Drawer terdiri dari beberapa tab.

---

## Tab Ringkasan

Menampilkan:

- Payment ID
- Invoice
- Project
- Client
- Nominal
- Metode Pembayaran
- Nomor Referensi
- Status

---

## Tab Bukti Pembayaran

Menampilkan:

- Preview Bukti
- Download
- Zoom

Mendukung:

- PDF
- JPG
- PNG

---

## Tab Verifikasi

Menampilkan:

- Status
- Verifier
- Waktu Verifikasi
- Catatan

Action:

- Verify
- Reject

---

## Tab Timeline

Menampilkan:

- Payment Dibuat
- Bukti Diunggah
- Diverifikasi
- Ditolak

---

## Tab Activity

Menampilkan seluruh Audit Trail Payment.

---

# Form Payment

Minimal terdiri dari:

## Informasi Invoice

- Invoice
- Project

---

## Informasi Pembayaran

- Nominal
- Metode
- Nomor Referensi
- Tanggal Pembayaran

---

## Bukti Pembayaran

- Upload File

---

## Catatan

- Notes

---

# Verification Panel

Ketika status Pending.

Finance dapat:

- Verify
- Reject

Verifikasi memerlukan:

- Catatan (opsional)
- Konfirmasi

---

# Status Badge

Menggunakan label Badge:

- Menunggu Verifikasi
- Terverifikasi
- Ditolak

Referensi:

07-status.md

---

# Empty State

Belum ada Payment.

---

# Loading State

Gunakan Skeleton Table.

Drawer menggunakan Skeleton Detail.

---

# Error State

Tampilkan:

- pesan kesalahan
- tombol Muat Ulang

---

# Responsive

Desktop

Table + Drawer.

Tablet

Drawer Full Width.

Mobile

Card List.

---

# UX Guideline

Preview bukti pembayaran harus tersedia tanpa mengunduh file.

Status menggunakan Badge.

Nominal menggunakan format mata uang.

Verifikasi dilakukan dari Drawer.

Konfirmasi diperlukan sebelum Verify atau Reject.

---

# Business Rule

Payment harus memiliki Invoice.

Payment Pending belum dihitung sebagai pelunasan.

Payment Verified akan memperbarui status Invoice.

Payment Rejected tidak dihitung.

Payment yang telah Verified tidak dapat diubah.

Payment tetap direkonsiliasi per Invoice. Pada Client Mitra, dua Invoice ditampilkan dalam satu transaction group Project dan tidak menambah hitungan transaksi bisnis.

---

# Future Enhancement

Mendukung:

- QRIS
- Payment Gateway
- Virtual Account
- Auto Verification
- OCR Bukti Transfer
- Rekonsiliasi Bank
- Multi Currency
- Refund

---

# Hubungan Dokumen

Workflow

- workflow/finance.md
- workflow/pembayaran.md

Database

- database/payments.md
- database/invoices.md

UI

- ui/invoice.md
- ui/klien.md

========== D:\docs\ui\settings.md ==========
# UI - Settings

## Tujuan

Dokumen ini menjelaskan halaman **Settings** pada PHC System.

Halaman Settings digunakan untuk mengelola konfigurasi sistem, master data, pengguna, role, dan preferensi aplikasi.

Halaman ini hanya dapat diakses oleh pengguna yang memiliki hak administrasi.

Dokumen ini hanya menjelaskan antarmuka (UI) dan pengalaman pengguna (UX).

Routing dijelaskan pada:

- 06-routing.md

Hak akses dijelaskan pada:

- 03-role-permission.md

---

# Referensi

Dokumen terkait

- 03-role-permission.md
- 04-database.md
- 06-routing.md
- 08-notification.md
- 10-design-system.md

Database

- database/users.md
- database/documents.md

---

# Tujuan Halaman

Halaman Settings digunakan untuk:

- mengelola pengguna
- mengelola role
- mengelola permission
- mengelola master data
- mengatur notifikasi
- mengatur preferensi sistem
- melihat informasi aplikasi

Halaman ini tidak digunakan untuk operasional Project.

---

# Hak Akses

Role yang dapat mengakses:

- Super Admin

Role lain tidak memiliki akses ke halaman Settings.

---

# Struktur Halaman

Halaman terdiri dari:

1. Sidebar Menu
2. Header
3. Content Area
4. Action Bar

---

# Sidebar Menu

Menu utama:

- User Management
- Role Management
- Permission
- Workflow Configuration
- Document Type
- Notification
- Master Data
- System Preference
- Audit Log
- About

Sidebar tetap terlihat pada Desktop.

Pada Mobile menggunakan Drawer.

---

# Header

Menampilkan:

- Nama Menu
- Breadcrumb
- Tombol Simpan
- Tombol Refresh

---

# User Management

Digunakan untuk:

- melihat User
- mengelola akun internal
- mengubah User
- mengaktifkan User
- menonaktifkan User
- reset password

Akun login Klien tidak dibuat melalui form User Management. Super Admin menggunakan tombol **Buat Akun** pada detail Client. Sistem mengisi seluruh data dan membuat email `{user}@primahalalcendekia.com` secara otomatis.

## Kolom

- Nama
- Email
- Role
- Status
- Last Login

---

# Role Management

Digunakan untuk:

- membuat Role
- mengubah Role
- menghapus Role
- mengatur Permission

---

# Permission

Menampilkan daftar seluruh Permission.

Permission dikelompokkan berdasarkan modul.

Contoh:

- Dashboard
- Lead
- Client
- Invoice
- Payment
- Workflow
- Report
- Setting

---

# Workflow Configuration

Digunakan untuk:

- melihat workflow
- mengatur assignment default
- mengatur SLA
- mengaktifkan workflow tertentu

Perubahan workflow harus melalui Super Admin.

---

# Document Type

Mengelola master dokumen.

Contoh:

- NIB
- KTP.M
- KTP.P
- DD
- SO
- PM
- BAHAN
- MENU
- SH.A
- SH.D
- SH.T
- SLHS

Setiap Document Type dapat menerima lebih dari satu file upload per Project apabila diperlukan.

Dokumen ini digunakan oleh seluruh Project.

---

# Notification

Pengaturan:

- Email
- WhatsApp
- In App Notification

Super Admin dapat:

- mengaktifkan
- menonaktifkan
- mengatur template

---

# Master Data

Berisi:

- Kota
- Provinsi
- Jenis Pengurusan
- Jenis Paket
- LPH
- Bidang Usaha
- Sumber Lead
- Metode Pembayaran

Master Data digunakan oleh seluruh modul.

Master Partner ditampilkan sebagai data terpisah untuk Client bertipe Mitra dan menyimpan kode, nama, PIC, serta kontak Partner. Record Partner dibuat otomatis melalui proses Lead Deal; Settings hanya menyediakan view dan update sesuai permission tanpa Create atau Delete.

---

# System Preference

Konfigurasi umum:

- Nama Aplikasi
- Logo
- Timezone
- Bahasa
- Format Tanggal
- Format Nomor

---

# Audit Log

Menampilkan:

- User
- Modul
- Aktivitas
- Waktu
- IP Address

Audit Log hanya dapat dibaca.

---

# About

Menampilkan:

- Nama Sistem
- Versi
- Build Number
- Environment
- Release Date

---

# Search

Mendukung pencarian pada:

- User
- Role
- Master Data

---

# Empty State

Belum ada data.

---

# Loading State

Gunakan Skeleton Table.

---

# Error State

Tampilkan:

- pesan kesalahan
- tombol Muat Ulang

---

# Responsive

Desktop

Sidebar tetap terlihat.

Tablet

Sidebar Collapse.

Mobile

Sidebar menjadi Drawer.

---

# UX Guideline

Perubahan konfigurasi harus memiliki konfirmasi.

Perubahan penting menggunakan dialog konfirmasi.

Gunakan Tab untuk memisahkan setiap modul.

Master Data menggunakan Table + Drawer.

---

# Business Rule

Role menentukan hak akses pengguna.

Permission mengikuti Role.

Master Data digunakan oleh seluruh modul.

Perubahan konfigurasi dicatat pada Audit Log.

Workflow hanya dapat diubah oleh Super Admin.

---

# Future Enhancement

Mendukung:

- Theme Configuration
- Branding
- API Key Management
- Webhook
- Backup & Restore
- SSO
- LDAP
- OAuth
- Feature Flag
- System Health Dashboard

---

# Hubungan Dokumen

Role

- 03-role-permission.md

Database

- database/users.md
- database/documents.md
- database/logs.md

Notification

- 08-notification.md

Design

- 10-design-system.md

========== D:\docs\ui\tugas.md ==========
# UI - Tugas

## Tujuan

Dokumen ini menjelaskan halaman dan navigation menu **Tugas** pada PHC System.

Setiap jenis tugas memiliki navigation menu sendiri. Tugas yang selesai tidak hilang dari daftar; statusnya berubah menjadi **Selesai**.

Daftar tugas dibangun secara otomatis berdasarkan:

- Assignment
- Workflow
- Status Project
- Role pengguna

Dokumen ini hanya menjelaskan antarmuka (UI) dan pengalaman pengguna (UX).

Routing dijelaskan pada:

- 06-routing.md

Hak akses dijelaskan pada:

- 03-role-permission.md

---

# Referensi

Dokumen terkait

- 03-role-permission.md
- 06-routing.md
- 07-status.md

Workflow

- workflow/admin.md
- workflow/entry.md
- workflow/spv-entry.md
- workflow/audit.md
- workflow/sertifikat.md
- workflow/pembayaran.md

UI

- ui/dashboard.md
- ui/klien.md

---

# Tujuan Halaman

Halaman Tugas digunakan untuk:

- melihat pekerjaan dengan status Belum, Proses, dan Selesai
- memprioritaskan pekerjaan
- membuka Project terkait
- memonitor deadline
- membantu pengguna menyelesaikan workflow

Halaman ini bukan daftar seluruh Project dan bukan halaman Create manual.

---

# Hak Akses

Menu tugas wajib tersedia sesuai jenis pekerjaan untuk:

- Admin Perusahaan
- Finance
- Entry
- SPV Entry
- Auditor
- Pendamping Auditor

Super Admin, Manager Operasional, dan Admin dapat mengakses sesuai permission monitoring dan operasional.

Data yang ditampilkan mengikuti:

- Role
- Assignment
- Status Workflow

Pengguna melihat tugas sesuai role, assignment, dan jenis menu yang dibuka. Tugas selesai tetap tampil sebagai histori kerja.

---

# Struktur Halaman

Halaman setiap jenis tugas terdiri dari:

1. Header
2. Ringkasan
3. Filter
4. Task Table
5. Drawer Detail

---

# Header

Menampilkan:

- Judul jenis tugas
- Jumlah Tugas Belum
- Jumlah Tugas Proses
- Jumlah Tugas Selesai

Navigation menu setiap jenis tugas menampilkan badge angka berisi jumlah tugas yang belum berstatus **Selesai**. Badge diperbarui ketika tugas dibuat, mulai dikerjakan, atau diselesaikan.

---

# Navigation Menu Tugas

Menu tugas dipisah berdasarkan jenis pekerjaan.

Daftar default:

| Menu | `task_type` | Role Utama |
|---|---|---|
| Upload Dokumen | `DOCUMENT_UPLOAD` | Admin Perusahaan |
| Input Akun SIHALAL | `SIHALAL_CREDENTIAL_ENTRY` | Admin Perusahaan |
| Entry SIHALAL | `SIHALAL_ENTRY` | Entry |
| Review Entry | `SPV_ENTRY_REVIEW` | SPV Entry |
| Jadwal Audit | `AUDIT_SCHEDULING` | Pendamping Auditor |
| Pendampingan Audit | `AUDIT_ASSISTANCE` | Pendamping Auditor |
| Review Auditor | `AUDITOR_REVIEW` | Auditor |
| Invoice Negara | `GOVERNMENT_INVOICE` | Admin Perusahaan |
| Upload Sertifikat | `CERTIFICATE_UPLOAD` | Admin Perusahaan |
| Pembayaran | `PAYMENT_FOLLOW_UP` | Finance |

Menu tidak dihapus ketika tidak ada tugas aktif. Apabila tidak ada data, tampilkan empty state pada menu tersebut.

---

# Ringkasan

Widget:

- Total Tugas
- Belum
- Proses
- Selesai
- Terlambat

---

# Filter

Filter yang tersedia:

- Status
- Timestamp Masuk
- ID Klien
- Penanggung Jawab

---

# Search

Pencarian berdasarkan:

- ID Klien
- Nama Perusahaan
- Nama Klien
- Nama Tugas
- Penanggung Jawab

---

# Task Table

Kolom wajib dan urutannya:

1. No.
2. Timestamp Masuk
3. ID Klien
4. Nama Klien
5. Tugas
6. Penanggung Jawab
7. Status
8. Action

Kolom di atas adalah format default untuk seluruh navigation menu tugas.

`Timestamp Masuk` adalah waktu tugas memasuki antrean role atau User terkait.

Kolom **Tugas** menampilkan nama pekerjaan yang harus dilakukan, misalnya Upload Dokumen, Input Akun SIHALAL, Entry SIHALAL, Review Entry, Jadwal Audit, Review Auditor, Invoice Negara, Upload Sertifikat, atau Pembayaran.

Kolom **Penanggung Jawab** menampilkan PIC untuk role pemilik tugas tersebut.

Aturan Penanggung Jawab:

- Jika status **Belum**, tampilkan **Belum Ditentukan** apabila belum ada User yang menekan tombol **Kerjakan**.
- Saat User menekan tombol **Kerjakan**, User tersebut menjadi Penanggung Jawab tugas dan PIC aktif untuk role tersebut pada Project.
- Satu Klien/Project hanya boleh memiliki satu PIC aktif untuk setiap role.
- PIC role ditentukan saat mengerjakan tugas, bukan ditentukan semua sejak awal Project.

Daftar seluruh PIC lintas role tetap dapat dilihat di detail/drawer, minimal:

- Klien
- Entry
- Admin Perusahaan
- Finance
- Auditor
- Pendamping Auditor
- SPV Entry
- Admin dan role terkait lain sesuai Assignment

Setiap PIC menampilkan nama dan role. Jika role belum pernah mengerjakan tugas pada Project tersebut, tampilkan status **Belum Ditentukan**.

---

# Prioritas

Menggunakan Badge:

- Low
- Medium
- High
- Critical

---

# Status

Menggunakan label Badge:

- Belum
- Proses
- Selesai

Referensi status:

07-status.md

---

# Action

Setiap tugas memiliki aksi:

- Kerjakan
- Lihat Detail

Tombol **Kerjakan**:

- muncul ketika status tugas **Belum** atau **Proses** sesuai permission;
- pada status **Belum**, menetapkan User sebagai Penanggung Jawab dan mengubah status menjadi **Proses**;
- pada status **Proses**, membuka form kerja sesuai jenis tugas;
- tidak muncul sebagai aksi edit pada status **Selesai**; gunakan **Lihat Detail** read-only.

---

# Drawer Detail

Drawer terdiri dari:

## Informasi Tugas

- Nama Tugas
- Timestamp Masuk
- Workflow
- ID Klien
- Client
- Prioritas
- Penanggung Jawab tugas
- Seluruh PIC yang terlibat

---

## Instruksi

Menampilkan:

- deskripsi pekerjaan
- langkah yang harus dilakukan
- dokumen yang diperlukan

---

## Timeline

Menampilkan:

- dibuat
- mulai dikerjakan
- revisi
- selesai

---

## Activity

Audit Trail terkait tugas.

---

## Quick Action

Contoh:

Admin

- Upload Dokumen

Entry

- Input SIHALAL

SPV

- Approve

Finance

- Verify Payment

Audit

- Jadwalkan Audit

---

# Empty State

Tidak ada tugas pada menu ini.

Pesan:

"Belum ada tugas untuk jenis pekerjaan ini."

---

# Loading State

Gunakan Skeleton Table.

---

# Error State

Tampilkan:

- pesan kesalahan
- tombol Muat Ulang

---

# Responsive

Desktop

Table + Drawer.

Tablet

Drawer Full Width.

Mobile

Card List.

---

# UX Guideline

Urutan default:

1. Belum
2. Proses
3. Selesai
4. Timestamp Masuk terlama

Deadline yang telah lewat menggunakan indikator warna apabila tersedia.

Quick Action harus dapat dijalankan langsung dari Drawer.

Pengguna tidak perlu mencari Project secara manual.

---

# Business Rule

Tugas dibuat otomatis berdasarkan perubahan workflow dan `task_type`.

Tugas selesai apabila langkah workflow selesai.

Menyelesaikan tugas dapat membuat tugas baru untuk role berikutnya, tetapi tugas lama tetap tersimpan dan tetap tampil dengan status **Selesai**.

Tugas yang telah selesai tidak dapat diedit.

Penanggung Jawab tugas ditentukan ketika User mulai mengerjakan tugas. Assignment/PIC role pada Project dibuat atau diperbarui dari aksi tersebut.

Satu Klien memiliki satu Project, sehingga pencarian dan tampilan tugas menggunakan ID Klien. ID Project tidak ditampilkan.

Halaman Tugas tidak menyediakan:

- Bulk Action
- Create
- Delete

Pengguna hanya menjalankan context action yang diizinkan oleh workflow, seperti Kerjakan, Submit, Approve, Revisi, Verifikasi, atau Selesai.

---

# Future Enhancement

Mendukung:

- Kanban View
- Calendar View
- Drag & Drop Priority
- Reminder
- SLA Countdown
- Estimasi Durasi
- AI Prioritization

---

# Hubungan Dokumen

Workflow

- workflow/*

Role

- 03-role-permission.md

Status

- 07-status.md

UI

- ui/dashboard.md
- ui/klien.md

========== D:\docs\workflow\admin.md ==========
# Workflow - Admin Perusahaan

## Tujuan

Dokumen ini menjelaskan proses kerja Admin Perusahaan pada PHC System.

Admin Perusahaan bertanggung jawab memastikan seluruh dokumen persyaratan Project telah lengkap sebelum proses Entry SIHALAL dimulai.

Workflow ini dimulai setelah pembayaran aktivasi diverifikasi dan Project berstatus Aktif.

---

# Referensi

Dokumen terkait:

- 01-business.md
- 02-workflow.md
- 03-role-permission.md
- 07-status.md
- 08-notification.md

Database:

- database/projects.md
- database/documents.md

UI:

- ui/klien.md

---

# Aktor

Role utama:

- Admin Perusahaan

Role yang dapat melihat:

- Manager Operasional
- Direktur
- Super Admin

---

# Tujuan Bisnis

Admin Perusahaan bertugas:

- Memastikan Project siap diproses.
- Mengumpulkan dokumen dari klien.
- Mengunggah dokumen ke sistem.
- Memastikan seluruh dokumen wajib tersedia.
- Menginput akun SIHALAL milik klien.
- Menyerahkan Project kepada Entry.

---

# Trigger

Workflow dimulai ketika:

Pembayaran Aktivasi

↓

Diverifikasi Finance

↓

Status Project

Aktif

↓

Admin Perusahaan menerima notifikasi.

---

# Workflow

Project Aktif

↓

Upload Dokumen Wajib

↓

Upload Dokumen Opsional

↓

Input Akun SIHALAL

↓

Validasi Kelengkapan

↓

Dokumen Lengkap

↓

Entry menerima notifikasi

↓

Workflow Admin Perusahaan selesai

---

# Dokumen Wajib

Jenis dokumen wajib berikut harus tersedia sebelum Workflow Entry dapat dimulai.

- NIB
- KTP.M
- KTP.P
- DD
- SO
- PM
- BAHAN
- MENU
- SH.A
- SH.D
- SH.T
- SLHS

Setiap jenis dokumen wajib dapat memiliki lebih dari satu file upload apabila diperlukan.

Daftar dokumen wajib mengikuti kebijakan perusahaan dan dikonfigurasi pada master Document Type.

---

# Dokumen Opsional

Admin Perusahaan dapat menambahkan dokumen lain apabila diperlukan.

Contoh:

- Sertifikat sebelumnya
- Foto tambahan
- Surat pendukung
- Dokumen internal

---

# Akun SIHALAL

Admin Perusahaan menginput informasi akun SIHALAL.

Data yang disimpan.

- Email
- Password

Akses terhadap data ini dibatasi sesuai Role.

---

# Detail Workflow

## 1. Upload Dokumen

Admin Perusahaan mengunggah seluruh dokumen persyaratan.

Task yang dibentuk untuk pekerjaan ini menggunakan `DOCUMENT_UPLOAD`.

Status Modul Dokumen

↓

Proses

---

## 2. Validasi Kelengkapan

Sistem memeriksa apakah seluruh dokumen wajib tersedia.

Apabila masih ada yang kurang.

Status

↓

Proses

Apabila lengkap.

Status

↓

Lengkap

---

## 3. Input Akun SIHALAL

Admin Perusahaan memasukkan akun SIHALAL yang akan digunakan oleh Entry.

Task yang dibentuk untuk pekerjaan ini menggunakan `SIHALAL_CREDENTIAL_ENTRY` dan tampil pada menu **Input Akun SIHALAL**.

---

## 4. Serahkan ke Entry

Apabila seluruh syarat terpenuhi.

Sistem:

- Mengubah Status Modul Dokumen menjadi Lengkap.
- Mengirim notifikasi kepada Entry.
- Membuka Workflow Entry.

---

# Output

Dokumen lengkap.

↓

Akun SIHALAL tersedia.

↓

Entry dapat memulai pekerjaannya.

---

# Business Rule

Project harus berstatus Aktif.

Seluruh dokumen wajib harus tersedia sebelum Workflow Entry dimulai.

Admin Perusahaan tidak dapat melakukan Entry SIHALAL.

Admin Perusahaan tidak dapat melakukan Approval Entry.

Admin Perusahaan tidak dapat melakukan Audit.

---

# Validasi

Seluruh dokumen wajib harus diunggah.

Format file harus sesuai.

Ukuran file mengikuti batas sistem.

Email SIHALAL harus valid.

Password SIHALAL wajib diisi.

---

# Exception

Project belum Aktif.

↓

Tidak dapat upload dokumen.

---

Dokumen wajib belum lengkap.

↓

Workflow tidak dapat diteruskan.

---

File gagal diunggah.

↓

Dokumen tetap berstatus belum lengkap.

---

# Status Modul

Belum Mulai

↓

Proses

↓

Lengkap

atau

↓

Revisi

↓

Proses

↓

Lengkap

Referensi:

07-status.md

---

# Activity Log

Catat aktivitas berikut.

- Upload Dokumen
- Hapus Dokumen
- Ganti Dokumen
- Input Akun SIHALAL
- Dokumen Lengkap

Referensi:

database/logs.md

---

# Notification

Pembayaran Aktivasi Diverifikasi

↓

Admin Perusahaan menerima notifikasi.

---

Dokumen Lengkap

↓

Entry menerima notifikasi.

Referensi:

08-notification.md

---

# KPI

Admin Perusahaan dapat dimonitor berdasarkan:

- Jumlah Project diproses
- Jumlah Dokumen diunggah
- Kelengkapan Dokumen
- Rata-rata waktu kelengkapan dokumen
- Project siap Entry

---

# Hubungan Workflow

Workflow ini menerima hasil dari:

workflow/finance.md

Workflow berikutnya:

workflow/entry.md

Dokumen ini hanya menjelaskan proses input dokumen dan akun SIHALAL oleh Admin Perusahaan.

========== D:\docs\workflow\audit.md ==========
# Workflow - Pendamping Auditor

## Tujuan

Dokumen ini menjelaskan proses kerja Pendamping Auditor pada PHC System.

Pendamping Auditor bertanggung jawab mengoordinasikan proses audit halal, mulai dari penjadwalan audit, penunjukan auditor, pencatatan hasil audit, hingga penyelesaian temuan.

Workflow ini merupakan bagian dari Workflow B dan berjalan paralel dengan Workflow Entry.

---

# Referensi

Dokumen terkait:

- 01-business.md
- 02-workflow.md
- 03-role-permission.md
- 07-status.md
- 08-notification.md

Database:

- database/projects.md
- database/documents.md
- database/logs.md

UI:

- ui/klien.md
- ui/tugas.md

---

# Aktor

Role utama:

- Pendamping Auditor

Role lain yang terlibat:

- Auditor

Role yang dapat melihat:

- Manager Operasional
- Direktur
- Super Admin

---

# Tujuan Bisnis

Pendamping Auditor bertugas:

- Menjadwalkan audit.
- Menentukan auditor.
- Mengelola pelaksanaan audit.
- Mencatat temuan audit.
- Mengunggah dokumen audit.
- Menutup proses audit.
- Memperbarui Status Pendamping secara manual sesuai perkembangan nyata.

---

# Trigger

Workflow dimulai ketika:

Project

↓

Aktif

↓

Pendamping Auditor menerima tugas.

Workflow ini tidak bergantung pada Workflow Entry.

---

# Workflow

Project Aktif

↓

Penjadwalan Audit

↓

Penunjukan Auditor

↓

Audit Lapangan

↓

Input Temuan

↓

Upload Lampiran

↓

Review Auditor

↓

Approve

↓

Workflow Audit selesai

---

# Detail Workflow

## 1. Penjadwalan Audit

Pendamping Auditor menentukan:

- Tanggal audit.
- Lokasi audit.
- Catatan.

Sistem menyimpan jadwal audit sebagai bagian dari Timeline Project.

Pendamping mengubah Status Pendamping menggunakan mapping berikut:

- Belum Diproses — 0%
- Menunggu Jadwal Audit — 15%
- Persiapan Audit — 30%
- Bukti Lapangan Belum Lengkap — 40%
- Jadwal Audit Ditentukan — 55%
- Audit Berlangsung — 75%
- Audit Selesai — 90%
- Menunggu Perbaikan Klien — 95%
- Pendampingan Selesai — 100%

---

## 2. Penunjukan Auditor

Pendamping Auditor memilih auditor yang akan melakukan pemeriksaan.

Setiap Project minimal memiliki satu Auditor.

Apabila diperlukan, Project dapat memiliki lebih dari satu Auditor.

---

## 3. Audit

Audit dilakukan oleh Auditor sesuai jadwal.

PHC System mencatat:

- Tanggal audit.
- Status pelaksanaan.
- Catatan.

Dokumen hasil audit dapat diunggah setelah audit selesai.

---

## 4. Temuan Audit

Pendamping Auditor mencatat hasil audit.

Contoh:

- Ketidaksesuaian dokumen.
- Ketidaksesuaian proses produksi.
- Kekurangan fasilitas.
- Temuan lainnya.

Setiap temuan dapat memiliki status penyelesaian.

---

## 5. Upload Lampiran

Dokumen pendukung dapat diunggah.

Contoh:

- Foto audit.
- Berita acara.
- Form audit.
- Dokumen tambahan.

---

## 6. Review Auditor

Auditor memeriksa hasil audit.

Auditor wajib mengisi:

- Nama Auditor
- Asal LPH

Asal LPH dipilih dari daftar resmi:

- Brawijaya
- Hidayatullah
- Mujahidin
- ESQ
- Baslan
- Walisongo
- Janeeta
- Almahyra

Pilihan:

- Approve
- Revisi

Auditor memperbarui Status Auditor menggunakan mapping berikut:

- Belum Diproses — 0%
- Pemeriksaan Dokumen — 10%
- Menunggu Audit Lapangan — 20%
- Audit Lapangan Selesai — 35%
- Ada Ketidaksesuaian — 45%
- Menunggu Bukti Perbaikan — 55%
- Perbaikan Diterima — 65%
- Laporan Audit Selesai — 75%
- Menunggu Sidang Fatwa — 82%
- Sidang Fatwa Selesai — 90%
- Menunggu Penerbitan BPJPH — 95%
- Sertifikat Halal Terbit — 100%

Auditor yang ditugaskan mengubah status sampai **Laporan Audit Selesai**. Milestone mulai **Menunggu Sidang Fatwa** sampai **Sertifikat Halal Terbit** diubah oleh Admin Perusahaan.

---

## 7. Approve

Apabila audit selesai.

Sistem akan:

- Memvalidasi bahwa Pendamping telah memilih **Pendampingan Selesai**.
- Memvalidasi Nama Auditor dan Asal LPH telah diisi.
- Menyimpan Status Auditor **Laporan Audit Selesai** yang dipilih Auditor saat Approve.
- Menutup Workflow Audit.
- Mengevaluasi apakah Workflow B telah selesai.
- Mengecek apakah Workflow A juga telah selesai.

Apabila Workflow A dan Workflow B telah selesai.

↓

Project masuk ke tahap:

**Invoice Negara**

Seluruh status dipilih manual melalui dropdown oleh role pemilik jalur. Persentase tidak dapat diketik dan selalu mengikuti `07-status.md`. Perubahan mundur meminta alasan dan seluruh transisi dicatat pada histori.

---

# Output

Audit selesai.

↓

Workflow B selesai.

↓

Menunggu sinkronisasi dengan Workflow A.

---

# Business Rule

Audit hanya dapat dilakukan pada Project Aktif.

Pendamping Auditor tidak dapat mengubah hasil Entry.

Auditor hanya dapat:

- Approve
- Revisi
- Mengisi Nama Auditor
- Memilih Asal LPH

Workflow Audit dapat berjalan bersamaan dengan Workflow Entry.

Project tidak dapat menuju tahap berikutnya apabila Workflow Audit belum selesai.

---

# Validasi

Sebelum Approve.

Pastikan:

- Audit telah dilaksanakan.
- Temuan telah dicatat.
- Dokumen pendukung telah tersedia (jika ada).

---

# Revisi

Apabila Auditor memilih Revisi.

Status Pendamping atau Status Auditor sesuai pemilik perbaikan

↓

Revisi

Pendamping Auditor melakukan perbaikan.

↓

Submit ulang.

↓

Review kembali.

---

# Status Progress

Pilihan resmi adalah Status Pendamping dan Status Auditor beserta persentase pada `07-status.md`. Alur di bawah hanya ringkasan lifecycle audit/review, bukan nilai enum atau daftar dropdown:

Belum Dijadwalkan

↓

Terjadwal

↓

Audit Berjalan

↓

Review

↓

Selesai

atau

↓

Revisi

↓

Audit Berjalan

↓

Review

Referensi:

07-status.md

---

# Exception

Auditor belum ditentukan.

↓

Audit tidak dapat dimulai.

---

Audit dibatalkan.

↓

Status kembali ke Proses.

---

Project dibatalkan.

↓

Workflow Audit dihentikan.

---

# Activity Log

Catat aktivitas berikut.

- Membuat jadwal audit.
- Mengubah jadwal.
- Menunjuk Auditor.
- Memulai Audit.
- Menambah Temuan.
- Upload Lampiran.
- Submit Audit.
- Approve.
- Revisi.

Referensi:

database/logs.md

---

# Notification

Project Aktif

↓

Pendamping Auditor menerima notifikasi.

---

Audit Dijadwalkan

↓

Auditor menerima notifikasi.

---

Submit Audit

↓

Auditor menerima notifikasi.

---

Audit Direvisi

↓

Pendamping Auditor menerima notifikasi.

---

Audit Disetujui

↓

Manager Operasional menerima notifikasi.

Referensi:

08-notification.md

---

# KPI

Pendamping Auditor dapat dimonitor berdasarkan:

- Jumlah Audit.
- Audit selesai.
- Audit tertunda.
- Jumlah Revisi.
- Rata-rata waktu Audit.
- Temuan per Project.

Auditor dapat dimonitor berdasarkan:

- Jumlah Audit.
- Jumlah Review.
- Jumlah Approve.
- Jumlah Revisi.
- Rata-rata waktu Review.

---

# Hubungan Workflow

Workflow ini dimulai setelah:

workflow/finance.md

Workflow ini berjalan paralel dengan:

workflow/entry.md

Workflow ini harus selesai bersama:

workflow/spv-entry.md

Sebelum proses berlanjut ke:

workflow/sertifikat.md

Dokumen ini hanya menjelaskan proses Audit.

========== D:\docs\workflow\entry.md ==========
# Workflow - Entry

## Tujuan

Dokumen ini menjelaskan proses kerja Entry pada PHC System.

Entry bertanggung jawab melakukan input seluruh data Project ke sistem SIHALAL berdasarkan dokumen yang telah disiapkan oleh Admin.

Workflow ini dimulai setelah Admin menyatakan dokumen Project lengkap.

---

# Referensi

Dokumen terkait:

- 01-business.md
- 02-workflow.md
- 03-role-permission.md
- 07-status.md
- 08-notification.md

Database:

- database/projects.md
- database/documents.md
- database/logs.md

UI:

- ui/klien.md
- ui/tugas.md

---

# Aktor

Role utama:

- Entry

Role yang dapat melihat:

- SPV Entry
- Manager Operasional
- Direktur
- Super Admin

---

# Tujuan Bisnis

Entry bertugas:

- Memeriksa kelengkapan dokumen.
- Login ke akun SIHALAL.
- Melakukan Entry data.
- Memastikan seluruh data berhasil tersimpan.
- Mengirim hasil Entry kepada SPV untuk direview.

---

# Trigger

Workflow dimulai ketika:

Admin

↓

Dokumen Lengkap

↓

Entry menerima notifikasi.

---

# Workflow

Dokumen Lengkap

↓

Review Dokumen

↓

Login SIHALAL

↓

Entry Data

↓

Verifikasi

↓

Submit

↓

Menunggu Review SPV

---

# Detail Workflow

## 1. Review Dokumen

Entry memastikan dokumen yang tersedia sudah cukup untuk proses Entry.

Apabila terdapat kekurangan.

↓

Koordinasi dengan Admin.

Workflow belum dapat dilanjutkan.

---

## 2. Login SIHALAL

Entry menggunakan akun SIHALAL yang telah disiapkan oleh Admin.

Sistem PHC tidak melakukan autentikasi ke SIHALAL.

PHC hanya mencatat bahwa proses Entry dimulai.

---

## 3. Entry Data

Entry menginput data ke SIHALAL.

Contoh:

- Data perusahaan
- Data produk
- Data bahan
- Data fasilitas
- Data penyelia halal
- Data pendukung lainnya

Seluruh proses dilakukan di luar PHC System.

---

## 4. Verifikasi

Entry memastikan:

- Seluruh data berhasil tersimpan.
- Tidak ada kesalahan input.
- Dokumen telah terunggah ke SIHALAL (jika diperlukan).

---

## 5. Submit

Apabila proses Entry selesai.

Entry memilih:

**Selesai**

Sistem akan:

- Mengubah Status Entry menjadi **Pengajuan ke LPH** (`SUBMITTED_TO_LPH`, 80%).
- Mengirim notifikasi kepada SPV Entry.
- Menutup pekerjaan Entry.

---

# Output

Entry selesai.

↓

Menunggu Review SPV.

---

# Business Rule

Entry hanya dapat dimulai apabila:

- Project berstatus Aktif.
- Dokumen wajib lengkap.

Entry tidak dapat melakukan Approval.

Entry tidak dapat mengubah Status Project.

Entry tidak dapat mengubah hasil Review SPV.

Status Entry diperbarui manual melalui dropdown sesuai perkembangan nyata:

- Belum Dikerjakan — 0%
- Menunggu Dokumen Klien — 10%
- Dokumen Belum Lengkap — 20%
- Pembuatan Akun SiHalal — 35%
- Penyusunan Manual SJPH — 50%
- Input Bahan dan Produk — 65%
- Pengajuan ke LPH — 80%
- Revisi Dokumen — 90%
- Entry Selesai — 100%

Angka progress tidak dapat diketik dan selalu mengikuti `07-status.md`. Entry hanya dapat mengubah Project dengan Assignment aktif. Perubahan mundur wajib memiliki alasan.

---

# Validasi

Sebelum Submit.

Pastikan:

- Seluruh data telah diinput.
- Tidak ada kesalahan yang diketahui.
- Dokumen telah digunakan sesuai kebutuhan.

---

# Revisi

Apabila SPV mengembalikan pekerjaan.

Status Entry

↓

Revisi

Entry melakukan perbaikan.

↓

Submit kembali.

↓

Menunggu Review SPV.

Riwayat revisi tetap disimpan.

---

# Status Progress

Pilihan resmi adalah sembilan Status Entry dan persentase pada `07-status.md`. Alur di bawah hanya ringkasan lifecycle review, bukan nilai enum atau daftar dropdown:

Belum Mulai

↓

Proses

↓

Review

↓

Selesai

atau

↓

Revisi

↓

Proses

↓

Review

Referensi:

07-status.md

---

# Exception

Dokumen belum lengkap.

↓

Entry tidak dapat dimulai.

---

Akun SIHALAL tidak tersedia.

↓

Entry ditunda.

---

Terjadi kendala pada SIHALAL.

↓

Status tetap Proses.

Catatan kendala dapat ditambahkan pada Timeline Project.

---

# Activity Log

Catat aktivitas berikut.

- Memulai Entry.
- Submit Entry.
- Submit Ulang setelah Revisi.
- Menambahkan Catatan.
- Menyelesaikan Entry.

Referensi:

database/logs.md

---

# Notification

Dokumen Lengkap

↓

Entry menerima notifikasi.

---

Submit Entry

↓

SPV Entry menerima notifikasi.

---

Entry Direvisi

↓

Entry menerima notifikasi.

Referensi:

08-notification.md

---

# KPI

Entry dapat dimonitor berdasarkan:

- Jumlah Project dikerjakan.
- Jumlah Project selesai.
- Jumlah Revisi.
- Rata-rata waktu Entry.
- Tingkat keberhasilan Entry.

---

# Hubungan Workflow

Workflow ini menerima hasil dari:

workflow/admin.md

Workflow berikutnya:

workflow/spv-entry.md

Dokumen ini hanya menjelaskan proses Entry.

========== D:\docs\workflow\finance.md ==========
# Workflow - Finance

## Tujuan

Dokumen ini menjelaskan proses kerja Finance dalam PHC System.

Seluruh pengelolaan Invoice dan transaksi Payment pada workflow ini diimplementasikan dalam satu modul Payment.

Finance bertanggung jawab mengelola seluruh transaksi keuangan Project, mulai dari Invoice Aktivasi, verifikasi pembayaran, Invoice Termin, Invoice Negara, hingga pelunasan Project.

Workflow ini dimulai setelah Marketing mengubah Lead menjadi Deal.

---

# Referensi

Dokumen terkait:

- 01-business.md
- 02-workflow.md
- 03-role-permission.md
- 07-status.md
- 08-notification.md

Database:

- database/invoices.md
- database/payments.md
- database/projects.md

UI:

- ui/invoice.md
- ui/pembayaran.md

---

# Aktor

Role utama:

- Finance

Role yang dapat melihat:

- Manager Operasional
- Direktur
- Super Admin

---

# Tujuan Bisnis

Finance bertugas:

- Memeriksa dan menerbitkan Invoice yang dibuat otomatis oleh workflow.
- Memverifikasi pembayaran.
- Mengelola pembayaran termin.
- Mengelola Invoice Negara.
- Memastikan seluruh pembayaran Project selesai.

---

# Trigger

Workflow dimulai ketika:

Lead

↓

Deal

↓

Project dibuat

↓

Finance menerima notifikasi.

---

# Workflow

Lead Deal

↓

Draft Invoice Aktivasi dibuat otomatis

↓

Finance memeriksa dan menerbitkan

↓

Invoice Dikirim

↓

Menunggu Pembayaran

↓

Verifikasi Pembayaran

↓

Project Aktif

↓

Workflow Operasional

↓

Invoice Termin dibuat otomatis (jika diperlukan)

↓

Invoice Negara tersedia dari proses Admin Perusahaan

↓

Verifikasi Pembayaran

↓

Pelunasan

↓

Project Selesai

---

# Detail Workflow

## 1. Memeriksa Invoice Aktivasi

Sistem membuat Invoice pertama secara otomatis ketika Lead menjadi Deal. Finance memeriksa data lalu menerbitkannya.

- Client Langsung menghasilkan satu Invoice Client.
- Client Mitra menghasilkan satu Invoice Client dan satu Invoice Mitra.
- Kedua Invoice Mitra menggunakan Project dan ID Client yang sama serta satu transaction group.
- Billing group Mitra dinyatakan lunas hanya jika Invoice Client dan Invoice Mitra sama-sama Lunas.

Rule pasangan yang sama berlaku untuk Invoice Termin dan Pelunasan. Invoice Negara tidak digandakan karena merupakan dokumen eksternal resmi.

Invoice berisi:

- Penerima Invoice: Client atau Mitra
- Nominal sesuai penerima
- Termin
- Jatuh Tempo
- Catatan

Status Invoice:

Draft

↓

Diterbitkan

---

## 2. Menunggu Pembayaran

Klien melakukan pembayaran.

Status Invoice:

Belum Bayar

atau

Sebagian

---

## 3. Verifikasi Pembayaran

Finance memverifikasi bukti pembayaran.

Apabila valid.

Status Payment

↓

Terverifikasi

Status Project

↓

Aktif

Workflow Admin Perusahaan dimulai.

---

## 4. Mengelola Invoice Termin

Apabila Project menggunakan lebih dari satu termin.

Sistem membuat draft Invoice berikutnya berdasarkan skema pembayaran. Finance memeriksa dan menerbitkannya ketika syarat workflow terpenuhi.

Contoh:

Termin 2

Termin 3

Termin 4

Jumlah Invoice mengikuti konfigurasi Project.

---

## 5. Mengelola Invoice Negara

Setelah Workflow Operasional selesai.

Admin Perusahaan mengunggah Invoice Negara resmi dari BPJPH.

Finance menerima dan mengelola Invoice tersebut untuk proses pembayaran ke BPJPH.

Setelah Invoice Negara diunggah, Status Project berubah menjadi:

Menunggu Sertifikat

---

## 6. Verifikasi Pembayaran Negara

Setelah pembayaran berhasil.

Status Payment berubah menjadi:

Terverifikasi

Status Invoice Negara berubah menjadi:

Lunas

Status Project tetap Menunggu Sertifikat sampai sertifikat diunggah.

---

## 7. Pelunasan

Sistem membuat draft Invoice terakhir apabila masih terdapat sisa pembayaran. Finance memeriksa dan menerbitkannya.

Setelah seluruh Invoice lunas.

Apabila Sertifikat telah terbit, Status Project berubah menjadi:

Selesai

Apabila masih ada Invoice lain yang belum lunas setelah Sertifikat terbit, Status Project menjadi Menunggu Pelunasan.

---

# Output

Invoice dibuat.

↓

Pembayaran diverifikasi.

↓

Project aktif.

↓

Project selesai.

---

# Business Rule

Invoice hanya dapat dibuat apabila Project tersedia.

Invoice Aktivasi wajib dibuat sebelum Workflow Operasional dimulai.

Finance tidak dapat mengubah Workflow.

Finance tidak dapat mengunggah Sertifikat.

Status Project berubah otomatis berdasarkan pembayaran yang telah diverifikasi.

---

# Validasi

Nominal lebih dari nol.

Untuk Client Mitra:

- Nominal Client dan Nominal Mitra wajib tersedia.
- Invoice Client menggunakan Nominal Client.
- Invoice Mitra menggunakan Nominal Mitra.
- `discount_total` wajib nol pada kedua Invoice.
- Pasangan Invoice tidak boleh dihitung sebagai dua transaksi pada KPI.
- Project Mitra baru aktif setelah kedua Invoice Aktivasi pada billing group berstatus Lunas.

Tanggal jatuh tempo wajib diisi.

Jenis Invoice wajib dipilih.

Project wajib tersedia. Status Aktif hanya diwajibkan untuk Invoice setelah Invoice Aktivasi.

---

# Jenis Invoice

PHC System mendukung beberapa jenis Invoice.

- Invoice Aktivasi
- Invoice Termin
- Invoice Negara
- Invoice Pelunasan

Jenis baru dapat ditambahkan apabila diperlukan.

---

# Pembayaran

Satu Invoice dapat memiliki lebih dari satu Payment.

Contoh.

Invoice

↓

Transfer pertama

↓

Transfer kedua

↓

Transfer ketiga

↓

Lunas

---

# Status Invoice

Draft

↓

Diterbitkan

↓

Sebagian

↓

Lunas

atau

↓

Dibatalkan

Referensi:

07-status.md

---

# Status Payment

Menunggu Verifikasi

↓

Terverifikasi

atau

↓

Ditolak

Referensi:

07-status.md

---

# Exception

Nominal tidak sesuai.

↓

Payment ditolak.

---

Invoice telah lunas.

↓

Tidak dapat menerima Payment baru.

---

Invoice dibatalkan.

↓

Tidak dapat diverifikasi.

---

Project dibatalkan.

↓

Sistem tidak menghasilkan Invoice baru.

---

# Activity Log

Catat aktivitas berikut.

- Memeriksa Invoice
- Mengubah Invoice
- Menerbitkan Invoice
- Membatalkan Invoice
- Verifikasi Payment
- Menolak Payment

Referensi:

database/logs.md

---

# Notification

Lead Deal

↓

Finance menerima notifikasi.

---

Invoice diterbitkan

↓

Marketing menerima notifikasi.

---

Pembayaran diverifikasi

↓

Admin Perusahaan menerima notifikasi.

---

Workflow selesai

↓

Finance menerima notifikasi.

Referensi:

08-notification.md

---

# KPI

Finance dapat dimonitor berdasarkan:

- Jumlah Invoice
- Jumlah Payment
- Total Nilai Invoice
- Invoice Lunas
- Invoice Jatuh Tempo
- Outstanding Payment
- Waktu Verifikasi Pembayaran

---

# Hubungan Workflow

Workflow ini menerima hasil dari:

workflow/marketing.md

Workflow ini memicu:

workflow/admin.md

Dokumen ini hanya menjelaskan proses Finance.

========== D:\docs\workflow\marketing.md ==========
# Workflow - Marketing

## Tujuan

Dokumen ini menjelaskan proses kerja Marketing dalam PHC System.

Marketing bertanggung jawab memperoleh calon klien (Lead), melakukan pengelolaan informasi awal, dan mengubah Lead menjadi Project apabila terjadi kesepakatan.

Workflow ini merupakan titik awal seluruh proses sertifikasi halal.

---

# Referensi

Dokumen terkait:

- 01-business.md
- 02-workflow.md
- 03-role-permission.md
- 07-status.md

Database:

- database/clients.md
- database/projects.md

UI:

- ui/leads.md

---

# Aktor

Role utama:

- Marketing

Role yang dapat melihat:

- Manager Operasional
- Direktur
- Super Admin

---

# Tujuan Bisnis

Marketing bertugas:

- Mencatat Lead baru.
- Mengelola informasi calon klien.
- Melakukan pembaruan informasi Lead.
- Mengubah Lead menjadi Deal.
- Membatalkan Lead apabila tidak jadi bekerja sama.

---

# Input

Marketing mengisi informasi berikut.

## Informasi Usaha

- Nama usaha
- Bidang usaha
- Alamat
- Tipe Klien: Langsung atau Mitra
- Pilih Mitra yang sudah ada atau isi identitas Mitra baru, apabila Tipe Klien = Mitra

Definisi pilihan:

- **Langsung**: calon Client menghubungi PHC tanpa perantara.
- **Mitra**: calon Client masuk melalui Mitra/perantara yang membawa atau menghubungkannya kepada PHC.

Pilihan ini hanya menentukan jalur akuisisi dan skema komersial. Pada kedua tipe, seluruh proses sertifikasi tetap dikerjakan oleh PHC.

---

## PIC

- Nama PIC
- Nomor HP
- Email (opsional)

---

## Pengurusan dan Paket

- Jenis Pengurusan
- Jenis Paket
- Nominal Klien
- Nominal Mitra, apabila Tipe Klien = Mitra
- Sistem pembayaran
- Jumlah termin

---

# Workflow

Lead Baru

↓

Input Data

↓

Simpan Draft

↓

Negosiasi

↓

Deal

atau

↓

Batal

---

# Detail Workflow

## 1. Membuat Lead

Status

Draft

Marketing mengisi seluruh data awal.

Output

Lead berhasil dibuat.

---

## 2. Mengubah Lead

Marketing dapat memperbarui informasi Lead selama status masih Draft.

---

## 3. Deal

Apabila calon klien menyetujui penawaran.

Marketing memilih:

Deal

Sistem akan:

- Mengubah Status Lead menjadi Deal.
- Membuat Client.
- Menggunakan Partner yang tersedia atau membuat Partner baru setelah pemeriksaan duplikat.
- Membuat ID Client.
- Membuat Project.
- Membuat satu draft Invoice Aktivasi untuk Client Langsung.
- Membuat dua draft Invoice Aktivasi untuk Client Mitra: Invoice Client dan Invoice Mitra.
- Mengubah Status Project menjadi Menunggu Aktivasi.
- Mengirim Notifikasi kepada Finance.

---

## 4. Batal

Apabila kerja sama tidak terjadi.

Marketing memilih:

Batal

Status Lead menjadi:

Batal

Lead tidak dapat diproses lebih lanjut.

---

# Output

Apabila Draft

↓

Lead tersimpan.

Apabila Deal

↓

Client dibuat.

↓

Project dibuat.

↓

Finance menerima tugas.

Apabila Batal

↓

Workflow selesai.

---

# Business Rule

Lead wajib memiliki:

- Nama usaha
- PIC
- Jenis Pengurusan
- Jenis Paket

Lead yang sudah Deal tidak dapat kembali menjadi Draft.

Lead yang sudah menghasilkan Project tidak dapat dihapus.

Project hanya dibuat satu kali dari satu Lead.

---

# Validasi

Nomor HP harus valid.

Nominal Client lebih dari nol.

Untuk Client Mitra, Nominal Klien dan Nominal Mitra wajib lebih dari nol dan Mitra wajib dipilih.

`discount_total` untuk skema Mitra wajib nol.

Jumlah termin minimal satu.

Nama usaha tidak boleh kosong.

---

# Exception

Data belum lengkap.

↓

Lead tidak dapat disimpan.

---

Lead sudah Deal.

↓

Tidak dapat diedit.

---

Lead sudah memiliki Project.

↓

Tidak dapat dihapus.

---

# Activity Log

Catat aktivitas berikut.

- Membuat Lead.
- Mengubah Lead.
- Deal.
- Batal.

Referensi:

database/logs.md

---

# Notification

Lead Deal

↓

Finance menerima notifikasi.

Referensi:

08-notification.md

---

# KPI

Marketing dapat dimonitor berdasarkan:

- Jumlah Lead.
- Jumlah Deal.
- Jumlah Batal.
- Conversion Rate.
- Nilai pengurusan.
- Total Project yang dihasilkan.

---

# Hubungan Workflow

Workflow ini menghasilkan:

Client

↓

Project

↓

Workflow Finance

Dokumen ini hanya menjelaskan proses Marketing.

Workflow berikutnya dijelaskan pada:

workflow/finance.md

========== D:\docs\workflow\pembayaran.md ==========
# Workflow - Pembayaran

## Tujuan

Dokumen ini menjelaskan proses pembayaran pada PHC System.

Invoice dan transaksi Payment pada alur ini merupakan fitur dalam satu modul Payment, bukan dua modul terpisah.

Workflow pembayaran mengatur seluruh siklus keuangan Project, mulai dari Invoice Aktivasi, pembayaran bertahap (termin), Invoice Negara, hingga pelunasan.

Dokumen ini tidak menjelaskan pekerjaan Finance secara detail. Tanggung jawab Finance dijelaskan pada:

- workflow/finance.md

---

# Referensi

Dokumen terkait

- 01-business.md
- 02-workflow.md
- 05-api.md
- 07-status.md

Database

- database/invoices.md
- database/payments.md
- database/projects.md

UI

- ui/invoice.md
- ui/pembayaran.md

---

# Tujuan Bisnis

Workflow pembayaran dibuat agar:

- seluruh transaksi tercatat
- pembayaran dapat dilakukan bertahap
- setiap invoice memiliki histori pembayaran
- status pembayaran dapat dipantau
- project hanya selesai apabila kewajiban pembayaran telah dipenuhi

---

# Konsep Pembayaran

Model pembayaran terdiri dari dua entitas utama.

Project

↓

Invoice

↓

Payment

Project dapat memiliki banyak Invoice.

Invoice dapat memiliki banyak Payment.

Untuk Client Mitra, satu event penagihan komersial menghasilkan dua Invoice pada satu `billing_group_id`:

- Invoice Client berdasarkan Nominal Client
- Invoice Mitra berdasarkan Nominal Mitra

Kedua Invoice memiliki Project dan ID Client yang sama serta dihitung sebagai satu transaksi bisnis.

---

# Jenis Invoice

PHC System mendukung beberapa jenis Invoice.

## Invoice Aktivasi

Invoice pertama.

Menjadi syarat Project aktif.

---

## Invoice Termin

Digunakan apabila pembayaran dilakukan beberapa tahap.

Jumlah termin bersifat dinamis.

---

## Invoice Negara

Digunakan untuk pembayaran biaya negara.

Diterbitkan setelah Workflow Operasional selesai.

---

## Invoice Pelunasan

Invoice terakhir apabila masih terdapat sisa tagihan.

---

# Workflow

Lead Deal

↓

Invoice Aktivasi

↓

Pembayaran

↓

Verifikasi

↓

Project Aktif

↓

Workflow Operasional

↓

Invoice Termin (opsional)

↓

Pembayaran

↓

Invoice Negara

↓

Pembayaran Negara

↓

Upload Sertifikat

↓

Invoice Pelunasan (jika ada)

↓

Project Selesai

---

# Invoice Lifecycle

Draft

↓

Diterbitkan

↓

Belum Bayar

↓

Sebagian

↓

Lunas

atau

↓

Dibatalkan

Referensi:

07-status.md

---

# Payment Lifecycle

Menunggu Verifikasi

↓

Terverifikasi

atau

↓

Ditolak

Referensi:

07-status.md

---

# Detail Workflow

## 1. Menghasilkan Invoice

Sistem menghasilkan draft Invoice berdasarkan event workflow dan skema pembayaran. Finance memeriksa serta menerbitkannya.

Invoice terdiri dari:

- Jenis Invoice
- Audience Invoice
- Billing Group
- Nominal
- Termin
- Tanggal Terbit
- Jatuh Tempo

---

## 2. Publish Invoice

Invoice diterbitkan.

Status berubah menjadi:

Belum Bayar

---

## 3. Pembayaran

Klien melakukan pembayaran.

Satu Invoice dapat menerima lebih dari satu Payment.

Contoh.

Invoice

↓

Transfer 1

↓

Transfer 2

↓

Transfer 3

↓

Lunas

---

## 4. Verifikasi

Finance melakukan verifikasi.

Apabila valid.

↓

Payment

Terverifikasi

Nominal terbayar diperbarui.

---

## 5. Invoice Lunas

Apabila total Payment sama dengan nilai Invoice.

↓

Status Invoice

Lunas

---

## 6. Pelunasan Project

Project dianggap selesai apabila:

- seluruh workflow selesai
- seluruh invoice telah lunas

---

# Business Rule

Invoice hanya dapat dibuat pada Project yang valid.

Invoice tidak boleh bernilai nol.

Invoice yang sudah lunas tidak dapat diubah.

Invoice yang dibatalkan tidak dapat menerima Payment.

Payment harus diverifikasi sebelum memengaruhi status Invoice.

Project tidak dapat selesai apabila masih terdapat Invoice yang belum lunas.

Untuk Client Mitra:

- setiap billing group wajib memiliki satu Invoice Client dan satu Invoice Mitra
- `discount_total` kedua Invoice wajib nol
- selisih nominal tidak dicatat sebagai diskon
- KPI transaction count menggunakan Project unik, bukan jumlah Invoice
- billing group dinyatakan Lunas setelah Invoice Client dan Invoice Mitra sama-sama Lunas
- aktivasi atau pelunasan Project menunggu seluruh Invoice wajib pada billing group selesai

---

# Pembayaran Bertahap

PHC System mendukung pembayaran parsial.

Contoh.

Invoice

10.000.000

Payment 1

2.500.000

↓

Payment 2

5.000.000

↓

Payment 3

2.500.000

↓

Invoice Lunas

---

# Overpayment

Apabila total Payment melebihi nilai Invoice.

↓

Payment ditolak

atau

↓

kelebihan pembayaran diproses sesuai kebijakan perusahaan.

---

# Underpayment

Apabila Payment lebih kecil dari nilai Invoice.

↓

Status Invoice

Sebagian

---

# Validasi

Nominal Payment harus lebih dari nol.

Invoice harus aktif.

Invoice tidak boleh dibatalkan.

Tanggal pembayaran wajib tersedia.

Bukti pembayaran wajib diunggah.

---

# Exception

Invoice tidak ditemukan.

↓

Payment ditolak.

---

Invoice dibatalkan.

↓

Tidak dapat menerima pembayaran.

---

Invoice telah lunas.

↓

Payment baru tidak diperbolehkan.

---

# Activity Log

Catat aktivitas berikut.

- Menghasilkan Invoice otomatis.
- Mengubah Invoice.
- Menerbitkan Invoice.
- Upload Bukti Pembayaran.
- Verifikasi Payment.
- Menolak Payment.
- Invoice Lunas.

Referensi:

database/logs.md

---

# Notification

Invoice diterbitkan

↓

Klien menerima notifikasi.

---

Payment masuk

↓

Finance menerima notifikasi.

---

Payment diverifikasi

↓

Admin Perusahaan menerima notifikasi.

↓

Marketing menerima notifikasi.

---

Invoice lunas

↓

Manager Operasional menerima notifikasi.

Referensi:

08-notification.md

---

# KPI

Workflow pembayaran dapat dimonitor berdasarkan:

- Total Invoice
- Total Payment
- Outstanding Invoice
- Invoice Lunas
- Invoice Jatuh Tempo
- Nilai Piutang
- Lama Verifikasi Payment

---

# Hubungan Workflow

Workflow ini digunakan oleh:

- workflow/finance.md
- workflow/sertifikat.md

Dokumen ini menjadi referensi utama seluruh proses pembayaran pada PHC System.

========== D:\docs\workflow\sertifikat.md ==========
# Workflow - Sertifikat

## Tujuan

Dokumen ini menjelaskan proses penyelesaian sertifikasi halal pada PHC System.

Workflow ini dimulai setelah seluruh proses operasional selesai, yaitu:

- Workflow A (Entry) telah selesai.
- Workflow B (Audit) telah selesai.

Tahap ini mencakup pembayaran biaya negara, unggah sertifikat halal, pencatatan nomor sertifikat, hingga penyelesaian administrasi Project.

---

# Referensi

Dokumen terkait:

- 01-business.md
- 02-workflow.md
- 03-role-permission.md
- 07-status.md
- 08-notification.md

Database:

- database/projects.md
- database/certificates.md
- database/invoices.md

UI:

- ui/klien.md
- ui/invoice.md

---

# Aktor

Role utama:

- Admin Perusahaan

Role pendukung:

- Finance

Role yang dapat melihat:

- Manager Operasional
- Direktur
- Super Admin

---

# Tujuan Bisnis

Tahap ini bertujuan untuk:

- Menyelesaikan kewajiban pembayaran negara.
- Mendokumentasikan sertifikat halal.
- Menyimpan nomor sertifikat.
- Menutup proses sertifikasi.

---

# Trigger

Workflow dimulai apabila:

Workflow A

↓

Selesai

DAN

Workflow B

↓

Selesai

Sistem secara otomatis membuka proses Invoice Negara.

---

# Workflow

Workflow A Selesai

+

Workflow B Selesai

↓

Admin Perusahaan mengunggah Invoice Negara

↓

Pembayaran Negara

↓

Verifikasi Finance

↓

Admin Perusahaan Upload Sertifikat

↓

Input Nomor Sertifikat

↓

Workflow Sertifikat selesai

↓

Pelunasan Project

↓

Project Selesai

---

# Detail Workflow

Admin Perusahaan memperbarui milestone pasca-audit secara manual melalui dropdown Status Auditor:

1. Menunggu Sidang Fatwa — 82%
2. Sidang Fatwa Selesai — 90%
3. Menunggu Penerbitan BPJPH — 95%
4. Sertifikat Halal Terbit — 100%

Persentase tidak dapat diedit. Status **Sertifikat Halal Terbit** hanya dapat dipilih setelah file, nomor, dan tanggal Sertifikat valid.

## 1. Sinkronisasi Workflow

Sistem memeriksa:

- Workflow Entry selesai.
- Workflow Audit selesai.

Apabila salah satu belum selesai.

↓

Workflow Sertifikat belum dapat dimulai.

---

## 2. Invoice Negara

Admin Perusahaan mengunggah Invoice Negara resmi dari BPJPH.

Invoice berisi:

- Nominal
- Jatuh tempo
- Keterangan

Setelah diterbitkan.

↓

Menunggu pembayaran.

Finance mengelola verifikasi pembayarannya.

---

## 3. Pembayaran Negara

Pembayaran dilakukan.

Finance melakukan verifikasi.

Apabila berhasil.

↓

Status Invoice Negara

Lunas

---

## 4. Upload Sertifikat

Admin Perusahaan mengunggah:

- File Sertifikat Halal.

Format yang didukung mengikuti kebijakan sistem.

---

## 5. Input Nomor Sertifikat

Admin Perusahaan mengisi:

- Nomor Sertifikat.
- Tanggal Terbit.
- Tanggal Berlaku (apabila diperlukan).

---

## 6. Validasi

Sistem memastikan:

- Sertifikat telah diunggah.
- Nomor sertifikat telah diisi.

Workflow Sertifikat dinyatakan selesai.

Admin Perusahaan kemudian memilih Status Auditor **Sertifikat Halal Terbit**. Sistem menghitung Progress Auditor 100%, mencatat histori, dan memperbarui Dashboard.

---

# Output

Invoice Negara selesai.

↓

Sertifikat tersimpan.

↓

Nomor Sertifikat tercatat.

↓

Project siap ditutup.

---

# Business Rule

Workflow ini hanya dapat dimulai apabila:

- Workflow A selesai.
- Workflow B selesai.

Invoice Negara harus lunas sebelum sertifikat dapat disimpan sebagai final.

Nomor Sertifikat wajib diisi.

File Sertifikat wajib tersedia.

Admin Perusahaan tidak dapat mengubah Invoice.

Finance tidak dapat mengubah data sertifikat.

---

# Validasi

Pastikan:

- Invoice Negara telah diverifikasi.
- File berhasil diunggah.
- Nomor Sertifikat unik.
- Project belum ditutup.

---

# Exception

Workflow A belum selesai.

↓

Tidak dapat memulai proses.

---

Workflow B belum selesai.

↓

Tidak dapat memulai proses.

---

Invoice Negara belum lunas.

↓

Workflow tidak dapat diselesaikan.

---

Upload gagal.

↓

Status tetap Proses.

---

# Status Modul

Belum Diproses

↓

Menunggu Upload

↓

Terbit

Referensi:

07-status.md

---

# Activity Log

Catat aktivitas berikut.

- Membuat Invoice Negara.
- Verifikasi Pembayaran Negara.
- Upload Sertifikat.
- Mengubah Sertifikat.
- Input Nomor Sertifikat.
- Menyelesaikan Workflow Sertifikat.

Referensi:

database/logs.md

---

# Notification

Workflow A dan B selesai

↓

Finance menerima notifikasi.

---

Invoice Negara diterbitkan

↓

Admin Perusahaan menerima notifikasi.

---

Pembayaran Negara diverifikasi

↓

Admin Perusahaan menerima notifikasi.

---

Sertifikat berhasil diunggah

↓

Finance menerima notifikasi.

↓

Manager Operasional menerima notifikasi.

Referensi:

08-notification.md

---

# KPI

Workflow Sertifikat dapat dimonitor berdasarkan:

- Jumlah Sertifikat diterbitkan.
- Waktu penyelesaian setelah audit.
- Jumlah Upload Sertifikat.
- Jumlah Project selesai.
- Lama penyelesaian Invoice Negara.

---

# Hubungan Workflow

Workflow ini menerima hasil dari:

- workflow/spv-entry.md
- workflow/audit.md

Workflow berikutnya:

- workflow/pembayaran.md

Dokumen ini hanya menjelaskan proses penyelesaian sertifikasi.

========== D:\docs\workflow\spv-entry.md ==========
# Workflow - SPV Entry

## Tujuan

Dokumen ini menjelaskan proses kerja Supervisor Entry (SPV Entry) pada PHC System.

SPV Entry bertanggung jawab melakukan review terhadap hasil Entry SIHALAL yang telah dikerjakan oleh Entry.

Workflow ini memastikan kualitas data sebelum proses Entry dinyatakan selesai.

---

# Referensi

Dokumen terkait:

- 01-business.md
- 02-workflow.md
- 03-role-permission.md
- 07-status.md
- 08-notification.md

Database:

- database/projects.md
- database/logs.md

UI:

- ui/klien.md
- ui/tugas.md

---

# Aktor

Role utama:

- SPV Entry

Role yang dapat melihat:

- Manager Operasional
- Direktur
- Super Admin

---

# Tujuan Bisnis

SPV Entry bertugas:

- Memeriksa hasil Entry.
- Memastikan data sesuai dokumen.
- Memberikan catatan revisi apabila diperlukan.
- Menyetujui hasil Entry.
- Menutup Workflow Entry.

---

# Trigger

Workflow dimulai ketika:

Entry

↓

Submit

↓

Status Entry

Pengajuan ke LPH

↓

SPV Entry menerima notifikasi.

---

# Workflow

Entry Submit

↓

Review

↓

Approve

atau

↓

Revisi

↓

Entry memperbaiki

↓

Review ulang

↓

Approve

↓

Workflow Entry selesai

---

# Detail Workflow

## 1. Review

SPV membuka Project.

Memeriksa:

- Kelengkapan data.
- Kesesuaian dokumen.
- Kesesuaian hasil Entry.
- Catatan sebelumnya (jika ada).

---

## 2. Approve

Apabila hasil Entry telah sesuai.

SPV memilih:

Approve

Sistem akan:

- Mengubah Status Entry menjadi **Entry Selesai** (`ENTRY_COMPLETED`, 100%).
- Menutup Workflow Entry.
- Memperbarui Progress Project.
- Mengevaluasi apakah Workflow A telah selesai.
- Mengirim notifikasi kepada Pendamping Auditor (apabila diperlukan).

---

## 3. Revisi

Apabila terdapat kesalahan.

SPV memilih:

Revisi

SPV wajib mengisi:

- Catatan revisi.

Sistem akan:

- Mengubah Status Entry menjadi **Revisi Dokumen** (`DOCUMENT_REVISION`, 90%).
- Mengirim notifikasi kepada Entry.
- Membuka kembali tugas Entry.

SPV Entry menggunakan dropdown Status Entry yang sama dengan Entry. Persentase tidak dapat diedit dan mengikuti `07-status.md`. Jika koreksi menurunkan progress, catatan alasan wajib diisi.

---

# Output

Apabila Approve

↓

Workflow Entry selesai.

Apabila Revisi

↓

Workflow kembali ke Entry.

---

# Business Rule

SPV tidak dapat mengubah data hasil Entry secara langsung.

SPV hanya dapat:

- Approve
- Revisi

Catatan revisi wajib diisi apabila memilih Revisi.

Approve bersifat final.

---

# Validasi

Sebelum Approve.

Pastikan:

- Data sesuai dokumen.
- Tidak terdapat kesalahan yang diketahui.
- Seluruh proses Entry telah selesai.

---

# Revisi

Apabila memilih Revisi.

SPV wajib memberikan:

- Penjelasan yang jelas.
- Bagian yang harus diperbaiki.

Setiap revisi disimpan sebagai histori.

---

# Status Review

Status progress yang disimpan tetap menggunakan sembilan Status Entry pada `07-status.md`. Alur di bawah menjelaskan keputusan review SPV dan bukan daftar enum dropdown:

Review

↓

Selesai

atau

↓

Revisi

↓

Proses

↓

Review

Referensi:

07-status.md

---

# Exception

Project belum disubmit.

↓

Tidak dapat direview.

---

Project telah selesai.

↓

Tidak dapat direvisi.

---

# Activity Log

Catat aktivitas berikut.

- Membuka Review.
- Approve.
- Revisi.
- Menambahkan Catatan Revisi.

Referensi:

database/logs.md

---

# Notification

Entry Submit

↓

SPV menerima notifikasi.

---

Revisi

↓

Entry menerima notifikasi.

---

Approve

↓

Pendamping Auditor menerima notifikasi (apabila Workflow Audit belum dimulai).

Referensi:

08-notification.md

---

# KPI

SPV Entry dapat dimonitor berdasarkan:

- Jumlah Review.
- Jumlah Approve.
- Jumlah Revisi.
- Rata-rata waktu Review.
- Rasio Revisi terhadap Approve.

---

# Hubungan Workflow

Workflow ini menerima hasil dari:

workflow/entry.md

Workflow berikutnya:

workflow/audit.md

Workflow ini juga memengaruhi penyelesaian Workflow A.

Dokumen ini hanya menjelaskan proses review oleh SPV Entry.

