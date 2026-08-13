# Database - Invoices

## Tujuan

Dokumen ini menjelaskan entitas **Invoices** di dalam modul Payment pada PHC System.

Invoice merupakan dokumen penagihan. Invoice Aktivasi disiapkan dari Lead Draft yang lengkap; Invoice setelah aktivasi diterbitkan dalam konteks Project aktif.

Satu billing schedule dapat memiliki satu sampai tiga termin sesuai skema pembayaran yang disepakati.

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

File yang melekat pada Invoice berada di cabang `invoices` di bawah root Client/Project. Cabang ini terpisah dari `documents`; bukti transfer berada pada Payment terkait.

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

- XXXX = nomor urut dari ID Client yang telah dicadangkan pada Lead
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

Pengecualian Invoice Negara menggunakan nomor resmi dari dokumen penerbit sebagai `invoice_number`. Nomor tetap unik dan tidak menggunakan generator format PHC.

---

## Informasi Dasar

Minimal terdiri dari:

- project_id
- lead_id
- billing_group_id
- invoice_number
- invoice_type
- audience
- financial_direction
- partner_id (nullable)
- billing_snapshot (JSON)
- sequence
- subtotal
- discount_total
- total
- due_date
- issued_at
- notes

---

## Kontrak Kolom

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `project_id` | UUID | Ya | FK ke `projects.id`; boleh kosong hanya untuk Invoice Aktivasi Lead Draft sebelum approval pertama dan wajib diisi setelah konversi |
| `lead_id` | UUID | Ya | FK ke `leads.id`; wajib untuk Invoice Aktivasi pra-Deal dan dipertahankan untuk audit setelah Project terbentuk |
| `invoice_number` | string | Tidak | Nomor Invoice unik |
| `invoice_type` | enum | Tidak | `ACTIVATION`, `INSTALLMENT`, `GOVERNMENT`, atau `SETTLEMENT` |
| `billing_group_id` | UUID | Tidak | Identifier aman untuk pasangan Invoice event komersial |
| `audience` | enum | Tidak | `CLIENT`, `PARTNER`, atau `GOVERNMENT` |
| `financial_direction` | enum | Tidak | `RECEIVABLE` untuk tagihan masuk atau `PAYABLE` untuk kewajiban keluar PHC |
| `partner_id` | UUID | Ya | FK ke `partners.id`; hanya untuk audience `PARTNER` |
| `billing_snapshot` | JSON | Tidak | Snapshot penerima Invoice komersial atau penerbit Invoice Negara |
| `sequence` | unsigned integer | Tidak | Urutan Invoice dalam Project untuk jenis dan audience terkait |
| `subtotal` | decimal | Tidak | Nilai sebelum diskon |
| `discount_total` | decimal | Tidak | Nilai diskon; wajib nol pada Project Mitra |
| `total` | decimal/generated | Tidak | `subtotal - discount_total`; bukan input request |
| `status` | enum | Tidak | `DRAFT`, `PUBLISHED`, `PARTIAL`, `PAID`, atau `CANCELLED` |
| `issued_at` | timestamp | Tidak | Waktu Invoice dibuat/ditagihkan |
| `due_date` | date | Tidak | Tanggal jatuh tempo |
| `notes` | text | Ya | Keterangan Invoice, termasuk keterangan dari dokumen BPJPH |
| `published_at` | timestamp | Ya | Waktu Invoice diterbitkan ke penerima |
| `cancelled_at` | timestamp | Ya | Waktu Invoice dibatalkan |
| `created_at` | timestamp | Tidak | Waktu record dibuat |
| `updated_at` | timestamp | Tidak | Waktu record terakhir diperbarui |
| `deleted_at` | timestamp | Ya | Soft delete |

**Constraint:** unique `invoice_number`; unique (`project_id`, `invoice_type`, `sequence`, `audience`) setelah Project tersedia; unique (`lead_id`, `invoice_type`, `sequence`, `audience`) untuk Invoice pra-Deal.

Minimal salah satu dari `lead_id` atau `project_id` wajib tersedia. Invoice Aktivasi pra-Deal menggunakan `lead_id` dan `leads.reserved_client_id` untuk membentuk nomor Invoice; setelah approval termin pertama, sistem membuat Client/Project, mengisi `project_id`, dan tetap mempertahankan `lead_id` sebagai jejak asal.

## Proyeksi Worklist Invoice

Tabel UI `/dashboard/invoices` bukan representasi satu-baris-satu-record dari tabel `invoices`. Tabel tersebut merupakan read model/proyeksi yang menggabungkan Lead, Client, Project, Invoice, dan Payment per billing schedule.

