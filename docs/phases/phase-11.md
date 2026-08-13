# Phase 11 — Invoice Aktivasi

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Mendigitalisasi penerbitan tagihan awal Project.

**Fitur/aktivitas:**

- Pembuatan draft Invoice Aktivasi melalui context action dari Lead Draft yang siap ditagihkan.
- Audience Invoice Client dan Partner.
- Billing group untuk memasangkan dua Invoice Mitra sebagai satu transaksi.
- Discount Mitra selalu nol.
- Nomor Invoice otomatis.
- Draft, penerbitan, dan pembatalan Invoice.
- Rincian nilai, pajak, jatuh tempo, dan catatan.
- Dokumen Invoice siap cetak.

**Output:** Finance dapat menerbitkan Invoice Aktivasi yang tervalidasi.

**Dependency:** Phase 9 dan Phase 10.

**File terkait:** `01-business.md`, `02-workflow.md`, `07-status.md`, `workflow/finance.md`, `database/invoices.md`, `ui/invoice.md`, `ui/pembayaran.md`; area source `app/Domain/Payments/`.

---
## Acceptance dan quality gate

**Deliverable:** draft otomatis, pasangan Client/Partner, nomor Invoice, nilai, due date, publish, cancel, dan PDF.

**Gate:** billing snapshot immutable setelah publish; discount Partner nol; nomor unik; nilai pasangan benar; PDF Client dan Partner lulus render test.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
