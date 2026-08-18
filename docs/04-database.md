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
- database/audits.md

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
- database/audits.md
- database/landing-pages.md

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

## Landing Page

Entitas singleton `landing_pages` menjadi pemilik media landing page. File fisik hero, logo klien, dan galeri disimpan oleh Spatie Media Library melalui collection terpisah; tabel `landing_pages` tidak menyimpan path, MIME type, atau ukuran file.

Referensi:

database/landing-pages.md

---

## Plotting

Mempertahankan struktur historis daftar Bahan dan Menu. Workflow aktif memakai dokumen Project berkode `BAHAN` dan `MENU` sebagai sumber kebenaran; workspace Plotting tidak menambah record manual baru.

Referensi:

database/plottings.md

---

## Audit

Menyimpan jadwal audit, histori perubahan jadwal, checklist, dan temuan audit. Bukti fisik audit tetap menggunakan `documents` pada kategori `AUDIT_EVIDENCE`.

Referensi:

database/audits.md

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

Setiap Project wajib memiliki Activity Log sejak record Project dibuat. Log Project menggunakan UUID sebagai Primary Key dan ID Log tampilan `LOG-XXXX`; ID/Nama Klien serta nama updater diturunkan dari relasi dan tidak disimpan ulang.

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

├──── dimiliki oleh ─► Client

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

Nomor tersebut merupakan Business ID Client. Setiap Project memiliki `project_number` unik agar beberapa Project milik Client yang sama dapat dibedakan.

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

ID Client menjadi Business ID utama Client dan dapat digunakan oleh banyak Project. Setiap Project memiliki UUID internal dan `project_number` unik; `projects.client_id` menggunakan foreign key serta index biasa, bukan unique constraint.

Invoice LPH / Negara pasca-audit disimpan sebagai satu Invoice audience `GOVERNMENT` dan Payment terkait. Kolom `lph_invoice_*` serta collection `lph-invoice`/`lph-payment-proof` pada Project merupakan kontrak legacy dan tidak dipakai transaksi baru.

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

Memiliki banyak Project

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
