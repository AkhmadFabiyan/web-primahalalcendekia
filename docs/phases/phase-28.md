# Phase 28 — Activity Log dan Audit Trail

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Mencatat aktivitas penting dan perubahan data secara menyeluruh.

**Fitur/aktivitas:**

- Actor, waktu, action, dan subject.
- Before/after untuk perubahan kritis.
- ID Log tampilan `LOG-XXXX` yang dibuat otomatis dan unik.
- Tabel log wajib pada setiap Project: ID Log, Timestamp, ID Klien, Nama Klien, Divisi, Status Sebelum, Status Baru, Catatan, dan Diupdate Oleh.
- Activity Log pertama dibuat atomik bersama pembuatan Project.
- Filter berdasarkan User, Project, modul, dan waktu.
- Proteksi log dari perubahan pengguna biasa.
- Audit trail untuk status, assignment, pembayaran, dan approval.

**Output:** Setiap Project memiliki histori aktivitas yang dapat ditelusuri untuk operasional dan audit.

**Dependency:** Phase 10; diterapkan bertahap ke semua phase berikutnya.

**File terkait:** `03-role-permission.md`, `04-database.md`, `05-api.md`, `12-development-rules.md`, `database/logs.md`; area source modul activity log, audit service, dan logging middleware.

---
## Acceptance dan quality gate

**Deliverable:** immutable activity log per Project, ID Log, before/after, actor, division, note, subject, correlation, filter, dan retention.

**Gate:** setiap Project memiliki log pertama sejak dibuat; `log_code` unik dan concurrency-safe; tabel menampilkan sembilan kolom wajib; status, assignment, approval, payment, credential access, dan override tercatat; data Client/updater berasal dari relasi; user biasa tidak dapat mengubah log; sensitive value disamarkan.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
