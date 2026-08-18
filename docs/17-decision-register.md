# Decision Register

Dokumen ini mengunci keputusan produk yang mengubah atau memperjelas baseline lama. Jika terjadi konflik, keputusan berstatus **Accepted** pada dokumen ini, [`15-role-workspace-navigation.md`](15-role-workspace-navigation.md), dan [`16-unified-invoice-payment.md`](16-unified-invoice-payment.md) menjadi acuan implementasi.

## DR-001 — Kontrak role administrator

**Status:** Accepted  
**Keputusan:** `Admin Perusahaan` adalah role operasional untuk dokumen, akun SIHALAL, Invoice LPH / Negara, dan Sertifikat. `Super Admin` adalah satu-satunya administrator sistem/root. Tidak ada role `Admin`, `System Admin`, atau variasi administrator lain.

**Konsekuensi:** seeder, enum, permission, policy, navigasi, filter, fixture, dan test tidak boleh membuat role administrator tambahan.

## DR-002 — Navigasi mengikuti pekerjaan role

**Status:** Accepted  
**Keputusan:** pengguna operasional tidak melihat menu generik `Task`, `Tasks`, atau `Tugas`. Navigation operasional memakai nama resmi **Leads**, **Penagihan & Pembayaran**, **Dokumen & Sertifikasi**, **Plotting**, **Booking Jadwal Audit**, dan **Temuan Audit**. Invoice LPH/Negara dan Sertifikat menjadi proses baris pada **Dokumen & Sertifikasi** sesuai DR-018.

**Konsekuensi:** Task tetap menjadi engine antrean internal. Badge, SLA, assignment, prioritas, dan histori dihitung dari Task tetapi ditampilkan di workspace role.

## DR-003 — Tidak ada form input Task normal

**Status:** Accepted  
**Keputusan:** pengguna tidak menginput Task melalui menu atau form CRUD. Task dibuat idempoten oleh action/event workflow.

| Trigger bisnis | Task internal yang dibuat/dibuka | Workspace tujuan |
|---|---|---|
| Project aktif setelah pembayaran aktivasi pertama disetujui | `DOCUMENT_UPLOAD` dan `AUDIT_SCHEDULING` dibuka paralel | Admin Perusahaan → Dokumen & Sertifikasi; Pendamping Auditor → Booking Jadwal Audit |
| Dokumen wajib dan kredensial SIHALAL siap | `SIHALAL_ENTRY` | Entry → Plotting |
| Entry dikirim | `SPV_ENTRY_REVIEW` | SPV Entry → Plotting |
| Booking Jadwal Audit ditandai Selesai setelah jadwal dikonfirmasi | `AUDIT_ASSISTANCE` | Pendamping Auditor → Booking Jadwal Audit (baris berkelanjutan) |
| Temuan/hasil audit dicatat dan dikirim | `AUDITOR_REVIEW` | Auditor → Temuan Audit |
| Project menunggu tagihan LPH/BPJPH | `GOVERNMENT_INVOICE` | Admin Perusahaan → Invoice LPH / Negara |
| Invoice LPH / Negara diterbitkan | `PAYMENT_FOLLOW_UP` | Finance → Verifikasi Pembayaran |
| Invoice LPH / Negara lunas dan sertifikat tersedia | `CERTIFICATE_UPLOAD` | Admin Perusahaan → Sertifikat |

Pembuatan ulang event yang sama tidak boleh menggandakan Task aktif. Koreksi luar biasa hanya melalui action override Super Admin dengan alasan wajib, audit trail, dan tanpa membuka CRUD Task generik.

## DR-004 — Invoice dan verifikasi Payment menggunakan dua navigation menu

**Status:** Accepted  
**Keputusan:** Invoice dan Payment tetap satu domain/module Finance, tetapi UI menggunakan dua navigation menu: **Invoices** untuk billing schedule/penerbitan dan **Verifikasi Pembayaran** untuk Payment `PENDING`.

**Konsekuensi UI:** daftar Invoice membuka detail **Ringkasan**, **Pembayaran**, dan **Histori**. Action **Verifikasi Diterima** serta **Tolak Pembayaran** dijalankan dari menu **Verifikasi Pembayaran**; hasilnya tetap tercatat pada histori Invoice.

## DR-005 — Sumber nominal Payment

**Status:** Accepted  
**Keputusan:** nominal Payment berasal dari Invoice yang sudah terbit, bukan input bebas.

