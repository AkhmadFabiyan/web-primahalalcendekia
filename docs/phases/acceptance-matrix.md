# Acceptance Matrix Phase 01–40

Dokumen ini melengkapi target, fitur, output, dependency, dan referensi pada masing-masing `phase-XX.md`. Semua gate juga mewarisi [`execution-contract.md`](execution-contract.md).

## Phase 01 — Product Discovery dan Scope Baseline

**Deliverable:** glossary disetujui, actor map, workflow end-to-end, scope MVP, backlog, dan acceptance criteria produk.

**Gate:** tidak ada istilah role/status ambigu; keputusan `Admin Perusahaan` dan `Super Admin` terdokumentasi; out-of-scope tertulis; seluruh stakeholder menyetujui baseline.

## Phase 02 — Arsitektur Aplikasi dan Environment

**Deliverable:** Laravel monolith, struktur domain, environment development/staging/production, database, cache, queue, storage, mail, dan logging.

**Gate:** PHP 8.4.23 dan Laravel 13.8.0 tepat; Filament 5/Livewire 4; install dari clean checkout berhasil; `.env.example` lengkap tanpa secret; migration dan seeder fresh lulus.

## Phase 03 — Design System dan Application Shell

**Deliverable:** token brand, typography, spacing, icon, shell, reusable form/table/modal, feedback state, dan responsive behavior.

**Gate:** seluruh state loading/empty/error/success tersedia; keyboard navigation berfungsi; mobile tidak overflow; tidak memakai pola Filament versi lama.

## Phase 04 — Authentication dan Session

**Deliverable:** login, logout, reset password, profile, session, throttling, dan proteksi brute-force.

**Gate:** inactive user ditolak; session fixation dicegah; password policy diuji; rate limit aktif; error tidak membocorkan credential.

## Phase 05 — Role dan Permission

**Deliverable:** role resmi, permission, policy, navigation visibility, dan domain authorization.

**Gate:** tidak ada role `Admin`/`System Admin`; Super Admin satu-satunya root; URL langsung tetap menghasilkan 403; matriks permission memiliki automated test.

## Phase 06 — User Management dan System Settings

**Deliverable:** CRUD user terbatas, aktivasi/deaktivasi, role assignment, settings aplikasi, serta histori perubahan penting.

**Gate:** hanya Super Admin mengelola user/role; user terakhir Super Admin tidak dapat dinonaktifkan tanpa safeguard; settings tervalidasi dan dapat dipulihkan.

## Phase 07 — Master Client

**Deliverable:** Client, Partner, Business ID, profile perusahaan, PIC, ownership Klien, dan pencarian master.

**Gate:** satu Client dapat memiliki banyak Project; `project_number` unik; Business ID Client unik; Partner memakai `PARTNER-YYYY-XXXX`; DIRECT tidak menyimpan partner; soft delete dan referential integrity diuji.

## Phase 08 — Lead Management

**Deliverable:** form Lead, DIRECT/PARTNER conditional fields, nominal, payment scheme maksimal tiga termin, owner Marketing, Draft/Cancelled, dan Deal otomatis.

**Gate:** nominal positif; Cashback Mitra tidak melebihi Nominal Klien; installment count `1`, `2`, atau `3` sesuai skema; identitas Partner terpisah tidak diminta; Marketing hanya memutasi Lead berizin; Deal tidak dapat dipilih manual.

## Phase 09 — Lead Conversion dan Project Initiation

**Deliverable:** draft Invoice Aktivasi dari Lead Draft dan transaksi approval pembayaran pertama yang mengonversi Lead menjadi Deal, Client, dan Project Aktif.

**Gate:** konversi tepat satu kali; concurrent Deal tidak menggandakan data; partner deduplication bekerja; billing group dan snapshot benar; event dikirim setelah commit.

## Phase 10 — Client dan Project Workspace Dasar

**Deliverable:** workspace detail Client/Project, status, timeline internal, relasi Invoice/Payment/Documents/Assignments.

