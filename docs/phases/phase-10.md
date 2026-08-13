# Phase 10 — Client dan Project Workspace Dasar

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Menyediakan pusat informasi untuk setiap Project.

**Fitur/aktivitas:**

- Client list dan daftar seluruh Project miliknya.
- Seluruh staf internal dapat melihat detail; action mengikuti permission dan Assignment.
- Ringkasan status utama serta status modul.
- Informasi Client, PIC, Jenis Pengurusan, dan Jenis Paket.
- Tab workflow, pembayaran, dokumen, dan aktivitas.
- Pembatasan record berdasarkan role.

**Output:** Seluruh informasi Project dapat diakses melalui satu workspace.

**Dependency:** Phase 9.

**File terkait:** `02-workflow.md`, `03-role-permission.md`, `06-routing.md`, `07-status.md`, `database/projects.md`, `ui/klien.md`; area source `app/Domain/Projects/` dan halaman detail Project.

---
## Acceptance dan quality gate

**Deliverable:** workspace detail Client/Project, status, timeline internal, relasi Invoice/Payment/Documents/Assignments.

**Gate:** scope data sesuai role; tidak ada Project selector untuk Klien; query eager-loaded; status hanya berubah melalui action resmi.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
