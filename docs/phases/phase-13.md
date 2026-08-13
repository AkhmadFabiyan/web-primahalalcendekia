# Phase 13 — Aktivasi Project

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Mengaktifkan Project secara otomatis setelah syarat pembayaran terpenuhi.

**Fitur/aktivitas:**

- Validasi rule aktivasi.
- Transisi Menunggu Aktivasi menjadi Aktif.
- Pencegahan transisi status ilegal.
- Pencatatan waktu dan pelaku aktivasi.
- Trigger tugas awal operasional.

**Output:** Project terverifikasi siap memasuki proses operasional.

**Dependency:** Phase 12.

**File terkait:** `02-workflow.md`, `07-status.md`, `08-notification.md`, `workflow/finance.md`, `database/projects.md`, `database/logs.md`; area source `app/Domain/Projects/`, `app/Domain/Workflow/`, dan service aktivasi.

---
## Acceptance dan quality gate

**Deliverable:** rule aktivasi Direct/Partner, timestamp aktivasi, event `ProjectActivated`, dan pembukaan pekerjaan awal.

**Gate:** Direct dan billing group Partner diuji; aktivasi idempoten; Invoice yang tidak relevan tidak mengaktifkan Project; event setelah commit.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
