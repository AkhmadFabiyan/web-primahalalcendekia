# UI - Leads

## Tujuan

Dokumen ini menjelaskan halaman **Lead Management** pada PHC System.

Halaman Lead digunakan oleh tim Marketing untuk mengelola calon pelanggan sebelum menjadi Client dan Project.

Lead merupakan titik awal seluruh proses bisnis.

Approval pembayaran termin pertama oleh Finance akan mengubah Lead menjadi **Deal** serta membuat atau mengaktifkan Client dan Project secara otomatis.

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

Badge navigation **Leads** menampilkan jumlah Lead berstatus `DRAFT` yang belum selesai dan berada dalam scope akses pengguna. Lead `DEAL` dan `CANCELLED` tidak dihitung; nilai nol tetap ditampilkan sebagai indikator bahwa tidak ada Lead aktif yang tertunda.

Halaman terdiri dari:

1. Header
2. Ringkasan
3. Toolbar
4. Filter
5. Data Table
6. Pagination
7. Drawer Detail
8. Form Lead

---

# Header

Menampilkan:

- Judul Halaman
- Deskripsi singkat fungsi workspace
- Tombol Tambah Lead

---

# Ringkasan

Menampilkan kartu **Total Leads**, **Perlu Ditindaklanjuti**, **Menjadi Klien**, dan **Dibatalkan** sesuai scope data pengguna. Ringkasan diperbarui melalui mekanisme realtime bersama tanpa polling widget tersendiri.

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

- No
- Tanggal Masuk
- ID Klien — kosong sampai pembayaran aktivasi disetujui Finance
- Nama Perusahaan
- Layanan
- Tipe Klien
- Tim Marketing
- Formulir Pendaftaran — status kelengkapan formulir publik
- Nominal Klien
- Invoice Aktivasi — status; menjadi link download PDF setelah diterbitkan Finance
- Tanggal Pembayaran — tanggal Invoice Aktivasi Klien termin pertama dinyatakan lunas
- Status Lead
- Action

Kolom mengikuti alur baca identitas, layanan, penanggung jawab, informasi komersial, dan progres. ID Lead, PIC, nomor HP PIC, rincian formulir, serta histori pembayaran tetap tersedia pada aksi **Lihat Semua Data** dan tidak memenuhi tabel utama.

---

# Action

Setiap baris memiliki aksi:

- Lihat Semua Data
- Ubah Semua Data
- Batal

Seluruh action baris, termasuk **Copy Link Form** ketika tersedia, dirender dalam satu dropdown ikon tiga titik agar tabel tetap ringkas. Copy Link Form dijalankan langsung pada browser; apabila Clipboard API tidak tersedia, sistem menampilkan fallback agar URL dapat disalin manual.

Pembuatan dan penerbitan Invoice Aktivasi dilakukan Finance dari navigation **Invoices**, bukan dari action Marketing pada tabel Leads.

Action mengikuti hak akses pengguna.

---

# Drawer Detail

Drawer **Lihat Semua Data** memakai schema yang sama dengan Form Lead dalam kondisi read-only. Seluruh bagian profil perusahaan, alamat, kontak PIC, data formulir publik, penyelia halal, dokumen, mitra, Marketing, layanan, paket, nominal, dan skema pembayaran ditampilkan sesuai tipe Lead serta data yang tersedia.

Action **Ubah Semua Data** memakai schema yang sama dalam kondisi editable dan hanya tersedia untuk Lead Draft sesuai Permission Shield serta ownership Marketing. Dengan demikian field View dan Ubah tidak memiliki kontrak tampilan yang berbeda.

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

- Mode Client: Existing atau Baru
- Pilih Client Existing dengan pencarian ID Klien/nama perusahaan, atau isi data Client Baru
- Nama Perusahaan
- Bentuk Usaha
- Bidang Usaha
- Tipe Klien: Langsung atau Mitra
- Pilih Mitra yang tersedia atau isi data Mitra baru, jika Tipe Klien = Mitra

Helper text wajib ditampilkan:

- **Langsung** — Client menghubungi PHC tanpa perantara.
- **Mitra** — Client dibawa atau dihubungkan ke PHC oleh Mitra/perantara.

Form harus menjelaskan bahwa kedua tipe tetap diproses sepenuhnya oleh PHC; pilihan ini bukan pilihan siapa yang mengerjakan sertifikasi.

Pemilihan Client Existing berbeda dari Tipe Klien Langsung/Mitra. Client Existing menentukan induk Project, sedangkan Tipe Klien menentukan jalur akuisisi dan Cashback Mitra.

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
- Cashback Mitra, jika Tipe Klien = Mitra
- Catatan

## Dokumen Awal Formulir Publik

Formulir Publik menerima dokumen awal berikut:

- NIB — dapat mengunggah lebih dari satu file
- KTP Mitra — dapat mengunggah lebih dari satu file
- KTP Penyelia — dapat mengunggah lebih dari satu file
- SLHS — dapat mengunggah lebih dari satu file dan ditampilkan ketika SLHS sudah tersedia
- Foto Penyelia — satu file pendukung dan tidak termasuk 12 dokumen wajib

Uploader dokumen menggunakan komponen File Upload Filament/Spatie Media Library. Input file native tidak boleh disembunyikan oleh CSS aplikasi sebelum FilePond selesai diinisialisasi. Dengan demikian setiap field tetap memiliki fallback upload yang terlihat dan dapat digunakan apabila pemuatan FilePond tertunda atau gagal pada browser tertentu.

Setelah pembayaran aktivasi pertama disetujui, seluruh file tersebut disinkronkan otomatis ke Project. File yang sudah berasal dari Formulir Publik harus tampil sebagai dokumen terisi pada proses `DOCUMENT_UPLOAD` di menu **Dokumen & Sertifikasi**, sehingga PIC Admin hanya melengkapi dokumen wajib yang masih kurang. Sinkronisasi tidak menghapus file sumber pada Lead dan tidak menggandakan file ketika proses dijalankan ulang.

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

Status Deal tidak dapat dipilih atau diedit manual. Lead otomatis berubah menjadi Deal hanya ketika Finance menyetujui pembayaran termin pertama pada `/dashboard/payment-verifications`.

`reserved_client_id` hanya identifier internal untuk reservasi nomor dan tidak boleh ditampilkan sebagai ID Klien. Kolom ID Klien mengambil `clients.business_id` dan baru terisi setelah approval pembayaran aktivasi membentuk/menghubungkan Client resmi.

Selama pembayaran pertama belum disetujui, Lead tetap Draft dan muncul pada worklist Invoice sebagai draft Invoice Aktivasi.

- Client Langsung memiliki satu Invoice Aktivasi per termin.
- Client Mitra memiliki Invoice Klien `RECEIVABLE` dan Invoice Cashback Mitra `PAYABLE` per termin. Deal mengikuti pembayaran Invoice Klien.
- Pasangan Mitra disetujui melalui satu tombol approval per termin.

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

Untuk Tipe Mitra, form hanya meminta status Mitra, Nominal Client, dan Cashback Mitra. Cashback tidak boleh melebihi Nominal Client dan Field Discount tidak ditampilkan. Identitas Partner terpisah tidak diminta.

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
