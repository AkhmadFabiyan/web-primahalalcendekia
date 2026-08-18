# 12. Development Rules

## Tujuan

Dokumen ini mendefinisikan standar pengembangan PHC System.

Seluruh Developer, AI Assistant, maupun Contributor wajib mengikuti aturan yang terdapat pada dokumen ini.

Dokumen ini menjadi acuan utama dalam proses implementasi, review, dan maintenance aplikasi.

---

# Referensi

Dokumen terkait:

- 04-database.md
- 05-api.md
- 06-routing.md
- 07-status.md
- 10-design-system.md
- 11-folder-structure.md
- engineering/README.md
- engineering/10-concurrency-and-realtime.md
- engineering/11-laravel-performance.md

---

# Prinsip Pengembangan

PHC System mengikuti prinsip berikut.

- Clean Code
- Modular
- Reusable
- Readable
- Scalable
- Secure
- Consistent

Kode yang mudah dipahami lebih diprioritaskan dibanding kode yang terlalu kompleks.

---

# Single Source of Truth

Seluruh aturan sistem hanya boleh memiliki satu sumber.

Contoh:

Status

↓

07-status.md

Role

↓

03-role-permission.md

Database

↓

04-database.md

Developer tidak diperbolehkan mendefinisikan ulang aturan tersebut di tempat lain.

---

# Business Rule

Business Rule tidak boleh ditulis langsung di UI.

Business Rule berada pada:

- Service
- Backend
- Domain Logic

UI hanya bertugas menampilkan data dan menerima input.

---

# Separation of Concern

Pisahkan tanggung jawab setiap layer.

UI internal menggunakan Filament Resource, Livewire, Volt, dan Blade. Business rule berada di Action atau Service Domain, lalu menggunakan Model, Query, dan Database. REST API hanya menjadi boundary integrasi eksternal; UI internal tidak memanggil API sendiri melalui Axios, `fetch`, Hook, atau API client browser.

Filament Resource / Livewire / Volt / Controller

↓

Action / Service Domain

↓

Model / Query / Database

Jangan mencampurkan beberapa tanggung jawab dalam satu file.

---

# Reusability

Apabila komponen telah tersedia, gunakan kembali.

Hindari membuat komponen baru dengan fungsi yang sama.

---

# DRY (Don't Repeat Yourself)

Logika yang sama tidak boleh ditulis berulang.

Gunakan:

- Helper
- Action atau Service Domain
- Blade Component atau komponen Filament/Livewire yang sudah ada

---

# KISS (Keep It Simple)

Gunakan solusi yang paling sederhana selama memenuhi kebutuhan.

Hindari abstraksi yang belum diperlukan.

---

# YAGNI (You Aren't Gonna Need It)

Jangan membuat fitur yang belum digunakan.

Implementasikan hanya kebutuhan yang telah disepakati.

---

# Penamaan

Gunakan nama yang jelas.

Baik

```
createInvoice()
```

Buruk

```
processData()
```

---

# Magic Number

Hindari angka tetap di dalam kode.

Buruk

```
if(status == 3)
```

Baik

```
if(status === PROJECT_STATUS.ACTIVE)
```

---

# Enum

Gunakan Enum untuk:

- Status
- Role
- Permission
- Notification Type
- Client Type
- Invoice Audience

Jangan menggunakan String bebas.

---

# Hardcode

Hindari Hardcode.

Contoh yang salah:

- Role
- Status
- Jenis Dokumen
- Jenis Invoice

Gunakan:

- Database
- Constant
- Enum

---

# Aturan Identitas Client dan Project

- Satu Client dapat memiliki banyak Project, termasuk lebih dari satu Project aktif.
- ID Client dicadangkan otomatis ketika Invoice Aktivasi dibuat dan digunakan tanpa perubahan ketika Lead menjadi Deal.
- Format ID Client/ID Klien wajib `PHC-HAL-YYYY-XXXX`.
- Project menggunakan UUID internal dan tidak memiliki Business ID yang ditampilkan.
- UI, pencarian, tugas, Invoice, dan laporan menggunakan ID Client.
- `projects.client_id` menggunakan foreign key dan index biasa, bukan unique constraint.
- Setiap Project wajib memiliki `project_number` unik dan seluruh query operasional harus di-scope menggunakan `project_id`.
- Seluruh Primary Key aplikasi wajib menggunakan UUID atau ULID.
- Route dan API tidak boleh menggunakan auto-increment integer, angka berurutan, atau pola `1..x`.
- Dynamic route hanya boleh menerima UUID/ULID atau Business ID yang memang aman untuk konteks tersebut.
- Server wajib resolve identifier route dan tetap menerapkan authorization serta ownership scope.

