# Quality Gates

## Tujuan

Menetapkan pemeriksaan wajib dari requirement sampai production.

## Gate 0 — Documentation Ready

- Scope, acceptance criteria, dan dependency jelas.
- Dampak business, workflow, role, status, database, API, UI, dan notification dianalisis.
- Phase resmi terkait telah Ready.

## Gate 1 — Local Development

- Formatter dan static analysis lulus.
- Unit test business rule lulus.
- Tidak ada secret, debug output, atau kode mati.
- Migration dan seeder dapat dijalankan pada database bersih.

## Gate 2 — Review

- Minimal satu reviewer untuk perubahan biasa.
- Perubahan authorization, payment, credential, migration, dan deployment mendapat security/data review yang sesuai.
- Reviewer memeriksa correctness, permission, Assignment, transaction, query, cache, log, dan dokumentasi.

## Gate 3 — CI

- Runtime tepat PHP 8.4.23 dan Laravel 13.8.0.
- Major Filament 5, Livewire 4, dan Tailwind 4 sesuai lock.
- Build, lint, static analysis, unit, feature, integration, dan authorization test lulus sesuai scope.
- Dependency dan secret scan lulus.
- Coverage tidak boleh turun pada business rule kritis; target angka ditetapkan setelah baseline.

## Gate 4 — Staging

- Migration diuji dengan data representatif.
- Smoke test dan alur end-to-end utama lulus.
- Performance budget endpoint terdampak lulus.
- Queue, scheduler, storage, email, backup, dan observability tervalidasi.
- UAT role terkait disetujui.

## Gate 5 — Release

- Release note, deployment plan, rollback plan, dan owner tersedia.
- Tidak ada defect Critical/High terbuka tanpa risk acceptance.
- Backup terbaru valid.
- Dashboard monitoring dan alert siap.
- Perubahan Breaking Change memiliki persetujuan Project Owner.

## Gate 6 — Post-Release

- Smoke test production lulus.
- Error rate, latency, queue, database, dan log dipantau selama hypercare.
- Regression atau rollback dicatat.
- Hasil dibandingkan dengan baseline dan dimasukkan ke evaluasi phase.

## Gate 7 — Safe Cleanup

- Kandidat penghapusan memiliki owner, alasan, dan bukti tidak digunakan.
- Referensi statis, dinamis, config, route, event, Queue, scheduler, dan deployment telah diperiksa.
- Public contract telah melewati deprecation.
- Migration historis, data transaksi, audit trail, upload User, dan backup tidak dihapus.
- Build, test, cache generation, dan smoke test lulus setelah penghapusan.
- Daftar penghapusan dan rollback path tersedia.

Referensi: `12-codebase-hygiene.md`.

## Severity

| Severity | Definisi | Release |
|---|---|---|
| Critical | Kebocoran data, akses lintas Client, kehilangan data, sistem utama mati | Block |
| High | Fungsi utama/keuangan salah atau security control gagal | Block kecuali risk acceptance |
| Medium | Fungsi nonkritis terganggu dengan workaround | Keputusan owner |
| Low | Kosmetik atau dampak kecil | Dapat masuk backlog |

## Evidence Matrix

| Gate | Evidence minimum | Owner utama |
|---|---|---|
| Documentation | requirement, acceptance criteria, impact analysis | Product/Tech Lead |
| Local | lint/static analysis/test output | Developer |
| Review | approval dan resolved comment | Reviewer |
| CI | immutable pipeline result dan artifact checksum | CI/Developer |
| Staging | migration, smoke, E2E, performance, UAT | QA/Owner phase |
| Release | change set, backup, deployment/rollback plan | Release owner |
| Post-release | health snapshot, error/performance comparison | On-call/Release owner |
| Cleanup | inventory, proof unused, build/test, recovery | Module owner |

Evidence harus dapat dilacak ke commit/build/release yang sama. Screenshot tanpa identifier build bukan evidence yang cukup untuk gate otomatis.

## Change Risk Classification

| Level | Contoh | Gate tambahan |
|---|---|---|
| R1 Rendah | copy, style, dokumentasi tanpa rule | lint/build/review |
| R2 Sedang | form, query list, notification template | feature test, permission review |
| R3 Tinggi | workflow, payment, cache, queue, migration | integration, concurrency, staging, rollback |
| R4 Kritis | authentication, ownership, credential, destructive migration, release infra | security review, restore proof, owner approval, hypercare |

Perubahan yang menyentuh beberapa area mengambil risk level tertinggi.

## Branch dan Artifact Integrity

- Build artifact berasal dari commit yang telah lolos CI.
- Artifact production tidak dibangun ulang secara manual dengan dependency berbeda.
- Lockfile dan checksum disimpan bersama build metadata.
- Environment configuration divalidasi tanpa mencetak secret.
- Migration version, application version, dan asset manifest dapat dicocokkan.
- Rollback tidak menggunakan artifact yang belum pernah diuji.

## Exception dan Risk Acceptance

Gate hanya dapat dikecualikan dengan catatan:

- gate yang gagal;
- alasan bisnis/teknis;
- dampak dan probabilitas;
- compensating control;
- owner risiko;
- batas waktu;
- rencana remediasi;
- approver sesuai severity.

Critical security/data integrity tidak boleh dilewati hanya karena target jadwal. Risk acceptance yang kedaluwarsa otomatis kembali menjadi blocker.

## Release Checklist Detail

### Sebelum Deployment

- scope commit dan artifact diverifikasi;
- backup serta restore evidence terbaru tersedia;
- migration lock/duration telah diuji;
- feature flag/default aman;
- worker/Reverb/Octane restart plan tersedia;
- monitoring, alert, dan on-call siap;
- komunikasi maintenance tersedia jika dibutuhkan.

### Saat Deployment

- catat waktu mulai dan operator;
- jalankan step melalui automation yang dapat diaudit;
- hentikan jika health/readiness gagal;
- jangan melanjutkan migration lain saat status belum jelas;
- verifikasi cache/version dan worker memakai release baru.

### Setelah Deployment

- smoke test auth, Dashboard, Lead, Payment, workflow, dan Klien scope;
- bandingkan error rate serta p95/p99;
- cek Queue age, failed job, Reverb, cache, dan database lock;
- verifikasi event/broadcast setelah commit;
- tutup hypercare hanya setelah observation window selesai.

## Gate Metrics

Pantau lead time, failure rate per gate, flaky test, escaped defect, rollback rate, time to restore, security finding age, dan persentase risk acceptance kedaluwarsa. Gate yang lambat diperbaiki tooling-nya; pemeriksaannya tidak dihapus tanpa analisis risiko.

## Definition of Done Quality System

- seluruh gate memiliki owner dan automation level;
- evidence terhubung ke build/release;
- threshold dan exception workflow terdokumentasi;
- pipeline dapat memblokir pelanggaran;
- hasil gate terlihat pada Dashboard Sistem;
- post-release learning memperbarui test atau gate yang kurang.
