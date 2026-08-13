# Database - Project Assignments

## Tujuan

Entitas **Project Assignments** menyimpan staf internal yang terlibat pada satu Project.

Client dan akun Klien tidak disimpan sebagai Assignment karena sudah diperoleh melalui `projects.client_id`.

---

# Struktur Data

Minimal terdiri dari:

- `id` — UUID
- `project_id`
- `user_id`
- `assignment_role`
- `assigned_by`
- `assigned_at`
- `ended_at` (nullable)
- `created_at`
- `updated_at`

## Kontrak Kolom

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `project_id` | UUID | Tidak | FK ke `projects.id` |
| `user_id` | UUID | Tidak | FK ke `users.id`; hanya User internal |
| `assignment_role` | string | Tidak | Role User saat menjadi PIC; harus sesuai `03-role-permission.md` |
| `assigned_by` | UUID | Tidak | FK ke `users.id`; actor yang menetapkan atau mengubah PIC |
| `assigned_at` | timestamp | Tidak | Waktu PIC mulai aktif |
| `ended_at` | timestamp | Ya | Waktu PIC tidak lagi aktif; `NULL` berarti aktif |
| `created_at` | timestamp | Tidak | Waktu record dibuat |
| `updated_at` | timestamp | Tidak | Waktu record terakhir diperbarui |

---

# Business Rule

- Hanya User internal yang dapat menjadi Assignment.
- Satu Project memiliki maksimal satu Assignment aktif untuk setiap role operasional: Marketing, Finance, Admin Perusahaan, Entry, SPV Entry, Pendamping Auditor, dan Auditor.
- PIC tidak ditetapkan per Task. Kombinasi `project_id` + `assignment_role` pada tabel ini adalah sumber kebenaran satu-satunya untuk PIC operasional.
- Assignment PIC role dibuat atau diperbarui saat User mulai mengerjakan tugas role tersebut, bukan wajib ditentukan sejak awal Project.
- "Pertama kali mengakses tugas" berarti User menjalankan action **Kerjakan** pada detail task, bukan sekadar membuka halaman daftar. Action tersebut melakukan claim atomik.
- PIC Marketing berasal dari pemilik Lead ketika Project dibentuk. PIC Finance terbentuk saat User Finance pertama menjalankan action kerja pada billing schedule Project. Role operasional lain terbentuk melalui claim Task sesuai tahap workflow.
- Apabila tugas role belum pernah dikerjakan, PIC role tersebut ditampilkan sebagai **Belum Ditentukan**.
- Hanya PIC aktif pada role terkait yang dapat membuka detail kerja, mengisi, atau memperbarui data pekerjaan role tersebut. User lain dengan role sama tidak dapat mengakses task setelah diambil, kecuali mempunyai permission monitoring/override.
- Seluruh Task aktif dan Task baru pada Project dengan `responsible_role` yang sama wajib mewarisi User dari Assignment aktif ini. `tasks.assigned_to` hanya salinan tersinkron untuk eksekusi dan histori.
- Assignment selalu berada pada scope Project, bukan Client. Satu Client yang mempunyai beberapa Project dapat memiliki susunan PIC berbeda pada setiap Project.
- Reassignment menutup record lama melalui `ended_at`, membuat record baru, lalu mengganti `assigned_to` pada seluruh Task aktif untuk Project + role tersebut sekaligus.
- Assignment tidak dihapus agar histori PIC tetap tersedia.
- PIC Client diturunkan dari Client dan User Klien, bukan diduplikasi ke tabel ini.

---

# Index dan Constraint

- index `project_id`
- index `user_id`
- index `assignment_role`
- composite index (`project_id`, `assignment_role`, `ended_at`)

Constraint aplikasi wajib mencegah lebih dari satu record aktif (`ended_at IS NULL`) untuk kombinasi `project_id` dan `assignment_role`.
