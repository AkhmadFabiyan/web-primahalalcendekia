# Database - SIHALAL Credentials

## Tujuan

Entitas **SIHALAL Credentials** menyimpan kredensial eksternal milik Client secara terpisah dan terenkripsi.

Kredensial SIHALAL bukan akun login PHC System.

---

# Struktur Data

Minimal terdiri dari:

- `id` — UUID
- `project_id`
- `email_encrypted`
- `password_encrypted`
- `created_by`
- `updated_by`
- `last_used_at` (nullable)
- `created_at`
- `updated_at`

## Kontrak Kolom

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `project_id` | UUID | Tidak | FK ke `projects.id`; satu record per Project |
| `email_encrypted` | text terenkripsi | Tidak | Email akun SIHALAL; tidak pernah dikirim pada response umum |
| `password_encrypted` | text terenkripsi | Tidak | Password akun SIHALAL; tidak pernah dicatat pada log atau response |
| `created_by` | UUID | Tidak | FK ke `users.id`; Admin Perusahaan yang menginput |
| `updated_by` | UUID | Tidak | FK ke `users.id`; actor perubahan terakhir |
| `last_used_at` | timestamp | Ya | Waktu kredensial terakhir diakses oleh proses berizin |
| `created_at` | timestamp | Tidak | Waktu record dibuat |
| `updated_at` | timestamp | Tidak | Waktu record terakhir diperbarui |

**Constraint:** unique `project_id`.

---

# Business Rule

- unique `project_id`
- Nilai email dan password wajib dienkripsi menggunakan application encryption.
- Kredensial tidak boleh ditulis ke Activity Log, audit properties, Notification, exception, atau response umum.
- Hanya Role yang berwenang dapat mendekripsi.
- Akses baca wajib dicatat tanpa merekam nilai rahasia.
