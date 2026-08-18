# Workflow - Marketing

## Tujuan

Dokumen ini menjelaskan proses kerja Marketing dalam PHC System.

Marketing bertanggung jawab memperoleh calon klien (Lead), mengelola informasi awal, dan menyiapkan Lead sampai siap ditagihkan. Konversi menjadi Deal, Client, dan Project dipicu otomatis oleh approval pembayaran pertama.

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
- Menyiapkan Lead sampai siap ditagihkan; status Deal ditetapkan otomatis setelah approval pembayaran pertama.
- Membatalkan Lead apabila tidak jadi bekerja sama.

---

# Input

Marketing mengisi informasi berikut.

## Informasi Usaha

- Nama usaha
- Bidang usaha
- Alamat
- Mode Client: Existing atau Baru
- Pilih Client existing jika engagement berasal dari Klien yang sudah terdaftar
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
- Cashback Mitra, apabila Tipe Klien = Mitra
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

Menunggu pembayaran pertama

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

## 3. Menyiapkan Aktivasi

Apabila calon klien menyetujui penawaran, Lead tetap berstatus `DRAFT` sampai pembayaran pertama disetujui Finance.

Marketing melengkapi data komersial. Lead tersebut otomatis masuk ke worklist `/dashboard/invoices` sebagai calon Invoice Aktivasi berstatus Draft.

Finance kemudian membuat dan menerbitkan Invoice Aktivasi melalui `/dashboard/invoices`.

Setiap Lead menghasilkan tepat satu Project baru. Lead dapat menggunakan Client existing sehingga satu Client memiliki beberapa Project aktif secara bersamaan; sistem tidak boleh memilih Client existing hanya berdasarkan nama perusahaan.

- Client Langsung memiliki satu Invoice Aktivasi untuk Klien.
- Client Mitra memiliki dua Invoice Aktivasi dalam satu `billing_group_id`: satu untuk Klien dan satu untuk Mitra.
- Lead belum dihitung sebagai Deal selama pembayaran termin pertama belum di-approve.
- Setelah pembayaran termin pertama di-approve, sistem dalam satu proses otomatis membuat atau mengaktifkan Client dan Project, mengubah Lead menjadi `DEAL`, serta mengaktifkan Project.
- Untuk Client Mitra, satu aksi approval memproses pembayaran Klien dan mengunci Cashback Mitra; cashback tidak menahan transisi Deal.

---

## 4. Batal

Apabila kerja sama tidak terjadi.

Marketing memilih:

Batal

Status Lead menjadi:

Batal

Pembatalan hanya dapat dilakukan ketika Lead masih Draft dan alasan pembatalan wajib dicatat.

Sistem menjalankan pembatalan dalam satu transaksi:

- status Lead menjadi Batal;
- seluruh Invoice Klien dan Invoice Mitra yang belum lunas menjadi Dibatalkan;
- Payment yang masih Menunggu Verifikasi menjadi Ditolak dengan alasan pembatalan;
- Payment yang sudah Terverifikasi atau Ditolak, file, activity log, dan ID Klien yang telah dicadangkan tetap dipertahankan sebagai histori audit;
- tautan Formulir Publik tidak dapat digunakan kembali.

Lead Draft yang valid belum memiliki Project. Jika Lead sudah terhubung ke Project atau memiliki Invoice Lunas, action Batal pada modul Leads wajib ditolak agar pembatalannya ditangani oleh workflow terkait.

Setelah transaksi berhasil, Lead tidak dapat diproses lebih lanjut.

---

# Output

Apabila Draft

↓

Lead tersimpan.

Apabila pembayaran pertama di-approve

↓

Lead menjadi Deal dan Client aktif dibuat.

↓

Project menjadi Aktif.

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

Untuk Client Mitra, Nominal Klien dan Cashback Mitra wajib lebih dari nol, Cashback tidak boleh melebihi Nominal Klien, dan Mitra wajib dipilih.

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

Lead siap ditagihkan

↓

Finance menerima notifikasi untuk menyiapkan Invoice Aktivasi. Lead baru dihitung sebagai Deal setelah pembayaran termin pertama di-approve.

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
