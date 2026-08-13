# Database - Tasks

## Tujuan

Dokumen ini menjelaskan entitas **Tasks** pada PHC System.

Task merupakan antrean pekerjaan yang dibuat otomatis oleh event workflow. User tidak dapat membuat, menghapus, atau memproses Task secara massal.

---

# Referensi

- `02-workflow.md`
- `03-role-permission.md`
- `04-database.md`
- `07-status.md`
- `06-routing.md`
- `ui/tugas.md`

---

# Struktur Data

## Primary Key

`id`

UUID.

## Informasi Dasar

Minimal terdiri dari:

- `project_id`
- `assigned_to` (nullable selama PIC Project untuk `responsible_role` belum ditetapkan; setelah itu selalu mengikuti Assignment aktif Project)
- `responsible_role`
- `task_type`
- `title`
- `description`
- `priority`
- `status`
- `entered_at`
- `deadline`
- `started_at`
- `completed_at`
- `created_at`
- `updated_at`

`entered_at` merupakan Tanggal Masuk, yaitu waktu Task masuk ke antrean role atau User yang ditugaskan.

Task tidak menyimpan ID Klien secara duplikat. ID Klien diperoleh melalui relasi `tasks.project_id → projects.client_id → clients.business_id`.

---

## Kontrak Kolom `tasks`

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `project_id` | UUID | Tidak | FK ke `projects.id` |
| `assigned_to` | UUID | Ya | FK ke `users.id`; salinan tersinkron dari PIC aktif `project_assignments` untuk Project + `responsible_role`, bukan PIC yang ditetapkan per Task |
| `responsible_role` | string | Tidak | Role pemilik antrean sesuai `task_type` |
| `task_type` | enum | Tidak | Salah satu kode task resmi pada tabel dokumen ini |
| `title` | string | Tidak | Label tugas yang ditampilkan |
| `description` | text | Ya | Instruksi kerja tambahan bila workflow menyediakannya |
| `priority` | enum | Tidak | `LOW`, `MEDIUM`, `HIGH`, atau `CRITICAL` |
| `status` | enum | Tidak | `TODO`, `IN_PROGRESS`, atau `COMPLETED` |
| `entered_at` | timestamp | Tidak | Tanggal Masuk antrean |
| `deadline` | timestamp | Ya | Deadline bila ditetapkan oleh workflow/SLA |
| `started_at` | timestamp | Ya | Waktu pertama dikerjakan |
| `completed_at` | timestamp | Ya | Waktu tugas selesai |
| `created_at` | timestamp | Tidak | Waktu record dibuat |
| `updated_at` | timestamp | Tidak | Waktu record terakhir diperbarui |

# Status dan Prioritas

Jenis Task (`task_type`) resmi:

| Kode | Label UI | Role Utama |
|---|---|---|
| `DOCUMENT_UPLOAD` | Upload Dokumen | Admin Perusahaan |
| `SIHALAL_CREDENTIAL_ENTRY` | Legacy histori Input Akun SIHALAL; tidak dibuat untuk workflow baru | Admin Perusahaan |
| `SIHALAL_ENTRY` | Entry SIHALAL | Entry |
| `SPV_ENTRY_REVIEW` | Review Entry | SPV Entry |
| `AUDIT_SCHEDULING` | Jadwal Audit | Pendamping Auditor |
| `AUDIT_ASSISTANCE` | Pendampingan Audit | Pendamping Auditor |
| `AUDITOR_REVIEW` | Review Auditor | Auditor |
| `GOVERNMENT_INVOICE` | Invoice LPH / Negara | Admin Perusahaan |
| `CERTIFICATE_UPLOAD` | Upload Sertifikat | Admin Perusahaan |
| `PAYMENT_FOLLOW_UP` | Pembayaran | Finance |

Status mengikuti `07-status.md`:

- `TODO`
- `IN_PROGRESS`
- `COMPLETED`

Prioritas:

- `LOW`
- `MEDIUM`
- `HIGH`
- `CRITICAL`

---

# Relasi

- Satu Project memiliki banyak Task.
- Sumber kebenaran PIC internal adalah `project_assignments`: satu Project memiliki satu User aktif per role, bukan satu PIC berbeda per Task.
- `assigned_to` pada Task hanyalah referensi eksekusi yang wajib tersinkron dengan Assignment aktif Project untuk `responsible_role`; kolom ini tidak boleh diubah secara independen.
- `assigned_to` boleh kosong hanya selama Project belum memiliki PIC aktif untuk role Task tersebut.
- Ketika User pertama menekan **Mulai Proses**, sistem membuat PIC role pada `project_assignments`, menyinkronkan `assigned_to` seluruh Task internal aktif dengan role yang sama dalam Project, lalu memulai record yang dipilih.
- Task baru otomatis mewarisi `assigned_to` dari Assignment aktif Project untuk role pemiliknya, termasuk Task berstatus `TODO`.
- PIC Client diperoleh dari `projects.client_id` dan akun Klien terkait.
- Histori pergantian PIC disimpan agar Tanggal Masuk setiap antrean dapat diaudit.

