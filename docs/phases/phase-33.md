# Phase 33 — Dashboard Direksi dan Management Reporting

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Menyediakan ringkasan eksekutif untuk pengambilan keputusan.

**Fitur/aktivitas:**

- KPI Lead, Project, operasional, dan keuangan.
- Conversion rate.
- Cycle time dan completion rate.
- Tren periodik.
- Filter periode, Jenis Pengurusan, Jenis Paket, Marketing, dan status.

**Output:** Direksi memperoleh ringkasan performa bisnis yang konsisten.

**Dependency:** Phase 31 dan Phase 32.

**File terkait:** `01-business.md`, `03-role-permission.md`, `09-ui-ux.md`, `database/clients.md`, `database/projects.md`, `database/invoices.md`, `database/payments.md`, `ui/dashboard.md`, `ui/laporan.md`; area source `app/Domain/Reports/` dan dashboard Direksi.

---
## Acceptance dan quality gate

**Deliverable:** KPI eksekutif, trend, pipeline, revenue/collection, operational health, dan read-only drill-down.

**Gate:** definisi KPI terdokumentasi; timezone/period konsisten; data sensitif sesuai permission; angka dapat diaudit ke transaksi.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
