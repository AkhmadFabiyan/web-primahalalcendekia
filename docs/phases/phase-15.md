# Phase 15 — Administrasi Dokumen

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Mengelola kelengkapan dokumen Project.

**Fitur/aktivitas:**

- Checklist dokumen wajib.
- Upload, preview, download, dan versi file.
- Status Belum Mulai, Proses, Lengkap, dan Revisi.
- Catatan kekurangan serta permintaan revisi.
- Validasi jenis, ukuran, dan keamanan file.
- Navigation menu Invoice LPH untuk Admin Perusahaan.
- Metadata Invoice LPH pada Project, dokumen tagihan, tanggal bayar, dan bukti pembayaran PHC.

**Output:** Dokumen Project lengkap dan siap digunakan oleh proses Entry; data Invoice LPH dapat dicatat terpisah pada Project.

**Dependency:** Phase 14.

**File terkait:** `02-workflow.md`, `07-status.md`, `workflow/admin.md`, `database/documents.md`, `database/projects.md`, `ui/klien.md`; area source `app/Domain/Documents/`, Project, dan service storage.

---
## Acceptance dan quality gate

**Deliverable:** document type, required checklist, upload, media collection, versioning, replacement, visibility, audit evidence link, serta workspace Invoice LPH milik Project.

**Gate:** MIME/size tervalidasi; download terotorisasi; versi lama tersimpan; completeness dihitung dari versi aktif; file internal tidak terlihat Klien; Invoice LPH hanya dapat diubah PIC Admin Perusahaan aktif dan tidak membuat record Invoice/Payment.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