```text
invoice_total    = grand_total pada snapshot Invoice terbit
verified_total   = jumlah Payment berstatus VERIFIED/RECEIVED
remaining_amount = max(invoice_total - verified_total, 0)
```

Form pembayaran mengisi nominal dengan `remaining_amount` dan read-only secara default. Bila pembayaran sebagian memang diaktifkan, Finance harus memilih mode **Pembayaran Sebagian** secara eksplisit; server tetap mensyaratkan `0 < amount <= remaining_amount`.

## DR-006 — Lokasi verifikasi pembayaran

**Status:** Accepted  
**Keputusan:** setelah bukti pembayaran dicatat, Payment berstatus **Menunggu Verifikasi** muncul pada navigation menu **Verifikasi Pembayaran**. Detail menyediakan action:

- **Verifikasi Diterima**: menyimpan verifier dan waktu verifikasi, memperbarui total terverifikasi, lalu menghitung ulang status Invoice;
- **Tolak Pembayaran**: wajib alasan, tidak menambah total terverifikasi, dan tetap menyimpan histori;
- **Lihat Bukti**: preview/download file dengan authorization dan audit akses.

Marketing, Admin Perusahaan, dan Klien hanya melihat status sesuai scope; mereka tidak memverifikasi Payment.

## DR-007 — Status Invoice dihitung dari pembayaran terverifikasi

**Status:** Accepted  
**Keputusan:** bukti bayar yang baru diunggah tidak langsung melunasi Invoice.

| Kondisi | Status Invoice |
|---|---|
| Belum terbit | `DRAFT` |
| Terbit, belum ada nilai terverifikasi | `PUBLISHED`/`UNPAID` |
| `0 < verified_total < invoice_total` | `PARTIALLY_PAID` |
| `verified_total = invoice_total` | `PAID` |
| Melewati jatuh tempo dan belum lunas | `OVERDUE` |
| Dibatalkan melalui action sah | `CANCELLED` |

Status wajib dihitung server-side dalam transaksi database dan concurrency guard. Nilai lebih bayar ditolak kecuali terdapat keputusan produk terpisah mengenai credit balance.

## DR-008 — Invoice LPH / Negara tetap bagian lifecycle keuangan

**Status:** Accepted  
**Keputusan:** Admin Perusahaan mengunggah dan menerbitkan data resmi Invoice LPH / Negara pada workspace tunggal **Invoice LPH / Negara**. Setelah valid, item pembayaran otomatis muncul di workspace Finance. Finance tetap menjadi satu-satunya role operasional yang memverifikasi pembayaran.

## DR-009 — Histori dan audit tidak boleh hilang

**Status:** Accepted  
**Keputusan:** item selesai, pembayaran ditolak, Invoice dibatalkan, reassignment, dan override tidak dihapus dari pengalaman pengguna. Semuanya masuk histori dengan actor, timestamp, perubahan sebelum/sesudah, alasan, dan correlation ID bila proses asynchronous.

## DR-010 — Invoice LPH merupakan data Project

**Status:** Superseded oleh DR-015  
**Keputusan:** Invoice LPH dikelola Admin Perusahaan melalui navigation menu khusus **Invoice LPH** dan disimpan sebagai data serta media milik Project. Invoice LPH tidak menjadi record pada tabel `invoices` atau `payments` dan tidak muncul di `/dashboard/invoices`.

**Konsekuensi:** dokumen tagihan memakai collection `lph-invoice`, bukti pembayaran PHC memakai collection `lph-payment-proof`, dan metadata bisnis berada pada Project. Status LPH diturunkan dari kelengkapan dokumen, bukti pembayaran, serta tanggal bayar. Finance tidak mempunyai action pengelolaan LPH.

## DR-011 — Satu PIC aktif per role per Project

**Status:** Accepted  
**Keputusan:** Assignment selalu berada pada scope Project. Setiap Project memiliki maksimal satu PIC aktif untuk setiap role operasional, bukan satu PIC per record Task internal. User pertama yang menekan **Mulai Proses** pada record berstatus `TODO` menjadi PIC melalui klaim atomik. Seluruh record Task internal aktif dan record baru untuk role tersebut mengikuti PIC Project yang sama; Project lain milik Client yang sama dapat mempunyai PIC berbeda.

