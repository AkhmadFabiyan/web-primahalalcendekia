# Phase 6 — User Management dan System Settings

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Memungkinkan administrator mengelola pengguna dan konfigurasi dasar.

**Fitur/aktivitas:**

- CRUD User.
- Aktivasi dan deaktivasi User.
- Assignment role.
- Aksi **Buat Akun** untuk membuat akun login Klien secara otomatis tanpa form manual.
- Email akun Klien otomatis dengan pola `{user}@primahalalcendekia.com`.
- Pengaturan profil perusahaan.
- Pengaturan nomor dokumen, nilai default, dan konfigurasi aplikasi.

**Output:** Administrasi pengguna dan pengaturan dasar dapat dilakukan dari sistem.

**Dependency:** Phase 5.

**File terkait:** `03-role-permission.md`, `05-api.md`, `06-routing.md`, `database/users.md`, `ui/settings.md`; area source `app/Domain/Users/`, `app/Domain/Settings/`, dan `app/Filament/Pages/`.

---
## Acceptance dan quality gate

**Deliverable:** CRUD user terbatas, aktivasi/deaktivasi, role assignment, settings aplikasi, serta histori perubahan penting.

**Gate:** hanya Super Admin mengelola user/role; user terakhir Super Admin tidak dapat dinonaktifkan tanpa safeguard; settings tervalidasi dan dapat dipulihkan.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