**Gate:** scope data sesuai role; tidak ada Project selector untuk Klien; query eager-loaded; status hanya berubah melalui action resmi.

## Phase 11 — Invoice Aktivasi

**Deliverable:** draft otomatis, pasangan Client/Partner, nomor Invoice, nilai, due date, publish, cancel, dan PDF.

**Gate:** billing snapshot immutable setelah publish; discount Partner nol; nomor unik; nilai pasangan benar; PDF Client dan Partner lulus render test.

## Phase 12 — Penerimaan dan Verifikasi Pembayaran

**Deliverable:** workspace Invoice–Payment terpadu, bukti bayar, payment number, pending/verify/reject, reconciliation, dan history.

**Gate:** mengikuti [`../16-unified-invoice-payment.md`](../16-unified-invoice-payment.md); Draft tidak menerima Payment; nominal berasal dari sisa Invoice; overpayment dan double verification ditolak; Invoice menjadi Partial/Paid secara konsisten.

## Phase 13 — Aktivasi Project

**Deliverable:** rule aktivasi Direct/Partner, timestamp aktivasi, event `ProjectActivated`, dan pembukaan pekerjaan awal.

**Gate:** Direct dan billing group Partner diuji; aktivasi idempoten; Invoice yang tidak relevan tidak mengaktifkan Project; event setelah commit.

## Phase 14 — Assignment dan Role Workspace

**Deliverable:** Task engine internal, assignment saat start, reassignment history, badge, due date, serta navigasi pekerjaan per role.

**Gate:** mengikuti [`../15-role-workspace-navigation.md`](../15-role-workspace-navigation.md); tidak ada menu generik Task; start atomic; satu task tidak dapat diambil dua user; setelah claim hanya PIC aktif dapat mengakses detail/action; tidak ada create/delete manual.

## Phase 15 — Administrasi Dokumen

**Deliverable:** document type, required checklist, upload, media collection, versioning, replacement, visibility, audit evidence link, serta workspace Invoice LPH milik Project.

**Gate:** MIME/size tervalidasi; download terotorisasi; versi lama tersimpan; completeness dihitung dari versi aktif; file internal tidak terlihat Klien; Invoice LPH hanya dapat diubah PIC Admin Perusahaan aktif dan tidak membuat record Invoice/Payment.

## Phase 16 — Akun SIHALAL dan Persiapan Entry

**Deliverable:** kredensial terenkripsi, completeness gate, dan handover otomatis ke Entry.

**Gate:** credential tidak tampil di log; dokumen dan credential dapat selesai dalam urutan apa pun; handover hanya sekali; task Entry lengkap dan idempoten.

## Phase 17 — Workflow Entry SIHALAL

**Deliverable:** assignment Entry, milestone 0–80, akses Dokumen Bahan dan Menu, tabel ringkasan Plotting, notes, progress derived, dan submit ke SPV Entry.

**Gate:** hanya Entry assigned yang dapat submit; Plotting tersedia setelah dokumen dan akun SIHALAL lengkap; dokumen aktif `BAHAN` dan `MENU` wajib tersedia; tabel ringkasan memiliki No, ID Klien, Nama, Dokumen Menu, Dokumen Bahan, dan Approve; file dibuka dari kolom dan Approve read-only bagi Entry; rollback perlu alasan; persentase tidak dapat diketik; submit membuka review SPV sekali.

## Phase 18 — Review SPV Entry

**Deliverable:** workspace review Plotting, akses Dokumen Bahan/Menu, approve Plotting, request revision, history, dan reopening Entry.

**Gate:** hanya SPV assigned; SPV dapat membuka Dokumen Menu/Bahan dari kolom; Approve berubah menjadi Ya hanya melalui action SPV; revisi wajib alasan; approval menghasilkan `ENTRY_COMPLETED`, menyelesaikan Workflow Entry/Workflow A, dan menutup task review; task lama selesai dan revisi baru idempoten.

