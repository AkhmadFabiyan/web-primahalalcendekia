# Workflow - Pendamping Auditor

## Tujuan

Dokumen ini menjelaskan proses kerja Pendamping Auditor pada PHC System.

Pendamping Auditor bertanggung jawab mengoordinasikan proses audit halal, mulai dari penjadwalan audit, penunjukan auditor, pencatatan hasil audit, hingga penyelesaian temuan.

Workflow ini merupakan bagian dari Workflow B dan dibuka bersamaan dengan Workflow Entry segera setelah pembayaran aktivasi pertama disetujui dan Project aktif.

---

# Referensi

Dokumen terkait:

- 01-business.md
- 02-workflow.md
- 03-role-permission.md
- 07-status.md
- 08-notification.md

Database:

- database/projects.md
- database/documents.md
- database/audits.md
- database/logs.md

UI:

- ui/klien.md
- ui/tugas.md

---

# Aktor

Role utama:

- Pendamping Auditor

Role lain yang terlibat:

- Auditor

Role yang dapat melihat:

- Manager Operasional
- Direktur
- Super Admin

---

# Tujuan Bisnis

Pendamping Auditor bertugas:

- Menjadwalkan audit.
- Menentukan auditor.
- Mengelola pelaksanaan audit.
- Mencatat temuan audit.
- Mengunggah dokumen audit.
- Menutup proses audit.
- Mengonfirmasi perkembangan nyata melalui tombol action tahap yang memperbarui Status Pendamping secara otomatis.

---

# Trigger

Workflow dimulai ketika pembayaran aktivasi pertama disetujui Finance dan Project aktif. Event aktivasi membuat task `AUDIT_SCHEDULING` secara idempoten bersamaan dengan task dokumen Workflow Entry. Karena itu Booking Jadwal Audit berjalan paralel dengan Dokumen, Akun SIHALAL, Plotting, dan Review SPV Entry.

---

# Workflow

Navigation operasional Audit dibagi menjadi **Booking Jadwal Audit** untuk rangkaian berkelanjutan penjadwalan, pendampingan, checklist, pencatatan temuan, dan bukti perbaikan; serta **Temuan Audit** khusus review, revisi, dan approval Auditor. Tabel Booking hanya menampilkan satu baris terkini per Project: setelah Booking selesai, baris berlanjut sebagai Pendampingan Audit tanpa menampilkan task Booking lama sebagai baris kedua.

Pembayaran Aktivasi Disetujui dan Project Aktif

↓

Penjadwalan Audit

↓

Penunjukan Auditor

↓

Audit Lapangan

↓

Input Temuan

↓

Upload Lampiran

↓

Review Auditor

↓

Approve

↓

Workflow Audit selesai

---

# Detail Workflow

## 1. Penjadwalan Audit

Pendamping Auditor menentukan:

- Tanggal audit.
- Lokasi audit.
- Catatan.

Sistem menyimpan jadwal audit pada `audit_schedules`. Jadwal diinput sebagai tanggal tanpa jam; temuan dapat dicatat sejak tanggal audit yang sama tanpa menunggu waktu tertentu. Booking pertama tidak meminta alasan perubahan dan histori awal menyimpan `reason = null`. Setelah jadwal pertama tersedia, setiap reschedule tersimpan pada `audit_schedule_histories` dengan alasan perubahan wajib.

Setelah jadwal pertama tersimpan, action pada Booking Jadwal Audit berubah menjadi **Reschedule** dan **Selesai**. Reschedule hanya tersedia sebelum audit dimulai, wajib alasan, membuat jadwal aktif baru, dan mempertahankan jadwal sebelumnya sebagai histori. Menyimpan jadwal belum menyelesaikan task Booking. Action **Selesai** menutup task Booking dan melanjutkan baris yang sama secara tampilan menjadi `AUDIT_ASSISTANCE` pada tabel **Booking Jadwal Audit**. Pada tahap Pendampingan Audit, checklist dan satu atau beberapa temuan dapat disimpan tanpa menutup proses. Action **Selesai** memvalidasi checklist, menutup pendampingan, dan baru mengirim hasil ke menu **Temuan Audit** untuk review Auditor.

Status Pendamping yang dihasilkan oleh tombol action tahap menggunakan mapping berikut:

