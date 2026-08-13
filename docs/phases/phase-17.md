# Phase 17 — Workflow Entry SIHALAL

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Mendigitalisasi progres pekerjaan Entry.

**Fitur/aktivitas:**

- Status Belum Mulai, Proses, Review, Revisi, dan Selesai.
- Checklist pekerjaan Entry.
- Plotting setelah dokumen wajib dan akun SIHALAL lengkap.
- Dokumen Bahan dan Menu berasal dari versi aktif Document Type `BAHAN` dan `MENU` pada Project.
- Tabel ringkasan Plotting: No, ID Klien, Nama, Dokumen Menu, Dokumen Bahan, dan Approve.
- Catatan pekerjaan dan kendala.
- Submit hasil ke SPV Entry.
- Riwayat perubahan dan durasi proses.

**Output:** Hasil Entry dapat diajukan untuk review.

**Dependency:** Phase 16.

**File terkait:** `02-workflow.md`, `07-status.md`, `workflow/entry.md`, `database/documents.md`, `database/projects.md`, `ui/tugas.md`; area source `app/Domain/Workflow/` dan modul tugas Entry.

---
## Acceptance dan quality gate

**Deliverable:** assignment Entry, milestone 0–80, akses Dokumen Bahan dan Menu, tabel ringkasan Plotting, notes, progress derived, dan submit ke SPV Entry.

**Gate:** hanya Entry assigned yang dapat submit; dokumen aktif `BAHAN` dan `MENU` wajib tersedia; tabel ringkasan memiliki No, ID Klien, Nama, Dokumen Menu, Dokumen Bahan, dan Approve; file dapat dibuka dari kolom; Approve read-only bagi Entry; rollback perlu alasan; persentase tidak dapat diketik; submit membuka review SPV sekali.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
