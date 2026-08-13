# Phase 7 — Master Client

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Membentuk sumber data utama untuk seluruh klien.

**Fitur/aktivitas:**

- Client dibuat otomatis setelah approval pembayaran termin pertama mengubah Lead menjadi Deal; staf hanya melihat atau memperbarui sesuai permission.
- ID Client otomatis dan unik dengan format `PHC-HAL-YYYY-XXXX`.
- Relasi satu Client dengan banyak Project dan `project_number` unik.
- Tipe Client Langsung atau Mitra.
- Master Partner dan relasi satu Partner ke banyak Client.
- Data perusahaan dan kontak utama.
- Validasi data unik.
- Pencarian dan filter Client.
- Histori perubahan data penting.

**Output:** Data Client terpusat dan siap digunakan oleh modul lain.

**Dependency:** Phase 5 dan Phase 6.

**File terkait:** `04-database.md`, `05-api.md`, `06-routing.md`, `database/clients.md`, `database/partners.md`, `ui/klien.md`; area source `app/Domain/Clients/` dan `app/Filament/Resources/`.

---
## Acceptance dan quality gate

**Deliverable:** Client, Partner, Business ID, profile perusahaan, PIC, ownership Klien, dan pencarian master.

**Gate:** satu Client dapat memiliki banyak Project; `project_number` unik; Business ID Client unik; Partner memakai `PARTNER-YYYY-XXXX`; DIRECT tidak menyimpan partner; soft delete dan referential integrity diuji.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
