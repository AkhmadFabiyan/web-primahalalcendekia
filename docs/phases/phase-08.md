# Phase 8 — Lead Management

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Mendigitalisasi proses pencatatan dan tindak lanjut prospek.

**Fitur/aktivitas:**

- Create, view, dan update Lead tanpa Delete.
- Assignment Marketing.
- Tipe Client, Partner, Nominal Client, Cashback Mitra, dan Hasil Bersih.
- Status Draft dan Batal dikelola Marketing; Deal merupakan hasil otomatis approval pembayaran pertama.
- Catatan follow-up.
- Filter, sorting, dan ringkasan Lead.

**Output:** Marketing dapat mengelola Lead hingga siap ditagihkan atau Batal.

**Dependency:** Phase 7.

**File terkait:** `01-business.md`, `02-workflow.md`, `07-status.md`, `workflow/marketing.md`, `database/leads.md`, `database/clients.md`, `database/partners.md`, `ui/leads.md`; area source `app/Domain/Leads/` dan `app/Filament/Resources/`.

---
## Acceptance dan quality gate

**Deliverable:** form Lead, DIRECT/PARTNER conditional fields, nominal, payment scheme maksimal tiga termin, owner Marketing, Draft/Cancelled, dan Deal otomatis.

**Gate:** nominal positif; Cashback Mitra tidak melebihi Nominal Klien; installment count `1`, `2`, atau `3` sesuai skema; identitas Partner terpisah tidak diminta; Marketing hanya memutasi Lead berizin; Deal tidak dapat dipilih manual.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
