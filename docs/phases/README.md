# Phase Delivery Index

Folder ini memecah roadmap menjadi 40 dokumen delivery. Seluruh phase mewarisi [`execution-contract.md`](execution-contract.md) dan tetap tunduk pada dokumen lintas modul di parent folder.

Acceptance criteria spesifik seluruh phase tersedia pada [`acceptance-matrix.md`](acceptance-matrix.md).

## Status

| Status | Arti |
|---|---|
| Baseline | Kontrak/dokumentasi dasar tersedia |
| Partial | Sebagian source sudah tersedia, tetapi acceptance criteria phase belum seluruhnya terpenuhi |
| Planned | Belum menjadi delivery aktif |
| Complete | Seluruh Definition of Done dan bukti verifikasi phase terpenuhi |

Status tidak boleh dinaikkan menjadi `Complete` hanya karena model atau halaman awal sudah ada.

## Milestone A — Fondasi Produk

| Phase | Dokumen | Status awal |
|---:|---|---|
| 01 | [Product Discovery dan Scope Baseline](phase-01.md) | Baseline |
| 02 | [Arsitektur Aplikasi dan Environment](phase-02.md) | Partial |
| 03 | [Design System dan Application Shell](phase-03.md) | Partial |
| 04 | [Authentication dan Session](phase-04.md) | Partial |
| 05 | [Role dan Permission](phase-05.md) | Partial |
| 06 | [User Management dan System Settings](phase-06.md) | Partial |

## Milestone B — Akuisisi dan Data Utama

| Phase | Dokumen | Status awal |
|---:|---|---|
| 07 | [Master Client](phase-07.md) | Partial |
| 08 | [Lead Management](phase-08.md) | Partial |
| 09 | [Lead Conversion dan Project Initiation](phase-09.md) | Partial |
| 10 | [Client dan Project Workspace Dasar](phase-10.md) | Partial |

## Milestone C — Aktivasi dan Keuangan Awal

| Phase | Dokumen | Status awal |
|---:|---|---|
| 11 | [Invoice Aktivasi](phase-11.md) | Partial |
| 12 | [Penerimaan dan Verifikasi Pembayaran](phase-12.md) | Partial — wajib mengikuti `../16-unified-invoice-payment.md` |
| 13 | [Aktivasi Project](phase-13.md) | Partial |
| 14 | [Assignment dan Role Workspace](phase-14.md) | Partial — wajib mengikuti `../15-role-workspace-navigation.md` |

## Milestone D — Workflow Operasional Paralel

| Phase | Dokumen | Status awal |
|---:|---|---|
| 15 | [Administrasi Dokumen](phase-15.md) | Partial |
| 16 | [Akun SIHALAL dan Persiapan Entry](phase-16.md) | Partial |
| 17 | [Workflow Entry SIHALAL](phase-17.md) | Partial |
| 18 | [Review SPV Entry](phase-18.md) | Partial |
| 19 | [Perencanaan Audit](phase-19.md) | Partial |
| 20 | [Pelaksanaan Pendampingan Audit](phase-20.md) | Partial |
| 21 | [Review Auditor](phase-21.md) | Partial |
| 22 | [Sinkronisasi Workflow A dan B](phase-22.md) | Partial |

## Milestone E — Sertifikat, Pelunasan, dan Penutupan

| Phase | Dokumen | Status awal |
|---:|---|---|
| 23 | [Invoice Negara](phase-23.md) | Partial |
| 24 | [Penerbitan Sertifikat](phase-24.md) | Partial |
| 25 | [Invoice Termin dan Pelunasan](phase-25.md) | Planned |
| 26 | [Penyelesaian dan Penutupan Project](phase-26.md) | Partial |
| 27 | [Dokumen Final dan Arsip Project](phase-27.md) | Planned |

## Milestone F — Kontrol, Monitoring, dan Produktivitas

| Phase | Dokumen | Status awal |
|---:|---|---|
| 28 | [Activity Log dan Audit Trail](phase-28.md) | Planned |
| 29 | [Notification Center](phase-29.md) | Planned |
| 30 | [Dashboard Personal dan Workload](phase-30.md) | Planned |
| 31 | [Dashboard Operasional](phase-31.md) | Planned |
| 32 | [Dashboard Finance](phase-32.md) | Planned |
| 33 | [Dashboard Direksi dan Management Reporting](phase-33.md) | Planned |
| 34 | [Reporting dan Export](phase-34.md) | Planned |
| 35 | [Search dan Productivity Tools](phase-35.md) | Planned |
| 36 | [SLA, Reminder, dan Escalation](phase-36.md) | Planned |

## Milestone G — Interoperabilitas dan Otomasi

| Phase | Dokumen | Status awal |
|---:|---|---|
| 37 | [Template, Numbering, dan Automation](phase-37.md) | Planned |
| 38 | [Import, Export Data, dan Public API](phase-38.md) | Planned |
| 39 | [Webhook dan Integrasi Eksternal](phase-39.md) | Planned |

## Milestone H — Quality, Release, dan Scale

| Phase | Dokumen | Status awal |
|---:|---|---|
| 40 | [Security Hardening, QA, Release, dan Optimization](phase-40.md) | Planned |

## Aturan eksekusi

1. Phase hanya dimulai jika Definition of Ready pada execution contract terpenuhi.
2. Dependency phase harus selesai atau memiliki waiver tertulis.
3. Migration wajib diuji pada database kosong dan upgrade database berisi data.
4. UI wajib memiliki policy dan domain authorization.
5. Event/listener wajib idempoten dan tidak terdaftar ganda.
6. Setiap phase menambah test sesuai risiko.
7. Dokumentasi harus diperbarui bersama source code.
8. Phase dianggap complete setelah seluruh acceptance criteria memiliki bukti.
