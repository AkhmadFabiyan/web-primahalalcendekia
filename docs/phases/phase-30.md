# Phase 30 — Dashboard Personal dan Workload

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Memberi Klien portal read-only, menyediakan workload, dan membuat beranda administrasi khusus Super Admin.

**Fitur/aktivitas:**

- My Tasks.
- Tugas terlambat dan mendekati due date.
- Ringkasan Project per status.
- Workload per User.
- Quick action sesuai role.
- Dashboard Klien sebagai satu-satunya protected route untuk role Klien.
- Detail Client, progress Project, dokumen publik, Invoice, Payment, Sertifikat, Timeline publik, dan notifikasi milik Klien.
- Banyak Project per Client dengan selector Project dan `project_number` yang jelas.
- Ownership scope berdasarkan `users.client_id`.
- Dashboard Administrasi Sistem khusus Super Admin: User, permission, queue, scheduler, storage, backup, health, Activity Log, dan versi runtime.

**Output:** Klien dapat memantau seluruh data miliknya dan Super Admin dapat memantau kesehatan sistem dari `/dashboard`.

**Dependency:** Phase 27, Phase 28, dan Phase 29.

**File terkait:** `03-role-permission.md`, `05-api.md`, `06-routing.md`, `09-ui-ux.md`, `database/users.md`, `database/clients.md`, `database/projects.md`, `database/documents.md`, `database/logs.md`, `ui/dashboard.md`, `ui/tugas.md`; area source halaman dashboard, modul tugas, Client Dashboard query/service, policy ownership, dan dashboard components.

---
## Acceptance dan quality gate

**Deliverable:** role home, workload, overdue, quick action, Client dashboard, dan Super Admin system dashboard.

**Gate:** widget mengikuti role scope; angka dapat direkonsiliasi ke source record; Klien hanya melihat miliknya; query dashboard tidak N+1.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