PIC yang ditampilkan minimal mencakup Klien dari relasi Client, serta Entry, Admin Perusahaan, Finance, Auditor, Pendamping Auditor, SPV Entry, dan role internal lain dari Assignment.

---

# Business Rule

- Task hanya dibuat oleh event workflow.
- Task tidak menyediakan Create manual.
- Task tidak menyediakan Delete.
- Task tidak menyediakan Bulk Action.
- Task yang selesai tetap tampil pada menu jenis tugas terkait dengan status `COMPLETED`.
- Tugas selesai tidak dapat diedit, tetapi tetap dapat dibuka read-only.
- Satu Project hanya dapat memiliki satu PIC aktif untuk setiap role pada satu waktu. Project lain milik Client yang sama dapat memiliki PIC berbeda.
- PIC setiap role ditentukan ketika User pertama mulai mengerjakan tugas role tersebut, bukan wajib ditentukan dari awal Project.
- Task `TODO` tanpa PIC Project tersedia bagi seluruh User dengan role pemiliknya. Klaim pertama dilakukan atomik dan sekaligus membuat Assignment aktif Project untuk role tersebut.
- Setelah PIC Project terbentuk, seluruh Task aktif dan Task baru untuk role yang sama diwariskan kepada PIC tersebut. User lain dengan role sama tidak boleh membaca detail kerja atau menjalankan action melalui UI maupun URL langsung.
- Manager Operasional/Direktur dapat membaca sesuai scope monitoring; Super Admin dapat override dengan alasan wajib dan audit trail.
- Reassignment berlaku pada kombinasi Project + role, bukan hanya satu Task. Sistem menutup Assignment lama, membuat Assignment baru, menyinkronkan seluruh Task aktif role tersebut, serta menyimpan actor, PIC sebelumnya, PIC baru, alasan, dan timestamp.
- Satu Client dapat memiliki banyak Project; UI menampilkan `clients.business_id` dan `projects.project_number`, sedangkan relasi tetap menggunakan `project_id`.
- Badge menu menghitung Task `TODO` yang masih dapat diambil role User ditambah Task `IN_PROGRESS` yang di-assign kepada User tersebut.
- Badge diperbarui setelah pembuatan, reassignment, perubahan status, atau penyelesaian Task.

---

# Index

Direkomendasikan:

- `project_id`
- `assigned_to`
- `status`
- `priority`
- `entered_at`
- `deadline`
- composite (`assigned_to`, `status`)

## Keputusan Bisnis Terbuka

Tidak ada.

## Deadline

`deadline` bersifat opsional dan bernilai `null` saat Task dibuat. Tidak ada generator SLA otomatis pada fase operasional ini. Role yang mengerjakan Task dapat mengisi atau memperbarui deadline hanya jika ia adalah PIC aktif Project untuk role Task tersebut; perubahan wajib tercatat pada Activity Log.

---

# Audit Trail

Catat aktivitas berikut:

- Task dibuat otomatis
- Task masuk antrean
- Task dimulai
- Task dipindahkan
- Task dikirim untuk review workflow
- Task mendapat catatan revisi workflow
- Task diselesaikan

Task tidak menggunakan penghapusan permanen. Histori harus tetap tersedia untuk audit dan perhitungan SLA.

Histori PIC disimpan pada tabel `task_assignment_histories`.

Minimal terdiri dari:

- `id`
- `task_id`
- `from_user_id` (nullable)
- `to_user_id`
- `changed_by`
- `reason` (nullable)
- `entered_at`
- `ended_at` (nullable)
- `created_at`

---

## Kontrak Kolom `task_assignment_histories`

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `task_id` | UUID | Tidak | FK ke `tasks.id` |
| `from_user_id` | UUID | Ya | FK ke `users.id`; kosong pada penetapan pertama |
| `to_user_id` | UUID | Tidak | FK ke `users.id`; PIC baru |
| `changed_by` | UUID | Tidak | FK ke `users.id`; actor perubahan |
| `reason` | text | Ya | Alasan reassignment bila ada |
| `entered_at` | timestamp | Tidak | Waktu PIC menerima antrean |
| `ended_at` | timestamp | Ya | Waktu PIC berhenti menangani antrean |
| `created_at` | timestamp | Tidak | Waktu histori dibuat |

# Migration Recommendation

```text
tasks

- id
- project_id
- assigned_to
- responsible_role
- task_type
- title
- description
- priority
- status
- entered_at
- deadline
- started_at
- completed_at
- created_at
- updated_at
```

```text
task_assignment_histories

- id
- task_id
- from_user_id
- to_user_id
- changed_by
- reason
- entered_at
- ended_at
- created_at
```
