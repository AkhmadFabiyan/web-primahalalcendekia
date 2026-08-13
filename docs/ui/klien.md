# UI - Klien

## Tujuan

Dokumen ini menjelaskan halaman **Klien** pada PHC System.

Halaman ini terdiri dari dua bagian utama:
1. **Daftar Klien (`/clients`)**: Pusat informasi profil perusahaan.
2. **Project Workspace (`/projects`)**: Pusat operasional pekerjaan yang berjalan pada Klien tersebut.

Halaman operasional menggunakan pola:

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

Halaman Klien dan Workspace Project digunakan untuk:

- melihat seluruh profil perusahaan Klien
- melihat seluruh Project sertifikasi yang sedang berjalan
- menjalankan workflow operasional
- mengelola dokumen
- mengelola pembayaran
- melihat aktivitas dan timeline
- melihat assignment tim

Halaman ini merupakan pusat pekerjaan seluruh divisi operasional.

Halaman ini khusus role internal. Role Klien melihat data miliknya melalui `/dashboard`.

---

# Hak Akses

Role yang dapat mengakses:

- Super Admin
- Marketing
- Finance
- Admin Perusahaan
- Entry
- SPV Entry
- Pendamping Auditor
- Auditor
- Admin Perusahaan
- Direktur
- Manager Operasional

Data yang ditampilkan mengikuti Role dan Assignment.

Seluruh staf internal dapat melihat detail Client beserta seluruh Project miliknya. Action tetap mengikuti Role, Permission, dan Assignment per Project.

Role Klien tidak dapat mengakses `/clients`, `/projects`, atau halaman ini.

---

# Struktur Halaman

Hierarki tampilan bersifat tetap:

`Detail Klien → Daftar Project Klien → Buka Workspace Project → Tab workflow Project`

Detail Klien pertama kali menampilkan informasi profil default Klien, kemudian Relation Manager Project. Satu Klien dapat memiliki banyak Project. Membuka satu Project tidak mencampurkan data Project lain milik Klien yang sama.

Halaman dibagi menjadi dua entitas Resource di UI:

1. **Client Resource (`/clients`)**
   - Client Table
   - Client Detail Profile (View/Edit)
   - Project List Relation (seluruh Project milik Klien; tanpa tombol Create generik)

2. **Project Resource (`/projects`)**
   - Project Table (Menampilkan seluruh Project aktif)
   - Drawer Detail Workspace (View Action dengan Tabs)
   - Timeline & Activity
   - Workflow Panel

Workspace Project menggunakan enam tab utama agar seluruh navigasi tetap terlihat tanpa scroll horizontal berlebihan:

1. **Ringkasan** — identitas Project, kontak Klien, dan kemajuan saat ini.
2. **Proses** — progress Entry, Pendamping, Auditor, dan tahapan workflow.
3. **Dokumen** — subtab Persyaratan, Akun SIHALAL, Semua File, dan Sertifikat.
4. **Operasional** — subtab Plotting, Jadwal Audit, dan Temuan Audit.
5. **Keuangan** — subtab Invoice Klien, Mitra, serta satu kelompok LPH/Pemerintah.
6. **Riwayat** — subtab Riwayat Aktivitas dan Tim Project.

Seluruh informasi lama tetap tersedia melalui pengelompokan tersebut. Pengelompokan hanya mengubah presentasi UI dan tidak mengubah field, enum, relasi, permission, atau workflow.

Di atas tab terdapat header ringkas yang selalu menampilkan nama perusahaan, nomor dan nama Project, status, kemajuan total, layanan, paket, serta seluruh PIC aktif. Drawer menggunakan lebar desktop `screen-2xl` agar tabel dan subtab dapat dibaca tanpa ruang yang terlalu sempit.

Enam tab utama menggunakan orientasi vertikal dan contained sebagai navigasi tingkat pertama. Subtab di dalam Dokumen, Operasional, Keuangan, dan Riwayat menggunakan orientasi horizontal tanpa container tambahan sebagai navigasi tingkat kedua. Perbedaan orientasi ini wajib dipertahankan agar pengguna dapat langsung membedakan kelompok utama dan isi kelompok. Badge pada navigasi utama boleh menampilkan progress atau jumlah data terkait, tetapi tidak menggantikan label teks.