## Phase 19 — Perencanaan Audit

**Deliverable:** jadwal, metode, lokasi, catatan, reschedule history, dan task pendampingan.

**Gate:** hanya satu jadwal current; perubahan perlu alasan; schedule lama menjadi history; timezone konsisten; Pendamping assigned tervalidasi.

## Phase 20 — Pelaksanaan Pendampingan Audit

**Deliverable:** checklist, finding, severity/category/status, corrective action, evidence, dan submit result.

**Gate:** checklist wajib lengkap; finding unresolved mencegah submit; bukti terkait Project/finding yang benar; submit hanya oleh Pendamping assigned.

## Phase 21 — Review Auditor

**Deliverable:** review hasil pendampingan, approve/revise, identitas Auditor/LPH, milestone 0–75, dan laporan audit.

**Gate:** hanya Auditor assigned; jadwal aktif dan Pendamping selesai; temuan tervalidasi; revisi wajib alasan; Admin Perusahaan tidak mengubah 0–75.

## Phase 22 — Sinkronisasi Workflow A dan B

**Deliverable:** synchronization action dan transisi ke `WAITING_GOVERNMENT_INVOICE`.

**Gate:** Entry completed, Pendamping completed, dan Auditor 75% wajib bersamaan; missing/invalid tracker tidak meloloskan; event Invoice Negara hanya sekali.

## Phase 23 — Invoice Negara

**Deliverable:** workspace Admin Perusahaan, dokumen BPJPH, snapshot Government, publish, task Finance, dan payment tracking.

**Gate:** project status benar; task assigned; file wajib; snapshot tepat BPJPH/GOVERNMENT; Payment memakai workspace terpadu; upload ganda ditolak.

## Phase 24 — Penerbitan Sertifikat

**Deliverable:** certificate record/media, nomor/tanggal/validity, milestone Auditor 100, dan completion evaluation.

**Gate:** hanya Admin Perusahaan/Super Admin; Invoice Negara harus Paid; task assigned; nomor unik; file wajib; Project belum otomatis Complete bila settlement belum lunas.

## Phase 25 — Invoice Termin dan Pelunasan

**Deliverable:** generator Invoice berikutnya, pembagian nominal, pasangan Partner, settlement, due date, dan numbering.

**Gate:** invoice berikutnya hanya setelah billing group sebelumnya Paid; jumlah seluruh termin sama dengan nominal kontrak; remainder pada termin terakhir; tidak ada invoice ganda saat event diulang.

## Phase 26 — Penyelesaian dan Penutupan Project

**Deliverable:** completion evaluator, completed timestamp, closure reason, dan final state protection.

**Gate:** Certificate ada; seluruh Invoice wajib komersial dan Negara non-cancelled Paid; data LPH Project tidak memblokir completion; jadwal Invoice lengkap; `COMPLETED` idempoten; reopening hanya melalui override resmi dengan alasan.

## Phase 27 — Dokumen Final dan Arsip Project

**Deliverable:** archive workspace, final document bundle, visibility, retention, search, dan authorized download.

**Gate:** struktur arsip konsisten; internal/public dipisah; retention terdokumentasi; file hilang/korup terdeteksi; akses Klien ownership-scoped.

## Phase 28 — Activity Log dan Audit Trail

**Deliverable:** immutable activity log per Project, ID Log `LOG-XXXX`, before/after, actor, division, note, subject, correlation, filter, dan retention.

**Gate:** setiap Project memiliki log pertama sejak dibuat; `log_code` unik dan concurrency-safe; tabel menampilkan ID Log, Timestamp, ID Klien, Nama Klien, Divisi, Status Sebelum, Status Baru, Catatan, dan Diupdate Oleh; status, assignment, approval, payment, credential access, dan override tercatat; user biasa tidak dapat mengubah log; sensitive value disamarkan.

## Phase 29 — Notification Center

**Deliverable:** in-app notification, unread/read, deep link, preference, queue, retry, dan template.

