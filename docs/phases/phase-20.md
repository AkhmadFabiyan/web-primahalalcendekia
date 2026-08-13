# Phase 20 — Pelaksanaan Pendampingan Audit

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Mencatat proses pendampingan dan hasil audit lapangan.

**Fitur/aktivitas:**

- Status Audit Berjalan.
- Checklist audit.
- Catatan temuan.
- Upload bukti pendukung.
- Submit hasil ke Auditor.

**Output:** Hasil pendampingan audit siap direview oleh Auditor.

**Dependency:** Phase 19.

**File terkait:** `02-workflow.md`, `07-status.md`, `workflow/audit.md`, `database/audits.md`, `database/documents.md`, `database/projects.md`, `ui/tugas.md`; area source `app/Domain/Workflow/`, `app/Domain/Documents/`, dan modul audit.

---
## Acceptance dan quality gate

**Deliverable:** checklist, finding, severity/category/status, corrective action, evidence, dan submit result.

**Gate:** checklist wajib lengkap; finding unresolved mencegah submit; bukti terkait Project/finding yang benar; submit hanya oleh Pendamping assigned.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
