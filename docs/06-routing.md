# 06. Routing

## Tujuan

Dokumen ini mendefinisikan seluruh Route (URL) yang digunakan pada PHC System.

Dokumen ini hanya menjelaskan struktur navigasi aplikasi.

Dokumen ini tidak menjelaskan business logic maupun workflow.

Endpoint internal `GET /dashboard/navigation-badges` mengembalikan satu snapshot badge navigasi sesuai Permission dan scope User terautentikasi. Endpoint dipanggil setelah event invalidasi Reverb, bukan melalui polling berkala, dan tidak menjadi menu atau route bisnis yang dapat dioperasikan pengguna.

---

# Referensi

Dokumen terkait:

- 00-overview.md
- 02-workflow.md
- 03-role-permission.md
- 05-api.md
- 09-ui-ux.md

---

# Prinsip Routing

PHC System menggunakan route berbasis objek bisnis dan workspace pekerjaan. Prefix workspace membantu orientasi pengguna, tetapi bukan pengganti authorization.

Route operasional mengikuti pekerjaan role; route resource bersama seperti Client tetap berbasis modul. Workflow menentukan record/action yang tersedia, sedangkan policy dan Assignment menentukan izin akhirnya.

Contoh:

✓ /clients

✓ /projects

✓ /dashboard/invoices

✓ /dashboard/payment-verifications

✓ /workspace/plotting

✓ /workspace/document-sihalal

✗ /tasks

Nama route workspace tidak memberikan izin otomatis. Setiap request tetap wajib melalui authentication, policy, permission, ownership scope, dan Assignment.

---

# Struktur Routing

/

├── login

├── dashboard

├── leads

├── clients

├── workspace

├── finance

├── notifications

├── reports

├── settings

├── users

└── profile

---

# Public Route

Route yang tidak membutuhkan Login.

| Route | Keterangan |
|--------|------------|
| /login | Login |
| /forgot-password | Lupa Password |

---

# Protected Route

Seluruh Route berikut memerlukan Login.

---

## Dashboard

Route

```
/dashboard
```

Deskripsi

Dashboard utama sistem.

Untuk role Klien, route ini merupakan satu-satunya protected route dan berfungsi sebagai portal read-only untuk seluruh data miliknya.

Resolver Dashboard berdasarkan Role:

- seluruh staf internal selain Super Admin: Dashboard Progres Operasional organisasi
- Super Admin: Dashboard Administrasi Sistem
- Klien: Dashboard Klien self-scoped

Dashboard Progres Operasional menampilkan struktur KPI, ringkasan tahap, panduan cepat, chart, dan daftar prioritas sesuai `ui/dashboard.md`.

Referensi UI

ui/dashboard.md

Hak Akses

Semua Role.

Mode Klien:

- hanya menampilkan data berdasarkan `client_id` pada User yang sedang Login
- tidak menerima `client_id` atau `project_id` sebagai penentu scope
- seluruh detail dibuka sebagai section, tab, drawer, atau modal di `/dashboard`

Status progress diubah dari detail Client, drawer Dashboard, atau detail Tugas. Tidak dibuat route halaman terpisah untuk setiap status.

---

## Leads

Route

```
/leads
```

Deskripsi

Manajemen Lead.

Menu:

- Daftar Lead
- Tambah Lead
- Edit Lead
- Deal
- Batal

Referensi

workflow/marketing.md

Hak Akses

- Super Admin
- Marketing

Read Only:

- Direktur
- Manager Operasional

---

## Clients


├── notifications

├── reports

├── settings

├── users

└── profile

---

# Public Route

Route yang tidak membutuhkan Login.

| Route | Keterangan |
|--------|------------|
| / | Landing page publik baru berbasis Tailwind CSS, daisyUI, dan Alpine.js |
| /klien | Daftar klien tersertifikasi |
| /login | Login |
| /forgot-password | Lupa Password |

---

# Protected Route

Seluruh Route berikut memerlukan Login.

---

