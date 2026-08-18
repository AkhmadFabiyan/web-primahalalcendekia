# 07. Status

## Tujuan

Dokumen ini mendefinisikan seluruh Status yang digunakan pada PHC System.

Seluruh Workflow, Database, API, UI, dan Business Rule wajib menggunakan status yang terdapat pada dokumen ini.

Dilarang membuat Status baru tanpa memperbarui dokumen ini.

---

# Referensi

Dokumen terkait:

- 00-overview.md
- 00-glossary.md
- 01-business.md
- 02-workflow.md
- 03-role-permission.md
- 04-database.md
- 05-api.md
- 06-routing.md
- 08-notification.md

---

# Prinsip Status

Status bisnis utama PHC System terdiri dari tiga jenis:

1. Status Lead
2. Status Project
3. Status Modul

Status Project merupakan status utama.

Status Modul hanya digunakan oleh masing-masing divisi.

Resource pendukung memiliki status lifecycle tersendiri untuk Invoice, Payment, Notification, User, record Dokumen, dan Tugas. Seluruhnya tetap didefinisikan pada dokumen ini.

---

# 1. Status Lead

Digunakan sebelum Project dibuat.

| Kode Enum | Label UI | Keterangan |
|----------|----------|----------------|
| `DRAFT` | Draf | Lead baru dibuat atau masih menunggu approval pembayaran termin pertama |
| `DEAL` | Menjadi Klien | Pembayaran termin pertama telah di-approve dan Lead berhasil menjadi Klien |
| `CANCELLED` | Batal | Lead dibatalkan |

Rule

Draft

↓

Deal

atau

↓

Batal

Transisi `DRAFT` ke `DEAL` tidak dapat dipilih manual. Transisi hanya terjadi otomatis setelah Finance menyetujui pembayaran Invoice Klien termin pertama secara penuh. Untuk Client Mitra, Cashback Mitra adalah kewajiban keluar PHC dan tidak menahan Deal. Lead yang sudah Deal tidak dapat kembali menjadi Draft.

---

# 2. Status Project

Merupakan status utama Project.

Status ini ditampilkan pada Dashboard.

## Daftar Status

| Kode Enum | Label UI | Keterangan |
|----------|----------|----------------|
| `WAITING_ACTIVATION` | Menunggu Aktivasi | Menunggu pembayaran pertama |
| `ACTIVE` | Aktif | Project dapat dikerjakan |
| `OPERATIONAL` | Operasional | Workflow sedang berjalan |
| `WAITING_GOVERNMENT_INVOICE` | Menunggu Invoice Negara | Menunggu proses BPJPH |
| `WAITING_CERTIFICATE` | Menunggu Sertifikat | Menunggu upload sertifikat |
| `CERTIFICATE_ISSUED` | Sertifikat Terbit | Sertifikat telah diunggah |
| `WAITING_SETTLEMENT` | Menunggu Pelunasan | Menunggu pembayaran akhir |
| `COMPLETED` | Selesai | Project selesai |
| `CANCELLED` | Dibatalkan | Project dihentikan |

---

# Perpindahan Status Project

Menunggu Aktivasi

↓

Aktif

↓

Operasional

↓

Menunggu Invoice Negara

↓

Menunggu Sertifikat

↓

Sertifikat Terbit

↓

Menunggu Pelunasan

↓

Selesai

atau

↓

Dibatalkan

---

# 3. Status Modul

Setiap divisi memiliki status sendiri.

Status Modul tidak mengubah Status Project secara langsung.

---

## Deteksi Progress Global

Mapping Status Entry, Status Pendamping, dan Status Auditor pada bagian berikut berlaku secara global untuk seluruh sistem dan seluruh role. Setiap kali status jalur tersedia atau berubah, server wajib mendeteksi persentase yang sesuai dari enum resmi tanpa input angka, tanpa rumus per-role, dan tanpa bergantung pada halaman asal perubahan.

Seluruh pengguna yang berhak melihat suatu Project melihat pasangan status dan progress yang sama sesuai scope datanya. Role hanya membatasi siapa yang dapat mengubah status; Role tidak mengubah hasil deteksi persentase. Super Admin melihatnya melalui monitoring operasional, staf internal melalui Dashboard Progres Operasional atau detail Client, dan Klien melalui Dashboard miliknya secara read-only.

