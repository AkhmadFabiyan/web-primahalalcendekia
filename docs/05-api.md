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
/api/finance/invoices/01JZ8Z7YQZQ8S6X0M6YH2R7K9A
```

Contoh dilarang:

```text
/clients/{autoIncrementId}
/api/finance/invoices/{autoIncrementId}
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

## Status Manual dan Progress Otomatis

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

- `clientId` adalah UUID/ULID atau identifier aman route yang di-resolve ke satu Client; response Client dapat memuat banyak Project dan setiap operasi Project wajib memakai `projectId`
- status wajib berupa enum resmi sesuai jalur pada `07-status.md`
- `progress_percent` tidak diterima
- server menghitung label dan persentase dari status
- server menggunakan satu mapping global `07-status.md`; hasil Status–Progress tidak berbeda berdasarkan role atau endpoint pembaca
- seluruh response Project yang memuat tracker mengembalikan ketiga pasangan Status–Progress sesuai scope resource, termasuk response read-only untuk role tanpa izin mutation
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

PATCH /leads/{leadId}/cancel

Field komersial:

- `client_id`: nullable; pilih Client existing atau kosong untuk Client baru
- `client_type`: `DIRECT` atau `PARTNER`
- `client_nominal`
- `partner_nominal`: Cashback Mitra, wajib untuk `PARTNER` dan tidak boleh melebihi `client_nominal`

Untuk `DIRECT`, `partner_id` dan `partner_nominal` harus kosong.
Untuk `PARTNER`, identitas Mitra tidak diminta oleh form Lead. Sistem membentuk Invoice Klien dan Invoice Mitra menggunakan identitas Klien yang sama; `partner_id` tetap nullable untuk kompatibilitas data lama.

Response worklist Invoice mengembalikan `transaction_amount`, `partner_cashback`, dan `net_transaction_amount`. Nilai terakhir dihitung server-side sebagai `client_nominal - partner_nominal`.

API tidak menyediakan endpoint untuk menetapkan Lead menjadi Deal secara manual. Transisi `DRAFT` ke `DEAL` hanya dijalankan server setelah command approval pembayaran termin pertama berhasil.

Setiap Lead menghasilkan Project baru. Jika `client_id` diisi, Project ditambahkan ke Client existing; jika kosong, approval pertama membuat Client baru. Server dilarang memilih Client existing hanya berdasarkan nama perusahaan.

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

- Client dan Project tidak dibuat melalui endpoint Create umum; keduanya dibuat otomatis oleh command approval pembayaran termin pertama.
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

Mengelola Project internal yang berelasi banyak-ke-satu dengan Client. Setiap response dan mutation Project menggunakan `projectId` serta menampilkan `project_number`.

Contoh:

GET /projects

GET /clients/{clientId}/project

PATCH /clients/{clientId}/project

Project tetap memiliki UUID internal, tetapi API bisnis tidak mengekspos Business ID Project. Identitas bisnis pada request dan response menggunakan ID Client.

---

## Tasks

Mengelola antrean tugas hasil workflow.

Contoh:

GET /api/internal/tasks

GET /api/internal/tasks?task_type=DOCUMENT_UPLOAD

GET /api/internal/tasks/{taskId}

PATCH /api/internal/tasks/{taskId}/start

PATCH /api/internal/tasks/{taskId}/complete

GET /api/internal/tasks/uncompleted-count

Response daftar Task wajib menggunakan kolom default:

- No.
- Tanggal Masuk
- ID Klien
- Nomor Project
- Nama Usaha
- Layanan
- PIC Role
- Tugas
- Status
- Action

Status Task hanya menerima:

- `TODO`
- `IN_PROGRESS`
- `COMPLETED`

`PATCH /api/internal/tasks/{taskId}/start` melakukan klaim atomik pada scope Project + role: lock Task dan Assignment Project, memastikan Task masih `TODO`, lalu membuat PIC aktif bila belum ada. Seluruh Task aktif dan Task baru dengan role yang sama mewarisi PIC Project tersebut; Task yang dipilih diubah menjadi `IN_PROGRESS` dan diisi `started_at`. Hanya satu User pertama yang boleh menjadi PIC Project untuk role tersebut.

