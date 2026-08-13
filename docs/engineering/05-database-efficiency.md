# Database Efficiency

## Tujuan

Menjaga integritas dan performa database tanpa menduplikasi sumber kebenaran.

## Prinsip

- Schema dan constraint mengikuti `../04-database.md` serta `../database/*.md`.
- Foreign key dan unique constraint menjaga invariant utama.
- Index dibuat dari pola query nyata, bukan dugaan.
- Query memilih kolom yang diperlukan dan menggunakan pagination.
- Status tracker bersumber dari `workflow_steps`; histori bersifat append-only di `workflow_histories`.
- Activity bisnis hanya melalui Spatie Activity Log.
- Metadata file hanya melalui Spatie Media Library.

## Index Strategy

Setiap index baru harus mencatat:

- query/endpoint pemakai;
- kolom filter, join, dan sort;
- urutan kolom composite;
- selectivity dan ukuran tabel;
- hasil `EXPLAIN` sebelum/sesudah;
- dampak terhadap write dan storage.

Hindari index duplikat, index pada kolom selectivity rendah tanpa kombinasi yang berguna, serta fungsi pada kolom terindeks di bagian filter.

## Query Rule

- Larang N+1 pada list, dashboard, export, dan notification recipient.
- Gunakan eager loading terbatas.
- Gunakan `exists` untuk pemeriksaan keberadaan.
- Agregasi memakai Project unik sebagai grain utama.
- Query laporan dan Dashboard berbagi definisi dataset agar angka konsisten.
- Dataset besar diproses dengan chunk/cursor dan tidak dimuat sekaligus ke memory.
- Query lambat wajib memiliki trace dan execution plan sebelum dioptimalkan.

## Transaction dan Concurrency

Gunakan transaction untuk:

- approval pembayaran pertama mengubah Lead menjadi Deal dan membentuk Partner/Client/Project; Invoice Aktivasi berasal dari Lead Draft;
- verifikasi Payment dan pembaruan Invoice/billing group;
- perubahan workflow step dan append histori;
- pembuatan akun Klien;
- numbering unik.

Gunakan row lock atau mekanisme atomic ketika dua request dapat mengubah saldo, status, sequence, atau resource yang sama. Side effect eksternal dilakukan setelah commit.

## Connection dan Read Load

- Tetapkan connection pool sesuai kapasitas database dan worker.
- Queue worker tidak boleh membuka koneksi tanpa batas.
- Read replica hanya dipertimbangkan setelah bottleneck read terbukti dan aturan replication lag aman.
- Cache bukan pengganti index atau query yang benar.

## Migration Gate

Migration production harus:

- backward compatible selama deployment bergulir;
- memiliki estimasi waktu dan lock impact;
- memiliki backup serta rollback/forward-fix plan;
- diuji dengan volume data representatif;
- tidak menghapus kolom/data dalam release yang sama dengan penghentian penggunaannya;
- diverifikasi constraint dan index-nya setelah deploy.

## Data Grain dan Ownership

Sebelum membuat tabel/query, definisikan satu baris mewakili apa. Grain utama PHC:

- satu Client dapat memiliki banyak Project dan seluruh query operasional wajib di-scope dengan `project_id`;
- transaksi bisnis dihitung per Project unik;
- Invoice Mitra berpasangan dalam billing group tetapi bukan dua transaksi bisnis;
- satu `workflow_steps` per Project/step dan satu tracker per Project/track;
- histori bersifat append-only.

Query yang menggabungkan tabel one-to-many wajib menjaga grain agar count/sum tidak berlipat.

## Schema Review Checklist

- primary key dan business identifier dipisahkan;
- nullability mempunyai makna bisnis;
- default tidak menyembunyikan data wajib;
- enum/reference table mengikuti sumber resmi;
- money memakai tipe fixed precision dan satuan yang konsisten;
- timestamp UTC dan lifecycle jelas;
- foreign key delete/update behavior eksplisit;
- unique/check constraint melindungi invariant;
- data turunan tidak disimpan tanpa invalidation/rebuild rule;
- data sensitif memiliki encryption/access strategy.

## Query Plan Acceptance

Untuk query kritis simpan:

- SQL/query builder shape;
- dataset dan parameter representatif;
- output `EXPLAIN`/`EXPLAIN ANALYZE` yang sesuai environment;
- estimated/actual rows;
- index yang dipilih;
- sort/temp table/filesort behavior;
- waktu p50/p95 dan rows examined;
- alasan jika full scan memang layak.

Index dianggap berhasil jika memperbaiki query target tanpa biaya write/storage yang tidak sebanding.

## Deadlock dan Retry

- Lock resource selalu dalam urutan konsisten.
- Transaction tidak melakukan network I/O atau rendering.
- Deadlock dicatat dengan correlation dan entity ID aman.
- Retry transaction terbatas hanya jika operasi idempotent.
- Setelah retry habis, response mengembalikan conflict/service error yang dapat ditindaklanjuti.
- Dashboard menampilkan deadlock rate dan lock wait.

## Aggregate dan Reporting

- Query dasar mendefinisikan Project scope sekali.
- Agregat Finance tidak menjumlahkan Invoice Client dan Partner sebagai transaction count.
- Snapshot/materialized aggregate memiliki source event, version, calculated_at, dan rebuild command.
- Rebuild dapat dijalankan per periode/scope, tidak selalu seluruh data.
- Perbedaan dashboard dan laporan memicu reconciliation alert/test.

## Retention dan Archiving

Retention ditentukan per klasifikasi dan kebutuhan hukum/bisnis. Archive tidak sama dengan delete.

- Data aktif tetap pada primary storage sesuai kebutuhan query.
- Histori lama dapat dipindah hanya dengan lookup/audit tetap tersedia.
- Partitioning dipertimbangkan setelah ukuran dan query pattern membuktikan manfaat.
- Soft delete tidak menjadi alasan tabel dibiarkan tumbuh tanpa capacity plan.
- Purge data wajib melalui policy, approval, backup, dan evidence.

## Backup, Restore, dan Integrity

- Backup database konsisten dengan media/storage dan encryption key.
- Verifikasi backup bukan hanya keberhasilan job; lakukan restore drill.
- RPO/RTO disetujui dan diukur.
- Setelah restore, jalankan foreign key/orphan check, billing reconciliation, workflow invariant, dan media reference check.
- Hasil restore drill disimpan pada Dashboard Sistem.

## Capacity Planning

Pantau:

- pertumbuhan row dan index per tabel;
- storage/free space;
- connection utilization;
- buffer/cache hit;
- slow query dan rows examined;
- write rate, lock wait, dan deadlock;
- backup duration dan restore duration.

Capacity review menghasilkan threshold warning/critical dan proyeksi waktu menuju batas.

## Database Test Matrix

- duplicate business ID/Invoice number pada concurrency;
- satu Client tidak dapat memiliki dua Project;
- Partner/Direct constraint;
- Payment parallel dan billing group completion;
- workflow transition parallel dan history ordering;
- migration forward, rollback/forward-fix, serta data backfill;
- query count dan execution plan dataset besar;
- backup restore dan orphan detection;
- cache aggregate rebuild menghasilkan angka identik.

## Definition of Done

- grain dan invariant terdokumentasi;
- constraint dan index diterapkan;
- transaction/concurrency test lulus;
- query kritis memiliki plan dan budget;
- migration serta recovery diuji;
- metric kapasitas dan alert tersedia;
- dokumentasi `../database/*.md` terkait telah diperbarui.
