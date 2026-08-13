# Engineering Quality

## Tujuan

Folder ini menjadi sumber acuan lintas modul untuk keamanan, efisiensi teknis, quality gate, observability, dan anggaran waktu PHC System.

Dokumen ini tidak mengubah business process, role, permission, status, workflow, struktur data, kontrak API, atau 40 Development Phases resmi. Jika aturan di folder ini berdampak pada salah satu sumber resmi tersebut, sumber resmi wajib diperbarui dan disetujui terlebih dahulu.

## Urutan Baca

1. `01-security.md`
2. `02-code-efficiency.md`
3. `03-api-gateway-efficiency.md`
4. `04-request-efficiency.md`
5. `05-database-efficiency.md`
6. `06-quality-gates.md`
7. `07-time-and-sla.md`
8. `08-observability.md`
9. `09-implementation-phases.md`
10. `10-concurrency-and-realtime.md`
11. `11-laravel-performance.md`
12. `12-codebase-hygiene.md`
13. `13-event-driven-cache-and-system-dashboard.md`

## Prinsip

- Security by design, least privilege, dan deny by default.
- Ukur sebelum mengoptimalkan.
- Benahi query dan alur data sebelum menambah cache atau infrastruktur.
- Proses berat dijalankan melalui Queue.
- Semua operasi otomatis harus idempotent.
- Perubahan data bersamaan tidak boleh memakai last-write-wins untuk data kritis.
- Pembaruan UI menggunakan server push; polling berkala hanya fallback terkontrol.
- Satu aturan memiliki satu sumber kebenaran.
- Optimasi tidak boleh mengubah hasil business rule.
- Penghapusan file atau kode wajib memiliki bukti tidak digunakan dan jalur pemulihan.
- Cache hanya diinvalidasi/recompute setelah perubahan efektif; tanpa perubahan tidak ada pekerjaan cache.
- Semua target performa diverifikasi dengan metrik p50, p95, dan p99.

## Sumber Resmi Terkait

- Role dan permission: `../03-role-permission.md`
- Database: `../04-database.md` dan `../database/`
- API: `../05-api.md`
- Status: `../07-status.md`
- Development rules: `../12-development-rules.md`
- Roadmap produk: `../13-roadmap.md`

## Definition of Healthy

Sistem dinyatakan sehat apabila:

- tidak ada kerentanan Critical atau High yang belum diterima risikonya;
- authorization lintas Client lulus;
- error rate, latency, queue, database, storage, dan backup terpantau;
- endpoint kritis memenuhi performance budget;
- perubahan lolos quality gate yang berlaku;
- prosedur rollback dan pemulihan telah diuji.

## Hirarki Keputusan

Apabila terdapat perbedaan aturan, gunakan urutan:

1. aturan bisnis, role, status, database, dan API pada dokumen sumber resmi;
2. security dan data integrity;
3. correctness dan auditability;
4. availability dan recoverability;
5. performance dan cost efficiency;
6. kemudahan implementasi.

Optimasi tidak boleh melemahkan security, authorization, workflow, histori, atau ketepatan nilai keuangan.

## Ownership

| Area | Owner minimum | Reviewer tambahan |
|---|---|---|
| Security/identity | Security/Tech Lead | owner module |
| Database/migration | Data/Backend owner | owner workflow/Finance bila terkait |
| Gateway/public API | Backend/Integration owner | Security |
| Cache/realtime | Backend/Platform owner | owner Dashboard/UI |
| Performance | owner module | Platform/Database sesuai bottleneck |
| Quality/release | Release owner | QA dan on-call |
| Cleanup | owner module | reviewer dependency/data |

Nama individu dan escalation path ditetapkan pada project management/runbook, bukan di-hardcode pada dokumen teknis.

## Engineering Decision Record

Keputusan material seperti Octane, gateway terpisah, read replica, cache projection, retention, atau perubahan SLO wajib mencatat:

- konteks dan masalah;
- data baseline;
- opsi yang dipertimbangkan;
- keputusan dan alasan;
- risiko/tradeoff;
- security/data impact;
- rollout, metric keberhasilan, dan rollback;
- tanggal review ulang.

## Review Cycle

- Review per phase untuk rule yang digunakan phase tersebut.
- Review per release untuk performance budget, risk, dan gate.
- Review berkala untuk dependency, capacity, SLO, backup, serta retention.
- Review setelah incident untuk menambah kontrol/test/runbook.
- Nilai threshold dapat berubah berdasarkan baseline, tetapi perubahan wajib terdokumentasi.
