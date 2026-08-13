# Phase 34 — Reporting dan Export

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Menyediakan laporan operasional yang dapat didistribusikan.

**Fitur/aktivitas:**

- Laporan Lead, Project, workflow, Invoice, dan pembayaran.
- Filter Tipe Client serta Partner.
- Pasangan Invoice Mitra ditampilkan sebagai satu transaction group.
- Export Excel.
- Export PDF.
- Filter dan kolom laporan.
- Pencatatan waktu serta pembuat export.

**Output:** Data utama dapat diekspor sesuai hak akses.

**Dependency:** Phase 31, Phase 32, dan Phase 33.

**File terkait:** `03-role-permission.md`, `05-api.md`, `09-ui-ux.md`, `ui/laporan.md`, serta seluruh file `database/*.md` sesuai jenis laporan; area source `app/Domain/Reports/`, `app/Support/`, dan export service.

---
## Acceptance dan quality gate

**Deliverable:** report catalog, filter, CSV/XLSX/PDF export, queued export, log, dan download expiry.

**Gate:** export mengikuti scope user; formula injection dicegah; dataset besar queued; file sementara memiliki retention; total sesuai layar.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