## Dashboard

Route

```
/dashboard
```

Deskripsi

Dashboard utama sistem.

Untuk role Klien, route ini merupakan satu-satunya protected route dan berfungsi sebagai portal read-only untuk seluruh data miliknya.

Resolver Dashboard berdasarkan Role:

- seluruh staf internal selain Super Admin: Dashboard Progres Operasional organisasi
- Super Admin: Dashboard Administrasi Sistem
- Klien: Dashboard Klien self-scoped

Dashboard Progres Operasional menampilkan struktur KPI, ringkasan tahap, panduan cepat, chart, dan daftar prioritas sesuai `ui/dashboard.md`.

Referensi UI

ui/dashboard.md

Hak Akses

Semua Role.

Mode Klien:

- hanya menampilkan data berdasarkan `client_id` pada User yang sedang Login
- tidak menerima `client_id` atau `project_id` sebagai penentu scope
- seluruh detail dibuka sebagai section, tab, drawer, atau modal di `/dashboard`

Status progress diubah dari detail Client, drawer Dashboard, atau detail Tugas. Tidak dibuat route halaman terpisah untuk setiap status.

---

## Leads

Route

```
/leads
```

Deskripsi

Manajemen Lead.

Menu:

- Daftar Lead
- Tambah Lead
- Edit Lead
- Deal
- Batal

Referensi

workflow/marketing.md

Hak Akses

- Super Admin
- Marketing

Read Only:

- Direktur
- Manager Operasional

---

## Clients

Route

```
/clients
```

Deskripsi

Daftar seluruh profil perusahaan Klien.

Halaman ini berisikan tabel data utama Klien. Jika baris diklik, detail menampilkan profil Klien dan daftar Project miliknya.

Referensi

database/clients.md

ui/klien.md

Hak Akses

Semua role internal.

Hak Edit mengikuti Permission.

Role Klien tidak dapat mengakses route ini.

---

## Projects

Route

```
/projects
```

Deskripsi

Daftar operasional seluruh Project yang berjalan (Project Workspace).

Klik baris pada halaman ini akan membuka Drawer (Slide-Over) yang menampilkan detail Workspace Project (Tab Ringkasan, Workflow, Dokumen, Pembayaran, dll).

Project merupakan pusat proses internal, tetapi memiliki Business ID yang direpresentasikan dalam `project_name` (misal: `PHC-HAL-2026-0001 — HALAL`).

Setiap Project memiliki Drawer dengan Tab:

- Ringkasan
- Workflow
- Dokumen
- Invoice & Pembayaran, termasuk Invoice LPH / Negara
- Activity Log
- Notification
- Sertifikat

Referensi

database/projects.md

ui/klien.md

Hak Akses

Semua role internal sesuai permission dan Assignment.

Role Klien tidak dapat mengakses route ini.

Membuka sebuah baris akan memunculkan View/Slide-Over Action (Drawer) di halaman yang sama. Tidak mengarah ke halaman baru.

---

## Client Detail Profile

Route

```
/clients/{clientId}
```

Deskripsi

Menampilkan detail profil Klien beserta daftar Project miliknya. Project baru tetap dibuat melalui workflow Lead, bukan tombol Create generik pada Client.
*Catatan UI/UX:* Pada halaman Project Workspace (Drawer) (atau Profil ini jika relevan), wajib disediakan komponen UI berupa folder untuk manajemen file menggunakan plugin `mwguerra/filemanager`.

Referensi

ui/klien.md

Hak Akses

Semua role internal dapat melihat. Action mengikuti permission dan Assignment.

Role Klien tidak dapat mengakses route ini.

---

## Role Workspaces

Route

```text
/workspace
```

Deskripsi

Workspace operasional berdasarkan pekerjaan setiap role. Pengguna tidak melihat menu generik `Tasks` atau `Tugas`; record Task tetap dipakai di backend untuk antrean, assignment, SLA, dan histori.

Route workspace utama:

