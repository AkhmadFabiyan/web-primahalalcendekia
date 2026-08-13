# Phase 26 — Penyelesaian dan Penutupan Project

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Menutup Project yang telah memenuhi seluruh kewajiban.

**Fitur/aktivitas:**

- Checklist penyelesaian.
- Validasi Sertifikat dan pelunasan.
- Transisi Menunggu Pelunasan menjadi Selesai.
- Penguncian data kritis setelah selesai.
- Prosedur pembatalan Project dengan alasan dan approval.

**Output:** Project selesai atau dibatalkan dengan jejak audit yang lengkap.

**Dependency:** Phase 25.

**File terkait:** `01-business.md`, `02-workflow.md`, `07-status.md`, `workflow/pembayaran.md`, `database/projects.md`, `database/logs.md`; area source `app/Domain/Projects/`, `app/Domain/Workflow/`, dan service penutupan Project.

---
## Acceptance dan quality gate

**Deliverable:** completion evaluator, completed timestamp, closure reason, dan final state protection.

**Gate:** Certificate ada; seluruh Invoice wajib komersial dan Negara non-cancelled Paid; data LPH Project tidak memblokir completion; jadwal Invoice lengkap; `COMPLETED` idempoten; reopening hanya melalui override resmi dengan alasan.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
