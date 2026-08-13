# Phase 23 — Invoice Negara

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Mencatat proses biaya negara setelah workflow operasional selesai.

**Fitur/aktivitas:**

- Pencatatan Invoice Negara.
- Nomor, tanggal, nilai, dan jatuh tempo.
- Upload dokumen Invoice Negara.
- Tracking status proses.
- Transisi Project menuju Menunggu Sertifikat.

**Output:** Invoice Negara tercatat dan dapat dipantau.

**Dependency:** Phase 22.

**File terkait:** `01-business.md`, `02-workflow.md`, `07-status.md`, `workflow/sertifikat.md`, `database/invoices.md`, `ui/invoice.md`, `ui/pembayaran.md`; area source `app/Domain/Payments/` dan `app/Domain/Workflow/`.

---
## Acceptance dan quality gate

**Deliverable:** workspace Admin Perusahaan, dokumen BPJPH, snapshot Government, publish, task Finance, dan payment tracking.

**Gate:** project status benar; task assigned; file wajib; snapshot tepat BPJPH/GOVERNMENT; Payment memakai workspace terpadu; upload ganda ditolak.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