Task `TODO` tanpa PIC Project dapat dibaca oleh User dengan role pemiliknya. Setelah PIC Project untuk role tersebut ditetapkan, detail dan mutation seluruh Task role itu hanya dapat diakses oleh User pada `project_assignments`; `tasks.assigned_to` bukan sumber otorisasi mandiri. User lain dengan role sama menerima resource tidak tersedia. Actor monitoring hanya read-only; override Super Admin wajib alasan dan audit trail.

Task selesai tetap dikembalikan oleh endpoint daftar sesuai `task_type`; UI menampilkan status **Selesai**.

Task tidak menyediakan endpoint Create, Delete, atau Bulk Action. Task dibuat otomatis oleh event workflow.

Mutation Status Entry, Pendamping, dan Auditor tidak menerima status tujuan bebas. Setiap endpoint/action bisnis memetakan hasilnya ke transition map `07-status.md`, memvalidasi PIC aktif Project + role, status saat ini, prasyarat tahap, serta alasan revisi. Proses eksternal tidak berubah karena waktu; PIC mengirim konfirmasi milestone dan bukti yang diwajibkan. Integrasi webhook/API eksternal wajib memakai transition guard yang sama.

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

GET /api/finance/invoices

GET /api/finance/invoice-schedules

PATCH /api/finance/invoices/{invoiceId}

GET /api/finance/invoices/{invoiceId}

PATCH /api/finance/invoices/{invoiceId}/publish

POST /api/finance/leads/{leadId}/activation-invoices

Field wajib:

- `billing_group_id`
- `audience`: `CLIENT`, `PARTNER`, atau `GOVERNMENT` sesuai jenis Invoice
- `financial_direction`: `RECEIVABLE` untuk Invoice Klien atau `PAYABLE` untuk Cashback Mitra dan Invoice Negara
- `partner_id` untuk audience Partner
- `subtotal`
- `discount_total`
- `total`

`billing_snapshot` dibuat server dari Client atau Partner saat Invoice diterbitkan dan tidak diterima sebagai input bebas.

Untuk Client Mitra, API mengembalikan Invoice Client `RECEIVABLE` dan Invoice Cashback Mitra `PAYABLE` dalam satu `billing_group_id`. Keduanya memiliki konteks Lead/Project dan ID Client yang sama. Invoice Government tidak dipasangkan.

`discount_total` wajib `0` untuk seluruh Invoice pada skema Mitra.

Invoice LPH tidak tersedia pada endpoint Finance karena disimpan sebagai data Project.

Status termin Mitra menjadi Lunas setelah Invoice Client berstatus `PAID`. Status pembayaran Cashback Mitra dilacak terpisah dan tidak memicu atau menahan aktivasi.

Endpoint `invoice-schedules` merupakan proyeksi per Lead/Client dengan maksimal tiga termin. Lead Draft yang siap ditagihkan tetap muncul walaupun Invoice Aktivasi belum dibuat.

---

### Invoice LPH Project

Dikelola Admin Perusahaan di dalam scope Project, bukan melalui API Invoice/Payment.

Contoh:

```text
GET /api/projects/{projectId}/lph-invoice
PATCH /api/projects/{projectId}/lph-invoice
POST /api/projects/{projectId}/lph-invoice/document
POST /api/projects/{projectId}/lph-invoice/payment-proof
```

Field metadata:

- `lph_invoice_issuer`
- `lph_invoice_number`
- `lph_invoice_amount`
- `lph_invoice_due_date`
- `lph_invoice_paid_at`

Server menetapkan `lph_invoice_recorded_by` dari User terautentikasi. Mutation hanya tersedia bagi PIC Admin Perusahaan aktif pada Project atau Super Admin. File dokumen masuk collection `lph-invoice`; bukti pembayaran masuk collection `lph-payment-proof`. Endpoint ini tidak membuat record `invoices` atau `payments`.

