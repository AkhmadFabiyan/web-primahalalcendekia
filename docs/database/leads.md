# Database - Leads

## Tujuan

Entitas **Leads** menyimpan calon Client sebelum Deal.

Lead merupakan satu-satunya resource operasional yang dapat dibuat manual.

---

# Struktur Data

Minimal terdiri dari:

- `id` — UUID
- `company_name`
- `company_type`
- `business_sector`
- `address`
- `city`
- `province`
- `postal_code`
- `pic_name`
- `pic_phone`
- `form_token` — unique token untuk form publik
- `form_status` — `DRAFT` atau `SUBMITTED`
- `reserved_client_id` — nullable, ID Klien yang dicadangkan ketika Invoice Aktivasi dibuat
- `foundation_name` — nullable (Yayasan)
- `slhs_status` — nullable (`SUDAH_ADA` / `BELUM_ADA`)
- `nib` — nullable
- `owner_name` — nullable
- `owner_phone` — nullable
- `penyelia_name` — nullable
- `penyelia_phone` — nullable
- `penyelia_email` — nullable
- `penyelia_education` — nullable
- `client_type` — `DIRECT` atau `PARTNER`
- `client_id` — nullable, FK ke Client existing untuk engagement baru
- `partner_id` — nullable untuk Partner yang sudah terdaftar
- `partner_name` — nullable, kompatibilitas data Partner lama
- `partner_pic_name` — nullable
- `partner_phone` — nullable
- `partner_email` — nullable
- `service_type` — `HALAL`, `HACCP`, `ISO_22000`, atau `ISO_45001`
- `package_type` — `REGULAR` atau `EXPRESS`
- `client_nominal`
- `partner_nominal` — nullable
- `payment_scheme`
- `installment_count`
- `marketing_id`
- `status`
- `created_at`
- `updated_at`

File Formulir Publik disimpan melalui Spatie Media Library pada collection `nib`, `owner_ktp`, `penyelia_ktp`, `slhs`, dan `penyelia_photo`. Collection dokumen mendukung beberapa file. Secara fisik file sementara berada di root ID Klien yang dicadangkan pada `projects/incoming-{lead_number}/documents/{document_type}` dan tidak memakai folder khusus form awal. Saat pembayaran aktivasi pertama disetujui, seluruh file disalin ke versioned Document milik Project sesuai mapping `database/documents.md`; hasilnya bergabung pada jenis dokumen yang sama dengan upload Admin, sedangkan file sumber pada Lead tetap dipertahankan sebagai arsip submission.

---

## Kontrak Kolom

| Kolom | Tipe | Nullable | Isi/aturan |
|---|---|:---:|---|
| `id` | UUID | Tidak | Primary key |
| `company_name` | string | Tidak | Nama perusahaan calon Klien |
| `company_type` | string | Ya | Bentuk usaha calon Klien |
| `business_sector` | string | Ya | Bidang usaha |
| `address` | text | Ya | Alamat calon Klien |
| `city` | string | Ya | Kota calon Klien |
| `province` | string | Ya | Provinsi calon Klien |
| `postal_code` | string | Ya | Kode pos calon Klien |
| `pic_name` | string | Tidak | Nama PIC calon Klien |
| `pic_phone` | string | Ya | Nomor HP PIC |
| `form_token` | string | Ya | Token unik untuk akses form pendaftaran |
| `form_status` | string | Ya | `DRAFT` atau `SUBMITTED` |
| `reserved_client_id` | string | Ya | Reservasi internal saat Invoice Aktivasi dibuat; menjadi `clients.business_id` setelah approval pertama dan tidak boleh ditampilkan sebagai ID Klien sebelum Client resmi tersedia |
| `foundation_name` | string | Ya | Nama Yayasan (Dapur MBG) |
| `slhs_status` | string | Ya | `SUDAH_ADA` atau `BELUM_ADA` |
| `nib` | string | Ya | Nomor Induk Berusaha |
| `owner_name` | string | Ya | Nama Pelaku Usaha |
| `owner_phone` | string | Ya | No HP Pelaku Usaha |
| `penyelia_name` | string | Ya | Nama Lengkap Penyelia Halal |
| `penyelia_phone` | string | Ya | WhatsApp Penyelia Halal |
| `penyelia_email` | string | Ya | Email Penyelia Halal |
| `penyelia_education` | string | Ya | Pendidikan Penyelia Halal (`SMA`, `D3`, `D4`, `S1`, `S2`) |
| `client_type` | enum | Tidak | `DIRECT` atau `PARTNER` |
| `client_id` | UUID | Ya | FK ke Client existing; kosong jika Lead akan membuat Client baru |
| `partner_id` | UUID | Ya | FK ke `partners.id` bila Mitra sudah ada |
| `partner_name` | string | Ya | Kompatibilitas nama Mitra lama; tidak diminta workflow baru |
| `partner_pic_name` | string | Ya | Kompatibilitas PIC Mitra lama; tidak diminta workflow baru |
| `partner_phone` | string | Ya | Kompatibilitas kontak Mitra lama; tidak diminta workflow baru |
| `partner_email` | string | Ya | Kompatibilitas email Mitra lama; tidak diminta workflow baru |
| `service_type` | enum | Tidak | `HALAL`, `HACCP`, `ISO_22000`, atau `ISO_45001` |
| `package_type` | enum | Tidak | `REGULAR` atau `EXPRESS` |
| `client_nominal` | decimal | Tidak | Nominal komersial Klien, lebih dari nol |
| `partner_nominal` | decimal | Ya | Cashback Mitra, wajib lebih dari nol dan tidak melebihi `client_nominal` untuk `PARTNER` |
| `payment_scheme` | enum | Tidak | `SINGLE_PAYMENT` atau `INSTALLMENT` |
| `installment_count` | unsigned integer | Tidak | Wajib `1` untuk `SINGLE_PAYMENT`; `2` atau `3` untuk `INSTALLMENT` |
| `marketing_id` | UUID | Tidak | FK ke `users.id` untuk Marketing pemilik Lead |
| `status` | enum | Tidak | `DRAFT`, `DEAL`, atau `CANCELLED` |
| `created_at` | timestamp | Tidak | Waktu Lead dibuat |
| `updated_at` | timestamp | Tidak | Waktu Lead terakhir diperbarui |

