# Workflow - SPV Entry

## Tujuan

Dokumen ini menjelaskan proses kerja Supervisor Entry (SPV Entry) pada PHC System.

SPV Entry bertanggung jawab melakukan review terhadap hasil Entry SIHALAL dan Plotting yang telah dikerjakan oleh Entry.

SPV Entry menggunakan navigation **Plotting** yang sama dengan Entry. Perbedaan record dan action ditentukan oleh Role, status workflow, serta Assignment aktif.

Workflow ini memastikan kualitas data sebelum proses Entry dinyatakan selesai.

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
- database/logs.md

UI:

- ui/klien.md
- ui/tugas.md

---

# Aktor

Role utama:

- SPV Entry

Role yang dapat melihat:

- Manager Operasional
- Direktur
- Super Admin

---

# Tujuan Bisnis

SPV Entry bertugas:

- Memeriksa hasil Entry.
- Membuka Dokumen Bahan dan Menu pada Project review yang ditugaskan.
- Memeriksa jumlah Menu dan jumlah Bahan.
- Menyetujui Plotting.
- Memastikan data sesuai dokumen.
- Memberikan catatan revisi apabila diperlukan.
- Menyetujui hasil Entry.
- Menutup Workflow Entry.

---

# Trigger

Workflow dimulai ketika:

Entry

↓

Submit

↓

Status Entry

Pengajuan ke LPH

↓

SPV Entry menerima notifikasi.

---

# Workflow

Entry Submit

↓

Review

↓

Approve

atau

↓

Revisi

↓

Entry memperbaiki

↓

Review ulang

↓

Approve

↓

Workflow Entry selesai

---

# Detail Workflow

## 1. Review

SPV Entry membuka tabel review Plotting dengan kolom:

1. No
2. ID Klien
3. Nama
4. Dokumen Menu
5. Dokumen Bahan
6. Approve

SPV dapat membuka Dokumen Menu dan Dokumen Bahan langsung dari kolom tabel untuk memeriksa file aktif pada Project. Perubahan file dilakukan melalui proses Dokumen & Sertifikasi; workspace Plotting tidak menyediakan input ulang Bahan/Menu satu per satu.

SPV membuka Project.

Memeriksa:

- Kelengkapan data.
- Kesesuaian dokumen.
- Kesesuaian hasil Entry.
- Catatan sebelumnya (jika ada).

---

## 2. Approve

Apabila hasil Entry telah sesuai.

SPV memilih:

Approve

Sistem akan:

- Menandai Plotting **Approve = Ya**.
- Mengubah Status Entry menjadi **Entry Selesai** (`ENTRY_COMPLETED`, 100%).
- Menutup Workflow Entry.
- Menyelesaikan Workflow A karena prasyarat Admin Perusahaan, Entry, dan approval SPV telah terpenuhi.
- Menutup Task `SPV_ENTRY_REVIEW` secara idempoten.
- Memperbarui Progress Project.
- Mengirim notifikasi kepada Pendamping Auditor (apabila diperlukan).

---

## 3. Revisi

Apabila terdapat kesalahan.

SPV memilih:

Revisi

SPV wajib mengisi:

- Catatan revisi.

Sistem akan:

- Memastikan Plotting tetap **Approve = Tidak**.
- Mengubah Status Entry menjadi **Revisi Dokumen** (`DOCUMENT_REVISION`, 90%).
- Mengirim notifikasi kepada Entry.
- Membuka kembali tugas Entry.

SPV Entry tidak menggunakan dropdown Status Entry bebas. Action **Approve Plotting** menghasilkan `ENTRY_COMPLETED`, sedangkan action **Revisi** menghasilkan `DOCUMENT_REVISION` dan mewajibkan alasan. Persentase tidak dapat diedit dan mengikuti `07-status.md`.

---

# Output

Apabila Approve

↓

Workflow Entry selesai.

Apabila Revisi

↓

Workflow kembali ke Entry.

---

# Business Rule

SPV memeriksa Dokumen Bahan dan Menu aktif pada Project review yang ditugaskan. SPV tidak mengubah file, kredensial SIHALAL, atau data di sistem SIHALAL eksternal melalui workspace Plotting.

SPV dapat:

- melihat Dokumen Bahan dan Menu pada Plotting;
- Approve Plotting;
- meminta Revisi.

Catatan revisi wajib diisi apabila memilih Revisi.

Approve bersifat final.

---

# Validasi

Sebelum Approve.

Pastikan:

- Data sesuai dokumen.
- Plotting Bahan dan Menu telah diperiksa.
- Tidak terdapat kesalahan yang diketahui.
- Seluruh proses Entry telah selesai.

---

# Revisi

Apabila memilih Revisi.

SPV wajib memberikan:

- Penjelasan yang jelas.
- Bagian yang harus diperbaiki.

Setiap revisi disimpan sebagai histori.

---

# Status Review

Status progress yang disimpan tetap menggunakan sembilan Status Entry pada `07-status.md`. Alur di bawah menjelaskan keputusan review SPV dan bukan daftar enum dropdown:

Review

↓

Selesai

atau

↓

Revisi

↓

Proses

↓

Review

Referensi:

07-status.md

---

# Exception

Project belum disubmit.

↓

Tidak dapat direview.

---

Project telah selesai.

↓

Tidak dapat direvisi.

---

# Activity Log

Catat aktivitas berikut.

- Membuka Review.
- Approve.
- Revisi.
- Menambahkan Catatan Revisi.

Referensi:

database/logs.md

---

# Notification

Entry Submit

↓

SPV menerima notifikasi.

---

Revisi

↓

Entry menerima notifikasi.

---

Approve

↓

Pendamping Auditor menerima notifikasi (apabila Workflow Audit belum dimulai).

Referensi:

08-notification.md

---

# KPI

SPV Entry dapat dimonitor berdasarkan:

- Jumlah Review.
- Jumlah Approve.
- Jumlah Revisi.
- Rata-rata waktu Review.
- Rasio Revisi terhadap Approve.

---

# Hubungan Workflow

Workflow ini menerima hasil dari:

workflow/entry.md

Workflow berikutnya:

workflow/audit.md

Workflow ini juga memengaruhi penyelesaian Workflow A.

Dokumen ini hanya menjelaskan proses review oleh SPV Entry.