```text
/workspace/document-sihalal
/workspace/plotting
/workspace/audit-scheduling
/workspace/audit-findings
/dashboard/invoices
/dashboard/invoices/{record}
/dashboard/payment-verifications
```

Setiap route memetakan satu atau beberapa `task_type` secara internal dan memakai policy role serta Assignment. Record yang selesai tetap terlihat pada tab atau filter histori workspace, bukan sebagai menu tugas tersendiri. Judul halaman, breadcrumb, tab browser, empty state, dan label tabel wajib memakai nama proses bisnis pada navigation; istilah model internal `Task` tidak boleh ditampilkan kepada pengguna.

Tabel workspace role menggunakan kolom default **No, Tanggal Masuk, ID Klien, Nomor Project, Nama Usaha, Layanan, PIC Role, Proses, Status, dan Action**. Task pada Project yang belum memiliki PIC untuk role terkait terlihat bagi role pemiliknya. Setelah action **Mulai Proses** pertama berhasil, User menjadi satu-satunya PIC role tersebut pada Project dan seluruh Task role yang sama mengikuti PIC Project itu. Route langsung oleh User lain dengan role sama diperlakukan sebagai resource tidak tersedia.

Workspace tidak menyediakan dropdown status workflow bebas. Status berpindah melalui action bisnis sesuai transition map. Tahap eksternal tetap berstatus menunggu sampai PIC Project mengonfirmasi hasilnya; waktu berlalu sendiri tidak memajukan workflow.

`/workspace/document-sihalal` merupakan worklist tunggal **Dokumen & Sertifikasi** tanpa tab untuk Task `DOCUMENT_UPLOAD`, `GOVERNMENT_INVOICE`, dan `CERTIFICATE_UPLOAD`. Route `/workspace/lph-invoice`, `/workspace/government-invoice`, dan `/workspace/certificate-upload` hanya redirect kompatibilitas ke route ini.

Referensi

ui/tugas.md

Hak Akses

- Super Admin
- Manager Operasional
- Admin Perusahaan
- Finance
- Entry
- SPV Entry
- Pendamping Auditor
- Auditor

Menu pekerjaan setiap role menampilkan badge angka berisi jumlah Task internal milik User yang belum berstatus **Selesai**.

Halaman Tugas dan seluruh subroute tugas tidak menyediakan Create, Delete, atau Bulk Action.

---

## Admin Perusahaan — Dokumen & Sertifikasi

Route:

```text
/workspace/document-sihalal
```

Navigation menu **Dokumen & Sertifikasi** menampilkan Task `DOCUMENT_UPLOAD`, `GOVERNMENT_INVOICE`, dan `CERTIFICATE_UPLOAD` sebagai baris dalam scope Permission serta Assignment aktif. Tabel tidak memakai tab dan mempertahankan kolom default proses **No, Tanggal Masuk, ID Klien, Nomor Project, Nama Usaha, Layanan, PIC Role, Proses, Status, dan Action**.

Action kontekstual mengikuti `task_type`. Upload Invoice LPH/Negara tetap membuat satu Invoice audience `GOVERNMENT`; pembayaran dan verifikasinya diproses pada workspace Finance. Upload Sertifikat tetap tersedia hanya setelah prasyarat workflow terpenuhi.

Hak akses mutation:

- PIC Admin Perusahaan aktif pada Project;
- Super Admin.

Manager Operasional dan Direktur dapat melihat read-only sesuai permission. Finance hanya menangani pembayaran setelah Invoice diterbitkan; Klien tidak menerima tagihan ini.

---

## Finance — Penagihan & Pembayaran

Route

```text
/dashboard/invoices
```

Deskripsi

Workspace billing schedule per Lead/Project untuk membuat dan menerbitkan Invoice, mencatat bukti pembayaran, mengelola Termin, jatuh tempo, cashback Mitra, mencetak Invoice, memverifikasi/menolak Payment, dan melihat histori pada baris yang sama.

Referensi

database/invoices.md