**Konsekuensi:** seluruh query detail/mutation memvalidasi Assignment aktif berdasarkan `project_id` + role. `tasks.assigned_to` hanya referensi tersinkron, bukan sumber PIC mandiri. User lain dengan role sama tidak dapat mengakses pekerjaan Project tersebut. Reassignment mengganti seluruh Task aktif pada role yang sama, menutup Assignment lama, dan mempertahankan histori.

## DR-012 — Tahapan workflow tidak boleh dilompati

**Status:** Accepted  
**Keputusan:** status normal hanya dapat bergerak ke transisi berikutnya yang sah. UI tidak menyediakan dropdown bebas untuk memilih milestone akhir. Setiap milestone dibuka oleh action atau prasyarat tahap sebelumnya.

Matriks Status Entry–Progress Entry, Status Pendamping–Progress Pendamping, dan Status Auditor–Progress Auditor hanya merupakan informasi read-only. Seluruh mutation workflow normal dilakukan melalui tombol action bisnis kontekstual; persentase tidak pernah menjadi input.

Urutan operasional wajib:

Setelah Project aktif, dua jalur berjalan paralel: `Dokumen → Akun SIHALAL → Plotting → Submit Entry → Review SPV` dan `Booking Audit → Audit Berlangsung → Catat Temuan/Hasil → Audit Selesai → Review Auditor`. Tahap pasca-audit baru dibuka ketika kedua jalur selesai: `Invoice Negara → Pembayaran Negara → Sertifikat → Pelunasan → Project Selesai`.

Rollback/revisi hanya melalui action khusus, wajib alasan, dan dicatat pada histori. Menyimpan Plotting tidak boleh otomatis submit; membuat jadwal tidak boleh langsung menyelesaikan pendampingan; Invoice Negara terbit tidak boleh langsung membuka upload Sertifikat; Project yang menunggu pelunasan wajib dievaluasi ulang setelah setiap pembayaran komersial atau Cashback Mitra.

Action pengguna menyatakan kejadian bisnis, sedangkan status turunannya diperbarui otomatis. Menyimpan kredensial SIHALAL menyelesaikan checkpoint akun; **Selesai** pada Booking membuka Temuan Audit; **Selesai** pada Temuan Audit menutup pencatatan dan mengirim hasil kepada Auditor; **Kirim Bukti Perbaikan** mencatat bukti revisi; dan approval Auditor menghasilkan `AUDIT_REPORT_COMPLETED`. Proses eksternal Sidang Fatwa dan penerbitan BPJPH tetap dikonfirmasi manual oleh PIC melalui action berurutan.

## DR-013 — ID Klien dan Invoice Aktivasi pada tabel Leads

**Status:** Accepted  
**Keputusan:** Lead Draft menggunakan ID Lead sebagai identitas tampilan. `reserved_client_id` boleh tersedia untuk kebutuhan internal penomoran, tetapi tidak ditampilkan sebagai ID Klien. Kolom ID Klien baru menampilkan `clients.business_id` setelah pembayaran Invoice Aktivasi disetujui Finance dan Lead berubah menjadi Deal.

Tabel Leads menggunakan urutan: **No, Tanggal Masuk, ID Lead, ID Klien, Nama Perusahaan, PIC, Nomor HP PIC, Tipe Klien, Layanan, Nominal Klien, Marketing, Status, Formulir Publik, Invoice Aktivasi, Action**. Sistem membuat Draft Invoice Aktivasi secara otomatis; Finance memeriksa dan menerbitkannya dari workspace **Invoices**. Setelah terbit, kolom Invoice Aktivasi pada Leads menjadi tautan download PDF; Draft tidak dapat diunduh.

Action **Lihat Semua Data** dan **Edit Semua Data** menggunakan schema Form Lead yang sama, masing-masing dalam mode read-only dan editable. Edit hanya tersedia pada Lead Draft sesuai Permission Shield dan ownership Marketing. Copy Link Form memakai Clipboard API browser dengan fallback salin manual.

Warna status global: Draft/Belum `gray`, Proses/Menunggu `warning`, Terbit/Aktif `info`, Selesai/Lunas `success`, dan Batal/Ditolak `danger`.

## DR-014 — Detail Klien, Workspace Project, dan Activity History

**Status:** Accepted  
**Keputusan:** Detail Klien menampilkan profil default dan daftar seluruh Project milik Klien. Setiap baris Project membuka satu workspace drawer bertab: **Ringkasan, Workflow, Dokumen & SIHALAL, Plotting, Jadwal Audit, Temuan Audit, Invoice & Pembayaran termasuk Invoice LPH / Negara, Sertifikat, History Aktivitas, serta PIC & Assignment**.