Lead Draft yang data komersialnya lengkap wajib otomatis memiliki Draft Invoice Aktivasi dan muncul pada proyeksi. Proses otomatis wajib idempoten dan tidak boleh menyediakan action manual **Buat/Create Invoice**. Sebelum approval pembayaran aktivasi, UI menampilkan **Belum menjadi Klien** dan tidak mengekspos `reserved_client_id`. `clients.business_id` serta `project_number` ditampilkan setelah approval pertama membentuk/menghubungkan Client resmi dan membuat Project.

Kolom proyeksi wajib menyediakan:

- nomor urut;
- ID Klien;
- `project_number` atau status **Belum Terbentuk** untuk Lead pra-Deal;
- nama perusahaan;
- jenis Klien;
- PIC Finance/Accounting;
- skema/termin aktif dalam progres `x/x`;
- status termin aktif;
- tenggat termin aktif;
- action **Detail & Proses** pada kolom paling kanan.

Nominal transaksi, hasil bersih, status Invoice LPH/Negara, seluruh pasangan Invoice Klien/Mitra per termin, snapshot penerima, riwayat Payment dan bukti transfer, download, serta semua action kontekstual ditampilkan di dalam **Detail & Proses** dan tidak diduplikasi sebagai kolom tabel utama.

Invoice LPH / Negara tidak menjadi bagian Termin 1–3 karena merupakan satu Invoice audience `GOVERNMENT` pasca-audit yang dibayar PHC.

Status termin merupakan agregasi record Invoice dan Payment pada `billing_group_id` serta `sequence` yang sama. Proyeksi tidak boleh menduplikasi nominal atau menyimpan status agregat sebagai sumber kebenaran baru.

## Jenis Invoice

Menggunakan enum.

| Kode Enum | Label UI |
|---|---|
| `ACTIVATION` | Invoice Aktivasi |
| `INSTALLMENT` | Invoice Termin |
| `GOVERNMENT` | Invoice LPH / Negara |
| `SETTLEMENT` | Invoice Pelunasan |

Referensi:

workflow/pembayaran.md

---

## Audience Invoice

| Kode | Label UI | Rule |
|---|---|---|
| `CLIENT` | Klien | Wajib untuk semua Invoice komersial |
| `PARTNER` | Mitra | Cashback/kewajiban PHC kepada Mitra untuk Client bertipe Mitra |
| `GOVERNMENT` | BPJPH/Negara | Hanya untuk Invoice bertipe `GOVERNMENT` |

Rule:

- `partner_id` wajib kosong untuk audience Client.
- `partner_id` nullable untuk audience Partner dan hanya dipertahankan sebagai referensi kompatibilitas bila data Partner lama tersedia.
- Client Langsung hanya menghasilkan audience Client.
- Client Mitra menghasilkan pasangan audience Client dan Partner pada `billing_group_id` yang sama: Invoice Client merupakan `RECEIVABLE`, sedangkan Invoice Partner merupakan Cashback Mitra dengan arah `PAYABLE`.
- Invoice Client selalu `RECEIVABLE`; Invoice Partner Cashback selalu `PAYABLE`.
- Invoice LPH / Negara menggunakan arah `PAYABLE` PHC dan tidak ditagihkan kepada Klien.
- `billing_snapshot` Invoice Client dan Invoice Mitra pada pasangan komersial menyimpan identitas Klien yang sama. Audience serta nominal membedakan Invoice Klien dari Invoice Mitra.
- Invoice `GOVERNMENT` wajib memakai audience `GOVERNMENT`, `partner_id` kosong, dan `billing_group_id` UUID mandiri yang tidak dipasangkan dengan Invoice lain.
- `billing_snapshot` Invoice `GOVERNMENT` wajib bernilai tepat `{"issuer_name":"BPJPH","issuer_type":"GOVERNMENT"}`.

Dengan demikian, setiap commercial billing event Client Mitra memiliki tepat dua record: satu Invoice Client sebagai pembayaran masuk dan satu Invoice Cashback Mitra sebagai kewajiban keluar PHC.

Walaupun memiliki dua record Invoice, Client Mitra hanya memiliki satu action **Approve** pada UI untuk setiap termin. Action tersebut memverifikasi Payment Invoice Client, melunasi Invoice Client, dan mengunci nominal Cashback Mitra pada pasangan Invoice Partner dalam satu transaction. Invoice Cashback Mitra tidak harus Lunas untuk membuat status termin Lunas atau mengubah Lead menjadi Deal.

Pembayaran Cashback Mitra dicatat sebagai uang keluar PHC pada Invoice Partner. Bukti transfer cashback dapat disimpan pada Payment terkait, tetapi tidak memerlukan tombol approval termin kedua dan tidak mengubah status termin komersial.

Untuk Client Langsung, satu termin memiliki satu Invoice dan satu target Payment approval.