Deteksi harus digunakan secara konsisten oleh Dashboard, detail Client, workspace pekerjaan, API Resource, laporan, export, notifikasi yang memuat progress, serta cache/agregat. Nilai yang disimpan sebagai cache bukan sumber kebenaran dan harus dapat dibangun ulang dari status.

---

## Modul Dokumen

| Kode Enum | Label UI | Keterangan |
|----------|----------|----------------|
| `NOT_STARTED` | Belum Mulai | Belum ada dokumen |
| `IN_PROGRESS` | Proses | Sedang upload |
| `COMPLETE` | Lengkap | Semua dokumen wajib tersedia |
| `REVISION` | Revisi | Ada dokumen yang harus diperbaiki |

---

## Status Entry dan Progress Entry

Status berubah melalui action tahap yang berwenang. Progress tidak diinput dan selalu diturunkan dari status. UI hanya menawarkan transisi berikutnya yang sah dan tidak boleh melompati milestone normal.

| Kode Enum | Label UI | Progress |
|----------|----------|:--------:|
| `ENTRY_NOT_STARTED` | Belum Dikerjakan | 0% |
| `WAITING_CLIENT_DOCUMENTS` | Menunggu Dokumen Klien | 10% |
| `DOCUMENTS_INCOMPLETE` | Dokumen Belum Lengkap | 20% |
| `CREATING_SIHALAL_ACCOUNT` | Pembuatan Akun SiHalal | 35% |
| `PREPARING_SJPH_MANUAL` | Penyusunan Manual SJPH | 50% |
| `INPUTTING_MATERIALS_PRODUCTS` | Input Bahan dan Produk | 65% |
| `SUBMITTED_TO_LPH` | Pengajuan ke LPH | 80% |
| `DOCUMENT_REVISION` | Revisi Dokumen | 90% |
| `ENTRY_COMPLETED` | Entry Selesai | 100% |

`ENTRY_COMPLETED` hanya dihasilkan setelah SPV Entry menjalankan **Approve Plotting**. Kolom Approve pada tabel Plotting bernilai **Ya** hanya pada kondisi ini; selain itu bernilai **Tidak**. Persentase tetap diturunkan otomatis dan bukan input.

Transisi resmi Entry:

- Project aktif dimulai pada `ENTRY_NOT_STARTED` (0%).
- PIC Admin menekan **Mulai Proses** dokumen: `ENTRY_NOT_STARTED` â†’ `WAITING_CLIENT_DOCUMENTS`.
- Dokumen belum lengkap: `WAITING_CLIENT_DOCUMENTS` â†’ `DOCUMENTS_INCOMPLETE`.
- Dokumen lengkap: `WAITING_CLIENT_DOCUMENTS`/`DOCUMENTS_INCOMPLETE` â†’ `CREATING_SIHALAL_ACCOUNT`.
- Akun SIHALAL tersimpan dan handover: `CREATING_SIHALAL_ACCOUNT` â†’ `PREPARING_SJPH_MANUAL`.
- Setelah Manual SJPH selesai, Entry menekan **Lanjut Input Bahan & Produk**: `PREPARING_SJPH_MANUAL` â†’ `INPUTTING_MATERIALS_PRODUCTS`. Action ini hanya mengonfirmasi perpindahan tahap pekerjaan eksternal di SIHALAL.
- Setelah input eksternal selesai, Entry menekan **Kirim ke SPV Entry**: `INPUTTING_MATERIALS_PRODUCTS` â†’ `SUBMITTED_TO_LPH`.
- SPV meminta revisi: `SUBMITTED_TO_LPH` â†’ `DOCUMENT_REVISION`.
- Entry mengirim ulang: `DOCUMENT_REVISION` â†’ `SUBMITTED_TO_LPH`; transisi ini merupakan loop revisi resmi dan tidak diperlakukan sebagai rollback bebas.
- SPV menyetujui: `SUBMITTED_TO_LPH` â†’ `ENTRY_COMPLETED`.

