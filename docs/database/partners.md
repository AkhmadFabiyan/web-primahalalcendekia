# Database - Partners

## Tujuan

Entitas **Partners** menyimpan identitas Mitra/perantara yang membawa atau menghubungkan Client bertipe Mitra kepada PHC.

Satu Partner dapat berelasi dengan banyak Client. Satu Client bertipe Mitra wajib terhubung ke tepat satu Partner.

Partner bukan pelaksana sertifikasi dan tidak menggantikan staf PHC. Seluruh workflow Project tetap dilaksanakan oleh PHC.

---

# Struktur Data

Minimal terdiri dari:

- `id` — UUID
- `partner_code` — Business ID unik
- `name`
- `pic_name`
- `phone`
- `email`
- `address` (opsional)
- `created_at`
- `updated_at`
- `deleted_at`

Format Business ID:

`PARTNER-YYYY-XXXX`

## Kontrak Kolom

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `partner_code` | string | Tidak | Business ID unik dengan format `PARTNER-YYYY-XXXX` |
| `name` | string | Tidak | Nama resmi Mitra |
| `pic_name` | string | Tidak | Nama PIC Mitra |
| `phone` | string | Tidak | Nomor kontak Mitra |
| `email` | string | Tidak | Email Mitra |
| `address` | text | Ya | Alamat Mitra bila tersedia |
| `created_at` | timestamp | Tidak | Waktu record dibuat |
| `updated_at` | timestamp | Tidak | Waktu record terakhir diperbarui |
| `deleted_at` | timestamp | Ya | Soft delete |

**Constraint:** unique `partner_code`.

---

# Relasi

- Partner 1 → N Client
- Partner 1 → N Invoice dengan audience Mitra

Invoice tetap terhubung langsung ke Project. `partner_id` menunjukkan master Partner, sedangkan identitas penerima saat penerbitan dibekukan dalam `invoices.billing_snapshot`.

---

# Business Rule

- Partner tidak sama dengan Client dan tidak memakai ID Client.
- Partner tidak memiliki Project.
- Partner tidak dihitung sebagai transaksi.
- Partner hanya menjadi sumber akuisisi/perantara dan pihak dalam skema komersial Mitra.
- Assignment operasional hanya diberikan kepada staf internal PHC sesuai role dan workflow.
- Master Partner dipertahankan untuk kompatibilitas data lama dan tidak lagi dibuat otomatis dari workflow Lead baru.
- Workflow Lead baru tidak meminta nama atau kontak Partner; dua Invoice Client Mitra memakai identitas Klien yang sama.
- Partner tidak dapat dihapus permanen apabila telah digunakan oleh Client atau Invoice.
- Nama dan kontak Partner tidak disalin ke Client.

---

# Index dan Constraint

- unique `partner_code`
- index `name`
- index `email`
- index `deleted_at`
