# UI - Engine Task dan Workspace Pekerjaan

> **Amendment:** task pada dokumen ini tetap berlaku sebagai engine antrean internal, tetapi menu generik `Tasks`/`Tugas` tidak ditampilkan kepada pengguna. Presentasi navigasi dan workspace wajib mengikuti [`../15-role-workspace-navigation.md`](../15-role-workspace-navigation.md).

## Tujuan

Dokumen ini menjelaskan cara record Task internal dipresentasikan di dalam workspace pekerjaan pada PHC System.

Setiap jenis Task dipetakan ke menu bisnis milik role. Task yang selesai tidak hilang dari histori; statusnya berubah menjadi **Selesai**.

Daftar tugas dibangun secara otomatis berdasarkan:

- Assignment
- Workflow
- Status Project
- Role pengguna

Dokumen ini hanya menjelaskan antarmuka (UI) dan pengalaman pengguna (UX).

Routing dijelaskan pada:

- 06-routing.md

Hak akses dijelaskan pada:

- 03-role-permission.md

---

# Referensi

Dokumen terkait

- 03-role-permission.md
- 06-routing.md
- 07-status.md

Workflow

- workflow/admin.md
- workflow/entry.md
- workflow/spv-entry.md
- workflow/audit.md
- workflow/sertifikat.md
- workflow/pembayaran.md

UI

- ui/dashboard.md
- ui/klien.md

---

# Tujuan Workspace

Workspace pekerjaan digunakan untuk:

- melihat pekerjaan dengan status Belum, Proses, dan Selesai
- memprioritaskan pekerjaan
- membuka Project terkait
- memonitor deadline
- membantu pengguna menyelesaikan workflow

Halaman ini bukan daftar seluruh Project dan bukan halaman Create manual.

---

# Hak Akses

Workspace pekerjaan wajib tersedia sesuai tanggung jawab untuk:

- Admin Perusahaan
- Finance
- Entry
- SPV Entry
- Auditor
- Pendamping Auditor

Super Admin dan Manager Operasional dapat mengakses sesuai permission monitoring dan operasional.

Data yang ditampilkan mengikuti:

- Role
- Assignment
- Status Workflow

Pengguna melihat item kerja sesuai role, assignment, dan menu bisnis yang dibuka. Task selesai tetap tampil sebagai histori kerja.

---

# Struktur Halaman

Workspace setiap jenis pekerjaan terdiri dari:

1. Header
2. Ringkasan
3. Filter
4. Tabel pekerjaan
5. Drawer Detail

---

# Header

Menampilkan:

- Judul jenis tugas
- Jumlah Tugas Belum
- Jumlah Tugas Proses
- Jumlah Tugas Selesai

Menu pekerjaan role menampilkan badge angka berisi jumlah Task internal yang belum berstatus **Selesai**. Badge diperbarui ketika Task dibuat, mulai dikerjakan, atau diselesaikan.

---

# Pemetaan Menu Pekerjaan

Nama menu mengikuti pekerjaan pengguna. Kolom `task_type` hanya kontrak internal dan tidak menjadi nama menu generik.

Daftar default:

| Menu | `task_type` | Role Utama |
|---|---|---|
| Dokumen & Sertifikasi | `DOCUMENT_UPLOAD` | Admin Perusahaan |
| Plotting | `SIHALAL_ENTRY` | Entry |
| Plotting | `SPV_ENTRY_REVIEW` | SPV Entry |
| Booking Jadwal Audit | `AUDIT_SCHEDULING` | Pendamping Auditor |
| Booking Jadwal Audit | `AUDIT_ASSISTANCE` | Pendamping Auditor |
| Temuan Audit | `AUDITOR_REVIEW` | Auditor |
| Dokumen & Sertifikasi | `GOVERNMENT_INVOICE` | Admin Perusahaan |
| Dokumen & Sertifikasi | `CERTIFICATE_UPLOAD` | Admin Perusahaan |
| Verifikasi Pembayaran | `PAYMENT_FOLLOW_UP` | Finance |

Menu tidak dihapus ketika tidak ada tugas aktif. Apabila tidak ada data, tampilkan empty state pada menu tersebut.

Upload dokumen dan input akun SIHALAL memakai satu Task `DOCUMENT_UPLOAD`. Task `DOCUMENT_UPLOAD`, `GOVERNMENT_INVOICE`, dan `CERTIFICATE_UPLOAD` tetap menjadi histori workflow terpisah, tetapi worklist **Dokumen & Sertifikasi** menampilkan satu baris terbaru per Project tanpa tab. Tahap aktif dan action dibedakan oleh `task_type`, status, serta Permission.

