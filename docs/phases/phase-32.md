# Phase 32 — Dashboard Finance

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Menyediakan visibilitas terhadap Invoice dan pembayaran.

**Fitur/aktivitas:**

- Invoice diterbitkan, jatuh tempo, sebagian, dan lunas.
- Pemisahan Invoice Client dan Invoice Partner.
- Transaction count berdasarkan Project unik.
- Nominal Transaksi, Cashback Mitra, dan Hasil Bersih tanpa discount.
- Pembayaran menunggu verifikasi.
- Outstanding dan aging receivable.
- Ringkasan pendapatan per periode.
- Drill-down ke Invoice dan Project.

**Output:** Finance dapat memonitor arus tagihan serta pembayaran.

**Dependency:** Phase 25 dan Phase 28.

**File terkait:** `03-role-permission.md`, `07-status.md`, `workflow/finance.md`, `database/invoices.md`, `database/payments.md`, `ui/dashboard.md`, `ui/invoice.md`, `ui/pembayaran.md`; area source halaman dashboard dan modul reporting Finance.

---
## Acceptance dan quality gate

**Deliverable:** invoice issued/due/partial/paid, payment pending, collection, aging, dan drill-down Finance.

**Gate:** nilai memakai verified payment; cancelled tidak masuk collection; currency/period konsisten; aggregate terindeks/cache dengan invalidation benar.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
