# Database - Documents

## Tujuan

Dokumen ini menjelaskan entitas **Documents** pada PHC System.

Documents digunakan untuk menyimpan metadata bisnis dokumen persyaratan dan hasil audit Project.

Bukti pembayaran terhubung langsung ke Payment melalui Media Library. File Sertifikat terhubung langsung ke Certificate. Keduanya tidak diduplikasi sebagai Document.

Dokumen ini hanya menjelaskan struktur dan aturan data Documents.

Arsitektur database dijelaskan pada:

- 04-database.md

---

# Referensi

Dokumen terkait

- 04-database.md
- 07-status.md

Workflow

- workflow/admin.md
- workflow/entry.md
- workflow/audit.md
- workflow/sertifikat.md

UI

- ui/klien.md

---

# Tujuan Entitas

Documents digunakan untuk:

- menyimpan file Project
- mengelompokkan jenis dokumen
- menyimpan versi dokumen
- menyimpan histori upload
- menjadi referensi workflow

Documents tidak menyimpan status Project.

Documents tidak menyimpan status Workflow.

---

# Tanggung Jawab

Entitas Documents bertanggung jawab menyimpan:

- jenis dokumen
- versi dokumen
- informasi uploader
- visibility dan lifecycle bisnis

File fisik disimpan pada media penyimpanan melalui Spatie Media Library.

Metadata fisik file disimpan oleh tabel `media`. Model Document hanya menyimpan metadata bisnis dan memiliki satu media aktif pada collection `document-file`.

Layout storage Document mengikuti `clients/{business_id}/projects/{project_number}/documents/{document_type}/versions/{version}`. Dokumen dari Formulir Publik dan upload Admin menggunakan layout, Document Type, versioning, serta halaman arsip yang sama. Asal upload hanya disimpan sebagai custom property Media (`PUBLIC_FORM` atau `ADMIN_UPLOAD`) dan tidak membuat folder bisnis terpisah.

---

# Struktur Data

## Primary Key

id

UUID

---

## Business Identifier

Tidak diperlukan.

Documents menggunakan UUID.

---

## Informasi Dasar

Minimal terdiri dari:

- project_id
- document_type_id
- version
- is_client_visible

---

## Informasi Upload

Minimal terdiri dari:

- uploaded_by
- uploaded_at

---

## Status

## Kontrak Kolom `documents`

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `project_id` | UUID | Tidak | FK ke `projects.id` |
| `document_type_id` | UUID | Tidak | FK ke `document_types.id` |
| `audit_finding_id` | UUID | Ya | FK ke `audit_findings.id`; hanya untuk bukti yang terkait temuan audit |
| `version` | unsigned integer | Tidak | Nomor versi, dimulai dari `1` untuk kombinasi Project dan jenis dokumen |
| `is_client_visible` | boolean | Tidak | Default `false`; menentukan visibilitas Dashboard Klien |
| `uploaded_by` | UUID | Tidak | FK ke `users.id` |
| `uploaded_at` | timestamp | Tidak | Waktu file diunggah |
| `status` | enum | Tidak | `UPLOADED`, `REPLACED`, atau `ARCHIVED` sesuai `07-status.md` |
| `created_at` | timestamp | Tidak | Waktu record dibuat |
| `updated_at` | timestamp | Tidak | Waktu record terakhir diperbarui |
| `deleted_at` | timestamp | Ya | Soft delete |

**Constraint:** unique (`project_id`, `document_type_id`, `version`). Satu record `documents` mewakili satu versi dan dapat memiliki satu atau beberapa Media pada collection `document-file`. Path, MIME, dan ukuran tidak disimpan pada tabel bisnis. `audit_finding_id` wajib kosong untuk kategori selain `AUDIT_EVIDENCE`.

Status mengikuti:

07-status.md

Nilai enum:

- UPLOADED
- REPLACED
- ARCHIVED