Kolom **Dokumen** pada tabel utama hanya menampilkan ringkasan jumlah dokumen wajib yang sudah lengkap agar satu Project tidak menghasilkan daftar panjang. Waktu upload terakhir tidak ditampilkan pada tabel utama. Ringkasan dapat diklik untuk membuka drawer **Kelola Dokumen** dari sisi kanan. Drawer memuat tabel ringkas berisi jenis, status, versi, tombol **Lihat File**, dan tombol upload atau revisi. Drawer yang sama juga dibuka melalui action **Kelola Dokumen** pada menu titik tiga; action **Riwayat Dokumen** yang terpisah tidak ditampilkan agar fungsinya tidak ganda. Dokumen wajib yang belum tersedia ditampilkan lebih dahulu. Setiap jenis dokumen memiliki input file native tersendiri. Klik tombol upload atau revisi langsung membuka file manager perangkat tanpa modal FilePond. Jenis dokumen ditentukan otomatis dari baris yang dipilih. Setelah upload browser selesai, dokumen langsung disimpan tanpa tombol submit; progres tampil pada baris dan drawer tetap terbuka dengan data terbaru. Upload massal lintas jenis dokumen tidak ditampilkan agar fungsinya tidak ganda. Dokumen dari Formulir Publik tampil pada daftar yang sama, dan upload revisi tidak menghapus histori versi lama.

Worklist tersebut memiliki kolom **Invoice LPH / Negara** dan **Sertifikat**. Nilai kolom menunjukkan belum dimulai, menunggu tahap, siap upload, atau sudah diunggah. State siap upload dapat diklik untuk membuka form upload pada kolom; action upload yang sama tidak diulang pada menu action baris.

Khusus Sertifikat, state **Unggah Sertifikat** hanya ditampilkan setelah Task `CERTIFICATE_UPLOAD` diambil melalui **Mulai Proses** dan berstatus **Sedang Dikerjakan**. Pengunggahan tidak boleh membuat atau mengklaim Task secara otomatis.

Pada seluruh worklist operasional, Task berstatus **Belum** hanya menyediakan **Mulai Proses** dan fungsi baca seperti detail atau riwayat. Seluruh fungsi yang mengubah data wajib menunggu Task berstatus **Sedang Dikerjakan** dan mengikuti PIC serta Permission aktif.

Pada Dokumen & Sertifikasi, pengunggahan satu jenis dokumen dan unggah massal hanya dibuka melalui drawer kolom **Dokumen**. Aksi yang sama tidak diulang pada menu titik tiga.

Kolom Sertifikat tidak memakai label umum **Menunggu Tahap**. Sebelum siap upload, kolom wajib menjelaskan prasyarat aktual melalui label **Menunggu Penerbitan BPJPH**, **Menunggu Invoice Negara**, atau **Menunggu Invoice Negara Lunas**. Setelah seluruh prasyarat terpenuhi, kolom menampilkan **Belum Dimulai** sampai Task `CERTIFICATE_UPLOAD` diambil melalui **Mulai Proses**. Task yang hilang akibat data/event lama wajib diperbaiki oleh alur pembentuk Task, bukan dibuat diam-diam oleh action unggah.

---

# Ringkasan

Widget:

- Total Tugas
- Belum
- Proses
- Selesai
- Terlambat

---

# Filter

Filter yang tersedia:

- Status
- Tanggal Masuk
- ID Klien
- Penanggung Jawab

---

# Search

Pencarian berdasarkan:

- ID Klien
- Nomor Project
- Nama Perusahaan
- Nama Klien
- Jenis Layanan
- Nama Tugas
- Penanggung Jawab

---

# Task Table

Kolom wajib dan urutannya:

1. No.
2. Tanggal Masuk
3. ID Klien
4. Nomor Project
5. Nama Usaha
6. Layanan
7. PIC Role
8. Tugas
9. Status
10. Action

Kolom di atas adalah format default daftar pekerjaan pada seluruh workspace role.

`Tanggal Masuk` adalah waktu tugas memasuki antrean role atau User terkait.

Kolom **Proses** menampilkan pekerjaan spesifik di dalam menu operasional, misalnya Upload Dokumen, Input Email/Password SIHALAL, Isi Plotting, Review Plotting, Booking Jadwal Audit, Catat Temuan, Review Temuan, Verifikasi Pembayaran, Invoice Negara, atau Upload Sertifikat.

Kolom **PIC Role** menampilkan role handler yang berasal dari mapping `TaskType` dan satu PIC aktif pada Project. Ketika belum ada PIC Project untuk role tersebut, sistem menampilkan role yang berhak memulai proses. User pertama yang menekan **Mulai Proses** dikunci sebagai PIC Project + role; seluruh record Task internal aktif dan record baru untuk role yang sama mengikuti User tersebut.

Aturan Penanggung Jawab:

