# Phase 37 — Template, Numbering, dan Automation

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Mengurangi input manual dan menjaga konsistensi dokumen.

**Fitur/aktivitas:**

- Template dokumen.
- Auto-generate ID Client format `PHC-HAL-YYYY-XXXX` dan nomor Invoice.
- Rule nilai default.
- Scheduled job untuk reminder dan maintenance.
- Idempotency untuk proses otomatis.

**Output:** Proses administratif berulang berjalan lebih cepat dan konsisten.

**Dependency:** Modul yang akan diotomasi telah stabil.

**File terkait:** `04-database.md`, `05-api.md`, `11-folder-structure.md`, `12-development-rules.md`, `database/projects.md`, `database/invoices.md`; area source `app/Domain/Settings/`, template service, numbering service, dan scheduled jobs.

---
## Acceptance dan quality gate

**Deliverable:** template registry, versioning, numbering sequence, automation rules, preview, dan audit.

**Gate:** nomor unik saat concurrency; template lama tetap dapat mereproduksi dokumen historis; automation memiliki guard/idempotency dan kill switch.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
