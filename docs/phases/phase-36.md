# Phase 36 — SLA, Reminder, dan Escalation

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Mengurangi keterlambatan proses operasional.

**Fitur/aktivitas:**

- Definisi SLA per tahap.
- Due date otomatis.
- Reminder tugas.
- Escalation untuk pekerjaan terlambat.
- Laporan kepatuhan SLA.

**Output:** Keterlambatan dapat dideteksi dan ditindaklanjuti lebih awal.

**Dependency:** Phase 29, Phase 30, dan Phase 31.

**File terkait:** `02-workflow.md`, `07-status.md`, `08-notification.md`, `database/notifications.md`, `database/projects.md`, `ui/dashboard.md`, `ui/tugas.md`; area source `app/Domain/Workflow/`, `app/Domain/Notifications/`, scheduled jobs, dan SLA service.

---
## Acceptance dan quality gate

**Deliverable:** SLA policy, due date calculator, reminder, escalation, business calendar, dan overdue reporting.

**Gate:** waktu memakai timezone resmi; reminder idempoten; escalation recipient benar; pause/resume SLA terdokumentasi; scheduler monitored.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
