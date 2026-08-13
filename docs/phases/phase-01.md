# Phase 1 — Product Discovery dan Scope Baseline

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Menyamakan kebutuhan bisnis, ruang lingkup MVP, terminologi, dan batasan sistem.

**Fitur/aktivitas:**

- Validasi business flow end-to-end.
- Validasi aktor, role, status, dan modul.
- Penetapan scope MVP dan backlog.
- Penetapan acceptance criteria tingkat produk.

**Output:** Product scope baseline disetujui.

**Dependency:** Tidak ada.

**File terkait:** `00-overview.md`, `00-glossary.md`, `01-business.md`, `02-workflow.md`, `13-roadmap.md`.

---
## Acceptance dan quality gate

**Deliverable:** glossary disetujui, actor map, workflow end-to-end, scope MVP, backlog, dan acceptance criteria produk.

**Gate:** tidak ada istilah role/status ambigu; keputusan `Admin Perusahaan` dan `Super Admin` terdokumentasi; out-of-scope tertulis; seluruh stakeholder menyetujui baseline.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
