# Database - Plotting

## Tujuan

Tabel Plotting mempertahankan struktur historis daftar Bahan dan Menu milik satu Project. Untuk workflow aktif, sumber kebenaran Plotting adalah versi aktif dokumen berkode `BAHAN` dan `MENU` pada entitas `documents`; UI tidak menyediakan input manual satu per satu ke tabel ini.

## `plotting_materials`

| Kolom | Tipe | Nullable | Aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `project_id` | UUID | Tidak | FK ke `projects.id` |
| `name_brand` | string | Tidak | Nama dan merek bahan |
| `material_type` | string | Tidak | Jenis bahan |
| `producer` | string | Tidak | Produsen |
| `supplier` | string | Tidak | Supplier/penjual |
| `halal_certificate_issuer` | string | Ya | Lembaga penerbit sertifikat halal |
| `halal_certificate_number` | string | Ya | Nomor sertifikat halal |
| `created_at`, `updated_at` | timestamp | Tidak | Waktu perubahan |
| `deleted_at` | timestamp | Ya | Soft delete untuk mempertahankan histori revisi |

## `plotting_menus`

| Kolom | Tipe | Nullable | Aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `project_id` | UUID | Tidak | FK ke `projects.id` |
| `menu` | string | Tidak | Nama Menu/produk |
| `created_at`, `updated_at` | timestamp | Tidak | Waktu perubahan |
| `deleted_at` | timestamp | Ya | Soft delete untuk mempertahankan histori revisi |

## Business Rule

- Seluruh record selalu di-scope oleh `project_id`; form tidak menerima pilihan Client atau Project lain.
- PIC Entry dan SPV Entry membuka file Bahan/Menu dari dokumen aktif Project.
- Dokumen `BAHAN` dan `MENU` dikelola melalui modul Dokumen & Sertifikasi dan Spatie Media Library.
- Tabel `plotting_materials` dan `plotting_menus` tidak menjadi prasyarat submit dan tidak menerima input baru dari UI Plotting.
- Status Approve diturunkan dari Status Entry `ENTRY_COMPLETED`, bukan kolom baru.
- Penghapusan dari form menggunakan soft delete agar histori revisi tetap tersedia pada Activity Log/audit.

Referensi: `workflow/entry.md`, `database/projects.md`, dan `database/project-assignments.md`.