database/payments.md

ui/pembayaran.md

Route detail:

```text
/dashboard/invoices/{record}
```

Detail billing schedule memiliki tab **Ringkasan**, **Invoice**, **Pembayaran**, dan **Histori**. Client Mitra menampilkan pasangan Invoice Klien dan Mitra; approval pembayaran Klien dilakukan dari action Termin terkait.

Invoice LPH tidak dapat dikelola Finance. Pengelolaannya berada pada baris Task `GOVERNMENT_INVOICE` di `/workspace/document-sihalal`.

---

## Route lama — Verifikasi Pembayaran

Route:

```text
/dashboard/payment-verifications
```

`/dashboard/payment-verifications` tidak diregistrasikan sebagai navigation dan tidak menjadi workflow resmi baru. Seluruh action **Lihat Bukti**, **Verifikasi Pembayaran**, dan **Tolak Pembayaran** dilakukan dari `/dashboard/invoices` pada Termin terkait. Approval Termin 1 yang membuat Invoice Client lunas menjalankan transisi Lead Deal serta Project Aktif secara atomik.

Satu Payment hanya dapat diklaim satu PIC Finance. Setelah diklaim melalui **Kerjakan**, detail/action hanya dapat diakses PIC tersebut, kecuali monitoring atau override berizin.

Hak Akses

Finance

Super Admin

Read Only:

Direktur

Manager Operasional

Marketing

Admin Perusahaan

---

### Histori Payment pada Invoice

Route

```text
/dashboard/invoices/{record}?tab=pembayaran
```

Deskripsi

Daftar histori Payment milik satu Invoice, termasuk bukti, nominal snapshot, status verifikasi, verifier, alasan penolakan, dan timestamp. Antrean operasional Payment yang menunggu tindakan berada pada `/dashboard/payment-verifications`.

Referensi

database/payments.md

Hak Akses

Finance

Super Admin

Read Only:

Direktur

Manager Operasional

---

## Notifications

Route

```
/notifications
```

Deskripsi

Daftar seluruh notifikasi milik User yang sedang Login.

Referensi

08-notification.md

Hak Akses

Semua role internal.

Notifikasi role Klien ditampilkan di `/dashboard`, bukan melalui route ini.

---

## Reports

Route

```
/reports
```

Deskripsi

Laporan operasional.

Referensi

ui/laporan.md

Hak Akses

Manager Operasional

Direktur

Super Admin

---

## Users

Route

```
/users
```

Deskripsi

Manajemen User.

Hak Akses

Super Admin

---

## Settings

Route

```
/dashboard/system-preference
```

Deskripsi

Pengaturan sistem dan media landing page.

Hak Akses

User dengan Permission Shield `Manage:SystemPreference` atau `Override:Workflow`.

---

## Profile

Route

```
/profile
```

Deskripsi

Profil User yang sedang Login.

Hak Akses

Semua role internal.

Profil role Klien ditampilkan di `/dashboard`.

---

# Dynamic Route

Seluruh parameter dynamic route wajib menggunakan identifier aman:

- UUID atau ULID untuk primary key internal;
- Business ID yang memang ditetapkan sebagai identifier publik, seperti ID Klien atau Nomor Invoice;
- tidak menggunakan auto-increment integer, angka berurutan, atau pola `1..x`.

Parameter seperti `{clientId}`, `{invoiceId}`, `{paymentId}`, `{taskId}`, `{documentId}`, `{certificateId}`, dan `{userId}` berarti UUID/ULID atau identifier aman yang di-resolve server, bukan angka database berurutan.

Project

```
/clients/{clientId}/project
```

Client

```
/clients/{clientId}
```

Invoice

```
/dashboard/invoices/{record}
```

Histori Payment dibuka pada tab **Pembayaran** di `/dashboard/invoices/{record}`. Payment `PENDING` yang membutuhkan tindakan juga diproyeksikan ke antrean operasional `/dashboard/payment-verifications`; hasil verifikasi tetap tercatat pada detail Invoice.

