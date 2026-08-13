# Phase 22 — Sinkronisasi Workflow A dan B

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Mengontrol kelanjutan Project berdasarkan dua workflow paralel.

**Fitur/aktivitas:**

- Evaluasi otomatis status Workflow A dan Workflow B.
- Pencegahan proses lanjutan jika salah satu workflow belum selesai.
- Progress gabungan.
- Transisi ke Menunggu Invoice Negara.
- Penanganan revisi setelah sinkronisasi.

**Output:** Project hanya berlanjut ketika Workflow A dan Workflow B telah selesai.

**Dependency:** Phase 18 dan Phase 21.

**File terkait:** `01-business.md`, `02-workflow.md`, `07-status.md`, `08-notification.md`, `database/projects.md`, `database/logs.md`; area source `app/Domain/Workflow/`, service sinkronisasi status, dan event workflow.

---
## Acceptance dan quality gate

**Deliverable:** synchronization action dan transisi ke `WAITING_GOVERNMENT_INVOICE`.

**Gate:** Entry completed, Pendamping completed, dan Auditor 75% wajib bersamaan; missing/invalid tracker tidak meloloskan; event Invoice Negara hanya sekali.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
