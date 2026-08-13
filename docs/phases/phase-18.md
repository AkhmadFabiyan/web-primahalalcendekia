# Phase 18 — Review SPV Entry

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Menjamin hasil Entry melalui proses review dan approval.

**Fitur/aktivitas:**

- Review hasil Entry.
- Memeriksa Dokumen Bahan dan Menu pada Project review.
- Tabel review Plotting: No, ID Klien, Nama, Dokumen Menu, Dokumen Bahan, dan Approve.
- Approve Plotting sebagai action khusus SPV Entry.
- Approve atau revisi.
- Catatan revisi wajib.
- Siklus resubmit.
- Approval mengubah Status Entry menjadi `ENTRY_COMPLETED` dan menyelesaikan Workflow Entry/Workflow A.

**Output:** Workflow A selesai dan memiliki bukti persetujuan SPV Entry.

**Dependency:** Phase 17.

**File terkait:** `02-workflow.md`, `03-role-permission.md`, `07-status.md`, `workflow/spv-entry.md`, `database/projects.md`, `database/logs.md`, `ui/tugas.md`; area source `app/Domain/Workflow/` dan modul review SPV Entry.

---
## Acceptance dan quality gate

**Deliverable:** workspace review Plotting, akses Dokumen Bahan/Menu, approve Plotting, request revision, history, dan reopening Entry.

**Gate:** hanya SPV assigned; SPV dapat membuka Dokumen Menu/Bahan dari kolom; Approve berubah menjadi Ya hanya melalui action SPV; revisi wajib alasan; approval menghasilkan `ENTRY_COMPLETED`, menyelesaikan Workflow Entry/Workflow A, dan menutup task review; task lama selesai dan revisi baru idempoten.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