---

# Aturan Normalisasi Database

- Role hanya disimpan melalui tabel Spatie Permission; dilarang menambah `users.role`.
- Activity bisnis hanya disimpan melalui Spatie Activity Log pada tabel `activity_log`.
- Setiap Project wajib memiliki Activity Log sejak dibuat; event pembuatan Project dan log pertama disimpan atomik.
- Activity Log menggunakan UUID internal dan `log_code` unik berformat tampilan `LOG-XXXX`; `log_code` bukan route identifier.
- Perubahan before/after dan konteks aman disimpan di `activity_log.properties`, bukan kolom atau tabel audit kedua.
- ID/Nama Klien dan nama updater pada tabel log diturunkan dari relasi, bukan disimpan ulang.
- File dan metadata fisik hanya disimpan melalui Spatie Media Library.
- Documents, Payments, Certificates, dan Users tidak menyimpan path, MIME type, ukuran, atau nama file secara duplikat.
- Status baca Notification diturunkan dari `read_at`; dilarang menambah `is_read` atau kolom status baca kedua.
- Project Assignment hanya menyimpan User internal; Client diturunkan dari `projects.client_id`.
- Setiap Project memiliki maksimal satu Assignment aktif per role; mutation data role wajib memvalidasi PIC aktif pada `project_id` tersebut.
- Invoice LPH / Negara menggunakan satu record Invoice audience `GOVERNMENT`; upload dilakukan PIC Admin Perusahaan aktif atau Super Admin, sedangkan Payment diverifikasi Finance.
- Field turunan tidak disimpan kecuali sebagai cache yang memiliki aturan invalidation.
- Foreign key, unique constraint, check constraint, dan index wajib mengikuti `database/*.md`.

---

# Aturan Client Mitra

- Client Type menggunakan `DIRECT` atau `PARTNER`.
- `DIRECT` berarti Client menghubungi PHC tanpa perantara; `PARTNER` berarti Client masuk melalui Mitra/perantara.
- Client Type hanya memengaruhi sumber akuisisi, relasi Partner, dan skema komersial. Client Type tidak boleh membuat percabangan yang memindahkan pelaksanaan sertifikasi dari PHC kepada Client atau Partner.
- Seluruh workflow operasional pada kedua tipe tetap dikerjakan oleh PHC.
- `PARTNER` wajib memiliki `partner_id`, Nominal Client, dan Cashback Mitra; cashback tidak boleh melebihi Nominal Client.
- Setiap event penagihan komersial Mitra menghasilkan Invoice audience Client dan Partner pada satu billing group.
- Kedua Invoice menggunakan satu Project dan satu ID Client.
- `discount_total` wajib nol untuk Invoice Mitra.
- Transaction count dihitung dengan Project unik, bukan jumlah Invoice.
- Cashback Mitra, Hasil Bersih internal, dan Invoice Partner tidak boleh dikirim ke Role Klien.

---

# Aturan Aksi Operasional

- Create manual hanya tersedia pada Leads.
- Resource lanjutan dibuat oleh event workflow.
- Invoice komersial dibuat otomatis dan idempoten dari lifecycle Lead/Project; UI tidak menyediakan action Create/Buat Invoice.
- Authorization runtime wajib memeriksa Permission/Policy yang dikelola Filament Shield. Nama Role tidak boleh di-hardcode sebagai pengganti Permission pada Resource, Page, Action, Controller, atau domain service.
- Nama Role tetap boleh digunakan sebagai data tanggung jawab bisnis pada konfigurasi awal Role–Permission dan `project_assignments`, bukan sebagai capability check.
- Bulk Action dinonaktifkan.
- Delete dinonaktifkan.
- Context action yang tervalidasi tetap diperbolehkan sesuai Role dan status.
- **Buat Akun** adalah context action khusus Super Admin dan bukan Create generik.
- Pembuatan akun Klien tidak menerima input manual dan harus idempotent.