Upload ulang dokumen setelah tahap `PREPARING_SJPH_MANUAL` tidak boleh menurunkan Status Entry secara otomatis. Versi dokumen dan timestamp tetap dicatat tanpa mengubah checkpoint workflow yang sudah dilewati.

---

## Status Pendamping dan Progress Pendamping

Status berubah melalui action Pendamping Auditor yang ditugaskan. Progress tidak diinput dan selalu diturunkan dari status. Project aktif membuka booking secara paralel dengan Workflow Entry. Mulai dan selesai audit merupakan efek otomatis dari action pencatatan hasil/temuan, bukan tombol status bebas.

| Kode Enum | Label UI | Progress |
|----------|----------|:--------:|
| `COMPANION_NOT_PROCESSED` | Belum Diproses | 0% |
| `WAITING_AUDIT_SCHEDULE` | Menunggu Jadwal Audit | 15% |
| `AUDIT_PREPARATION` | Persiapan Audit | 30% |
| `FIELD_EVIDENCE_INCOMPLETE` | Bukti Lapangan Belum Lengkap | 40% |
| `AUDIT_SCHEDULED` | Jadwal Audit Ditentukan | 55% |
| `AUDIT_IN_PROGRESS` | Audit Berlangsung | 75% |
| `AUDIT_COMPLETED` | Audit Selesai | 90% |
| `WAITING_CLIENT_CORRECTION` | Menunggu Perbaikan Klien | 95% |
| `ASSISTANCE_COMPLETED` | Pendampingan Selesai | 100% |

Transisi resmi Pendamping:

- `COMPANION_NOT_PROCESSED` â†’ `WAITING_AUDIT_SCHEDULE` segera setelah pembayaran aktivasi pertama disetujui dan Project aktif.
- `WAITING_AUDIT_SCHEDULE` â†’ `AUDIT_PREPARATION` ketika PIC Pendamping memulai tugas booking.
- `AUDIT_PREPARATION` â†’ `FIELD_EVIDENCE_INCOMPLETE` melalui action **Bukti Belum Lengkap** dengan catatan wajib, atau langsung ke `AUDIT_SCHEDULED` apabila bukti siap.
- `FIELD_EVIDENCE_INCOMPLETE` â†’ `AUDIT_SCHEDULED` setelah kekurangan selesai dan jadwal disimpan.
- `AUDIT_SCHEDULED` â†’ `AUDIT_IN_PROGRESS` ketika PIC mulai mengerjakan task **Temuan Audit** yang dibuka setelah Booking ditandai Selesai.
- `AUDIT_IN_PROGRESS` â†’ `AUDIT_COMPLETED` otomatis setelah temuan/hasil audit berhasil disimpan.
- `AUDIT_COMPLETED` â†’ `ASSISTANCE_COMPLETED` otomatis ketika hasil memenuhi prasyarat dan dikirim ke Auditor.
- Jika Auditor meminta perbaikan: `ASSISTANCE_COMPLETED` â†’ `WAITING_CLIENT_CORRECTION` â†’ `ASSISTANCE_COMPLETED`.

Memulai task tindak lanjut revisi tidak boleh mengubah `WAITING_CLIENT_CORRECTION` kembali menjadi `AUDIT_IN_PROGRESS`.

---

## Status Auditor dan Progress Auditor

Status berubah melalui action Auditor yang ditugaskan. Empat milestone pasca-audit dilanjutkan oleh Admin Perusahaan. Progress tidak diinput dan selalu diturunkan dari status; transisi normal tidak dapat dilompati melalui dropdown bebas.

| Kode Enum | Label UI | Progress |
|----------|----------|:--------:|
| `AUDITOR_NOT_PROCESSED` | Belum Diproses | 0% |
| `DOCUMENT_REVIEW` | Pemeriksaan Dokumen | 10% |
| `WAITING_FIELD_AUDIT` | Menunggu Audit Lapangan | 20% |
| `FIELD_AUDIT_COMPLETED` | Audit Lapangan Selesai | 35% |
| `NONCONFORMITY_FOUND` | Ada Ketidaksesuaian | 45% |
| `WAITING_CORRECTIVE_EVIDENCE` | Menunggu Bukti Perbaikan | 55% |
| `CORRECTION_ACCEPTED` | Perbaikan Diterima | 65% |
| `AUDIT_REPORT_COMPLETED` | Laporan Audit Selesai | 75% |
| `WAITING_FATWA_SESSION` | Menunggu Sidang Fatwa | 82% |
| `FATWA_SESSION_COMPLETED` | Sidang Fatwa Selesai | 90% |
| `WAITING_BPJPH_ISSUANCE` | Menunggu Penerbitan BPJPH | 95% |
| `HALAL_CERTIFICATE_ISSUED` | Sertifikat Halal Terbit | 100% |

