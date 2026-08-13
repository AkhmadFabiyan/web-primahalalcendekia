# Phase 39 — Webhook dan Integrasi Eksternal

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Menghubungkan PHC System dengan layanan eksternal yang disetujui.

**Fitur/aktivitas:**

- Webhook dengan signature, retry, dan delivery log.
- Integrasi BPJPH jika API resmi tersedia.
- Integrasi Payment Gateway jika disetujui.
- Mapping data dan penanganan kegagalan.
- Monitoring status integrasi.

**Output:** Integrasi eksternal berjalan aman, dapat diulang, dan dapat diaudit.

**Dependency:** Phase 38 dan ketersediaan API pihak ketiga.

**File terkait:** `02-workflow.md`, `05-api.md`, `07-status.md`, `12-development-rules.md`, `workflow/sertifikat.md`, `workflow/pembayaran.md`; area source integration module, webhook service, queue jobs, dan delivery log.

---
## Acceptance dan quality gate

**Deliverable:** endpoint registry, signed payload, delivery log, retry/backoff, replay protection, secret rotation, dan dead-letter handling.

**Gate:** signature dan timestamp diverifikasi; duplicate event idempoten; secret terenkripsi; delivery dapat ditelusuri; consumer failure tidak memblokir transaction utama.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
