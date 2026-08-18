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
- Pada tampilan pengguna, istilah teknis diterjemahkan secara konsisten: `Client` menjadi **Klien**, `Lead` menjadi **Calon Klien**, `Plotting` menjadi **Persiapan Data SIHALAL**, dan `Booking Audit` menjadi **Penjadwalan Audit**. Nama kode, tabel, enum, endpoint, dan route tetap menggunakan istilah aslinya.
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

Satu Klien dapat memiliki banyak Project, termasuk beberapa Project aktif secara bersamaan. Seluruh data operasional wajib di-scope dengan `project_id` agar tidak tercampur.

ID Klien dapat dicadangkan secara internal ketika Invoice Aktivasi dibuat, tetapi baru ditampilkan sebagai identitas Client resmi ketika pembayaran aktivasi di-approve dan Lead menjadi Deal.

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

Cashback atau bagian komersial yang menjadi hak Mitra dan dibayarkan PHC untuk satu Project.

Nominal Mitra hanya tersedia untuk Client bertipe Mitra, disimpan sebagai `partner_nominal`, dan bukan pembayaran masuk dari Mitra. Nilai bersih transaksi dihitung dengan rumus `client_nominal - partner_nominal`; selisih tersebut tidak dicatat sebagai diskon.

`partner_nominal` wajib lebih dari nol, tidak boleh melebihi `client_nominal`, dan wajib kosong untuk Client Langsung.

---

## Hasil Bersih Transaksi

Nilai yang menjadi bagian bersih PHC setelah Cashback Mitra.

Rumus: `net_transaction_amount = client_nominal - partner_nominal`.

Untuk Client Langsung, Cashback Mitra dianggap nol sehingga hasil bersih sama dengan Nominal Klien.

---

## Project

Satu proses sertifikasi halal milik satu Klien.

Seluruh aktivitas sistem selalu terhubung ke Project.

Project menggunakan UUID internal untuk relasi database dan `project_number` unik sebagai identitas tampilan. UI, API bisnis, pencarian, tugas, Invoice, dan laporan wajib menampilkan ID Klien bersama `project_number`.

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

Admin Perusahaan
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

## Workflow Operasional Bertahap

Workflow A berjalan lebih dahulu. Approval Plotting oleh SPV Entry membuka Workflow B melalui Booking Jadwal Audit.

Tahap pasca-audit hanya dapat dimulai apabila workflow prasyarat selesai. Invoice LPH tetap dapat dikerjakan paralel karena bukan prasyarat operasional.

---

# Dokumen

## Dokumen Wajib

Dokumen yang harus diunggah sebelum proses Entry SIHALAL.

Jenis dokumen wajib awal: NIB, KTP.M (KTP Mitra), KTP.P (KTP Penyelia), DD, SO, PM, BAHAN, MENU, SH.A, SH.D, SH.T, dan SLHS. Setiap jenis dapat memuat beberapa file dalam satu versi aktif.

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

## Plotting

Pemanfaatan dokumen aktif Bahan dan Menu milik satu Project sebagai persiapan Entry SIHALAL. Plotting tersedia setelah dokumen wajib dan akun SIHALAL lengkap.

Plotting menggunakan dua tab:

- **Bahan** untuk daftar informasi bahan;
- **Menu** untuk daftar nama menu.

Kedua dokumen selalu terhubung langsung ke Project melalui entitas `documents` dengan kode `BAHAN` dan `MENU`; isi file tidak diketik ulang menjadi daftar manual pada workspace Plotting.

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

Jumlah Termin maksimal tiga.

---

## Pembayaran

Proses pelunasan Invoice.

Status pembayaran dapat berbeda dengan status Invoice.

---

## Invoice Aktivasi

Invoice pertama yang harus diverifikasi agar Project menjadi aktif.

---

## Invoice Negara

Nama lain dari **Invoice LPH / Negara**, yaitu tagihan resmi pasca-audit dari LPH/BPJPH yang diunggah Admin Perusahaan dan dibayar PHC.

---

## Invoice LPH

Dokumen tagihan resmi dari LPH/BPJPH kepada PHC. Istilah Invoice LPH dan Invoice Negara merujuk pada proses yang sama. Invoice ini dibayar PHC dan berada di luar Termin 1–3 Klien/Mitra.

Invoice dikelola Admin Perusahaan sebagai baris proses pada worklist **Dokumen & Sertifikasi**, disimpan sebagai Invoice audience `GOVERNMENT`, dan pembayarannya diproses Finance melalui Payment serta Verifikasi Pembayaran.

Invoice LPH / Negara tidak menambah nominal tagihan Klien, tidak dihitung sebagai pendapatan/piutang, dan tidak memengaruhi Deal, aktivasi Project, atau termin komersial. Pelunasannya menjadi prasyarat Sertifikat.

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

Status perkembangan jalur Entry, Pendamping, atau Auditor yang berubah melalui action bisnis oleh PIC Project berwenang dan transition map resmi.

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

Identitas bisnis unik setiap Klien. Project milik Klien dibedakan menggunakan `project_number`.

Format:

PHC-HAL-YYYY-XXXX

Contoh:

PHC-HAL-2026-0001

`PHC-HAL` adalah prefix identitas Klien resmi yang digunakan sistem. Prefix ini tetap digunakan untuk seluruh Jenis Pengurusan.

ID Klien dicadangkan otomatis secara internal saat Invoice Aktivasi dibuat, tidak dapat diisi manual, dan tidak boleh digunakan ulang. Nilai cadangan tidak tampil di UI; ID Klien baru terlihat setelah approval pembayaran aktivasi membentuk Client resmi dan tidak berubah selama siklus hidup Klien.

---

## Nomor Invoice

Nomor unik Invoice.

Format:

INV/PHC/YYYY/XXXX-XX-A

Contoh:

INV/PHC/2026/0045-01-C

Invoice Client pertama milik Klien PHC-HAL-2026-0045. Suffix `P` digunakan untuk Invoice Partner.

---

## ID Log

Identitas bisnis tampilan untuk setiap Activity Log Project.

Format:

`LOG-XXXX`

Contoh:

`LOG-0001`

ID Log dibuat otomatis oleh server, unik, dan tidak dapat diinput atau diubah oleh User. ID Log bukan Primary Key dan tidak digunakan sebagai parameter route; tabel `activity_log` tetap menggunakan UUID internal.

---

# Referensi

- 01-business.md
- 02-workflow.md
- 03-role-permission.md
- 04-database.md
- 07-status.md