Status ini adalah lifecycle satu record dokumen, bukan Status Modul Dokumen.

---

# Jenis Dokumen

Jenis dokumen tidak disimpan sebagai enum.

Gunakan tabel referensi:

document_types

Contoh:

- NIB
- KTP.M
- KTP.P
- DD
- SO
- PM
- BAHAN
- MENU
- SH.A
- SH.D
- SH.T
- SLHS

Setiap jenis Document Type dapat memiliki lebih dari satu file pada Project yang sama. Seluruh file yang dipilih dalam satu aksi upload membentuk satu versi aktif.

---

# Relasi

Document

N

↓

1

Project

---

Document

N

↓

1

Document Type

---

Document

N

↓

1

User

(Uploader)

---

Document

1

↓

N

Activity Log

---

# Cardinality

Project

1

↓

N

Document

---

Document Type

1

↓

N

Document

---

User

1

↓

N

Document

---

# Versioning

Setiap dokumen dapat memiliki lebih dari satu versi.

Contoh

NIB

↓

Versi 1

↓

Versi 2

↓

Versi 3

Versi terbaru menjadi versi aktif dan dapat berisi lebih dari satu file.

Versi sebelumnya tetap disimpan.

Upload ulang, termasuk file revisi, selalu membuat satu record `documents` baru yang memuat seluruh file revisi pada versi tersebut. File versi sebelumnya tetap tersimpan pada record berstatus `REPLACED`; timestamp setiap versi menggunakan `uploaded_at` dan seluruh file pada seluruh versi dapat diunduh dari riwayat Project.

File yang berasal dari Formulir Publik Lead diimpor saat Project diaktifkan. Import mempertahankan waktu upload asal sebagai `uploaded_at`, masuk ke folder jenis dokumen Project yang sama, dan mengikuti versioning yang sama dengan upload Admin Perusahaan.

Import berjalan setelah commit transaksi verifikasi pembayaran. Gangguan sinkronisasi dokumen tidak mengubah hasil verifikasi Payment, status Invoice, atau pembentukan Project. Import wajib idempoten agar aman dijalankan ulang setelah gangguan diperbaiki.

---

# Soft Delete

Documents menggunakan Soft Delete.

Dokumen yang pernah digunakan pada workflow tidak boleh dihapus permanen.

---

# Audit Trail

Catat aktivitas berikut.

- upload
- replace
- download
- archive
- restore
- delete

---

# Business Rule

Project wajib tersedia.

Jenis dokumen wajib tersedia.

Uploader wajib tersedia.

Versi dimulai dari 1.

Mengganti file tidak menghapus versi sebelumnya.

Dokumen wajib mengikuti kebutuhan workflow.

Dokumen hanya dapat ditampilkan pada Dashboard Klien apabila `is_client_visible = true` dan `project_id` berelasi dengan `users.client_id`.

---

# Validasi

Project harus aktif.

Ukuran file mengikuti konfigurasi sistem.

Tipe file mengikuti whitelist.

Nama file tidak boleh kosong.

`is_client_visible` wajib berupa boolean dan default `false`.

---

# Index

Direkomendasikan

- project_id
- document_type_id
- uploaded_by
- is_client_visible
- uploaded_at
- deleted_at

---

# Integritas Data

Menghapus Document tidak menghapus:

- Activity Log

Versi lama tetap tersedia sebagai histori.

---

# Migration Recommendation

Contoh struktur minimal.

documents

- id
- project_id
- document_type_id
- audit_finding_id
- version
- is_client_visible
- uploaded_by
- uploaded_at
- status
- created_at
- updated_at
- deleted_at

Media collection:

- `document-file`

---

# Tabel Referensi

document_types

- id
- code
- name
- category
- is_required
- sort_order
- is_active

