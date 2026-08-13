# Database - Audit

## Tujuan

Dokumen ini adalah kontrak data operasional Workflow Audit. Audit menggunakan empat tabel: `audit_schedules`, `audit_schedule_histories`, `audit_checklist_items`, dan `audit_findings`. File bukti audit disimpan sebagai `documents` dengan kategori `AUDIT_EVIDENCE`.

## `audit_schedules`

Satu Project dapat mempunyai beberapa jadwal audit karena jadwal dapat diubah. Hanya jadwal terbaru yang menjadi jadwal aktif.

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `project_id` | UUID | Tidak | FK ke `projects.id` |
| `scheduled_at` | datetime | Tidak | Tanggal audit; input tidak memakai jam dan nilai disimpan pada awal hari |
| `location` | text | Tidak | Lokasi audit atau alamat pertemuan daring |
| `audit_method` | enum | Tidak | `ONLINE` atau `OFFLINE` |
| `notes` | text | Ya | Catatan jadwal |
| `is_current` | boolean | Tidak | Hanya satu jadwal aktif per Project |
| `created_by` | UUID | Tidak | FK ke `users.id`, Pendamping Auditor pembuat |
| `created_at` | timestamp | Tidak | Waktu dibuat |
| `updated_at` | timestamp | Tidak | Waktu terakhir diubah |
| `deleted_at` | timestamp | Ya | Soft delete |

**Constraint:** maksimal satu record aktif (`is_current = true`) untuk satu Project.

## `audit_schedule_histories`

Histori dibuat setiap jadwal awal dibuat atau jadwal aktif diganti. Perubahan jadwal wajib memiliki alasan.

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `audit_schedule_id` | UUID | Tidak | FK ke `audit_schedules.id` jadwal baru |
| `project_id` | UUID | Tidak | FK ke `projects.id` |
| `previous_snapshot` | JSON | Ya | Nilai jadwal aktif sebelum perubahan; kosong untuk jadwal pertama |
| `reason` | text | Ya | Kosong pada booking pertama; wajib saat mengganti jadwal yang telah ada |
| `changed_by` | UUID | Tidak | FK ke `users.id` |
| `created_at` | timestamp | Tidak | Waktu perubahan |

## `audit_checklist_items`

Checklist bersifat per Project, bukan master global. Pendamping mengisi item persiapan dan pelaksanaan audit sesuai kebutuhan Project.

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `project_id` | UUID | Tidak | FK ke `projects.id` |
| `audit_schedule_id` | UUID | Ya | FK ke jadwal terkait |
| `stage` | enum | Tidak | `PREPARATION` atau `EXECUTION` |
| `label` | string | Tidak | Isi checklist |
| `is_required` | boolean | Tidak | Menandai item wajib |
| `is_completed` | boolean | Tidak | Default `false` |
| `completed_by` | UUID | Ya | FK ke `users.id`; wajib bila selesai |
| `completed_at` | timestamp | Ya | Wajib bila selesai |
| `notes` | text | Ya | Catatan item |
| `created_at` | timestamp | Tidak | Waktu dibuat |
| `updated_at` | timestamp | Tidak | Waktu diubah |
| `deleted_at` | timestamp | Ya | Soft delete |

## `audit_findings`

Temuan menyimpan ketidaksesuaian dan tindak lanjutnya. Satu temuan dapat memiliki banyak bukti melalui `documents` kategori `AUDIT_EVIDENCE` yang terhubung melalui `documents.audit_finding_id`; tabel temuan tidak menyimpan kolom file.

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `project_id` | UUID | Tidak | FK ke `projects.id` |
| `audit_schedule_id` | UUID | Ya | FK ke jadwal terkait |
| `finding_number` | unsigned integer | Tidak | Urut unik per Project |
| `title` | string | Tidak | Ringkasan temuan |
| `description` | text | Tidak | Rincian temuan |
| `category` | enum | Tidak | `DOCUMENT`, `PROCESS`, `FACILITY`, atau `OTHER` |
| `severity` | enum | Tidak | `MINOR` atau `MAJOR` |
| `status` | enum | Tidak | `OPEN`, `IN_PROGRESS`, `RESOLVED`, atau `ACCEPTED` |
| `corrective_action` | text | Ya | Tindak lanjut/perbaikan |
| `due_date` | date | Ya | Batas penyelesaian bila diperlukan |
| `resolved_by` | UUID | Ya | FK ke `users.id` |
| `resolved_at` | timestamp | Ya | Waktu penyelesaian |
| `created_by` | UUID | Tidak | FK ke `users.id` |
| `created_at` | timestamp | Tidak | Waktu dibuat |
| `updated_at` | timestamp | Tidak | Waktu diubah |
| `deleted_at` | timestamp | Ya | Soft delete |

**Constraint:** unique (`project_id`, `finding_number`). Temuan hanya dapat `ACCEPTED` oleh Auditor. Revisi Auditor mengembalikan temuan terkait ke `IN_PROGRESS` dan mewajibkan catatan revisi pada `workflow_histories`.

## Aturan Implementasi

- Pendamping Auditor membuat/mengubah jadwal, checklist, temuan, dan bukti audit melalui Task audit miliknya.
- Auditor mengisi `auditor_name` dan memilih `lph_name` dari daftar resmi pada `workflow_histories` saat review; nilai itu tidak diduplikasi ke tabel jadwal atau temuan.
- Task `AUDIT_ASSISTANCE` baru dibuat setelah PIC menekan **Selesai** pada Booking Jadwal Audit yang sudah memiliki jadwal aktif; penyimpanan jadwal saja tidak menutup task Booking.
- Submit awal ke Auditor hanya valid apabila ada jadwal aktif, seluruh checklist `is_required = true` selesai, dan tidak ada temuan berstatus `IN_PROGRESS`. Temuan baru boleh dikirim dalam status `OPEN` agar Auditor menentukan approve atau revisi.
- Auditor dapat Approve hanya jika prasyarat submit terpenuhi; approval mengubah temuan `OPEN`/`RESOLVED` menjadi `ACCEPTED`. Revisi wajib memilih minimal satu temuan, mewajibkan alasan, mengubah temuan terpilih menjadi `IN_PROGRESS`, dan membuka kembali Task `AUDIT_ASSISTANCE`.
- Action **Kirim Bukti Perbaikan** menyimpan file sebagai `documents` kategori `AUDIT_EVIDENCE`, menghubungkannya melalui `audit_finding_id`, lalu mengubah temuan menjadi `RESOLVED`. Jika tidak ada revisi lain yang berjalan, hasil otomatis dikirim kembali kepada Auditor.