---

# Validation

Semua input wajib divalidasi.

Validasi dilakukan:

Frontend

↓

Backend

---

# Error Handling

Seluruh Error harus ditangani.

Minimal:

- Logging
- User Friendly Message
- HTTP Status yang sesuai

---

# Logging

Gunakan Activity Log untuk aktivitas bisnis.

Gunakan System Log untuk Error aplikasi.

Keduanya memiliki fungsi berbeda.

---

# Security

Seluruh Endpoint harus:

- Authentication
- Authorization
- Validation

Tidak boleh mempercayai input dari Client.

Khusus role Klien:

- ownership scope wajib diterapkan di query/service/backend
- gunakan `users.client_id` dari session atau token yang tervalidasi
- abaikan atau tolak `client_id` dan `project_id` dari request sebagai penentu scope
- endpoint self-scoped tidak boleh menerima arbitrary Client ID
- resource milik Client lain dikembalikan sebagai 404
- pengujian authorization lintas Client wajib tersedia

Perilaku akses tanpa kewenangan:

- UI tidak merender menu, tombol, tab, action, atau link yang tidak diizinkan.
- Web route mengarahkan User ke halaman aman yang dapat diakses, dengan prioritas `/dashboard`.
- Aplikasi tidak menampilkan halaman penolakan akses.
- API memperlakukan resource di luar scope sebagai tidak tersedia dan mengembalikan 404.
- Policy, middleware, query scope, serta ownership check tetap wajib; menyembunyikan UI saja tidak cukup.

---

# Permission

Seluruh Action harus memeriksa Permission.

Contoh:

Delete Invoice

↓

Cek Permission

↓

Eksekusi

---

# Workflow

Workflow wajib mengikuti:

02-workflow.md

Developer tidak boleh mengubah alur Workflow tanpa memperbarui dokumentasi.

---

# Status

Seluruh Status wajib menggunakan:

07-status.md

Tidak diperbolehkan membuat Status baru secara langsung di kode.

---

# API

Seluruh Endpoint mengikuti:

05-api.md

Format Response harus konsisten.

---

# Database

Perubahan struktur Database wajib diperbarui pada:

04-database.md

dan

