# Database - Certificates

## Tujuan

Entitas **Certificates** menyimpan metadata Sertifikat Halal milik Project.

Satu Project memiliki maksimal satu Sertifikat aktif.

---

# Struktur Data

Minimal terdiri dari:

- `id` — UUID
- `project_id`
- `certificate_number`
- `issued_at`
- `valid_until` (nullable)
- `uploaded_by`
- `created_at`
- `updated_at`

File Sertifikat disimpan melalui Spatie Media Library pada collection `certificate`. Tabel Certificates tidak menyimpan path, MIME type, atau ukuran file.

Media Sertifikat berada pada `clients/{business_id}/projects/{project_number}/certificates/{certificate_number}` dan tidak digabungkan ke Document persyaratan.

## Kontrak Kolom

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `project_id` | UUID | Tidak | FK ke `projects.id`; satu Sertifikat aktif per Project |
| `certificate_number` | string | Tidak | Nomor Sertifikat resmi dan unik |
| `issued_at` | date | Tidak | Tanggal penerbitan Sertifikat |
| `valid_until` | date | Ya | Masa berlaku bila tercantum pada Sertifikat |
| `uploaded_by` | UUID | Tidak | FK ke `users.id`; Admin Perusahaan yang mengunggah |
| `created_at` | timestamp | Tidak | Waktu record dibuat |
| `updated_at` | timestamp | Tidak | Waktu record terakhir diperbarui |

**Constraint:** unique `project_id`; unique `certificate_number`.

---

# Business Rule

- unique `project_id`
- unique `certificate_number`
- Sertifikat hanya dapat diterbitkan setelah syarat workflow dan Invoice Negara terpenuhi.
- File aktif wajib tersedia sebelum Status Modul Sertifikat menjadi Terbit.
- Metadata dan file tidak disalin ke Projects atau Documents.