## Skema Pembayaran

| Kode | Label UI | Aturan |
|---|---|---|
| `SINGLE_PAYMENT` | Sekali Bayar | `installment_count = 1` |
| `INSTALLMENT` | Termin | `installment_count` bernilai `2` atau `3` |

Skema pembayaran dan jumlah termin diisi pada Lead. Nominal setiap termin tidak diisi pada Lead dan dihitung oleh aturan Invoice pada `workflow/finance.md`.

# Business Rule

- `DIRECT` dipilih jika calon Client menghubungi PHC tanpa perantara.
- `PARTNER` dipilih jika calon Client dibawa atau dihubungkan ke PHC oleh Mitra/perantara.
- Marketing wajib memilih mode **Client Existing** atau **Client Baru**. Client existing dipilih menggunakan `client_id`; sistem dilarang menentukan Client hanya dari kecocokan `company_name`.
- Pilihan tipe tidak mengubah workflow sertifikasi; PHC tetap memproses seluruh Project.
- `partner_id` dan `partner_nominal` wajib kosong untuk `DIRECT`.
- Untuk `PARTNER`, form Lead hanya meminta status tipe Klien dan `partner_nominal`; identitas terpisah Mitra tidak menjadi prasyarat Invoice.
- Field `partner_id`, `partner_name`, `partner_pic_name`, `partner_phone`, dan `partner_email` dipertahankan nullable untuk kompatibilitas data lama, tetapi tidak ditampilkan atau diwajibkan pada workflow Lead baru.
- `partner_nominal` wajib tersedia untuk `PARTNER`.
- `client_nominal` wajib lebih dari nol.
- `partner_nominal` wajib lebih dari nol untuk `PARTNER`.
- `partner_nominal` merupakan Cashback Mitra yang dibayar PHC, bukan tagihan kepada Mitra.
- Hasil bersih transaksi dihitung server-side sebagai `client_nominal - partner_nominal`; nilainya tidak disimpan sebagai diskon.
- `partner_nominal` tidak boleh melebihi `client_nominal`.
- `service_type` wajib menggunakan pilihan resmi Jenis Pengurusan pada `00-glossary.md`.
- `package_type` wajib menggunakan pilihan resmi Jenis Paket pada `00-glossary.md`.
- Field profil perusahaan dan lokasi Lead dipetakan satu banding satu ke Client saat Deal; sistem tidak boleh mengisi nilai placeholder.
- Lead tetap `DRAFT` ketika masuk ke worklist Invoice dan selama Invoice Aktivasi disiapkan, diterbitkan, atau masih menunggu approval pembayaran pertama.
- Untuk Client Baru, sistem otomatis mencadangkan `reserved_client_id` secara concurrency-safe ketika data komersial Lead lengkap dan Draft Invoice Aktivasi dibentuk; UI tetap menampilkan **Belum menjadi Klien**. Untuk Client Existing, sistem menggunakan Client yang dipilih tetapi tabel Leads tetap menampilkan ID Klien setelah approval aktivasi agar lifecycle tampil konsisten. Tidak ada action Create/Buat Invoice manual.
- Lead berubah otomatis menjadi `DEAL` tepat satu kali setelah pembayaran termin pertama di-approve oleh Finance; status `DEAL` tidak boleh ditetapkan dari form edit atau action manual Marketing.
- Approval pertama selalu membuat Project baru dengan `project_number` unik. Jika `client_id` tersedia, Project dikaitkan ke Client existing; jika kosong, sistem membuat Client dengan `business_id = reserved_client_id`. Seluruh proses idempoten dan mempertahankan referensi Lead untuk audit.
- Untuk Client Mitra, pembayaran pertama berarti Payment Invoice Klien termin pertama telah lunas dan di-approve. Invoice Cashback Mitra tidak menahan transisi Deal karena merupakan kewajiban keluar PHC.
- Setiap termin Client Mitra menghasilkan dua Invoice dalam satu `billing_group_id`: Invoice Klien dan Invoice Mitra. Keduanya memakai identitas Klien yang sama; audience dan nominal membedakan tujuan finansialnya.
- Lead tidak menggunakan Delete; status Batal menghentikan seluruh proses Lead dalam satu transaksi.
- Pembatalan hanya tersedia saat Lead masih `DRAFT`. Seluruh Invoice Klien dan Invoice Mitra yang belum lunas berubah menjadi `CANCELLED`; Payment yang masih `PENDING` berubah menjadi `REJECTED` dengan alasan pembatalan.
- Payment yang telah `VERIFIED` atau `REJECTED`, file, activity log, dan `reserved_client_id` tetap dipertahankan untuk audit. ID Klien yang sudah dicadangkan tidak boleh digunakan ulang.
- Lead Draft yang valid belum memiliki Project. Jika ditemukan relasi Project atau Invoice yang sudah `PAID`, pembatalan dari modul Leads wajib ditolak dan dilanjutkan melalui workflow terkait.

---

# Index dan Constraint

- index `status`
- index `marketing_id`
- index `client_type`
- index `client_id`
- index `partner_id`
- index `company_name`
- unique `reserved_client_id`
