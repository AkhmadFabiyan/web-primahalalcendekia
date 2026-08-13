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

Setiap Project memiliki `project_number` unik agar beberapa Project milik Client yang sama dapat dibedakan dengan aman.

Format: `PRJ/PHC/YYYY/XXXX-XX`, dengan `XXXX` mengikuti sequence ID Klien dan `XX` merupakan urutan Project milik Client. Project tetap menggunakan UUID internal sebagai Primary Key dan Foreign Key.

---

## Informasi Umum

Minimal terdiri dari:

- client_id
- project_number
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

Role Klien dapat membaca seluruh Project yang memiliki `client_id` sama dengan `users.client_id`, dan hanya melalui `/dashboard`.

---

## Progress

Project tidak menyimpan tiga status tracker sebagai kolom terpisah. Status Entry, Pendamping, dan Auditor disimpan pada `workflow_steps` agar tidak terjadi duplikasi sumber kebenaran.

PIC Project berwenang menjalankan action bisnis yang mengubah status tracker sesuai transition map. Status bukan dropdown bebas; persentase setiap tracker tidak dapat diedit dan diturunkan dari mapping `07-status.md`.

Progress Project keseluruhan dihitung dari milestone wajib workflow, Sertifikat, dan pembayaran. Apabila progress atau agregat disimpan sebagai cache untuk performa Dashboard, cache wajib dapat dibangun ulang dan diperbarui setiap status tracker atau milestone berubah.

`last_progress_updated_at` juga merupakan nilai turunan dari `workflow_histories` terbaru pada tiga tracker, bukan kolom profil Client yang diedit manual.

---

# Relasi

Project

N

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

N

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

Admin Perusahaan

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

Project berelasi banyak-ke-satu dengan Client. Satu Client dapat memiliki banyak Project aktif secara bersamaan; setiap Project wajib memiliki `project_number` unik dan seluruh resource operasional di-scope oleh `project_id`.

Project dapat belum memiliki Assignment saat baru aktif. Assignment/PIC untuk sebuah role dibuat atau diperbarui ketika User mulai mengerjakan Task role tersebut. Setiap role mempunyai maksimal satu PIC aktif per Project dan hanya PIC tersebut yang dapat memperbarui data pekerjaan role-nya. Tidak ada Assignment awal massal.

Client tidak disimpan sebagai Assignment karena sudah ditentukan oleh `projects.client_id`.

Project memiliki minimal satu Workflow.

Satu Project merupakan satu transaction group. Untuk Client Mitra, dua Invoice pada event yang sama tetap dihitung sebagai satu transaksi berdasarkan `project_id`.

Project tidak dapat selesai apabila:

- Workflow belum selesai.
- Invoice belum lunas.

Project tidak boleh dihapus setelah memiliki Invoice.

Kolom `lph_invoice_*` merupakan penyimpanan legacy sebelum Invoice LPH disatukan dengan Invoice Negara. Transaksi baru menggunakan Invoice audience `GOVERNMENT` melalui proses `GOVERNMENT_INVOICE` pada worklist **Dokumen & Sertifikasi**.

---

# Validasi

Client wajib tersedia.

Jenis Pengurusan wajib dipilih dan menggunakan pilihan resmi pada `00-glossary.md`.

Jenis Paket wajib dipilih dan menggunakan pilihan resmi pada `00-glossary.md`.

Nominal Client lebih dari nol.

Cashback Mitra (`partner_nominal`) wajib lebih dari nol, tidak boleh melebihi Nominal Klien jika Client bertipe Mitra, dan harus kosong jika Client bertipe Langsung.

Status wajib tersedia.

`project_number` wajib unik.

Jika data Invoice LPH diisi, `lph_invoice_issuer`, `lph_invoice_number`, `lph_invoice_amount`, `lph_invoice_due_date`, dan dokumen collection `lph-invoice` wajib tersedia. `lph_invoice_paid_at` hanya dapat diisi bersama bukti pada collection `lph-payment-proof`.

---

# Index

Direkomendasikan