database/*.md

---

# UI

Seluruh UI mengikuti:

09-ui-ux.md

dan

10-design-system.md

---

# Folder Structure

Seluruh file mengikuti:

11-folder-structure.md

---

# Import

Gunakan Absolute Import.

Contoh

```
@/modules/projects
```

Hindari Relative Import yang terlalu panjang.

---

# Comment

Komentar hanya digunakan apabila benar-benar diperlukan.

Hindari komentar yang menjelaskan sesuatu yang sudah jelas.

Buruk

```ts
// tambah invoice
createInvoice()
```

Baik

```ts
// Invoice Aktivasi harus dibuat sebelum Project menjadi Aktif.
```

---

# TODO

Gunakan format:

```
TODO:
FIXME:
NOTE:
```

Jangan menggunakan komentar acak.

---

# Console

Tidak boleh ada:

```
console.log()
```

pada Production.

---

# Testing

Minimal lakukan pengujian pada:

- Business Logic
- Workflow
- API
- Validation
- Authorization lintas Client
- Concurrent write pada Payment, Invoice, workflow, dan numbering
- Realtime authorization, reconnect, duplicate event, dan event setelah commit

---

# Performance

Hindari:

- Query berulang
- Render berulang
- Request API yang tidak diperlukan

Gunakan:

- Pagination
- Lazy Loading
- Caching apabila diperlukan
- Queue untuk pekerjaan berat
- Laravel Reverb untuk server push tanpa polling terus-menerus
- Optimistic atau pessimistic locking sesuai risiko konflik
- Performance budget p95/p99 dan query-count test pada halaman kritis

Aturan wajib:

- Update bersamaan tidak boleh saling menimpa pada data kritis.
- Conflict optimistic lock dikembalikan sebagai HTTP 409 dan tidak disimpan paksa.
- Payment, Invoice numbering, billing group, dan workflow transition wajib aman terhadap request paralel.
- Broadcast, Notification, dan job yang bergantung pada transaction dikirim setelah commit.
- Polling bukan mekanisme utama pembaruan UI; gunakan Laravel Reverb dan private channel terotorisasi.
- Cache hanya diinvalidasi setelah perubahan efektif dan transaction berhasil commit.
- Update no-op tidak boleh memicu cache recompute, job agregat, atau broadcast.
- Cache Dashboard menggunakan dependency map, versioned key, dan debounce untuk burst event.
- Browser Dashboard Sistem mengambil satu snapshot awal lalu menerima perubahan melalui Reverb.
- Heartbeat kesehatan berjalan server-side; hasil yang tidak berubah tidak dibroadcast ulang.
- Octane hanya boleh diaktifkan setelah benchmark dan audit state isolation.

Referensi rinci:

- `engineering/04-request-efficiency.md`
- `engineering/05-database-efficiency.md`
- `engineering/10-concurrency-and-realtime.md`
- `engineering/11-laravel-performance.md`
- `engineering/12-codebase-hygiene.md`
- `engineering/13-event-driven-cache-and-system-dashboard.md`

---

# Unused File dan Dead Code

- File, kode, dependency, asset, route, config, event, listener, dan job yang terbukti tidak digunakan harus dibersihkan.
- Penghapusan wajib melalui inventaris, pemeriksaan referensi statis/dinamis, build, test, dan rollback path.
- Migration historis, data transaksi, upload User, backup, Activity Log, dan Workflow History tidak boleh dianggap unused.
- Public API atau contract yang pernah dirilis harus melewati deprecation sebelum dihapus.
- Cleanup dilakukan dalam perubahan kecil yang mudah direview dan dipulihkan.

Referensi rinci:

- `engineering/12-codebase-hygiene.md`

---

# Pull Request Checklist

Sebelum Merge.

Pastikan:

- Build berhasil.
- Tidak ada Error.
- Tidak ada Warning penting.
- Dokumentasi telah diperbarui.
- Tidak ada kode yang tidak digunakan.
- Permission telah diuji.
- Workflow telah diuji.
- Status telah sesuai.

---

# Code Review

Reviewer wajib memeriksa:

- Business Rule
- Naming
- Struktur Folder
- Permission
- Workflow
- Status
- Reusability
- Dokumentasi

---

# Breaking Change

Perubahan berikut dianggap Breaking Change.

- Struktur Database
- API
- Workflow
- Status
- Permission

Breaking Change wajib memperbarui dokumentasi terkait.

---

# Dokumentasi

Setiap perubahan fitur harus disertai pembaruan dokumentasi apabila memengaruhi:

- Workflow
- Database
- API
- Status
- UI
- Permission

Dokumentasi merupakan bagian dari Definition of Done.

---

# Definition of Done

Sebuah fitur dianggap selesai apabila:

- Requirement selesai.
- Business Rule sesuai.
- UI selesai.
- API selesai.
- Database selesai.
- Validation selesai.
- Permission selesai.
- Activity Log berjalan.
- Notifikasi berjalan (jika diperlukan).
- Dokumentasi diperbarui.
- Code Review disetujui.

Fitur belum dianggap selesai apabila salah satu poin di atas belum terpenuhi.

# Standard Libraries

Seluruh developer wajib menggunakan library standar berikut.

## Panel Administrasi

- filament/filament `^5.0`

Digunakan untuk:

- Authentication
- Dashboard
- Resource
- Form
- Table
- Widget
- Panel

Tidak diperbolehkan membuat Panel Administrasi manual.

Implementasi wajib menggunakan API, namespace, generator, resource, schema, action, table, form, dan panel Filament 5. Dilarang menyalin pola Filament 2, 3, atau 4.

---

## Permission

- spatie/laravel-permission
- bezhansalleh/filament-shield

Digunakan untuk:

- Role
- Permission
- Policy
- Authorization

Shield menjadi sinkronisasi utama dengan Filament 5.

---

## Activity Log

- spatie/laravel-activitylog

Digunakan untuk mencatat:

- Create
- Update
- Delete
- Login
- Workflow

---

## Media

- spatie/laravel-medialibrary
- spatie/image

Seluruh upload file wajib menggunakan Media Library.

Tidak diperbolehkan menyimpan path file secara manual.

Path fisik ditentukan oleh `ClientMediaPathGenerator` dan tidak dibentuk di Resource, Controller, atau Domain Service. Seluruh media bisnis menggunakan root `clients/{business_id}`. Di dalamnya, file dipisahkan berdasarkan Project dan modul:

```text
clients/{business_id}/projects/{project_number}/
├── documents/{document_type}/versions/{version}/
├── invoices/{invoice_number}/
├── payments/
└── certificates/{certificate_number}/
```

File Formulir Publik yang belum memiliki Project berada sementara pada `projects/incoming-{lead_number}/documents/{document_type}`. Setelah Project dibentuk, hasil sinkronisasi berada pada folder `documents/{document_type}/versions/{version}` yang sama dengan upload Admin. Tidak ada folder bisnis khusus `form-awal`.

Invoice, bukti pembayaran, dan Sertifikat tidak boleh ditempatkan di cabang `documents`. Media lama yang masih memakai path numerik bawaan Media Library tetap dapat dibaca melalui fallback legacy agar perubahan layout tidak memutus file historis.

Media landing page bukan media bisnis Client/Project. Media tersebut dimiliki record singleton `LandingPage` dan menggunakan root berikut:

```text
landing/
├── application-logo/
├── hero/
├── client-logos/
└── gallery/
```

Hero merupakan single-file collection. Logo klien dan galeri merupakan multiple-file collection yang memakai urutan bawaan Spatie Media Library. Landing page boleh memakai aset statis bawaan hanya sebagai fallback ketika Hero atau Galeri belum dikelola dari dashboard.

---

## Tag

- spatie/laravel-tags

Digunakan untuk:

- Label
- Kategori
- Pencarian

---

## State Machine

- spatie/laravel-model-states

Digunakan untuk:

- Status Project
- Status Invoice
- Status Payment
- Workflow

Status tidak menggunakan string biasa.

---

## Settings

- spatie/laravel-settings

Digunakan untuk seluruh konfigurasi aplikasi.

Tidak diperbolehkan membuat tabel settings manual.

---

## Cache

- spatie/laravel-responsecache

Digunakan untuk endpoint read-only.

---

## PDF

- barryvdh/laravel-dompdf

Digunakan untuk:

- Invoice
- Laporan
- Dokumen

---

## Excel

- maatwebsite/excel

Digunakan untuk:

- Import
- Export

---

## Slug

- spatie/laravel-sluggable

Digunakan apabila terdapat URL publik.

---

## Backup

- spatie/laravel-backup

Digunakan untuk backup otomatis database dan storage.

---

## Sitemap

- spatie/laravel-sitemap

Digunakan apabila tersedia website publik.

---

## Health

- spatie/laravel-health

Digunakan untuk monitoring:

- Queue
- Database
- Storage
- Redis

---

## Queue Monitor

- romanzipp/laravel-queue-monitor

Digunakan untuk monitoring Job Queue.

---

## Log Viewer

- opcodesio/log-viewer

Digunakan untuk melihat log aplikasi.

---

## Realtime

- Laravel Reverb

Digunakan untuk:

- Notification
- Dashboard
- Progress Workflow

---

## Icons

Gunakan hanya:

- Heroicons
- Lucide

Tidak diperbolehkan mencampur banyak icon library.

---

## UI Component

Gunakan:

- Tailwind CSS 4.1+ dalam major 4.x
- Filament 5 component system
- Blade, Livewire, dan Volt

Seluruh komponen baru mengikuti Design System.

---

## Filament Plugins

Plugin kandidat standar:

| Kebutuhan | Plugin | Referensi |
|---|---|---|
| Permission | Filament Shield | `https://filamentphp.com/plugins/bezhansalleh-shield` |
| Excel import/export | Filament Excel | `https://filamentphp.com/plugins/pxlrbt-excel` |
| Activity Log UI | Filament Activity Log + Laravel Activity Log | `https://filamentphp.com/plugins/pxlrbt-activity-log` |
| Notification UI | Notifications Tabs | `https://filamentphp.com/plugins/zvizvi-notifications-tabs` |
| Profile | Filament Profile | `https://filamentphp.com/plugins/mrthito-filament-profile` |
| Column Filter | Column Filters | `https://filamentphp.com/plugins/zvizvi-column-filters` |
| Calendar | FullCalendar | `https://filamentphp.com/plugins/saade-fullcalendar` |
| Table Repeater | Table Repeater | `https://filamentphp.com/plugins/awcodes-table-repeater` |
| ERP Table Repeater | Aureus ERP Table Repeater | `https://filamentphp.com/plugins/aureus-erp-table-repeater` |
| Chart | Apex Charts | `https://filamentphp.com/plugins/leandrocfe-apex-charts` |
| Backup Monitor | Backup Monitor | `https://filamentphp.com/plugins/brimham-backup-monitor` |
| Spatie Backup UI | Spatie Laravel Backup | `https://filamentphp.com/plugins/shuvroroy-spatie-laravel-backup` |
| Single Record | Single Record Resource | `https://filamentphp.com/plugins/coringawc-single-record-resource` |
| Mobile Navigation | Mobile Preset | `https://filamentphp.com/plugins/hammadzafar05-filament-mobile-preset` |
| File Manager | File Manager | `https://filamentphp.com/plugins/mwguerra-file-manager` |
| Table Column | Badgeable Column | `https://filamentphp.com/plugins/awcodes-badgeable-column` |
| Bug Report | Bug Reports | `https://filamentphp.com/plugins/cerealkiller97-bug-reports` |

Plugin lain harus melalui proses review dan persetujuan Project Owner sebelum digunakan.

Seluruh plugin wajib memiliki release yang kompatibel dengan Filament 5.x, Laravel 13.8.0, Livewire 4.x, dan PHP 8.4.23. Plugin tanpa bukti kompatibilitas tidak boleh dipasang.

Sebelum install plugin:

- cek kompatibilitas dengan Version Lock;
- cek lisensi dan maintenance;
- cek security advisory;
- cek dependency transitive;
- pastikan fitur memang masuk phase Ready;
- dokumentasikan alasan pemilihan dan alternatif yang ditolak;
- kunci resolved version pada `composer.lock`.

---

# Runtime dan Framework Version Policy

Versi wajib:

- PHP `8.4.23`
- Laravel `13.8.0`
- Filament `5.x`
- Livewire `4.x`
- Tailwind CSS `4.1+` dalam major `4.x`

Aturan implementasi:

1. Semua command PHP, Composer, Artisan, test, queue, scheduler, dan deployment dijalankan dengan PHP 8.4.23.
2. `composer.json` menggunakan `php: 8.4.23`, `laravel/framework: 13.8.0`, `filament/filament: ^5.0`, dan `livewire/livewire: ^4.0`.
3. `composer.lock` dan lockfile frontend wajib di-commit serta menjadi sumber versi patch yang diinstal.
4. Gunakan `composer install`, bukan update dependency tanpa review.
5. Dokumentasi Filament hanya dari `https://filamentphp.com/docs/5.x/`.
6. Dilarang menggunakan tutorial, snippet, generator, method, namespace, lifecycle hook, atau struktur resource dari Filament 2, 3, atau 4.
7. Dilarang menambahkan polyfill atau fallback untuk PHP sebelum 8.4.23.
8. Dilarang menggunakan syntax, fungsi, atau library yang membutuhkan PHP di atas 8.4.23.
9. CI wajib gagal apabila runtime bukan PHP 8.4.23, Laravel bukan 13.8.0, atau major Filament bukan 5.
10. Code review wajib memeriksa bahwa implementasi menggunakan pola Filament 5 dan kompatibel penuh dengan PHP 8.4.23.
11. Setiap perubahan versi PHP atau Laravel, termasuk patch version, merupakan Breaking Change dan harus mendapat persetujuan Project Owner.
12. Upgrade major Filament, Livewire, atau Tailwind merupakan Breaking Change dan harus mendapat persetujuan Project Owner.
