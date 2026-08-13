# Phase 25 — Invoice Termin dan Pelunasan

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Mengelola seluruh tagihan lanjutan hingga pembayaran akhir.

**Fitur/aktivitas:**

- Invoice Termin.
- Invoice Pelunasan.
- Jadwal termin.
- Verifikasi pembayaran lanjutan.
- Payment summary dan sisa tagihan.

**Output:** Seluruh kewajiban pembayaran Project dapat dihitung dan ditelusuri.

**Dependency:** Phase 12 dan Phase 24.

**File terkait:** `01-business.md`, `02-workflow.md`, `07-status.md`, `workflow/finance.md`, `workflow/pembayaran.md`, `database/invoices.md`, `database/payments.md`, `ui/invoice.md`, `ui/pembayaran.md`; area source `app/Domain/Payments/`.

---
## Acceptance dan quality gate

**Deliverable:** generator Invoice berikutnya, pembagian nominal, pasangan Partner, settlement, due date, dan numbering.

**Gate:** invoice berikutnya hanya setelah billing group sebelumnya Paid; jumlah seluruh termin sama dengan nominal kontrak; remainder pada termin terakhir; tidak ada invoice ganda saat event diulang.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
