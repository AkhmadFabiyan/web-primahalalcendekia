# 02. Workflow

## Tujuan

Dokumen ini menjelaskan alur kerja (workflow) PHC System dari awal hingga akhir.

> **Amendment operasional:** urutan task mengikuti DR-003 pada `17-decision-register.md`. Approval pembayaran aktivasi pertama membuat Project aktif sekaligus membuka Workflow A dan pekerjaan awal Workflow B (`AUDIT_SCHEDULING`). Entry/Plotting dan Booking Jadwal Audit berjalan paralel sejak aktivasi Project. Invoice LPH tetap dapat berjalan paralel karena bukan prasyarat workflow komersial/operasional.

Dokumen ini hanya menjelaskan hubungan antar proses.

Detail setiap proses dijelaskan pada folder `/workflow`.

---

# Referensi

Dokumen terkait:

- 00-overview.md
- 00-glossary.md
- 01-business.md
- 03-role-permission.md
- 07-status.md

Workflow Detail:

- workflow/marketing.md
- workflow/finance.md
- workflow/admin.md
- workflow/entry.md
- workflow/spv-entry.md
- workflow/audit.md
- workflow/sertifikat.md
- workflow/pembayaran.md

---

# Gambaran Workflow

Seluruh aktivitas sistem selalu berpusat pada satu Project.

Setiap Project akan melewati beberapa fase hingga selesai.

Lead Draft

↓

Invoice Aktivasi

↓

Approval Pembayaran Pertama

↓

Lead Deal, ID Klien, dan Project Aktif

↓

Workflow Operasional Bertahap

Invoice LPH / Negara

↓

Upload Sertifikat

↓

Pelunasan

↓

Project Selesai

---

# Tracker Progress Operasional

Selama workflow operasional bertahap dan tahap pasca-audit, perkembangan satu Project dipantau melalui tiga tracker:

- Status Entry dan Progress Entry
- Status Pendamping dan Progress Pendamping
- Status Auditor dan Progress Auditor

Status berubah melalui action tahap oleh PIC Project pada role yang berwenang. Action hanya dapat menjalankan transisi yang tercantum pada transition map `07-status.md`; dropdown bebas dan lompatan milestone ditolak oleh server. Proses yang berlangsung di luar aplikasi tetap berada pada checkpoint menunggu sampai PIC mengonfirmasi hasilnya. Persentase tidak diinput dan dideteksi otomatis oleh server dari mapping `07-status.md`. Mapping dan hasil deteksinya bersifat global, bukan per-role: semua pengguna yang dapat melihat Project memperoleh pasangan Status–Progress yang sama sesuai scope datanya. Ketiga tracker ditampilkan pada Dashboard Progres Operasional untuk seluruh staf internal selain Super Admin, pada monitoring operasional Super Admin, serta secara read-only pada Dashboard Klien.

Tracker tidak mengganti Status Project. Status Project tetap merupakan agregat bisnis, sedangkan tracker menunjukkan posisi pekerjaan masing-masing jalur.

---

# Workflow Level 1

Tahapan utama sistem terdiri dari delapan proses.

## 1. Lead

Role:

Marketing

Output:

Lead

Referensi:

workflow/marketing.md

---

## 2. Aktivasi

Role:

Finance

Output:

Project Aktif

Referensi:

workflow/finance.md

---

## 3. Workflow A

Role:

Admin Perusahaan

↓

Entry

↓

SPV Entry

Output:

Workflow A Selesai

Referensi:

workflow/admin.md

workflow/entry.md

workflow/spv-entry.md

---

## 4. Workflow B

Role:

Pendamping Auditor

↓

Auditor

Output:

Workflow B Selesai

Referensi:

workflow/audit.md

---

## 5. Sinkronisasi Workflow

Tahap selanjutnya hanya dapat dimulai apabila:

Workflow A = Selesai

DAN

Workflow B = Selesai

Apabila salah satu workflow masih berjalan, Project tetap berada pada status "Operasional".

---

## 6. Invoice LPH / Negara

Role:

Admin Perusahaan

Output:

Satu Invoice resmi LPH/BPJPH audience `GOVERNMENT`, dibayar PHC dan tidak ditagihkan kepada Klien

Referensi:

workflow/sertifikat.md

---

## 7. Upload Sertifikat

Role:

Admin Perusahaan

Output:

Nomor Sertifikat

File Sertifikat

Referensi:

workflow/sertifikat.md

---

## 8. Pelunasan

Role:

Finance

Output:

Project Selesai

Referensi:

workflow/pembayaran.md

---

# Diagram Workflow

Lead

↓

Deal

↓

Invoice Aktivasi

↓

Pembayaran Diverifikasi

↓

