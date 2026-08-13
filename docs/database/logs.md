# Database - Activity Log

## Tujuan

Activity Log mencatat seluruh aktivitas bisnis penting sebagai audit trail append-only.

Implementasi menggunakan `spatie/laravel-activitylog` dan tabel standar `activity_log`. Sistem tidak membuat tabel `logs` kedua dan tidak menjalankan package audit lain untuk event yang sama.

---

# Referensi

- `03-role-permission.md`
- `04-database.md`
- `05-api.md`
- `12-development-rules.md`
- `workflow/*`

---

# Struktur Data

Gunakan struktur package dengan penambahan kolom query bisnis yang diperlukan:

- `id`
- `log_code`
- `log_name`
- `description`
- `event`
- `subject_type`
- `subject_id`
- `causer_type`
- `causer_id`
- `project_id` (nullable)
- `is_client_visible` (default `false`)
- `properties` (JSON)
- `attribute_changes` (JSON, dikelola package)
- `batch_uuid` (nullable)
- `created_at`
- `updated_at`

Perubahan nilai disimpan satu kali oleh Spatie Activity Log di dalam `attribute_changes` menggunakan key `old` dan `attributes`. Metadata konteks audit yang aman disimpan pada `properties.context`, termasuk `division` dan `note` bila relevan. Tidak ada kolom `old_value`, `new_value`, `client_business_id`, `client_name`, atau `updated_by_name` terpisah.

---

## Kontrak Kolom

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key dari package |
| `log_code` | string | Tidak | ID Log unik dengan format tampilan `LOG-XXXX`, dibuat server-side |
| `log_name` | string | Tidak | Nama kelompok log bisnis |
| `description` | text | Tidak | Deskripsi aktivitas |
| `event` | string | Tidak | Kode event bisnis |
| `subject_type` | string | Tidak | Tipe model subject |
| `subject_id` | UUID | Tidak | Identifier subject |
| `causer_type` | string | Ya | Tipe actor; kosong untuk proses sistem |
| `causer_id` | UUID | Ya | Identifier actor; kosong untuk proses sistem |
| `project_id` | UUID | Ya | FK ke `projects.id` bila aktivitas terkait Project |
| `is_client_visible` | boolean | Tidak | Default `false`; filter Timeline Klien |
| `properties` | JSON | Tidak | Metadata `context` yang aman; tanpa data sensitif |
| `attribute_changes` | JSON | Ya | Payload perubahan package dengan key `old` dan `attributes`; tidak diisi manual oleh form |
| `batch_uuid` | UUID | Ya | Korelasi batch operasi terkait |
| `created_at` | timestamp | Tidak | Waktu aktivitas |
| `updated_at` | timestamp | Tidak | Waktu record terakhir diperbarui oleh package |

**Constraint:** unique `log_code`.

---

# Log Wajib Per Project

Setiap Project wajib mempunyai Activity Log sejak dibentuk. Pembuatan Project dan Activity Log pertama harus berada dalam transaction yang sama; kegagalan membuat log menggagalkan pembuatan Project.

Setiap Activity dari entitas turunan Project wajib diproyeksikan ke `activity_log.project_id`. Untuk subject yang memiliki `project_id`, nilainya diambil langsung. Untuk Payment, Project diturunkan melalui `payment → invoice → project`. Activity pra-Deal yang belum mempunyai Project tetap dapat memiliki `project_id = null` sampai Project resmi terbentuk.

Tab **Activity Log** pada setiap Project menampilkan kolom berikut secara berurutan:

| Label UI | Sumber Data | Aturan |
|---|---|---|
| ID Log | `activity_log.log_code` | Format `LOG-XXXX`; display-only |
| Timestamp | `activity_log.created_at` | Ditampilkan dalam timezone aplikasi |
| ID Klien | `activity_log.project_id → projects.client_id → clients.business_id` | Diturunkan dari relasi, tidak diduplikasi ke `activity_log` |
| Nama Klien | `activity_log.project_id → projects.client_id → clients.company_name` | Diturunkan dari relasi, tidak diduplikasi ke `activity_log` |
| Divisi | `properties.context.division` | Snapshot divisi pemilik event sesuai role/workflow resmi |
| Status Sebelum | `attribute_changes.old.status` | Kosong/`—` untuk event awal yang belum mempunyai status sebelumnya |
| Status Baru | `attribute_changes.attributes.status` | Status resmi setelah perubahan |
| Catatan | `properties.context.note` | Catatan perubahan; wajib jika transition/override mensyaratkannya |
| Diupdate Oleh | relasi `causer` | Nama User dari `causer_id`; tampil sebagai **Sistem** untuk event otomatis |

Kolom tampilan tersebut merupakan projection dari Activity Log kanonik, bukan tabel log kedua. ID dan Nama Klien serta nama updater mengikuti relasi agar perubahan nama User/Client tidak membuat foreign key atau data bisnis ganda. Status sebelum dan baru tetap berupa snapshot audit agar histori perubahan tidak berubah ketika record aktif diperbarui lagi.

`log_code` dibuat server-side secara concurrency-safe dan tidak boleh diterima dari request. Format tampilan adalah `LOG-XXXX`, dengan `XXXX` berupa nomor urut yang dipadding empat digit.

# Business Rule

- Log dibuat otomatis oleh service atau event domain.
- Log tidak dapat diedit atau dihapus.
- Setiap Project wajib memiliki sedikitnya satu log, dimulai dari event pembuatan Project.
- Setiap perubahan Status Project, Status Entry, Status Pendamping, atau Status Auditor wajib menghasilkan log Project dengan Divisi, Status Sebelum, Status Baru, Catatan, dan actor yang dapat ditelusuri.
- Satu event bisnis menghasilkan satu Activity Log kanonik.
- Login, perubahan status, assignment, approval, revisi, upload, penerbitan Invoice, verifikasi Payment, dan penerbitan Sertifikat wajib dicatat.
- Aksi yang memproses pasangan Invoice Mitra dapat menggunakan `batch_uuid` yang sama tetapi tetap mencatat setiap subject Invoice secara jelas.
- Kredensial, password, token, isi file, dan data sensitif tidak boleh masuk ke `properties`.
- Timeline Klien hanya membaca log dengan `is_client_visible = true` dari Project miliknya.

---

# Pemisahan Tanggung Jawab

- Activity Log: histori bisnis dan perubahan data.
- Application Log: error, warning, debugging, serta observability teknis.
- Notification: pesan kepada User.
- Workflow History: histori transisi status langkah.

Keempatnya tidak saling menggantikan dan tidak boleh menyimpan payload yang sama tanpa kebutuhan eksplisit.

---

# Index

- unique `log_code`
- `log_name`
- `event`
- (`subject_type`, `subject_id`)
- (`causer_type`, `causer_id`)
- `project_id`
- `is_client_visible`
- `created_at`
- `batch_uuid`
