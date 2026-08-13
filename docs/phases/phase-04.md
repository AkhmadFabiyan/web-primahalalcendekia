# Phase 4 — Authentication dan Session

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Menyediakan akses sistem yang aman.

**Fitur/aktivitas:**

- Login dan logout.
- Lupa serta reset password.
- Session management.
- Rate limiting dan proteksi brute force.
- Pengelolaan profil serta perubahan password.

**Output:** User dapat mengakses sistem melalui autentikasi yang aman.

**Dependency:** Phase 2 dan Phase 3.

**File terkait:** `03-role-permission.md`, `05-api.md`, `06-routing.md`, `database/users.md`, `ui/settings.md`; area source `app/Domain/Auth/`, `app/Domain/Auth/Services/`, `app/Providers/`, dan `app/Http/Middleware/`.

---
## Acceptance dan quality gate

**Deliverable:** login, logout, reset password, profile, session, throttling, dan proteksi brute-force.

**Gate:** inactive user ditolak; session fixation dicegah; password policy diuji; rate limit aktif; error tidak membocorkan credential.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
