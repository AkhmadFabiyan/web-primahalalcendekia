# Phase 3 — Design System dan Application Shell

> Dokumen phase ini diturunkan dari `../13-roadmap.md`, mewarisi `execution-contract.md`, dan tunduk pada seluruh kontrak di folder `docs/`.


**Target:** Menyediakan fondasi UI yang konsisten dan responsif.

**Fitur/aktivitas:**

- Token warna, tipografi, spacing, dan icon.
- Komponen form, table, badge, modal, drawer, dan feedback state.
- Header, sidebar, breadcrumb, content area, dan navigation.
- Empty, loading, success, serta error state.

**Output:** Application shell dan reusable UI components siap digunakan.

**Dependency:** Phase 2.

**File terkait:** `09-ui-ux.md`, `10-design-system.md`, `14-brand-guideline.md`; area source `resources/views/components/`, `resources/views/layouts/`, `resources/css/`, dan `resources/`.

---
## Acceptance dan quality gate

**Deliverable:** token brand, typography, spacing, icon, shell, reusable form/table/modal, feedback state, dan responsive behavior.

**Gate:** seluruh state loading/empty/error/success tersedia; keyboard navigation berfungsi; mobile tidak overflow; tidak memakai pola Filament versi lama.

## Bukti penyelesaian wajib

- [ ] Implementasi database/model, policy, action/service, event/job, dan UI yang relevan tercatat.
- [ ] Unit, feature, authorization, integration, dan browser test yang relevan lulus.
- [ ] Empty, loading, success, validation, forbidden, conflict, dan failure state telah diuji sesuai cakupan phase.
- [ ] Audit trail, notification, concurrency guard, performance, dan security diverifikasi bila tersentuh phase.
- [ ] Migration, deployment order, rollback, dan pemulihan data terdokumentasi.
- [ ] Bukti command test, screenshot/render, query/metric, dan keputusan UAT dilampirkan pada delivery phase.
- [ ] Dokumen lintas modul yang terdampak diperbarui dan seluruh tautan lokal tetap valid.

Detail lintas phase mengikuti [execution-contract.md](execution-contract.md).
