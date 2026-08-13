# Phase 12 — Penerimaan dan Verifikasi Pembayaran

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Mencatat pembayaran serta memastikan validitas bukti bayar.

**Fitur/aktivitas:**

- Upload bukti pembayaran.
- Pencatatan nilai dan tanggal pembayaran.
- Verifikasi atau penolakan oleh Finance.
- Dukungan pembayaran sebagian.
- Payment history dan rekonsiliasi terhadap Invoice.
- Satu workspace Finance untuk Invoice dan Payment.
- Nominal Payment otomatis berasal dari total/sisa Invoice terbit.

**Output:** Pembayaran terlacak dan status Invoice dihitung secara konsisten.

**Dependency:** Phase 11.

**File terkait:** `02-workflow.md`, `07-status.md`, `workflow/finance.md`, `workflow/pembayaran.md`, `database/invoices.md`, `database/payments.md`, `ui/pembayaran.md`; area source `app/Domain/Payments/`.

## Amendment wajib

Implementasi phase ini wajib mengikuti [`../16-unified-invoice-payment.md`](../16-unified-invoice-payment.md).

---
## Acceptance dan quality gate

**Deliverable:** workspace Invoice–Payment terpadu, bukti bayar, payment number, pending/verify/reject, reconciliation, dan history.

**Gate:** mengikuti [`../16-unified-invoice-payment.md`](../16-unified-invoice-payment.md); Draft tidak menerima Payment; nominal berasal dari sisa Invoice; overpayment dan double verification ditolak; Invoice menjadi Partial/Paid secara konsisten.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
