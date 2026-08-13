# Phase 31 — Dashboard Operasional

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Memberi seluruh staf internal selain Super Admin satu Dashboard Progres Operasional lintas divisi.

**Fitur/aktivitas:**

- Project per status dan tahap.
- KPI Total Klien, Proses Entry, Menunggu Audit, Sertifikat Terbit, Audit 7 Hari, Proses Revisi, Perlu Follow Up, dan Kritis lebih dari tujuh hari.
- Status dan progress terpisah untuk Entry, Pendamping, dan Auditor, terlihat bagi seluruh pengguna sesuai scope datanya.
- Dropdown status manual sesuai role; persentase dideteksi otomatis dari satu mapping global resmi tanpa rumus per-role.
- Ringkasan tahap dan Panduan Cepat.
- Bar chart distribusi tahap sertifikasi dan donut chart kondisi pembaruan data.
- Komposisi konten mengikuti kontrak referensi visual pada `../ui/dashboard.md`: dua baris KPI, Ringkasan Tahap dan Panduan Cepat, lalu dua chart.
- Bottleneck per divisi.
- Aging Project.
- Drill-down ke daftar Project.

**Output:** Seluruh staf internal non–Super Admin melihat kondisi progres organisasi yang konsisten; perubahan status dapat diaudit dan angka progress tidak dapat menjadi nilai liar.

**Dependency:** Phase 22 dan Phase 28.

**File terkait:** `02-workflow.md`, `03-role-permission.md`, `07-status.md`, `09-ui-ux.md`, `database/projects.md`, `database/logs.md`, `ui/dashboard.md`; area source halaman dashboard dan modul reporting operasional.

---
## Acceptance dan quality gate

**Deliverable:** project distribution, lane progress, bottleneck, aging, critical items, dan drill-down.

**Gate:** progress berasal dari enum dan satu mapping global; seluruh pengguna yang dapat melihat Project memperoleh pasangan Status–Progress yang sama sesuai scope; filter konsisten; drill-down sama dengan angka agregat; mutation hanya tersedia bagi pemilik milestone; urutan, label, dan komposisi blok sesuai kontrak referensi visual; tidak ada angka contoh atau istilah spreadsheet/AppSheet yang di-hardcode.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