Seluruh activity bisnis Project dan entitas turunannya wajib memiliki `activity_log.project_id`. Kolom `log_code` menggunakan format `LOG-XXXX` yang unik. Perubahan sebelum/sesudah mengikuti payload package pada `attribute_changes`; metadata Divisi dan Catatan berada pada `properties.context`. History bersifat append-only dan satu Project tidak boleh menampilkan activity milik Project lain walaupun Client-nya sama.

## DR-015 — Invoice LPH dan Invoice Negara adalah satu proses

**Status:** Accepted  
**Keputusan:** istilah Invoice LPH dan Invoice Negara merujuk pada tagihan resmi pasca-audit yang sama. Sistem hanya menyediakan satu Task `GOVERNMENT_INVOICE`, satu record Invoice audience `GOVERNMENT`, dan Payment yang dibayar PHC tanpa ditagihkan kepada Klien. Task tersebut tampil pada worklist **Dokumen & Sertifikasi** sesuai DR-018.

**Konsekuensi:** workspace Project lama berbasis kolom `lph_invoice_*` dan collection `lph-invoice`/`lph-payment-proof` tidak digunakan untuk transaksi baru. Admin Perusahaan mengunggah tagihan resmi melalui worklist **Dokumen & Sertifikasi** pada `/dashboard/document-sihalal`; Finance memproses pembayarannya melalui Invoice dan Verifikasi Pembayaran. Tidak ada navigation Invoice Negara kedua.

## DR-016 — Dokumen dan akun SIHALAL memakai satu Task

**Status:** Accepted  
**Keputusan:** aktivasi Project hanya membuat satu Task `DOCUMENT_UPLOAD` berlabel **Upload Dokumen & Akun SIHALAL**. Task yang sama menyediakan upload/revisi dokumen dan form email/password SIHALAL. `SIHALAL_CREDENTIAL_ENTRY` dipertahankan hanya untuk kompatibilitas histori lama dan tidak dibuat untuk workflow baru.

PIC Admin Perusahaan adalah User pertama yang menjalankan action **Mulai Proses** pada salah satu pekerjaan Admin di Project tersebut. Klaim bersifat atomik pada scope Project + role dan mengunci seluruh pekerjaan Admin Perusahaan pada Project itu—dokumen, kredensial, serta tahapan Admin berikutnya—sampai reassignment resmi dilakukan.

## DR-017 — Invoice dibentuk otomatis dan authorization berbasis Permission

**Status:** Accepted  
**Keputusan:** UI tidak menyediakan action Create/Buat Invoice. Draft Invoice Aktivasi dibentuk otomatis dan idempoten ketika data komersial Lead Draft lengkap. Draft termin lanjutan dibentuk otomatis setelah Invoice Client termin sebelumnya lunas dan Project aktif masih memiliki termin berikutnya. Invoice LPH/Negara tetap dibentuk melalui action bisnis khusus setelah prasyarat workflow, bukan CRUD generik.

Nominal Invoice berasal dari `client_nominal`, `partner_nominal`, `payment_scheme`, dan `installment_count` yang dapat ditentukan melalui form komersial berizin sebelum publish. Source code tidak menyimpan nominal paket sebagai konstanta. Saat publish, nilai menjadi billing snapshot dan tidak dapat berubah mengikuti perubahan master.

Pada worklist **Penagihan & Pembayaran**, form komersial berizin tersebut tampil sebagai action **Siapkan / Atur Invoice Draft** di dalam **Detail & Proses**. Action hanya tersedia selama Lead dan seluruh Invoice terkait masih Draft. Penyimpanan data dapat memicu pembentukan Draft Invoice otomatis, tetapi UI tetap tidak menyediakan action Create/Buat Invoice manual.

Drawer **Detail & Proses** juga menyediakan **Atur Tenggat & Edit Draft**, **Terbitkan Invoice**, serta action Payment kontekstual. Seluruh form proses memakai drawer bertingkat yang menampilkan identitas dan nominal read-only sebelum mutation. Finance dapat menentukan tenggat setiap termin secara manual; perubahan diterapkan pada pasangan Invoice Klien/Mitra dalam billing group yang sama. Publish meminta konfirmasi dan menyimpan tenggat/catatan bersama transisi status secara atomik. Action verifikasi/penolakan mengikuti `Verify:Payments`, sedangkan pengaturan/penerbitan/pencatatan mengikuti `Manage:Invoices`.

