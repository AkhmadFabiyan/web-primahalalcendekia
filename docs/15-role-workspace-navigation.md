# 15. Role-Based Workspace Navigation

## Tujuan

Mengganti menu generik `Tasks`/`Tugas` dengan workspace yang menggunakan bahasa pekerjaan setiap role. Task tetap menjadi mesin workflow internal dan tidak menjadi konsep yang harus dipahami pengguna operasional.

## Keputusan arsitektur

```text
Event workflow
  -> membuat Task internal
  -> Task dipetakan ke workspace role
  -> badge menu dihitung dari Task terbuka
  -> pengguna membuka record pekerjaan
  -> Mulai Kerjakan mengunci dan meng-assign Task
  -> action domain menyelesaikan proses
  -> Task ditutup otomatis
```

Tidak ada halaman create/delete Task. Reassignment hanya dilakukan melalui mekanisme berizin dan selalu menyimpan histori.

## Prinsip navigasi

- Sidebar berbeda berdasarkan role aktif.
- Nama menu merupakan objek kerja resmi seperti `Dokumen & Sertifikasi`, `Plotting`, atau `Penagihan & Pembayaran`.
- Badge hanya menghitung item yang dapat ditindaklanjuti oleh pengguna tersebut.
- `TODO` tanpa assignee terlihat oleh semua user dengan role pemilik pekerjaan.
- Claim `TODO` pertama dilakukan atomik dan menetapkan assignee sebagai PIC aktif role pada Project.
- `IN_PROGRESS` hanya dapat dilihat dan diedit oleh assignee/PIC aktif, kecuali monitoring read-only atau override `Super Admin`.
- Pekerjaan selesai tersedia pada tab riwayat, bukan bercampur dengan antrean aktif.
- Monitoring tidak memberikan hak mutasi.
- Deep link harus membuka record dan tab yang tepat.

## Shell aplikasi

Setiap workspace mempunyai pola yang sama:

1. Sidebar role-based.
2. Header berisi identitas user, role, notifikasi, dan profil.
3. Ringkasan jumlah pekerjaan.
4. Tab `Perlu Tindakan`, `Sedang Dikerjakan`, dan `Riwayat` bila relevan.
5. Tabel antrean dengan filter server-side.
6. Halaman/detail drawer untuk mengerjakan record.
7. Empty, loading, success, error, unauthorized, dan stale-record state.

Kolom default seluruh tabel proses: `No`, `Tanggal Masuk`, `ID Klien`, `Nomor Project`, `Nama Usaha`, `Layanan`, `PIC Role`, `Tugas`, `Status`, dan `Action`.

## Urutan navigation menu operasional

Menu dirender berdasarkan permission role dengan urutan proses:

1. **Leads**;
2. **Penagihan & Pembayaran**;
3. **Dokumen & Sertifikasi**;
4. **Plotting**;
5. **Booking Jadwal Audit**;
6. **Temuan Audit**;

Pelunasan, jadwal termin, bukti bayar, dan verifikasi tetap berada pada **Penagihan & Pembayaran**. Tidak dibuat menu Pelunasan atau Verifikasi Pembayaran terpisah.

## Urutan sidebar global

Menu tanpa grup berada paling atas dengan urutan **Dasbor**, **Client**, dan **Project**. Setelah itu navigation group dirender dengan urutan:

1. **Operasional** — Leads, Penagihan & Pembayaran, Dokumen & Sertifikasi, Plotting, Booking Jadwal Audit, Temuan Audit;
2. **Monitoring** — Laporan, Bug Reports;
3. **Pengguna & Hak Akses** — Pengguna, Peran;
4. **File Management** — File Manager, File System;
5. **Manajemen Sistem** — Riwayat Aktivitas, Backup;
6. **Pengaturan** — Pengaturan Notifikasi, System Preference, Settings.

Susunan tersebut hanya menentukan presentasi. Visibility setiap item tetap mengikuti Role, Permission Shield, dan scope data pengguna.

## Menu Admin Perusahaan

### Beranda

Menampilkan pekerjaan Admin Perusahaan saja:

- Project yang memerlukan dokumen;
- Project yang memerlukan dokumen atau akun SIHALAL dalam satu task;
- Project yang menunggu Invoice LPH / Negara;
- Project yang menunggu Sertifikat;
- item terlambat atau mendekati deadline;
- aktivitas terakhir yang relevan.

