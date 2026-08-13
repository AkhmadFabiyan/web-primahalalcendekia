# Phase 9 — Lead Conversion dan Project Initiation

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Mengubah Lead Draft menjadi Deal, Client, dan Project tanpa duplikasi data setelah approval pembayaran termin pertama.

**Fitur/aktivitas:**

- Konversi Lead menjadi Client.
- Pembuatan Project otomatis.
- Pembuatan ID Client otomatis sebagai identitas bisnis utama dengan format `PHC-HAL-YYYY-XXXX`.
- Project hanya menggunakan UUID internal tanpa Business ID.
- Snapshot Tipe Client, Partner, Nominal Client, Cashback Mitra, dan Hasil Bersih.
- Draft Invoice tunggal untuk Langsung atau pasangan Invoice untuk Mitra.
- Snapshot data komersial awal.
- Status awal Menunggu Aktivasi.

**Output:** Approval pembayaran termin pertama menghasilkan Lead Deal dan Project Aktif.

**Dependency:** Phase 8.

**File terkait:** `01-business.md`, `02-workflow.md`, `07-status.md`, `workflow/marketing.md`, `database/clients.md`, `database/projects.md`; area source `app/Domain/Leads/`, `app/Domain/Clients/`, dan `app/Domain/Projects/`.

---
## Acceptance dan quality gate

**Deliverable:** Invoice Aktivasi pra-Deal terhubung ke Lead serta transaksi approval pertama yang membentuk Client dan Project Aktif.

**Gate:** konversi tepat satu kali; concurrent Deal tidak menggandakan data; partner deduplication bekerja; billing group dan snapshot benar; event dikirim setelah commit.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