---

### Payments

Mengelola pencatatan Pembayaran dan antrean operasional **Verifikasi Pembayaran**.

Contoh:

GET /api/finance/invoices/{invoiceId}/payments

POST /api/finance/invoices/{invoiceId}/payments

GET /api/finance/payment-verifications

PATCH /api/finance/payment-verifications/{paymentId}/start

POST /api/finance/payment-verifications/{paymentId}/verify

POST /api/finance/payment-verifications/{paymentId}/reject

Endpoint daftar hanya mengembalikan Payment yang perlu ditindaklanjuti pada menu **Verifikasi Pembayaran**. `start` memakai row lock untuk menetapkan PIC Finance pertama; setelah berhasil diklaim, detail dan action hanya dapat diakses PIC tersebut atau Super Admin sesuai aturan override.

Command `verify` dan `reject` bekerja terhadap Payment Invoice Client serta me-resolve Billing Group dan sequence dari Invoice terkait di sisi server. Untuk Client Mitra, verifikasi yang sama mengunci nominal Cashback Mitra secara atomik tetapi tidak menunggu Payment cashback. Tidak ada tombol approval termin kedua untuk Invoice Cashback. Approval pembayaran pertama tetap memicu transisi Lead menjadi `DEAL`, aktivasi Invoice, pembuatan Client, dan pembuatan Project sesuai workflow.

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

GET /api/finance/invoices?audience=PARTNER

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
- Client Mitra wajib memiliki Nominal Client dan Nominal Partner; identitas Partner terpisah tidak menjadi prasyarat.
- Pasangan Invoice Mitra wajib menggunakan satu billing group.
- Discount Invoice Mitra wajib nol.

---

# Business Rule

API tidak boleh mengizinkan proses yang melanggar Workflow.

Contoh:

Tidak boleh membuat Sertifikat apabila Workflow belum selesai.

Tidak boleh membuat Payment apabila Invoice belum ada.

Invoice Aktivasi dapat disiapkan untuk Lead Draft yang data komersialnya lengkap. Invoice termin lanjutan hanya dapat dibuat setelah Project aktif dan billing group sebelumnya Lunas.

Data operasional tidak menyediakan Create generik, Delete, atau Bulk Action. Create manual hanya tersedia untuk Leads. Invoice dibuat melalui context action; Client dan Project diaktifkan otomatis setelah approval pembayaran pertama. Aksi **Buat Akun** tetap khusus Super Admin.

Referensi:

02-workflow.md

07-status.md

---

# Activity Log

Seluruh endpoint yang mengubah data wajib membuat Activity Log.

Setiap response detail Project yang memuat Activity Log menggunakan projection minimum berikut:

```json
{
  "log_id": "LOG-0001",
  "timestamp": "2026-08-08T10:00:00+07:00",
  "client_id": "PHC-HAL-2026-0001",
  "client_name": "Nama Klien",
  "division": "Entry",
  "previous_status": "Menunggu Dokumen Klien",
  "new_status": "Dokumen Belum Lengkap",
  "note": "Dokumen perlu dilengkapi.",
  "updated_by": "Nama User"
}
```

Aturan:

- `log_id` dibuat server-side dalam format `LOG-XXXX` dan tidak diterima dari request;
- ID Log bukan Primary Key atau parameter route;
- ID/Nama Klien di-resolve dari relasi Project–Client;
- `updated_by` di-resolve dari relasi `causer` dan bernilai **Sistem** untuk event otomatis;
- status menggunakan label UI resmi dari enum yang tersimpan pada snapshot Activity Log;
- daftar diurutkan berdasarkan `timestamp` terbaru dan dipaginasi server-side;
- response tetap mengikuti authorization Project dan tidak boleh membuka log Project di luar scope User.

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

Lead Draft siap ditagihkan

↓

Notifikasi Invoice Aktivasi ke Finance

Invoice Dibuat

↓

Notifikasi Klien

Pembayaran Diverifikasi

↓

Notifikasi Admin Perusahaan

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