- Belum Diproses — 0%
- Menunggu Jadwal Audit — 15%
- Persiapan Audit — 30%
- Bukti Lapangan Belum Lengkap — 40%
- Jadwal Audit Ditentukan — 55%
- Audit Berlangsung — 75%
- Audit Selesai — 90%
- Menunggu Perbaikan Klien — 95%
- Pendampingan Selesai — 100%

Pada **Persiapan Audit (30%)**, PIC dapat memilih action **Bukti Belum Lengkap** dengan catatan wajib sehingga status menjadi 40%. Action **Atur Jadwal** tersedia pada 30% atau 40%; penyimpanan jadwal yang valid mengubah status menjadi 55%. Proses menunggu konfirmasi LPH/Auditor tidak berubah otomatis karena waktu.

---

## 2. Penunjukan Auditor

Pendamping Auditor memilih auditor yang akan melakukan pemeriksaan.

Setiap Project memiliki maksimal satu PIC Auditor aktif. Penggantian Auditor dilakukan melalui reassignment Project + role dan mempertahankan histori Assignment.

---

## 3. Audit

Audit dilakukan oleh Auditor sesuai jadwal.

PHC System mencatat:

- Tanggal audit.
- Status pelaksanaan.
- Catatan.

Dokumen hasil audit dapat diunggah setelah audit selesai.

---

## 4. Temuan Audit

Pendamping Auditor mencatat hasil audit.

Contoh:

- Ketidaksesuaian dokumen.
- Ketidaksesuaian proses produksi.
- Kekurangan fasilitas.
- Temuan lainnya.

Setiap temuan dicatat pada `audit_findings` dengan status penyelesaian dan tindak lanjut.

---

## 5. Upload Lampiran

Dokumen pendukung dapat diunggah sebagai `documents` kategori `AUDIT_EVIDENCE`; bukti yang terkait temuan menggunakan `audit_finding_id`.

Contoh:

- Foto audit.
- Berita acara.
- Form audit.
- Dokumen tambahan.

---

## 6. Review Auditor

Auditor memeriksa hasil audit.

Auditor wajib mengisi:

- Nama Auditor
- Asal LPH

Asal LPH dipilih dari daftar resmi:

- Brawijaya
- Hidayatullah
- Mujahidin
- ESQ
- Baslan
- Walisongo
- Janeeta
- Almahyra

Pilihan:

- Approve
- Revisi

Auditor memperbarui Status Auditor menggunakan mapping berikut:

- Belum Diproses — 0%
- Pemeriksaan Dokumen — 10%
- Menunggu Audit Lapangan — 20%
- Audit Lapangan Selesai — 35%
- Ada Ketidaksesuaian — 45%
- Menunggu Bukti Perbaikan — 55%
- Perbaikan Diterima — 65%
- Laporan Audit Selesai — 75%
- Menunggu Sidang Fatwa — 82%
- Sidang Fatwa Selesai — 90%
- Menunggu Penerbitan BPJPH — 95%
- Sertifikat Halal Terbit — 100%

Auditor yang ditugaskan mengubah status sampai **Laporan Audit Selesai**. Milestone mulai **Menunggu Sidang Fatwa** sampai **Sertifikat Halal Terbit** diubah oleh Admin Perusahaan.

Tahap ketidaksesuaian 45%–65% merupakan cabang bersyarat. Audit tanpa temuan dapat bergerak dari **Audit Lapangan Selesai (35%)** ke **Laporan Audit Selesai (75%)** setelah seluruh prasyarat terpenuhi. Audit dengan revisi mengikuti 45% → 55% → 65% → 75%, dan revisi berulang dapat kembali dari 65% ke 55% dengan alasan.

Sidang fatwa dan penerbitan BPJPH adalah proses eksternal. Task Admin Perusahaan tetap aktif pada status menunggu; perpindahan 82% → 90% → 95% hanya terjadi setelah PIC mengonfirmasi milestone, sedangkan 100% hanya terjadi saat file sertifikat benar-benar diunggah.

---

## 7. Approve

Apabila audit selesai.

Sistem akan:

- Memvalidasi bahwa Pendamping telah memilih **Pendampingan Selesai**.
- Memvalidasi Nama Auditor dan Asal LPH telah diisi.
- Menyimpan Status Auditor **Laporan Audit Selesai** yang dipilih Auditor saat Approve.
- Menutup Workflow Audit.
- Mengevaluasi apakah Workflow B telah selesai.
- Mengecek apakah Workflow A juga telah selesai.