Transisi resmi Auditor:

- `AUDITOR_NOT_PROCESSED` â†’ `DOCUMENT_REVIEW` saat jadwal audit pertama ditetapkan.
- `DOCUMENT_REVIEW` â†’ `WAITING_FIELD_AUDIT` setelah jadwal audit disimpan.
- `WAITING_FIELD_AUDIT` â†’ `FIELD_AUDIT_COMPLETED` jika tidak ada ketidaksesuaian, atau ke `NONCONFORMITY_FOUND` jika ada temuan.
- Jalur tanpa revisi dapat dilanjutkan dari `FIELD_AUDIT_COMPLETED`/`NONCONFORMITY_FOUND` ke `AUDIT_REPORT_COMPLETED` setelah prasyarat laporan terpenuhi.
- Jalur revisi: `FIELD_AUDIT_COMPLETED`/`NONCONFORMITY_FOUND` â†’ `WAITING_CORRECTIVE_EVIDENCE` â†’ `CORRECTION_ACCEPTED` â†’ `AUDIT_REPORT_COMPLETED`.
- Revisi berulang dapat mengembalikan `CORRECTION_ACCEPTED` ke `WAITING_CORRECTIVE_EVIDENCE` dengan alasan wajib.
- Pasca-audit wajib berurutan: `AUDIT_REPORT_COMPLETED` â†’ `WAITING_FATWA_SESSION` â†’ `FATWA_SESSION_COMPLETED` â†’ `WAITING_BPJPH_ISSUANCE` â†’ `HALAL_CERTIFICATE_ISSUED`.

Status ketidaksesuaian merupakan cabang bersyarat, sehingga Project tanpa temuan tidak diwajibkan melewati 45%, 55%, dan 65%.

Temuan baru dikirim ke Auditor dalam status `OPEN`. Auditor dapat menyetujui laporan dan mengubah temuan `OPEN`/`RESOLVED` menjadi `ACCEPTED`, atau memilih temuan yang perlu direvisi sehingga statusnya menjadi `IN_PROGRESS`. Pendamping mengirim bukti perbaikan; penyimpanan bukti mengubah temuan menjadi `RESOLVED` dan hasil dikirim ulang ketika tidak ada revisi lain yang masih berjalan.

---

## Proses Eksternal dan Konfirmasi PIC

State machine mengunci urutan checkpoint, bukan menjalankan pekerjaan pihak luar. Proses Klien, LPH, Auditor eksternal, sidang fatwa, dan BPJPH dapat tetap berada pada status menunggu selama diperlukan.

- Status tidak berubah hanya karena waktu berlalu.
- Task PIC tetap `IN_PROGRESS` selama proses eksternal dipantau.
- Hanya PIC aktif Project untuk role terkait atau Super Admin beralasan yang dapat mengonfirmasi hasil eksternal.
- Konfirmasi dilakukan melalui action bisnis khusus, bukan dropdown status bebas.
- Setiap konfirmasi menyimpan actor, timestamp, status sebelum/sesudah, catatan, dan bukti apabila tahap mewajibkannya.
- Integrasi API/webhook di masa depan wajib memanggil transition guard yang sama.

---

## Modul Sertifikat

| Kode Enum | Label UI | Keterangan |
|----------|----------|----------------|
| `NOT_STARTED` | Belum Diproses | Belum upload |
| `WAITING_UPLOAD` | Menunggu Upload | Menunggu Admin Perusahaan |
| `ISSUED` | Terbit | Sertifikat tersedia |

---

## Modul Pembayaran