### Dokumen & Sertifikasi

Satu tabel tanpa tab menampilkan Task `DOCUMENT_UPLOAD`, `GOVERNMENT_INVOICE`, dan `CERTIFICATE_UPLOAD` sebagai baris sesuai urutan lifecycle Project. Kolom **Proses** membedakan tahap. Kolom khusus **Invoice LPH / Negara** dan **Sertifikat** menampilkan status serta action upload langsung hanya pada `task_type` terkait; baris lain menampilkan `—`. Action upload/revisi dokumen dan akun SIHALAL tetap khusus Task dokumen, sedangkan milestone pasca-audit tetap menjadi action kontekstual. Setiap action mengikuti Permission Shield dan PIC aktif Project.

#### Invoice LPH / Negara

Hanya memuat Project `WAITING_GOVERNMENT_INVOICE`. Admin Perusahaan mengunggah tagihan resmi LPH/BPJPH, nomor, nominal, tanggal terbit, jatuh tempo, catatan, serta bukti pembayarannya pada Project. Statusnya tampil read-only pada workspace Finance. Tidak ada navigation Invoice Negara kedua dan transaksi baru tidak memakai workspace metadata LPH lama.

#### Sertifikat

Hanya memuat Project `WAITING_CERTIFICATE` dengan Invoice Negara lunas. Admin Perusahaan mengisi nomor sertifikat, tanggal terbit, masa berlaku bila ada, dan file sertifikat.

### Arsip Klien

Read-only untuk dokumen, kredensial tersamarkan, Invoice Negara, Sertifikat, dan histori pekerjaan Admin Perusahaan.

## Menu Finance

- `Beranda`;
- `Penagihan & Pembayaran`.

**Penagihan & Pembayaran** memuat billing schedule, penerbitan Invoice, Termin, jatuh tempo, cashback Mitra, cetak, bukti, verifikasi/penolakan Payment, dan histori pada satu baris billing schedule.

Finance tidak mengunggah dokumen atau bukti pembayaran Invoice LPH / Negara. Workspace Finance hanya menampilkan status read-only LPH/Negara; Invoice/Payment komersial tetap dikelola penuh sesuai permission.

Seluruh detail ada pada [`16-unified-invoice-payment.md`](16-unified-invoice-payment.md).

## Menu Marketing

- `Beranda`;
- `Leads`.

Marketing mengelola Lead miliknya dan membuka status Client/Project terkait dari detail Lead. Catatan internal audit, kredensial SIHALAL, dan action Finance tidak ditampilkan.

## Menu Entry

- `Beranda`;
- `Plotting`.

Entry menggunakan menu **Plotting** untuk melihat Dokumen Menu dan Dokumen Bahan, mengubah milestone 0%–80%, mengirim ke SPV Entry, menerima revisi, dan melihat status menunggu approval. Tabel Plotting mempertahankan kolom default proses, lalu menambahkan **Dokumen Menu**, **Dokumen Bahan**, dan **Approve** sebagai kolom khusus. Dokumen dibuka langsung dari kolom dan tidak diketik ulang satu per satu.

## Menu SPV Entry

- `Beranda`;
- `Plotting`.

SPV Entry membuka menu **Plotting** yang sama tetapi hanya menerima Project berstatus menunggu review. SPV menyetujui atau meminta revisi; revisi wajib memiliki alasan.

SPV Entry menggunakan tabel Plotting yang sama dengan Entry, dapat membuka Dokumen Menu/Bahan pada Project review yang ditugaskan, dan memiliki action tambahan **Approve Plotting**. Approval menutup Workflow Entry dan Workflow A.

## Menu Pendamping Auditor

- `Beranda`;
- `Booking Jadwal Audit`;

Pendamping Auditor menerima **Booking Jadwal Audit** segera setelah Project aktif, paralel dengan pekerjaan Entry. Setelah jadwal tersimpan, baris menampilkan action **Reschedule** (alasan wajib) dan **Selesai**. Setelah Booking selesai, baris Project yang sama berlanjut menjadi **Pendampingan Audit** pada tabel tersebut. Checklist dan temuan dapat dicatat berulang pada hari audit tanpa menutup proses; action **Selesai** menutup pendampingan dan menyerahkan hasil ke menu Temuan Audit milik Auditor. Corrective evidence dan pengiriman ulang oleh Pendamping tetap berada pada tabel Booking Jadwal Audit.

