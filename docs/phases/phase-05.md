# Phase 5 — Role dan Permission

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Menerapkan hak akses sesuai tanggung jawab pengguna.

**Fitur/aktivitas:**

- Role sesuai `03-role-permission.md`.
- Permission untuk menu, halaman, record, dan action.
- Policy dan authorization pada backend.
- Penyembunyian navigasi serta action berdasarkan akses.

**Output:** Setiap role hanya dapat melihat dan melakukan aksi yang diizinkan.

**Dependency:** Phase 4.

**File terkait:** `03-role-permission.md`, `05-api.md`, `06-routing.md`, `07-status.md`, `database/users.md`; area source `app/Domain/Users/`, `app/Enums/`, `app/Enums/`, `app/Policies/`, dan `app/Http/Middleware/`.

---
## Acceptance dan quality gate

**Deliverable:** role resmi, permission, policy, navigation visibility, dan domain authorization.

**Gate:** tidak ada role `Admin`/`System Admin`; Super Admin satu-satunya root; URL langsung tetap menghasilkan 403; matriks permission memiliki automated test.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
