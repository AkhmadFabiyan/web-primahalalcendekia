# Phase Execution Contract

Kontrak ini berlaku pada Phase 01–40 tanpa terkecuali.

## Definition of Ready

- tujuan bisnis dan user outcome jelas;
- role pemilik dan role viewer ditetapkan;
- dependency phase tersedia;
- status/enum yang digunakan telah disetujui;
- kontrak database dan relasi diketahui;
- mockup atau UI contract tersedia untuk perubahan antarmuka;
- risiko security, concurrency, data migration, dan compatibility dicatat;
- acceptance criteria dapat diuji;
- out-of-scope tertulis.

## Analisis sebelum implementasi

Setiap phase wajib memetakan:

1. Event masuk dan event keluar.
2. State sebelum dan sesudah.
3. Role yang dapat melihat, membuat, mengubah, approve, reject, dan override.
4. Data yang bersifat snapshot, mutable, encrypted, public, atau internal.
5. Transaction boundary.
6. Locking/idempotency strategy.
7. Failure dan retry behavior.
8. Notification dan audit events.
9. Query scope dan kebutuhan index.
10. Dampak pada phase berikutnya.

## Kontrak implementasi backend

- Business rule berada pada Domain Action/Service.
- Filament, Livewire, Controller, Command, dan Job hanya mengorkestrasi input/output.
- Action kritis menggunakan transaction.
- Record yang rawan race condition menggunakan lock.
- Event efek lanjutan dikirim setelah commit.
- Listener harus idempoten.
- Enum resmi digunakan, bukan magic string baru.
- Validation browser selalu diulang di server.
- Policy tidak menggantikan domain authorization.
- Semua query lintas Client menerapkan ownership/role scope.

## Kontrak database

Setiap perubahan database wajib menetapkan:

- tipe dan nullable;
- default;
- unique/check/foreign constraints;
- index untuk filter dan join;
- delete behavior;
- backfill data lama;
- migration upgrade dan rollback;
- kompatibilitas MySQL dan SQLite test bila diwajibkan;
- strategi deploy tanpa kehilangan data.

Migration harus lolos:

1. fresh migration;
2. fresh migration + seeder;
3. upgrade dari struktur existing;
4. rollback pada environment uji bila rollback didukung;
5. model introspection.

## Kontrak UI

- UI internal menggunakan Filament 5.
- Navigasi mengikuti [`../15-role-workspace-navigation.md`](../15-role-workspace-navigation.md).
- Finance mengikuti [`../16-unified-invoice-payment.md`](../16-unified-invoice-payment.md).
- Semua tabel memiliki loading, empty, error, unauthorized, dan stale state.
- Action hanya terlihat pada state yang valid.
- Tombol destructive memakai confirmation dan menjelaskan dampak.
- Form menampilkan validation error di field yang tepat.
- Nilai derived ditampilkan read-only.
- Riwayat tersedia pada record kritis.
- UI responsif dan keyboard accessible.

## Kontrak role dan permission

- `Admin Perusahaan` adalah role operasional dokumen, SIHALAL, Invoice Negara, dan Sertifikat.
- `Super Admin` adalah satu-satunya administrator sistem tingkat tertinggi.
- Dilarang membuat role `Admin` atau `System Admin`.
- Mutation mengikuti pemilik workflow.
- Viewer dan monitor tetap read-only.
- Override Super Admin selalu memerlukan alasan.
- Rollback progress selalu memerlukan alasan.
- Klien hanya mengakses data dengan ownership yang sah.

## Kontrak security

- Input divalidasi dan dinormalisasi.
- Password/credential dienkripsi.
- File divalidasi berdasarkan MIME, ukuran, dan collection.
- Download file melewati authorization.
- Sensitive data tidak masuk log atau notifikasi.
- Rate limit diterapkan pada endpoint yang berisiko.
- Mass assignment tidak menjadi pengganti allowlist input.
- Error kepada user tidak membocorkan stack trace atau secret.
- Audit trail tidak dapat diubah user biasa.

## Kontrak observability

Setiap proses kritis mencatat:

- correlation/request ID bila tersedia;
- actor;
- subject;
- action;
- state before/after;
- waktu;
- reason;
- source `USER`, `TASK`, `SYSTEM`, `IMPORT`, atau `API`;
- outcome dan error category.

Metrics minimum untuk phase operasional:

- jumlah event berhasil/gagal;
- durasi action;
- antrean dan retry;
- overdue/SLA;
- duplicate/idempotency hit;
- failure berdasarkan module.

## Test minimum

Setiap phase wajib mempertimbangkan:

- unit test mapping/validator;
- feature test happy path;
- invalid transition;
- unauthorized actor;
- idempotency;
- concurrency/duplicate submission;
- database constraints;
- event/listener;
- UI smoke test;
- file upload/download;
- regression test untuk bug yang ditemukan.

Test suite minimum sebelum merge:

```text
php artisan test
vendor/bin/pint --test
php -l untuk seluruh file PHP non-vendor
php artisan migrate:fresh --seed pada database sementara
php artisan optimize kemudian optimize:clear
npm run build
```

## Performance gate

- Tidak ada N+1 pada tabel utama.
- Pagination server-side untuk list besar.
- Search dan filter memakai index/allowlist.
- Aggregate dashboard tidak dihitung ulang tanpa strategi cache.
- File tidak dimuat ke memory bila streaming tersedia.
- Job lambat dipindahkan ke queue bila sesuai.
- Cache invalidation mengikuti event domain.

## Deployment plan

Setiap phase harus memiliki:

1. migration order;
2. config/env changes;
3. queue worker restart requirement;
4. cache clear/warmup;
5. feature flag bila diperlukan;
6. data backfill;
7. smoke test production;
8. rollback/roll-forward procedure;
9. owner dan waktu observasi pascadeploy.

## Definition of Done

- scope dan acceptance criteria terpenuhi;
- permission dan authorization diuji;
- migration aman untuk fresh dan existing database;
- test otomatis lulus;
- build dan formatter lulus;
- tidak ada error log baru dari smoke test;
- event listener tidak ganda;
- dokumentasi dan diagram diperbarui;
- audit/notification tersedia sesuai phase;
- Product Owner menyetujui hasil demo;
- known limitation dicatat dan tidak disembunyikan.

## Format bukti penyelesaian

Setiap phase yang ditutup wajib mencatat:

| Bukti | Isi |
|---|---|
| Commit/PR | Referensi perubahan |
| Migration | Daftar dan status |
| Test | Jumlah test/assertion dan hasil |
| UI | Route/screenshot/smoke result |
| Security | Authorization cases |
| Performance | Query/build measurement |
| Docs | Dokumen yang diperbarui |
| Limitasi | Risiko atau backlog tersisa |
| Approval | Owner dan tanggal |