Record Task tidak memiliki route detail atau CRUD generik. Action **Lihat Detail** dari workspace pekerjaan membuka data Client/Project terkait, sedangkan operasi Task dilakukan melalui action workflow pada workspace tersebut.

Document

```
/documents/{documentId}
```

Certificate

```
/certificates/{certificateId}
```

User

```
/users/{userId}
```

---

# Route Guard

Setiap Route memiliki Middleware.

Contoh:

Auth

↓

Role

↓

Permission

↓

Render Page

Apabila User tidak memiliki izin, sistem melakukan redirect ke route aman yang dapat diakses User, dengan prioritas `/dashboard`.

Sistem tidak menampilkan halaman penolakan akses. Redirect dapat disertai pesan netral seperti:

`Halaman tidak tersedia untuk akun Anda.`

Menu, tombol, tab, shortcut, dan link menuju route tersebut tidak dirender sejak awal.

Khusus role Klien:

- `/dashboard` diizinkan
- seluruh protected route lain diarahkan kembali ke `/dashboard`
- dynamic route dengan ID Client, Project, Invoice, Payment, Document, atau Certificate tidak boleh dibuka

Route Guard tetap menjalankan authorization pada server. Penyembunyian navigation bukan mekanisme keamanan.

---

# Navigasi Sidebar

Sidebar mengikuti Role.

Contoh

Marketing

- Dashboard
- Leads
- Clients

Finance

- Dashboard
- Clients
- Penagihan & Pembayaran

Entry

- Dashboard
- Plotting
- Clients

Direktur

- Dashboard
- Clients
- Reports

Super Admin

- Dashboard Administrasi Sistem
- Semua Menu

Klien

- Dashboard

Admin Perusahaan, Entry, SPV Entry, Auditor, Pendamping Auditor, dan Finance wajib memiliki menu bernama sesuai pekerjaan masing-masing dengan badge jumlah item yang belum **Selesai**.

Navigation operasional resmi:

1. Leads
2. Penagihan & Pembayaran
3. Dokumen & Sertifikasi
4. Plotting
5. Booking Jadwal Audit
6. Temuan Audit

Visibility setiap menu mengikuti Role, Permission, status workflow, dan Assignment. Email akun serta password SIHALAL, proses Invoice LPH/Negara, dan proses Sertifikat berada sebagai baris pada menu **Dokumen & Sertifikasi** tanpa tab. Kredensial mengikuti kontrak penyimpanan terenkripsi.

Seluruh role internal selain Super Admin melihat Dashboard Progres Operasional yang sama. Perbedaan role hanya memengaruhi action, dropdown yang dapat diubah, dan menu lain yang dirender.

Referensi

03-role-permission.md

---

# Breadcrumb

Seluruh halaman menggunakan Breadcrumb.

Contoh

Dashboard

↓

Klien

↓

PHC-HAL-2026-0001

---

# URL Convention

Gunakan:

- huruf kecil
- kebab-case
- plural
- route parameter aman berbasis UUID/ULID atau Business ID yang disetujui

Contoh

```
/projects
/project-types
/document-types
```

Jangan gunakan

```
/Project

/getProjects

/createInvoice

/clients/{autoIncrementId}

/dashboard/invoices/{autoIncrementId}
```

Route dengan contoh angka berurutan dilarang karena mudah ditebak dan dapat membuka risiko enumeration. Jika perlu contoh dynamic route, gunakan placeholder seperti `/clients/{clientId}` atau contoh UUID/ULID.

---

# Query Parameter

Filtering

```
/projects?status=active
```

Searching

```
/projects?search=ayam
```

Sorting

```
/projects?sort_by=created_at
```

Pagination

```
/projects?page=2
```

---

# Referensi

Routing hanya menjelaskan URL.

Business Process:

01-business.md

Workflow:

02-workflow.md

Permission:

03-role-permission.md

API:

05-api.md

UI:

09-ui-ux.md