- Jika status **Belum**, tampilkan **Belum Ditentukan** apabila belum ada User yang menekan tombol **Kerjakan**.
- Task **Belum** hanya terlihat oleh User dengan role pemilik task serta actor monitoring yang berwenang.
- User pertama yang menekan tombol **Kerjakan** menjadi PIC aktif untuk role tersebut pada Project. Claim dilakukan atomik menggunakan transaction, row lock, dan pengecekan ulang status/assignment.
- Jika dua User mencoba mengambil task yang sama, hanya request pertama yang berhasil; request berikutnya menerima state bahwa task sudah diambil.
- Satu Project hanya boleh memiliki satu PIC aktif untuk setiap role.
- Project lain milik Client yang sama dapat mempunyai PIC berbeda.
- PIC role ditentukan saat tugas role tersebut pertama kali mulai dikerjakan, bukan ditentukan semua sejak awal Project dan bukan ditentukan ulang per Task.
- Setelah PIC Project terbentuk, hanya PIC aktif tersebut yang dapat melihat detail kerja dan menjalankan action mutation seluruh Task role yang sama. User lain dengan role sama tidak menerima pekerjaan Project tersebut pada antreannya.
- Manager Operasional dan Direktur dapat melihat read-only sesuai permission. Super Admin dapat override dengan alasan wajib.

Daftar seluruh PIC lintas role tetap dapat dilihat di detail/drawer, minimal:

- Klien
- Entry
- Admin Perusahaan
- Finance
- Auditor
- Pendamping Auditor
- SPV Entry
- Admin Perusahaan dan role terkait lain sesuai Assignment

Setiap PIC menampilkan nama dan role. Jika role belum pernah mengerjakan tugas pada Project tersebut, tampilkan status **Belum Ditentukan**.

---

# Prioritas

Menggunakan Badge:

- Low
- Medium
- High
- Critical

---

# Status

Menggunakan label Badge:

- Belum
- Proses
- Selesai

Referensi status:

07-status.md

---

# Action

Setiap tugas memiliki aksi:

- Kerjakan
- Lihat Detail

Tombol **Kerjakan**:

- muncul ketika status tugas **Belum** atau **Proses** sesuai permission;
- pada status **Belum**, menetapkan User sebagai Penanggung Jawab dan mengubah status menjadi **Proses**;
- pada status **Proses**, hanya tampil kepada PIC aktif dan membuka form kerja sesuai jenis tugas;
- tidak muncul sebagai aksi edit pada status **Selesai**; gunakan **Lihat Detail** read-only.

---

# Drawer Detail

Drawer terdiri dari:

## Informasi Tugas

- Nama Tugas
- Tanggal Masuk
- Workflow
- ID Klien
- Nomor Project
- Nama Usaha
- Layanan
- PIC Role
- Client
- Prioritas
- Penanggung Jawab tugas
- Seluruh PIC yang terlibat

---

## Instruksi

Menampilkan:

- deskripsi pekerjaan
- langkah yang harus dilakukan
- dokumen yang diperlukan

---

## Timeline

Menampilkan:

- dibuat
- mulai dikerjakan
- revisi
- selesai

---

## Activity

Audit Trail terkait tugas.

---

## Quick Action

Contoh:

Admin Perusahaan

- Upload Dokumen

Entry

- Input SIHALAL

SPV

- Approve

Finance

- Verify Payment

Audit

- Jadwalkan Audit

---

# Empty State

Tidak ada tugas pada menu ini.

Pesan:

"Belum ada tugas untuk jenis pekerjaan ini."

---

# Loading State

Gunakan Skeleton Table.

---

# Error State

Tampilkan:

- pesan kesalahan
- tombol Muat Ulang

---

# Responsive

Desktop

Table + Drawer.

Tablet

Drawer Full Width.

Mobile

Card List.

---

# UX Guideline

Urutan default:

1. Belum
2. Proses
3. Selesai
4. Tanggal Masuk terlama

Deadline yang telah lewat menggunakan indikator warna apabila tersedia.

Quick Action harus dapat dijalankan langsung dari Drawer.

Pengguna tidak perlu mencari Project secara manual.

---

# Business Rule

Tugas dibuat otomatis berdasarkan perubahan workflow dan `task_type`.

Tugas selesai apabila langkah workflow selesai.

Menyelesaikan tugas dapat membuat tugas baru untuk role berikutnya, tetapi tugas lama tetap tersimpan dan tetap tampil dengan status **Selesai**.

Tugas yang telah selesai tidak dapat diedit.

Penanggung jawab operasional ditentukan pada scope Project + role ketika User pertama mulai mengerjakan tugas. Assignment/PIC role Project dibuat dari aksi tersebut, lalu diwariskan ke seluruh Task role yang sama; Task tidak mempunyai PIC independen.

Satu Klien dapat memiliki banyak Project. Pencarian dan tabel tugas wajib menampilkan ID Klien serta `project_number`; seluruh action di-scope dengan `project_id`.

Halaman Tugas tidak menyediakan:

- Bulk Action
- Create
- Delete

Pengguna hanya menjalankan context action yang diizinkan oleh workflow, seperti Kerjakan, Submit, Approve, Revisi, Verifikasi, atau Selesai.

---

# Future Enhancement

Mendukung:

- Kanban View
- Calendar View
- Drag & Drop Priority
- Reminder
- SLA Countdown
- Estimasi Durasi
- AI Prioritization

---

# Hubungan Dokumen

Workflow

- workflow/*

Role

- 03-role-permission.md

Status

- 07-status.md

UI

- ui/dashboard.md
- ui/klien.md
