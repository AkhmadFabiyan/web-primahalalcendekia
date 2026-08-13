# PHC System Documentation

Folder ini adalah source of truth dokumentasi PHC System yang berada bersama source code aplikasi.

Indeks seluruh file, termasuk kontrak database, workflow, UI, engineering, phase, dan diagram tersedia di [`CATALOG.md`](CATALOG.md).

## Urutan baca wajib

1. [`start-here.md`](start-here.md)
2. [`00-overview.md`](00-overview.md)
3. [`00-glossary.md`](00-glossary.md)
4. [`01-business.md`](01-business.md)
5. [`02-workflow.md`](02-workflow.md)
6. [`03-role-permission.md`](03-role-permission.md)
7. [`07-status.md`](07-status.md)
8. [`15-role-workspace-navigation.md`](15-role-workspace-navigation.md)
9. [`16-unified-invoice-payment.md`](16-unified-invoice-payment.md)
10. [`17-decision-register.md`](17-decision-register.md)
11. [`phases/README.md`](phases/README.md)

## Dokumen amendment terbaru

Dokumen berikut mengubah presentasi UI tanpa mengubah task engine dan kontrak workflow di backend:

- [`15-role-workspace-navigation.md`](15-role-workspace-navigation.md) menetapkan bahwa menu generik **Tasks/Tugas** tidak ditampilkan kepada pengguna. Task tetap tersimpan sebagai mesin antrean internal, sementara sidebar menggunakan nama pekerjaan sesuai role.
- [`16-unified-invoice-payment.md`](16-unified-invoice-payment.md) menyatukan domain Invoice/Payment dengan navigation **Invoices** dan **Verifikasi Pembayaran**.
- [`17-decision-register.md`](17-decision-register.md) mengunci keputusan role, navigasi, pembentukan Task otomatis, sumber nominal Payment, dan lokasi verifikasi pembayaran.

Jika terdapat konflik mengenai navigasi tugas atau UI pembayaran, kedua amendment tersebut memiliki prioritas lebih tinggi daripada teks lama pada `09-ui-ux.md`, `ui/tugas.md`, `ui/invoice.md`, `ui/pembayaran.md`, dan Phase 12/14 pada roadmap. Kontrak database, status, role, audit trail, dan business authorization lama tetap berlaku kecuali dinyatakan eksplisit.

## Struktur dokumentasi

| Area | Lokasi | Isi |
|---|---|---|
| Fondasi produk | `00-*.md`–`14-*.md` | Istilah, bisnis, workflow, permission, database, API, UI, engineering, roadmap, brand |
| Amendment dan keputusan | `15-*.md`–`17-*.md` | Navigasi berbasis role, Invoice–Payment terpadu, dan decision register |
| Phase delivery | `phases/` | Phase 01–40 dan quality gate per phase |
| Database contracts | `database/` | Kontrak setiap tabel dan relasi |
| Workflow contracts | `workflow/` | Alur operasional per divisi |
| UI contracts | `ui/` | Struktur halaman dan interaksi |
| Engineering | `engineering/` | Security, performance, quality, observability, concurrency |
| Diagram | `assets/` | ERD, sitemap, UI flow, dan workflow dalam Mermaid/PNG |

## Aturan perubahan dokumentasi

- Perubahan business rule wajib memperbarui dokumen workflow, role, status, database, phase, dan test terkait dalam commit yang sama.
- Istilah `Admin` pada konteks operasional selalu berarti `Admin Perusahaan`.
- Administrator sistem tertinggi hanya `Super Admin`.
- Dilarang menambahkan role `Admin`, `System Admin`, atau variasi administrator baru.
- UI internal wajib Filament 5 dan Livewire 4.
- Task tidak dibuat manual dari UI; task hanya dibuat oleh event/action workflow.
- Persentase progress diturunkan dari enum status dan tidak boleh menjadi input bebas.
- Nominal Payment berasal dari Invoice yang telah diterbitkan dan divalidasi server.

## Definition of Done dokumentasi

Dokumentasi dianggap lengkap apabila:

- seluruh tautan lokal valid;
- setiap role memiliki menu, scope data, dan action yang jelas;
- setiap status mempunyai pemilik transisi;
- setiap phase mempunyai dependency, output, acceptance criteria, test, migration, security, dan rollback plan;
- struktur database konsisten dengan migration dan model;
- API/UI tidak menggandakan business rule;
- perubahan dapat ditelusuri dari requirement ke test.