Setiap kelompok menggunakan pola tampilan yang konsisten: ringkasan kondisi, konten utama, kemudian riwayat atau detail. Tabel digunakan untuk data berulang yang perlu dipindai cepat; kartu/Section digunakan untuk identitas dan ringkasan.

Setiap tab membaca data melalui relasi `project_id`. Tidak ada snapshot Project lain atau data lintas Project pada drawer yang sedang dibuka.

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
- Admin Perusahaan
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

- Business ID (ID Klien)
- Project Number
- Nama Perusahaan
- Tipe Klien
- Nama Project (`project_number` - Layanan)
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
- Project Number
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

- ID Klien / Business ID
- Nama Project
- Informasi Client
- Tipe Klien: Langsung atau Mitra
- Mitra, jika Tipe Klien = Mitra
- Nominal Client
- Cashback Mitra, jika Tipe Klien = Mitra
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
| Status Entry | Badge read-only; perubahan melalui tombol action Entry/SPV Entry pada workspace terkait |
| Progress Entry | Persentase otomatis dari Status Entry |
| Status Pendamping | Badge read-only; perubahan melalui tombol action Pendamping Auditor pada workspace terkait |
| Progress Pendamping | Persentase otomatis dari Status Pendamping |
| Status Auditor | Badge read-only; perubahan melalui tombol action Auditor atau Admin Perusahaan sesuai rentang kewenangannya |
| Progress Auditor | Persentase otomatis dari Status Auditor |
| Progress Total Workflow | `(Progress Entry × 30%) + (Progress Pendamping × 30%) + (Progress Auditor × 40%)` |
| Nama Auditor | Diisi oleh Auditor saat review audit |
| Asal LPH | Dipilih oleh Auditor dari daftar LPH resmi |

Setiap tracker juga menampilkan persentase statusnya. Bagian Progress Total menampilkan bobot Entry 30%, Pendamping 30%, Auditor 40%, serta keterangan rumus. Mapping status dan persentase mengikuti `07-status.md`.

Perubahan status dilakukan melalui action bisnis pada workspace role, bukan dropdown bebas pada detail Client. Persentase tidak dapat diketik. Revisi meminta konfirmasi serta alasan, dan action yang tidak berizin tidak dirender.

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

Nama file pada daftar Dokumen dapat diklik untuk membuka file pada tab baru. Hal ini juga berlaku untuk Dokumen Menu dan Dokumen Bahan pada tab Plotting.

---

## Tab File Klien

Tab **File Klien** menampilkan folder media milik Project yang sedang dibuka. Folder berakar pada `clients/{business_id}/projects/{project_number}` sehingga file dari Project atau Klien lain tidak tercampur.

Fitur yang tersedia:

- menjelajahi folder dokumen, invoice, pembayaran, dan sertifikat;
- melihat pratinjau gambar, PDF, video, audio, atau teks yang didukung browser;
- mengunduh file;
- beralih antara tampilan daftar dan grid.

Tab ini menggunakan komponen `FileSystemEmbed` dari plugin File Manager dan selalu bersifat read-only. Upload, perubahan nama, pemindahan, dan penghapusan file tetap dilakukan melalui action bisnis pada modul masing-masing agar permission, workflow, dan Activity Log tetap dijalankan.

---

## Invoice LPH / Negara pada Tab Invoice & Pembayaran

Menampilkan Invoice audience `GOVERNMENT` pasca-audit:

- Nama LPH penerbit;
- Nomor Invoice LPH;
- Nominal biaya LPH;
- Tenggat pembayaran;
- Dokumen tagihan resmi;
- Tanggal pembayaran PHC;
- Bukti pembayaran PHC;
- status turunan **Belum Ada**, **Menunggu Pembayaran**, atau **Lunas**;
- PIC Admin Perusahaan yang mengunggah tagihan serta Finance yang memproses Payment.

Action **Upload Invoice LPH / Negara** tersedia bagi PIC Admin Perusahaan aktif serta Super Admin. Action Payment dan verifikasi mengikuti scope Finance. Role lain melihat sesuai permission read-only.

Data menggunakan satu Invoice audience `GOVERNMENT`, file pada collection `government-invoice`, dan Payment terkait. Klien tidak melihat atau membayar Invoice ini.

---

## Tab Plotting

Tab ini tersedia pada Project Workspace setelah dokumen wajib dan akun SIHALAL lengkap. Plotting mempunyai dua subtab saja.

Workspace daftar Plotting untuk Entry dan SPV Entry menggunakan kolom:

