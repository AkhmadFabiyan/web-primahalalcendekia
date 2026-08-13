# Phase 35 — Search dan Productivity Tools

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Mempercepat pekerjaan rutin pengguna.

**Fitur/aktivitas:**

- Global Search.
- Advanced filter dan saved filter.
- Sorting serta configurable columns.
- Context action yang aman tanpa Bulk Action.
- Shortcut keyboard dan recent items.

**Output:** Waktu pencarian dan pengelolaan data berulang berkurang.

**Dependency:** Modul utama telah stabil.

**File terkait:** `05-api.md`, `06-routing.md`, `09-ui-ux.md`, `10-design-system.md`, `ui/leads.md`, `ui/klien.md`, `ui/invoice.md`, `ui/tugas.md`; area source shared table, search, filter, pagination, dan shortcut components.

---
## Acceptance dan quality gate

**Deliverable:** global search, saved filter, quick navigation, command/action allowlist, dan recent items.

**Gate:** search tidak membuka data terlarang; query terindeks; minimum input/rate limit; hasil mengarah ke route yang valid.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
