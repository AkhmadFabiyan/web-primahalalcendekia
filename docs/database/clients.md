# Database - Clients

## Tujuan

Dokumen ini menjelaskan entitas **Clients** pada PHC System.

Client merupakan representasi badan usaha atau organisasi yang menggunakan layanan PHC.

Entitas ini menyimpan informasi administratif Klien dan menjadi induk dari satu atau banyak Project.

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

Business ID dicadangkan secara concurrency-safe ketika Invoice Aktivasi Lead Draft dibuat, lalu digunakan tanpa perubahan sebagai `clients.business_id` ketika approval pembayaran pertama mengubah Lead menjadi Deal. Nilai reservasi tidak boleh digunakan ulang apabila Lead batal.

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
- `partner_id` nullable untuk `PARTNER`; workflow baru membedakan dua Invoice melalui audience dan nominal, bukan identitas Partner terpisah.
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

N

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

N

Project

Satu Client dapat memiliki banyak Project, termasuk beberapa Project aktif secara bersamaan. Layanan tambahan, perpanjangan, atau engagement baru dimulai dari Lead baru dan menghasilkan Project baru di bawah Client yang sama.

---

# Soft Delete

Client menggunakan Soft Delete.

Client tidak boleh dihapus apabila telah memiliki Project.

Client dapat memiliki banyak Project, sehingga pemeriksaan delete wajib menggunakan `projects()->exists()` dan bukan asumsi satu relasi.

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

Apabila Client existing dipilih pada Lead, approval pembayaran pertama menggunakan Client tersebut dan membuat Project baru. Pencocokan tidak boleh hanya berdasarkan nama perusahaan; Marketing wajib memilih Client existing secara eksplisit atau membuat Client baru.

Project wajib memiliki satu Client.

Setiap Project wajib memiliki `project_number` unik. Data Project, Invoice, Payment, Task, Document, Workflow, Assignment, dan Sertifikat wajib di-scope menggunakan `project_id` agar Project paralel tidak tercampur.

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
| `partner_id` | UUID | Ya | FK legacy ke `partners.id`; nullable untuk workflow `PARTNER` baru |
| `company_name` | string | Tidak | Nama perusahaan/organisasi |
| `company_type` | string | Ya | Bentuk usaha |
| `business_sector` | string | Ya | Bidang usaha |
| `address` | text | Ya | Alamat |
| `city` | string | Ya | Kota |
| `province` | string | Ya | Provinsi |
| `postal_code` | string | Ya | Kode pos |
| `pic_name` | string | Tidak | Nama PIC Klien |
| `pic_phone` | string | Ya | Nomor HP PIC |
| `pic_email` | string | Ya | Email PIC |
| `foundation_name` | string | Ya | Nama Yayasan (Dapur MBG) |
| `slhs_status` | string | Ya | `SUDAH_ADA` atau `BELUM_ADA` |
| `nib` | string | Ya | Nomor Induk Berusaha |
| `owner_name` | string | Ya | Nama Pelaku Usaha |
| `owner_phone` | string | Ya | No HP Pelaku Usaha |
| `penyelia_name` | string | Ya | Nama Lengkap Penyelia Halal |
| `penyelia_phone` | string | Ya | WhatsApp Penyelia Halal |
| `penyelia_email` | string | Ya | Email Penyelia Halal |
| `penyelia_education` | string | Ya | Pendidikan Penyelia Halal (`SMA`, `D3`, `D4`, `S1`, `S2`) |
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
- foundation_name
- slhs_status
- nib
- owner_name
- owner_phone
- penyelia_name
- penyelia_phone
- penyelia_email
- penyelia_education
- created_at
- updated_at
- deleted_at

Constraint yang direkomendasikan:

- unique `business_id`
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