Status pembayaran Project dihitung berdasarkan Invoice wajib komersial dan Invoice Negara. Data LPH pada Project dilacak terpisah sebagai biaya PHC dan tidak mengubah status pembayaran Project.

| Kode Enum | Label UI | Keterangan |
|----------|----------|----------------|
| `NO_INVOICE` | Belum Ada Invoice | Belum membuat Invoice |
| `UNPAID` | Belum Bayar | Invoice belum dibayar |
| `PARTIAL` | Sebagian | Sebagian Invoice telah dibayar |
| `PAID` | Lunas | Seluruh Invoice telah lunas |

---

# Status Invoice

| Kode Enum | Label UI | Keterangan |
|----------|----------|----------------|
| `DRAFT` | Draf | Belum dikirim |
| `PUBLISHED` | Diterbitkan | Sudah dikirim |
| `PARTIAL` | Sebagian | Dibayar sebagian |
| `PAID` | Lunas | Sudah lunas |
| `CANCELLED` | Dibatalkan | Tidak berlaku |

Invoice LPH tidak menggunakan lifecycle status Invoice karena disimpan pada Project. Label tampilannya diturunkan menjadi **Belum Ada**, **Menunggu Pembayaran**, atau **Lunas** berdasarkan dokumen, bukti pembayaran, dan `lph_invoice_paid_at`; label ini tidak menjadi trigger status Lead maupun Project.

---

# Status Payment

| Kode Enum | Label UI | Keterangan |
|----------|----------|----------------|
| `PENDING` | Menunggu Verifikasi | Bukti pembayaran diterima |
| `VERIFIED` | Terverifikasi | Pembayaran valid |
| `REJECTED` | Ditolak | Pembayaran ditolak |

---

# Status Notification

| Kode Enum | Label UI | Keterangan |
|----------|----------|----------------|
| `UNREAD` | Belum Dibaca | Belum dibuka |
| `READ` | Sudah Dibaca | Sudah dibuka |

Status Notification merupakan nilai turunan:

- `UNREAD` jika `read_at` kosong
- `READ` jika `read_at` tersedia

Database tidak menyimpan kolom status atau `is_read` terpisah.

---

# Status User

| Kode Enum | Label UI | Keterangan |
|----------|----------|----------------|
| `ACTIVE` | Aktif | Dapat Login |
| `INACTIVE` | Nonaktif | Tidak dapat Login |

---

# Status Record Dokumen

Status ini berlaku untuk satu record/file dokumen, bukan Status Modul Dokumen.

| Kode Enum | Label UI | Keterangan |
|----------|----------|----------------|
| `UPLOADED` | Diunggah | Versi aktif telah diunggah |
| `REPLACED` | Diganti | Versi lama telah digantikan |
| `ARCHIVED` | Diarsipkan | Dokumen tidak lagi aktif |

---

# Status Temuan Audit

Status ini hanya berlaku untuk satu record `audit_findings`, bukan Status Pendamping atau Status Auditor.

| Kode Enum | Label UI | Keterangan |
|----------|----------|----------------|
| `OPEN` | Terbuka | Temuan baru dicatat dan belum ditindaklanjuti |
| `IN_PROGRESS` | Dalam Perbaikan | Tindak lanjut sedang dilakukan |
| `RESOLVED` | Selesai Diperbaiki | Pendamping menyatakan perbaikan selesai; menunggu penerimaan Auditor bila diperlukan |
| `ACCEPTED` | Diterima Auditor | Auditor menerima hasil perbaikan |

Temuan awal dibuat sebagai `OPEN`. Auditor dapat menerima temuan langsung sebagai `ACCEPTED`, atau meminta revisi sehingga `OPEN` berubah menjadi `IN_PROGRESS`. Pengiriman bukti perbaikan mengubah `IN_PROGRESS` menjadi `RESOLVED`, kemudian approval Auditor mengubahnya menjadi `ACCEPTED`. Revisi berulang dapat mengembalikan `RESOLVED` ke `IN_PROGRESS` dengan alasan wajib pada `workflow_histories`.

---

# Status Tugas

| Kode Enum | Label UI | Keterangan |
|----------|----------|----------------|
| `TODO` | Belum | Tugas siap dikerjakan |
| `IN_PROGRESS` | Proses | Pekerjaan sedang berlangsung |
| `COMPLETED` | Selesai | Tugas telah selesai |

