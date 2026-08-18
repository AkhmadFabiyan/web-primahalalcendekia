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

Payment memengaruhi status Invoice setelah diverifikasi. Approval pembayaran termin pertama juga menjadi trigger domain otomatis untuk mengubah Lead menjadi Deal dan Project menjadi Aktif.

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
| `payment_method` | enum | Tidak | `BANK_TRANSFER`, `VIRTUAL_ACCOUNT`, `QRIS`, `CASH`, atau `PAYMENT_GATEWAY` |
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

Tidak ada.

## Bukti Pembayaran

Payment dapat memiliki:

- file bukti transfer
- foto bukti pembayaran
- dokumen pendukung

File disimpan melalui Spatie Media Library pada collection `payment-proofs`. Tabel Payments tidak menyimpan path atau metadata fisik file.

Media bukti pembayaran berada di bawah root Client dan Project pada cabang Invoice/Payment terkait. Bukti pembayaran tidak disimpan atau diduplikasi sebagai Document persyaratan.

Pembayaran biaya LPH tidak menggunakan entitas Payment. Bukti pembayaran LPH disimpan pada collection `lph-payment-proof` milik Project sesuai `database/projects.md`.

---

## Verifikasi

Minimal terdiri dari:

- verified_by
- verified_at
- verification_notes

Untuk Client Mitra, Invoice Client dan Invoice Cashback memiliki arah pembayaran berbeda. Verifikasi termin dilakukan melalui satu command approval berdasarkan `billing_group_id` dan `sequence`. Command wajib:

- memastikan Payment Invoice Klien tersedia dan berstatus `PENDING`;
- mengunci Payment Klien serta pasangan Invoice Client dan Cashback;
- memverifikasi Payment Klien dan mengunci nominal Cashback dalam satu transaksi;
- menggagalkan seluruh perubahan jika salah satu record tidak valid;
- mengubah Lead menjadi `DEAL` dan Project menjadi `ACTIVE` hanya untuk approval termin pertama.

Payment Cashback Mitra merupakan uang keluar PHC. Payment tersebut dapat memiliki bukti transfer dan status sendiri, tetapi tidak memerlukan action approval termin tambahan serta tidak memengaruhi status termin atau Deal.

UI memakai satu action **Catat Pembayaran** untuk Invoice Klien maupun Invoice Mitra. `invoice_id` terpilih menjadi satu-satunya pembeda target transaksi; UI tidak menyediakan action atau form pembayaran Mitra yang terpisah.

Untuk Client Langsung, command yang sama bekerja terhadap satu Payment dan satu Invoice.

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

| Kode | Label UI |
|---|---|
| `BANK_TRANSFER` | Transfer Bank |
| `VIRTUAL_ACCOUNT` | Rekening Virtual |
| `QRIS` | QRIS |
| `CASH` | Tunai |
| `PAYMENT_GATEWAY` | Gerbang Pembayaran |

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

Ketika Lead Draft dibatalkan, Payment yang masih Pending berubah menjadi Rejected dengan alasan pembatalan. Payment yang telah Verified atau Rejected tidak diubah dan tetap disimpan sebagai histori audit.

Invoice dianggap lunas berdasarkan total Payment berstatus Verified.

Status Lead `DEAL` tidak boleh dipicu oleh Payment parsial. Approval termin pertama hanya berhasil apabila seluruh nominal wajib pada billing group termin pertama menjadi Lunas.

Data pembayaran LPH pada Project tidak memengaruhi status Lead, Project Activation, atau termin komersial.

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
