# Landing Pages

## Tujuan

Menyediakan satu pemilik media untuk konten visual landing page tanpa menyimpan path atau metadata fisik pada tabel bisnis.

## Tabel `landing_pages`

| Kolom | Tipe | Aturan |
|---|---|---|
| `id` | UUID | Primary key |
| `key` | string | Wajib, unik; record aktif menggunakan `default` |
| `created_at` | timestamp | Wajib |
| `updated_at` | timestamp | Wajib |
| `deleted_at` | timestamp nullable | Soft delete |

## Media Collections

Media dikelola oleh Spatie Media Library pada disk publik.

| Collection | Kardinalitas | Kegunaan |
|---|---:|---|
| `application-logo` | satu file | Logo pada navbar dan footer landing page |
| `hero` | satu file | Gambar utama landing page |
| `client-logos` | banyak file, dapat diurutkan | Logo pada bagian kepercayaan klien |
| `gallery` | banyak file, dapat diurutkan | Dokumentasi kegiatan |

Nama file/media digunakan sebagai teks alternatif dasar. File fisik, MIME type, ukuran, dan urutan media tetap dikelola tabel package `media`.

## Aturan

- Hanya satu record dengan `key = default` yang digunakan.
- Perubahan dilakukan melalui `/dashboard/system-preference`.
- Akses mutation membutuhkan Permission Shield `Manage:SystemPreference` atau `Override:Workflow`.
- Perubahan dicatat melalui Spatie Activity Log.
- Cache landing page dihapus hanya setelah penyimpanan berhasil.
- Daftar Klien Tersertifikasi tetap berasal dari Certificate dan Client, bukan tabel ini.