Prioritas Tugas menggunakan `LOW`, `MEDIUM`, `HIGH`, dan `CRITICAL`.

Prioritas Notification menggunakan `LOW`, `MEDIUM`, dan `HIGH` sesuai `08-notification.md`.

---

# Trigger Perubahan Status

| Trigger | Status Baru |
|-----------|----------------|
| Lead Draft siap ditagihkan | Draft Invoice Aktivasi muncul pada worklist; Lead tetap Draft |
| Pembayaran Invoice Klien termin pertama di-approve | Lead menjadi Deal dan Project Aktif; Client Mitra sekaligus mengunci nominal Cashback Mitra |
| Workflow Dimulai | Operasional |
| Workflow A & B Selesai | Menunggu Invoice Negara |
| Invoice Negara Diunggah | Menunggu Sertifikat |
| Sertifikat Diunggah dan masih ada Invoice belum lunas | Menunggu Pelunasan |
| Sertifikat Diunggah dan semua Invoice wajib komersial serta Negara lunas | Selesai |
| Semua Invoice Lunas setelah Sertifikat Terbit | Selesai |

---

# Progress Total Workflow

Progress total Workflow bersifat read-only dan dihitung server dari tiga progress jalur. Persentase setiap jalur tetap diturunkan dari mapping enum status resmi yang sama untuk seluruh role.

Rumus:

`progress_total = (progress_entry × 30%) + (progress_pendamping × 30%) + (progress_auditor × 40%)`

Aturan:

- bobot Progress Entry adalah 30%
- bobot Progress Pendamping adalah 30%
- bobot Progress Auditor adalah 40%
- revisi yang menurunkan status jalur otomatis menghitung ulang progress total
- nilai progress tidak boleh diedit manual; API hanya menerima kode status dan catatan

Contoh: Entry 10%, Pendamping 100%, dan Auditor 75% menghasilkan `3% + 30% + 30% = 63%`. Progress Total Workflow mengukur penyelesaian tiga jalur operasional; Status Project tetap tunduk pada gate Sertifikat dan pembayaran. Perubahan status mundur wajib memiliki alasan; setiap transisi menyimpan aktor, waktu, status sebelum/sesudah, dan histori append-only.

Dashboard Klien menampilkan status dan persentase ketiga jalur, tahap saat ini, langkah selesai, dan status publik. Catatan internal, Assignment, serta alasan revisi internal tidak ditampilkan.

## Pengubah Status Jalur

| Jalur | Role yang Dapat Mengubah |
|---|---|
| Entry | Entry yang ditugaskan; SPV Entry untuk review dan koreksi |
| Pendamping | Pendamping Auditor yang ditugaskan |
| Auditor 0%–75% | Auditor yang ditugaskan |
| Auditor 82%–100% | Admin Perusahaan |
| Semua jalur | Super Admin sebagai override dengan alasan wajib |

Role lain hanya melihat kecuali permission eksplisit baru ditetapkan pada `03-role-permission.md`.

---

# Rule Workflow

Workflow A selesai

DAN

Workflow B selesai

↓

Status Project berubah menjadi

Menunggu Invoice Negara

---

# Rule Validasi

Project tidak boleh menjadi:

Sertifikat Terbit

apabila

Workflow A belum selesai.

Project tidak boleh menjadi:

Selesai

apabila

masih terdapat Invoice yang belum lunas.

Project juga tidak boleh menjadi Selesai apabila Sertifikat belum Terbit.

---

# Aturan Kode Enum dan Label

Seluruh Status wajib menggunakan Enum.

Tidak boleh menggunakan String bebas.

Database, API, query parameter, dan kode program menggunakan nilai pada kolom **Kode Enum**.

UI dan narasi bisnis menggunakan nilai pada kolom **Label UI**.

Contoh

✓

ACTIVE

COMPLETED

REJECTED

REVISION

×

aktif

Aktif

Sedang Aktif

done

selesai

---

# Referensi

Workflow

02-workflow.md

Database

04-database.md

API

05-api.md

Notification

08-notification.md