| No | ID Klien | Nama | Dokumen Menu | Dokumen Bahan | Approve |
|:---:|---|---|---|---|:---:|

Dokumen Menu dan Dokumen Bahan berasal dari versi aktif `documents` dengan kode Document Type `MENU` dan `BAHAN`. Kedua kolom dapat diklik untuk melihat file langsung tanpa menginput ulang isi dokumen. Approve menampilkan **Ya** atau **Tidak** dan bersifat read-only pada tabel. Entry tidak dapat melakukan approval; SPV Entry menjalankan action **Approve Plotting** atau **Revisi** setelah memeriksa dokumen.

Plotting mengikuti scope Project. Pengguna tanpa permission perubahan melihat kedua subtab secara read-only.

Approval SPV mengubah Status Entry menjadi `ENTRY_COMPLETED` (100%), menutup Workflow Entry, dan menyelesaikan Workflow A. Action Revisi wajib meminta catatan dan membuka kembali pekerjaan Entry.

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
- Invoice Cashback Mitra — Nominal Mitra sebagai kewajiban PHC

Jangan menampilkan field diskon pada skema Mitra. Ringkasan menampilkan Nominal Transaksi, Cashback Mitra, dan Hasil Bersih; kedua Invoice tidak dijumlahkan sebagai dua pendapatan.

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

Tab ini wajib tersedia pada setiap Project dan menampilkan Audit Trail append-only dari Spatie Activity Log.

Activity dari Project serta entitas turunannya—Workflow Step, Task, Assignment, Dokumen, Plotting, Jadwal Audit, Checklist Audit, Temuan Audit, Invoice, Payment, Invoice LPH, kredensial SIHALAL tanpa nilai rahasia, dan Sertifikat—wajib membawa `activity_log.project_id` yang sama. Dengan demikian seluruh history satu Project dapat ditampilkan melalui satu relasi tanpa menduplikasi data Client atau Project.

Tabel utama dibuat ringkas agar mudah dipindai, dengan kolom:

1. Tanggal
2. Aktivitas
3. Perubahan Status
4. Dilakukan Oleh
5. Aksi

Setiap baris menyediakan dropdown titik tiga dengan aksi **Lihat Detail Aktivitas**. Detail tersebut tetap wajib menampilkan ID Log (`LOG-XXXX`), tanggal, ID Klien, Nomor Project, Nama Klien, bagian, aktivitas, Status Sebelumnya, Status Terbaru, catatan, dan pelaku. Dengan demikian informasi audit lengkap tidak dihilangkan, tetapi tidak memenuhi tabel utama.

Data diurutkan dari tanggal terbaru. ID Log hanya untuk tampilan, bukan parameter route. Informasi relasi dan snapshot Activity Log tetap mengikuti `database/logs.md`.

Status awal yang belum memiliki nilai sebelumnya menampilkan `—`. Event otomatis menampilkan **Sistem** pada kolom Dilakukan Oleh. Aktivitas ditulis sebagai kalimat natural seperti **Project diperbarui** atau **Dokumen ditambahkan**. Tab tidak menyediakan Create, Edit, Delete, atau Bulk Action.

---

## Tab Assignment

Menampilkan:

- Marketing
- Finance
- Admin Perusahaan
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

Setiap Client dapat memiliki banyak Project sekaligus. Setiap Project memiliki Drawer workspace sendiri dan dibedakan dengan `project_number`. Renewal atau layanan tambahan dimulai dari Lead baru dan dapat menggunakan Client existing.

ID Klien dapat dicadangkan otomatis secara internal saat Invoice Aktivasi dibuat, tetapi baru ditampilkan ketika approval pembayaran pertama menghasilkan Client dan Project. Nama Project merefleksikan ID Klien resmi tersebut.

Action mengikuti:

- Role
- Status
- Assignment

Workflow tidak dapat dilompati.

Invoice Negara hanya muncul setelah Workflow Operasional selesai.

Pelunasan hanya muncul setelah Sertifikat tersedia.

Halaman tidak menyediakan Bulk Action atau Delete. Create manual hanya tersedia pada menu Leads. Aksi **Buat Akun** adalah context action khusus Super Admin, bukan Create generik.

Tipe Klien dan Partner terkunci setelah salah satu Invoice diterbitkan.

Cashback Mitra hanya ditampilkan pada detail internal dan tidak dikirim ke portal Klien.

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