Apabila Workflow A dan Workflow B telah selesai.

↓

Project masuk ke tahap:

**Invoice Negara**

Seluruh status berubah melalui action tahap oleh role pemilik jalur. Persentase tidak dapat diketik dan selalu mengikuti `07-status.md`. Transisi normal tidak dapat melompati tahap; perubahan mundur meminta alasan dan seluruh transisi dicatat pada histori.

---

# Output

Audit selesai.

↓

Workflow B selesai.

↓

Menunggu sinkronisasi dengan Workflow A.

---

# Business Rule

Audit hanya dapat dilakukan pada Project Aktif.

Pendamping Auditor tidak dapat mengubah hasil Entry.

Auditor hanya dapat:

- Approve
- Revisi
- Mengisi Nama Auditor
- Memilih Asal LPH

Workflow Audit dibuka bersama Workflow Entry setelah Project aktif. Tahap pasca-audit tetap menunggu Workflow Entry dan Workflow Audit sama-sama selesai.

Project tidak dapat menuju tahap berikutnya apabila Workflow Audit belum selesai.

---

# Validasi

Sebelum Approve.

Pastikan:

- Jadwal audit aktif tersedia.
- Semua checklist wajib pada `audit_checklist_items` telah selesai.
- Tidak ada temuan berstatus `IN_PROGRESS`; temuan awal boleh berstatus `OPEN` ketika pertama kali dikirim agar Auditor menentukan approve atau revisi.
- Dokumen pendukung telah tersedia apabila diperlukan oleh temuan.

---

# Revisi

Apabila Auditor memilih Revisi.

Status Pendamping atau Status Auditor sesuai pemilik perbaikan

↓

Revisi

Pendamping Auditor melakukan perbaikan.

↓

Submit ulang.

↓

Review kembali.

---

# Status Progress

Pilihan resmi adalah Status Pendamping dan Status Auditor beserta persentase pada `07-status.md`. Alur di bawah hanya ringkasan lifecycle audit/review, bukan nilai enum atau daftar dropdown:

Belum Dijadwalkan

↓

Terjadwal

↓

Audit Berjalan

↓

Review

↓

Selesai

atau

↓

Revisi

↓

Audit Berjalan

↓

Review

Referensi:

07-status.md

---

# Exception

Auditor belum ditentukan.

↓

Audit tidak dapat dimulai.

---

Audit dibatalkan.

↓

Status kembali ke Proses.

---

Project dibatalkan.

↓

Workflow Audit dihentikan.

---

# Activity Log

Catat aktivitas berikut.

- Membuat jadwal audit.
- Mengubah jadwal.
- Menunjuk Auditor.
- Memulai Audit.
- Menambah Temuan.
- Upload Lampiran.
- Submit Audit.
- Approve.
- Revisi.

Referensi:

database/logs.md

---

# Notification

Project Aktif setelah pembayaran aktivasi pertama disetujui

↓

Pendamping Auditor menerima task dan notifikasi booking audit.

---

Audit Dijadwalkan

↓

Auditor menerima notifikasi.

---

Submit Audit

↓

Auditor menerima notifikasi.

---

Audit Direvisi

↓

Pendamping Auditor menerima notifikasi.

---

Audit Disetujui

↓

Manager Operasional menerima notifikasi.

Referensi:

08-notification.md

---

# KPI

Pendamping Auditor dapat dimonitor berdasarkan:

- Jumlah Audit.
- Audit selesai.
- Audit tertunda.
- Jumlah Revisi.
- Rata-rata waktu Audit.
- Temuan per Project.

Auditor dapat dimonitor berdasarkan:

- Jumlah Audit.
- Jumlah Review.
- Jumlah Approve.
- Jumlah Revisi.
- Rata-rata waktu Review.

---

# Hubungan Workflow

Workflow ini dimulai setelah:

workflow/finance.md

Workflow ini dibuka setelah workflow berikut selesai:

workflow/entry.md

workflow/spv-entry.md

Sebelum proses berlanjut ke:

workflow/sertifikat.md

Dokumen ini hanya menjelaskan proses Audit.