Verifikasi Payment Klien dilakukan tepat satu kali per Payment melalui satu submit **Verifikasi Diterima**; tidak ada konfirmasi UI kedua dan tidak ada verifikasi terpisah untuk Invoice Mitra. Proteksi status `PENDING` serta row lock tetap mencegah proses ganda di server.

Authorization runtime pada Resource, Page, Action, Controller, Policy, dan domain service wajib menggunakan Permission/Policy yang dikelola Filament Shield/Spatie Permission. Pemeriksaan nama Role seperti `hasRole('Finance')` tidak boleh digunakan sebagai capability check. Nama Role tetap merupakan data bisnis untuk default matrix, pemilik `Task.responsible_role`, dan `project_assignments.assignment_role`; ownership PIC diperiksa setelah capability Permission lolos.

**Konsekuensi:** perubahan assignment Permission melalui Shield langsung mengubah visibility/action capability tanpa perubahan source code. Pembentukan Invoice otomatis tidak bergantung pada User/Role yang sedang membuka halaman dan wajib aman terhadap event atau penyimpanan berulang.

## DR-018 — Worklist Admin Perusahaan disatukan tanpa tab

**Status:** Accepted  
**Keputusan:** Task `DOCUMENT_UPLOAD`, `GOVERNMENT_INVOICE`, dan `CERTIFICATE_UPLOAD` disatukan pada worklist **Dokumen & Sertifikasi** di `/dashboard/document-sihalal`. Worklist tidak memakai tab dan menampilkan satu baris task terbaru per Project; task lama tetap tersimpan sebagai histori. Kolom **Proses** membedakan tahap dan action kontekstual mengikuti `task_type`, Permission Shield, status Task, serta PIC Project.

Navigation **Invoice LPH / Negara** dan **Sertifikat** tidak dirender terpisah. URL lama `/dashboard/lph-invoice` dan `/dashboard/certificates`, beserta alias `/workspace/lph-invoice`, `/workspace/government-invoice`, dan `/workspace/certificate-upload`, redirect ke `/dashboard/document-sihalal`.

**Konsekuensi:** penyatuan hanya berlaku pada worklist UI. Invoice LPH/Negara tetap memakai Invoice audience `GOVERNMENT`, Sertifikat tetap memakai entitas Certificate, urutan workflow tidak berubah, dan setiap action tetap memerlukan Permission domainnya sendiri.

Tabel worklist menyediakan kolom khusus **Invoice LPH / Negara** dan **Sertifikat**. Pada baris `task_type` yang sesuai, kolom menampilkan status upload dan menjadi action upload langsung; pada baris proses lain kolom menampilkan `—`. Upload tidak diduplikasi pada menu action baris.

## DR-019 — Plotting memakai Dokumen Bahan dan Menu

**Status:** Accepted  
**Keputusan:** workspace **Plotting** menggunakan versi aktif dokumen Project berkode `BAHAN` dan `MENU` sebagai sumber kebenaran. Kolom **Dokumen Menu** dan **Dokumen Bahan** dapat diklik untuk melihat seluruh file pada versi aktif. Workspace tidak menyediakan form input ulang Bahan/Menu satu per satu.

**Konsekuensi:** action submit Entry memvalidasi keberadaan kedua dokumen aktif di domain service. Tabel `plotting_materials` dan `plotting_menus` dipertahankan sebagai struktur historis, tetapi tidak menjadi sumber kolom, prasyarat submit, atau target input baru dari UI Plotting. SPV Entry memeriksa file yang sama sebelum memilih Approve atau Revisi.

## DR-020 — Invoice Mitra memakai identitas Klien yang sama

**Status:** Accepted  
**Keputusan:** Form Lead tidak meminta pemilihan, nama, PIC, telepon, atau email Mitra. Lead hanya menyimpan klasifikasi `DIRECT`/`PARTNER`, Nominal Klien, Nominal Mitra, dan skema pembayaran. Setiap termin bertipe `PARTNER` menghasilkan dua Invoice pada satu `billing_group_id`: **Invoice Klien** dan **Invoice Mitra**. Keduanya memakai billing snapshot identitas Klien yang sama; audience, arah finansial, nomor, dan nominal membedakan kedua Invoice.

**Konsekuensi:** `partner_id` dan field profil Mitra lama tetap nullable untuk kompatibilitas data historis, tetapi bukan prasyarat pembentukan, penerbitan, pembayaran, atau download Invoice baru. Kedua Invoice tetap dapat dilihat lengkap per termin melalui **Detail & Proses** pada workspace **Penagihan & Pembayaran**.

