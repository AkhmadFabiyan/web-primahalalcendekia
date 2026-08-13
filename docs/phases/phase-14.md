# Phase 14 — Assignment dan Role Workspace

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Mendistribusikan pekerjaan ke divisi dan pengguna yang tepat.

**Fitur/aktivitas:**

- PIC role Admin Perusahaan, Entry, SPV Entry, Pendamping Auditor, Auditor, dan Finance yang terbentuk saat Task mulai dikerjakan.
- Daftar pekerjaan per User yang bersumber dari Task internal.
- Navigasi menggunakan nama pekerjaan sesuai role dan tidak menampilkan menu generik `Tasks`/`Tugas`.
- TaskType dipetakan ke tepat satu workspace operasional utama.
- Kolom default No., Tanggal Masuk, ID Klien, Nomor Project, Nama Usaha, Layanan, PIC Role, Proses, Status, dan Action.
- Badge jumlah tugas belum selesai pada navigation menu.
- Tanpa Create, Delete, dan Bulk Action.
- Prioritas dan due date.
- Claim pertama atomik; setelah diambil, task hanya dapat diakses PIC aktif role tersebut.
- Reassignment dengan histori dan alasan.
- Ringkasan beban kerja.

**Output:** Setiap Project aktif memiliki antrean kerja yang jelas; PIC tiap role terbentuk saat tugas role tersebut mulai dikerjakan.

**Dependency:** Phase 13.

**File terkait:** `02-workflow.md`, `03-role-permission.md`, `07-status.md`, `database/projects.md`, `database/project-assignments.md`, `database/tasks.md`, `ui/tugas.md`; area source `app/Domain/Projects/`, `app/Domain/Workflow/`, dan halaman tugas.

## Amendment wajib

Implementasi phase ini wajib mengikuti [`../15-role-workspace-navigation.md`](../15-role-workspace-navigation.md).

---
## Acceptance dan quality gate

**Deliverable:** Task engine internal, assignment saat start, reassignment history, badge, due date, serta navigasi pekerjaan per role.

**Gate:** mengikuti [`../15-role-workspace-navigation.md`](../15-role-workspace-navigation.md); tidak ada menu generik Task; start atomic; satu task tidak dapat diambil dua user; setelah claim hanya PIC aktif dapat mengakses detail/action; tidak ada create/delete manual.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