━━━━━━━━━━━━━━━━━━━

Project Aktif

━━━━━━━━━━━━━━━━━━━

↓

┌─────────────────────┐

│                     │

▼                     ▼

Workflow A        Workflow B

│                     │

▼                     ▼

Admin Perusahaan              Pendamping

↓

Entry              Auditor

↓

SPV

│                     │

└──────────┬──────────┘

↓

Invoice Negara

↓

Upload Sertifikat

↓

Pelunasan

↓

Project Selesai

---

# Workflow Operasional Bertahap

Approval pembayaran aktivasi pertama membuka Workflow A dan Workflow B secara bersamaan. Sistem membuat task `DOCUMENT_UPLOAD` dan `AUDIT_SCHEDULING` secara idempoten ketika Project aktif. Approval Plotting oleh SPV Entry menutup Workflow A, tetapi bukan pemicu pembukaan Booking Jadwal Audit.

Pada Workflow B, penyimpanan jadwal belum menutup task Booking. PIC Pendamping menekan **Selesai** setelah jadwal dikonfirmasi; action ini menutup `AUDIT_SCHEDULING` dan melanjutkan baris Project yang sama sebagai `AUDIT_ASSISTANCE` pada tabel Booking Jadwal Audit. Setelah hari audit tiba, PIC dapat mengisi checklist dan satu atau beberapa temuan. Penyimpanan data tidak menutup proses; action **Selesai** pada tahap Pendampingan Audit memvalidasi seluruh prasyarat, menandai audit lapangan selesai, lalu menyerahkan hasil ke menu Temuan Audit khusus Auditor. Reschedule hanya dapat dilakukan sebelum audit dimulai dan wajib menyimpan alasan serta snapshot jadwal sebelumnya.

Sistem tidak boleh mengizinkan proses pasca-audit berjalan apabila workflow yang menjadi prasyarat belum selesai.

Rule:

IF

Workflow A = Done

AND

Workflow B = Done

THEN

Enable Tahap Selanjutnya

ELSE

Lock Tahap Berikutnya

---

# Perpindahan Antar Role

Marketing

↓

Finance

↓

Admin Perusahaan

↓

Entry

↓

SPV Entry

↓

(Admin Perusahaan menunggu Workflow B)

↓

Pendamping Auditor

↓

Auditor

↓

Admin Perusahaan

↓

Finance

↓

Project Close

---

# Workflow Tidak Dapat Mundur

Project tidak dapat kembali ke tahap sebelumnya.

Yang dapat kembali hanyalah modul.

Contoh:

Workflow A

Entry

↓

SPV

↓

Revisi

↓

Entry

Project tetap berada pada fase Operasional.

---

# Workflow Revisi

Revisi hanya terjadi di dalam modul masing-masing.

Contoh:

Entry

↓

SPV

↓

Revisi

↓

Entry

atau

Pendamping

↓

Auditor

↓

Revisi

↓

Pendamping

Workflow utama tidak berubah.

---

# Trigger Workflow

Setiap perpindahan workflow dipicu oleh Action.

Contoh:

Lead Draft siap ditagihkan

↓

Generate Draft Invoice Aktivasi

↓

Finance menerbitkan Invoice

↓

Pembayaran termin pertama dicatat

↓

Satu aksi approval pembayaran

↓

Generate ID Klien, Lead Deal, dan Project Aktif

↓

Enable Workflow A

↓

Enable Workflow B

↓

Workflow Done

↓

Enable Sertifikat

---

# Status Workflow

Workflow menggunakan Status Modul.

Referensi:

07-status.md

---

# Hak Akses

Setiap workflow hanya dapat dijalankan oleh Role yang memiliki izin.

Referensi:

03-role-permission.md

---

# Activity Log

Setiap perubahan workflow wajib menghasilkan Activity Log.

Contoh:

Marketing membuat Lead

↓

Finance memeriksa dan menerbitkan Invoice

↓

Entry menyelesaikan SIHALAL

↓

SPV melakukan Approve

↓

Auditor melakukan Review

↓

Admin Perusahaan mengunggah Sertifikat

Referensi:

database/logs.md

---

# Notifikasi

Perubahan workflow dapat menghasilkan Notifikasi.

Contoh:

Lead Draft siap ditagihkan

↓

Notifikasi Invoice Aktivasi ke Finance

Invoice Dibayar

↓

Notifikasi ke Admin Perusahaan

Entry Selesai

↓

Notifikasi ke SPV

Audit Selesai

↓

Notifikasi ke Admin Perusahaan

Referensi:

08-notification.md

---

# Dokumen Selanjutnya

Workflow ini menjadi dasar bagi:

- 03-role-permission.md
- 04-database.md
- 05-api.md
- 06-routing.md