**Gate:** recipient sesuai role/assignment; tidak ada duplicate notification; deep link terotorisasi; secret/internal notes tidak bocor; failure dapat di-retry.

## Phase 30 — Dashboard Personal dan Workload

**Deliverable:** role home, workload, overdue, quick action, Client dashboard, dan Super Admin system dashboard.

**Gate:** widget mengikuti role scope; angka dapat direkonsiliasi ke source record; Klien hanya melihat miliknya; query dashboard tidak N+1.

## Phase 31 — Dashboard Operasional

**Deliverable:** project distribution, lane progress, bottleneck, aging, critical items, dan drill-down.

**Gate:** progress berasal dari enum dan satu mapping global; seluruh pengguna yang dapat melihat Project memperoleh pasangan Status–Progress yang sama sesuai scope; filter konsisten; drill-down sama dengan angka agregat; mutation hanya tersedia bagi pemilik milestone; komposisi mengikuti referensi visual pada `../ui/dashboard.md`; angka contoh dan istilah spreadsheet/AppSheet tidak di-hardcode.

## Phase 32 — Dashboard Finance

**Deliverable:** invoice issued/due/partial/paid, payment pending, collection, aging, dan drill-down Finance.

**Gate:** nilai memakai verified payment; cancelled tidak masuk collection; currency/period konsisten; aggregate terindeks/cache dengan invalidation benar.

## Phase 33 — Dashboard Direksi dan Management Reporting

**Deliverable:** KPI eksekutif, trend, pipeline, revenue/collection, operational health, dan read-only drill-down.

**Gate:** definisi KPI terdokumentasi; timezone/period konsisten; data sensitif sesuai permission; angka dapat diaudit ke transaksi.

## Phase 34 — Reporting dan Export

**Deliverable:** report catalog, filter, CSV/XLSX/PDF export, queued export, log, dan download expiry.

**Gate:** export mengikuti scope user; formula injection dicegah; dataset besar queued; file sementara memiliki retention; total sesuai layar.

## Phase 35 — Search dan Productivity Tools

**Deliverable:** global search, saved filter, quick navigation, command/action allowlist, dan recent items.

**Gate:** search tidak membuka data terlarang; query terindeks; minimum input/rate limit; hasil mengarah ke route yang valid.

## Phase 36 — SLA, Reminder, dan Escalation

**Deliverable:** SLA policy, due date calculator, reminder, escalation, business calendar, dan overdue reporting.

**Gate:** waktu memakai timezone resmi; reminder idempoten; escalation recipient benar; pause/resume SLA terdokumentasi; scheduler monitored.

## Phase 37 — Template, Numbering, dan Automation

**Deliverable:** template registry, versioning, numbering sequence, automation rules, preview, dan audit.

**Gate:** nomor unik saat concurrency; template lama tetap dapat mereproduksi dokumen historis; automation memiliki guard/idempotency dan kill switch.

## Phase 38 — Import, Export Data, dan Public API

**Deliverable:** import preview/validation/error report, API versioning, authentication, rate limit, pagination, dan idempotency key.

**Gate:** partial failure eksplisit; import tidak bypass business rule; API ownership/permission diuji; schema dan error contract terdokumentasi.

## Phase 39 — Webhook dan Integrasi Eksternal

**Deliverable:** endpoint registry, signed payload, delivery log, retry/backoff, replay protection, secret rotation, dan dead-letter handling.

**Gate:** signature dan timestamp diverifikasi; duplicate event idempoten; secret terenkripsi; delivery dapat ditelusuri; consumer failure tidak memblokir transaction utama.

## Phase 40 — Security Hardening, QA, Release, dan Optimization

**Deliverable:** threat review, vulnerability remediation, backup/restore drill, load/performance test, release checklist, monitoring, dan incident runbook.

**Gate:** seluruh test/build/migration lulus; no known critical vulnerability; restore terbukti; production smoke test berhasil; rollback siap; owner memberi sign-off.
