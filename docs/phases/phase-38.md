# Phase 38 — Import, Export Data, dan Public API

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Menyediakan pertukaran data yang aman serta terkontrol.

**Fitur/aktivitas:**

- Import dengan template, preview, validasi, dan error report.
- Export terstruktur.
- REST API berversi.
- API authentication, authorization, rate limit, dan audit log.
- Dokumentasi kontrak API.

**Output:** Data dapat dipertukarkan tanpa merusak integritas sistem.

**Dependency:** Phase 34, Phase 35, dan data model stabil.

**File terkait:** `04-database.md`, `05-api.md`, `06-routing.md`, `11-folder-structure.md`, `12-development-rules.md`, serta seluruh file `database/*.md` yang datanya dibuka; area source module API, import service, export service, dan API middleware.

---
## Acceptance dan quality gate

**Deliverable:** import preview/validation/error report, API versioning, authentication, rate limit, pagination, dan idempotency key.

**Gate:** partial failure eksplisit; import tidak bypass business rule; API ownership/permission diuji; schema dan error contract terdokumentasi.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