## Menu Auditor

- `Beranda`;
- `Temuan Audit`.

Auditor menggunakan **Temuan Audit** yang sama untuk review, menerima bukti perbaikan, meminta revisi, dan menyelesaikan laporan audit. Milestone 82%–100% tidak tersedia sebagai action Auditor.

## Menu Manager Operasional

- `Ringkasan Operasional`;
- `Workflow Entry`;
- `Workflow Audit`;
- `Keterlambatan`;
- `Beban Kerja`;
- `Project Bermasalah`.

Menu bersifat monitoring kecuali permission eksplisit menetapkan action tertentu.

## Menu Direktur

- `Ringkasan Eksekutif`;
- `Project Aktif`;
- `Keuangan`;
- `Kinerja Operasional`;
- `Laporan`.

Direktur memperoleh data agregat dan drill-down read-only sesuai permission.

## Menu Super Admin

- `Ringkasan Sistem`;
- `Pengguna & Role`;
- `Monitoring Pekerjaan`;
- `Master Data`;
- `Pengaturan`;
- `Audit Sistem`.

Override wajib menyimpan alasan, actor, waktu, before/after, dan metadata sumber.

## Menu Klien

Klien hanya memiliki `/dashboard` dengan:

- profil perusahaan;
- status dan progress Project;
- timeline publik;
- dokumen publik;
- Invoice dan Payment miliknya;
- Sertifikat;
- notifikasi miliknya.

## Pemetaan Task internal

| TaskType | Workspace pengguna |
|---|---|
| `DOCUMENT_UPLOAD` | Admin Perusahaan → Dokumen & Sertifikasi |
| `SIHALAL_ENTRY` | Entry → Plotting |
| `SPV_ENTRY_REVIEW` | SPV Entry → Plotting |
| `AUDIT_SCHEDULING` | Pendamping Auditor → Booking Jadwal Audit |
| `AUDIT_ASSISTANCE` | Pendamping Auditor → Booking Jadwal Audit |
| `AUDITOR_REVIEW` | Auditor → Temuan Audit |
| `GOVERNMENT_INVOICE` | Admin Perusahaan → Dokumen & Sertifikasi |
| `CERTIFICATE_UPLOAD` | Admin Perusahaan → Dokumen & Sertifikasi |
| `PAYMENT_FOLLOW_UP` | Finance → Penagihan & Pembayaran |

## Query dan badge

- Badge menu pekerjaan menghitung jumlah Project unik dalam scope pengguna yang memiliki Task berstatus `TODO` atau `IN_PROGRESS` pada menu tersebut.
- Project `COMPLETED` atau `CANCELLED` tidak masuk hitungan, walaupun memiliki Task lama yang belum ditutup.
- Monitor badge menggunakan aturan Project unik yang sama pada seluruh scope monitoring tanpa membuka hak edit.
- Badge tetap dirender ketika nilainya nol.
- Badge **Penagihan & Pembayaran** menghitung satu Lead satu kali apabila masih memiliki Invoice komersial `DRAFT`, `PUBLISHED`, atau `PARTIAL`; pasangan Invoice Klien/Mitra tidak menggandakan hitungan.
- Query selalu server-side dan eager-load relasi yang ditampilkan.
- Task `COMPLETED` tidak masuk badge dan beberapa Task belum selesai milik satu Project hanya dihitung satu kali.
- Query harus menghindari duplikasi record akibat join assignment/history.

## Authorization

Visibility bukan security boundary. Setiap action wajib memvalidasi:

- role pemilik task;
- assignee aktif;
- status task;
- status Project;
- prerequisite workflow;
- ownership untuk Klien;
- reason untuk rollback/override;
- optimistic/stale-state condition.

## Acceptance criteria

- Tidak ada menu publik internal bernama `Tasks` atau `Tugas`.
- Setiap task type dapat ditemukan pada tepat satu workspace operasional utama.
- Badge sesuai jumlah task yang benar-benar dapat ditindaklanjuti.
- User role lain tidak dapat membuka action melalui URL langsung.
- Start action bersifat atomic dan mencegah dua user mengambil task yang sama.
- Completion action menutup task dan memperbarui histori.
- Monitoring tidak mengubah record.
- Seluruh role memiliki empty state dan unauthorized state yang jelas.
