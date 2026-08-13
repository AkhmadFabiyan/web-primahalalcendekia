# Phase 27 — Dokumen Final dan Arsip Project

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Menyediakan arsip akhir Project yang mudah ditemukan.

**Fitur/aktivitas:**

- Pengelompokan dokumen final.
- Paket arsip Project.
- Kebijakan retensi file.
- Hak akses arsip.
- Pencarian dokumen berdasarkan Project dan Client.

**Output:** Seluruh artefak akhir Project tersimpan terstruktur.

**Dependency:** Phase 26.

**File terkait:** `04-database.md`, `05-api.md`, `12-development-rules.md`, `database/documents.md`, `database/projects.md`, `ui/klien.md`; area source `app/Domain/Documents/`, `app/Domain/Projects/`, dan service storage.

---
## Acceptance dan quality gate

**Deliverable:** archive workspace, final document bundle, visibility, retention, search, dan authorized download.

**Gate:** struktur arsip konsisten; internal/public dipisah; retention terdokumentasi; file hilang/korup terdeteksi; akses Klien ownership-scoped.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