- client_id
- unique `project_number`
- lph_invoice_number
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
| `client_id` | UUID | Tidak | FK ke `clients.id` |
| `project_number` | string | Tidak | Business identifier Project unik per sistem |
| `project_name` | string | Tidak | Nama pekerjaan Project |
| `service_type` | enum | Tidak | `HALAL`, `HACCP`, `ISO_22000`, atau `ISO_45001` |
| `package_type` | enum | Tidak | `REGULAR` atau `EXPRESS` |
| `client_nominal` | decimal | Tidak | Nominal Klien, lebih dari nol |
| `partner_nominal` | decimal | Ya | Cashback Mitra; wajib untuk Client Mitra, tidak melebihi `client_nominal`, dan kosong untuk Langsung |
| `payment_scheme` | enum | Tidak | `SINGLE_PAYMENT` atau `INSTALLMENT` dari Lead |
| `installment_count` | unsigned integer | Tidak | `1` untuk `SINGLE_PAYMENT`; `2` atau `3` untuk `INSTALLMENT` |
| `lph_invoice_issuer` | string | Ya | Nama LPH penerbit tagihan; wajib berasal dari daftar LPH resmi ketika data Invoice LPH tersedia |
| `lph_invoice_number` | string | Ya | Nomor dokumen resmi Invoice LPH pada Project |
| `lph_invoice_amount` | decimal | Ya | Nominal biaya LPH yang dibayar PHC; harus lebih dari nol bila Invoice LPH tersedia |
| `lph_invoice_due_date` | date | Ya | Tenggat pembayaran Invoice LPH |
| `lph_invoice_paid_at` | timestamp | Ya | Waktu/tanggal pembayaran PHC dicatat oleh Admin Perusahaan |
| `lph_invoice_recorded_by` | UUID | Ya | FK ke `users.id`; PIC Admin Perusahaan yang terakhir memperbarui data Invoice LPH |
| `status` | enum | Tidak | Status Project resmi dari `07-status.md` |
| `activated_at` | timestamp | Ya | Waktu aktivasi terverifikasi |
| `completed_at` | timestamp | Ya | Waktu Project selesai |
| `cancelled_at` | timestamp | Ya | Waktu Project dibatalkan |
| `created_at` | timestamp | Tidak | Waktu Project dibuat |
| `updated_at` | timestamp | Tidak | Waktu Project terakhir diperbarui |
| `deleted_at` | timestamp | Ya | Soft delete |

## Metadata Invoice LPH Legacy pada Project

- Kolom dan media lama dipertahankan untuk membaca histori sebelum konsolidasi.
- Dokumen tagihan resmi disimpan melalui Spatie Media Library pada collection `lph-invoice` milik model Project.
- Bukti pembayaran PHC disimpan pada collection `lph-payment-proof` milik model Project.
- Penggantian file menggunakan versioning Media Library dan tidak menghapus histori file lama.
- Status tampilan diturunkan tanpa kolom status baru: **Belum Ada** bila dokumen belum tersedia, **Menunggu Pembayaran** bila dokumen tersedia tetapi bukti/tanggal bayar belum lengkap, dan **Lunas** bila bukti serta `lph_invoice_paid_at` tersedia.
- Transaksi baru dilarang menulis metadata legacy ini dan wajib membuat Invoice audience `GOVERNMENT` beserta Payment terkait.
- Invoice LPH / Negara tidak menggunakan Termin 1–3 dan tidak memengaruhi Lead Deal atau aktivasi Project, tetapi pelunasannya menjadi prasyarat Sertifikat.

## Aturan Pembentukan Nama Project

- `project_number` dibentuk concurrency-safe berdasarkan ID Klien dan urutan Project milik Client.
- `project_name` dibentuk otomatis dengan pola `{project_number} — {service_type}`, misalnya `PRJ/PHC/2026/0001-02 — HALAL`. Nama tidak diinput manual dan tidak berubah saat profil Client diperbarui.

# Migration Recommendation

Contoh struktur minimal.

projects

- id
- client_id
- project_number
- project_name
- service_type
- package_type
- client_nominal
- partner_nominal
- payment_scheme
- installment_count
- lph_invoice_issuer
- lph_invoice_number
- lph_invoice_amount
- lph_invoice_due_date
- lph_invoice_paid_at
- lph_invoice_recorded_by
- status
- activated_at
- completed_at
- cancelled_at
- created_at
- updated_at
- deleted_at

Constraint yang direkomendasikan:

- index `client_id`
- unique `project_number`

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