## Kontrak Kolom `document_types`

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `code` | string | Tidak | Kode resmi, misalnya `NIB`, `KTP.M`, atau `SLHS` |
| `name` | string | Tidak | Nama label dokumen |
| `category` | string | Tidak | Kategori dokumen untuk pengelompokan UI dan workflow |
| `is_required` | boolean | Tidak | Menandai Dokumen Wajib |
| `sort_order` | unsigned integer | Tidak | Urutan tampilan dokumen |
| `is_active` | boolean | Tidak | Menentukan apakah jenis dokumen dapat dipakai untuk upload baru |

**Constraint:** unique `code`. Tidak ada batas jumlah Media pada satu versi Document. Kombinasi Project + `document_type_id` hanya memiliki satu versi berstatus `UPLOADED`; upload ulang membuat versi berikutnya dan mempertahankan versi lama sebagai `REPLACED`.

## Keputusan Bisnis Terbuka

Tidak ada.

## Kategori dan Master Resmi

Nilai `document_types.category` hanya boleh memakai salah satu nilai berikut:

| Kode | Kegunaan |
|---|---|
| `CLIENT_REQUIREMENT` | Dokumen wajib yang diunggah Admin Perusahaan untuk kelengkapan awal Project |
| `AUDIT_EVIDENCE` | Lampiran bukti audit yang diunggah Pendamping Auditor |

Seeder `document_types` wajib memuat tepat 12 dokumen `CLIENT_REQUIREMENT` berikut. Seluruhnya `is_required = true` dan dapat memiliki lebih dari satu upload/version pada Project yang sama.

| Urutan | Kode | Nama |
|:---:|---|---|
| 1 | `NIB` | Nomor Induk Berusaha |
| 2 | `KTP.M` | KTP Mitra |
| 3 | `KTP.P` | KTP Penyelia |
| 4 | `DD` | Daftar Dokumen |
| 5 | `SO` | Surat Otorisasi |
| 6 | `PM` | Proses Manufaktur |
| 7 | `BAHAN` | Daftar Bahan |
| 8 | `MENU` | Daftar Menu/Produk |
| 9 | `SH.A` | Surat Halal A |
| 10 | `SH.D` | Surat Halal D |
| 11 | `SH.T` | Surat Halal T |
| 12 | `SLHS` | Sertifikat Laik Higienis Sanitasi |

Document Type opsional berikut tersedia untuk file Formulir Publik dan tidak memengaruhi kelengkapan 12 dokumen wajib:

| Urutan | Kode | Nama |
|:---:|---|---|
| 13 | `PHOTO.PENYELIA` | Pas Foto Penyelia |

Pemetaan collection Formulir Publik adalah `nib` ke `NIB`, `owner_ktp` ke `KTP.M`, `penyelia_ktp` ke `KTP.P`, `slhs` ke `SLHS`, dan `penyelia_photo` ke `PHOTO.PENYELIA`. Satu collection dapat memuat beberapa file; sinkronisasi menggabungkan seluruh file collection itu ke satu versi Document Project dan bersifat idempoten.

Seeder juga wajib memuat master `AUDIT_EVIDENCE` berikut, seluruhnya `is_required = false`: `AUDIT.PHOTO` (Foto Audit), `AUDIT.MINUTES` (Berita Acara Audit), `AUDIT.FORM` (Form Audit), dan `AUDIT.SUPPORTING` (Dokumen Pendukung Audit).

Status Modul Dokumen hanya menghitung `CLIENT_REQUIREMENT` aktif yang `is_required = true`; bukti audit tidak memengaruhi kelengkapan dokumen awal.

---

# Future Enhancement

Mendukung:

- Version Control
- Preview PDF
- Preview Gambar
- OCR
- Digital Signature
- Virus Scan
- Expired Document Monitoring
- Watermark
- File Encryption

---

# Hubungan Dokumen

Workflow

- workflow/admin.md
- workflow/entry.md
- workflow/audit.md
- workflow/sertifikat.md

Status

- 07-status.md

Database

- 04-database.md
