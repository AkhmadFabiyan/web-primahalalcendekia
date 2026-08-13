# Phase 29 — Notification Center

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Memberi tahu pengguna mengenai tugas dan event penting.

**Fitur/aktivitas:**

- In-app notification sesuai `08-notification.md`.
- Notification dropdown dan halaman semua notifikasi.
- Read, unread, mark as read, dan deep link.
- Trigger berbasis event workflow.
- Preferensi notifikasi yang diperbolehkan.

**Output:** Pengguna menerima notifikasi relevan pada waktu yang tepat.

**Dependency:** Phase 14 dan event dari modul terkait.

**File terkait:** `05-api.md`, `06-routing.md`, `08-notification.md`, `database/notifications.md`, `ui/dashboard.md`; area source `app/Domain/Notifications/`, `app/Notifications/`, dan notification components.

---
## Acceptance dan quality gate

**Deliverable:** in-app notification, unread/read, deep link, preference, queue, retry, dan template.

**Gate:** recipient sesuai role/assignment; tidak ada duplicate notification; deep link terotorisasi; secret/internal notes tidak bocor; failure dapat di-retry.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
