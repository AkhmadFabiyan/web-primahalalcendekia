# Phase 24 — Penerbitan Sertifikat

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Mencatat sertifikat halal yang telah terbit.

**Fitur/aktivitas:**

- Nomor dan tanggal Sertifikat.
- Masa berlaku.
- Upload dan preview file Sertifikat.
- Validasi kelengkapan metadata.
- Transisi menjadi Sertifikat Terbit.

**Output:** Sertifikat tersimpan aman dan terhubung dengan Project.

**Dependency:** Phase 23.

**File terkait:** `02-workflow.md`, `07-status.md`, `workflow/sertifikat.md`, `database/certificates.md`, `database/projects.md`, `ui/klien.md`; area source `app/Domain/Projects/`, `app/Domain/Certificates/`, dan modul Sertifikat.

---
## Acceptance dan quality gate

**Deliverable:** certificate record/media, nomor/tanggal/validity, milestone Auditor 100, dan completion evaluation.

**Gate:** hanya Admin Perusahaan/Super Admin; Invoice Negara harus Paid; task assigned; nomor unik; file wajib; Project belum otomatis Complete bila settlement belum lunas.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