Rule pasangan berlaku untuk `ACTIVATION`, `INSTALLMENT`, dan `SETTLEMENT`. Invoice `GOVERNMENT` merupakan dokumen eksternal resmi, tidak otomatis digandakan menjadi Invoice Partner, memakai nomor resmi BPJPH, dan berstatus awal `PUBLISHED` saat file wajib disimpan.

Dokumen tagihan LPH tidak menggunakan entitas Invoice ini. Kontraknya berada pada `database/projects.md`.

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

Invoice setelah aktivasi memiliki relasi banyak-ke-satu ke Project.

---

Invoice Aktivasi pra-Deal memiliki relasi banyak-ke-satu ke Lead.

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

- Invoice Client (`RECEIVABLE`) menggunakan `projects.client_nominal`.
- Invoice Partner (`PAYABLE`) menggunakan `projects.partner_nominal` sebagai Cashback Mitra.
- `discount_total` wajib `0` pada kedua Invoice.
- Hasil bersih dihitung sebagai `projects.client_nominal - projects.partner_nominal` dan tidak dicatat sebagai diskon.
- `partner_nominal` tidak boleh melebihi `client_nominal`.

Untuk Client Langsung, Cashback Mitra adalah nol dan hasil bersih sama dengan `client_nominal`.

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

Tidak ada.

## Batas Termin

- `SINGLE_PAYMENT` menggunakan tepat satu termin.
- `INSTALLMENT` menggunakan dua atau tiga termin.
- Termin pertama bertipe `ACTIVATION`.
- Termin tengah, bila ada, bertipe `INSTALLMENT`.
- Termin terakhir bertipe `SETTLEMENT`.
- Draft termin berikutnya dibuat bertahap setelah billing group sebelumnya Lunas.

## Dokumen Invoice LPH / Negara

Invoice bertipe `GOVERNMENT` wajib memiliki satu file tagihan resmi LPH/BPJPH pada collection Spatie Media Library `government-invoice`.

Dokumen ini diterbitkan oleh pihak eksternal (LPH/BPJPH/Pemerintah). PHC System tidak membuat, menerbitkan, atau mencetak ulang PDF Invoice LPH / Negara. Sistem hanya menyimpan metadata untuk proses pembayaran dan file resmi yang diunggah. Route cetak PDF internal hanya berlaku untuk Invoice audience `CLIENT` dan `PARTNER`.

- File tersimpan pada model `Invoice`; tabel `invoices` tidak menambah kolom path, nama file, MIME type, atau ukuran file.
- Hanya actor dengan Permission dan Assignment yang sesuai mengunggah atau mengganti file saat Task `GOVERNMENT_INVOICE` dikerjakan dari worklist **Dokumen & Sertifikasi**.
- Finance hanya mengelola proses pembayaran dan verifikasinya.
- Setelah Invoice LPH / Negara beserta file wajib tersimpan, Project berpindah dari `WAITING_GOVERNMENT_INVOICE` ke `WAITING_CERTIFICATE`.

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

Invoice setelah aktivasi harus memiliki Project. Invoice Aktivasi pra-Deal menggunakan relasi Lead sampai Project terbentuk.

Invoice harus memiliki nominal.

Invoice yang telah Published tidak dapat mengubah nomor invoice.

Invoice yang telah Paid tidak dapat diubah.

Invoice yang Cancelled tidak menerima Payment.

Invoice Government hanya dapat dibuat setelah Workflow Operasional selesai.

Invoice Government hanya sah bila Project berstatus `WAITING_GOVERNMENT_INVOICE`, Task `GOVERNMENT_INVOICE` sedang `IN_PROGRESS` oleh PIC Admin Perusahaan, file `government-invoice` tersedia, nomor resmi BPJPH tersedia, dan nominal serta jatuh tempo valid.

Setelah transaksi Invoice Government berhasil, Project berubah menjadi `WAITING_CERTIFICATE`, Task `GOVERNMENT_INVOICE` menjadi `COMPLETED`, lalu sistem dispatch event domain `GovernmentInvoiceRecorded` setelah commit. Event ini menjadi jembatan resmi untuk Phase 24; listener Phase 24 membuat Task `CERTIFICATE_UPLOAD` secara idempoten.

Pasangan Invoice Mitra wajib memiliki `project_id`, `billing_group_id`, `invoice_type`, dan `sequence` yang sama tetapi audience berbeda.

Jumlah transaksi tidak dihitung dari jumlah Invoice. KPI transaction count menggunakan jumlah Project unik.

Status billing group komersial Mitra mengikuti Invoice audience Client. Invoice Cashback audience Partner mempunyai status pembayaran terpisah dan tidak menahan status termin, Deal, aktivasi, atau penyelesaian Project.

Data LPH pada Project tidak masuk perhitungan status billing group komersial dan harus dikecualikan dari KPI pendapatan/piutang Klien.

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
- lead_id
- invoice_type
- financial_direction
- status
- due_date
- notes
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