## DR-021 — Tabel Penagihan ringkas dan seluruh proses berada di Detail

**Status:** Accepted  
**Keputusan:** tabel utama **Penagihan & Pembayaran** hanya menampilkan identitas kerja dan ringkasan progres berupa skema/termin aktif `x/x`, status termin aktif, serta tenggat termin aktif. Tombol **Detail & Proses** ditempatkan pada kolom paling kanan dan menjadi satu-satunya pintu data lengkap dan seluruh action: pengaturan nominal/skema, tenggat manual per termin, edit dan penerbitan Invoice, pencatatan pembayaran, upload/lihat bukti transfer, verifikasi/penolakan, rincian semua Invoice Klien/Mitra, riwayat Payment, dan download. Pencatatan memakai satu action **Catat Pembayaran**; perbedaan pembayaran ditentukan oleh Invoice Klien atau Invoice Mitra yang dipilih, bukan oleh tombol terpisah.

**Konsekuensi:** nominal, nomor Invoice per termin, status Payment, bukti, dan tombol proses tidak diduplikasi menjadi kolom tabel utama atau action terpisah. Visibility setiap action tetap diturunkan dari permission Filament Shield dan status workflow; business logic tetap dijalankan melalui service/domain yang sudah ditetapkan.

## DR-022 — Storage berakar pada ID Klien dan dokumen awal digabung ke Document Project

**Status:** Accepted  
**Keputusan:** seluruh media bisnis memakai root folder `clients/{business_id}`. Setiap Project mempunyai cabang sendiri. Dokumen Formulir Publik ditempatkan sementara pada area incoming Lead di bawah ID Klien yang dicadangkan; ketika Project terbentuk, dokumen tersebut disinkronkan ke Document Type dan versioning yang sama dengan upload Admin. Tidak ada folder bisnis khusus form awal.

**Konsekuensi:** `ClientMediaPathGenerator` menjadi satu-satunya pembentuk path fisik. Dokumen persyaratan berada pada cabang `documents`, sedangkan Invoice, bukti Payment, Invoice LPH/Negara, dan Sertifikat tetap berada pada cabang modul masing-masing. Relasi, authorization, dan sumber kebenaran tetap database/Project, bukan nama folder. Path Media Library lama tetap didukung sebagai fallback read-only agar file historis tidak terputus.

## Checklist implementasi keputusan

**Amendment tampilan DR-018:** worklist Dokumen & Sertifikasi memakai satu baris task terbaru per Project. Tabel utama hanya menampilkan ringkasan kelengkapan pada kolom **Dokumen**. Seluruh Document Type aktif kategori `CLIENT_REQUIREMENT`, status, versi aktif, file, dan action Upload/Revisi tersedia di drawer **Kelola Dokumen** yang dibuka dari ringkasan tersebut. Daftar dinamis mengikuti master Document Type serta menggabungkan file Formulir Publik dengan upload Admin. Kolom Invoice LPH/Negara dan Sertifikat menampilkan status lintas tahap pada baris Project yang sama; ketentuan placeholder per baris `task_type` pada keputusan awal DR-018 tidak lagi berlaku.

**Amendment kontrol proses DR-018:** Task operasional berstatus `TODO` hanya menyediakan **Mulai Proses** dan fungsi baca. Action mutasi wajib menunggu `IN_PROGRESS`, Permission Shield, dan PIC aktif. Action unggah Sertifikat tidak lagi membuat atau mengklaim Task otomatis. Pengunggahan satu jenis dokumen maupun unggah massal dibuka dari drawer **Kelola Dokumen** dan tidak diulang pada menu titik tiga.

- [ ] Enum/constant dan database constraint sesuai keputusan.
- [ ] Policy serta query scope menolak akses melalui URL langsung.
- [ ] Sidebar tidak merender menu generik Task/Tugas.
- [ ] Task workflow idempoten dan tidak mempunyai Create/Delete/Bulk Action generik.
- [ ] Amount Payment diambil ulang dari server saat submit.
- [ ] Verifikasi Payment atomic dan aman dari double-submit.
- [ ] Activity log dan notification tercatat setelah commit.
- [ ] Feature, authorization, concurrency, dan browser test tersedia.
- [ ] Dokumen phase 12, 14, 23, dan 25 tetap sinkron.
