# Workflow - Entry

## Tujuan

Dokumen ini menjelaskan proses kerja Entry pada PHC System.

Entry bertanggung jawab melakukan input seluruh data Project ke sistem SIHALAL berdasarkan dokumen yang telah disiapkan oleh Admin Perusahaan.

Workflow ini dimulai setelah Admin Perusahaan menyatakan dokumen Project lengkap dan akun SIHALAL telah tersedia.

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
- database/logs.md

UI:

- ui/klien.md
- ui/tugas.md

---

# Aktor

Role utama:

- Entry

Role yang dapat melihat:

- SPV Entry
- Manager Operasional
- Direktur
- Super Admin

---

# Tujuan Bisnis

Entry bertugas:

- Memeriksa kelengkapan dokumen.
- Login ke akun SIHALAL.
- Melakukan Entry data.
- Memastikan seluruh data berhasil tersimpan.
- Mengirim hasil Entry kepada SPV untuk direview.

---

# Trigger

Workflow dimulai ketika:

Admin Perusahaan

↓

Dokumen Lengkap

↓

Entry menerima notifikasi.

---

# Workflow

Dokumen Lengkap

↓

Review Dokumen

↓

Login SIHALAL

↓

Plotting Bahan dan Menu

↓

Entry Data SIHALAL

↓

Entry Data

↓

Verifikasi

↓

Submit

↓

Menunggu Review SPV

---

# Detail Workflow

## 1. Review Dokumen

Entry memastikan dokumen yang tersedia sudah cukup untuk proses Entry.

Apabila terdapat kekurangan.

↓

Koordinasi dengan Admin Perusahaan.

Workflow belum dapat dilanjutkan.

---

## 2. Login SIHALAL

Entry menggunakan akun SIHALAL yang telah disiapkan oleh Admin Perusahaan.

Sistem PHC tidak melakukan autentikasi ke SIHALAL.

PHC hanya mencatat bahwa proses Entry dimulai.

---

## 3. Dokumen Bahan dan Menu

Setelah dokumen wajib dan akun SIHALAL lengkap, Entry menggunakan dokumen Project berkode `BAHAN` dan `MENU` sebagai sumber proses Plotting. Daftar Bahan dan Menu tidak diketik ulang satu per satu pada PHC System.

Versi aktif kedua dokumen berasal dari entitas `documents`, terhubung langsung ke Project, dan file fisiknya dikelola melalui Spatie Media Library. Entry dan SPV Entry hanya melihat file dalam scope Project yang sedang ditugaskan.

### Tabel Ringkasan Plotting

Navigation **Plotting** digunakan bersama oleh Entry dan SPV Entry. Entry melihat task input/revisi miliknya; SPV melihat task yang menunggu review. Workspace menampilkan tabel Project dengan kolom berikut secara berurutan:

1. No
2. ID Klien
3. Nama
4. Dokumen Menu
5. Dokumen Bahan
6. Approve

`No` merupakan nomor urut tampilan. ID Klien dan Nama berasal dari relasi Client. Kolom Dokumen Menu dan Dokumen Bahan menampilkan status ketersediaan versi aktif dan dapat diklik untuk melihat seluruh file pada versi tersebut. Kolom Approve menampilkan **Ya** apabila Plotting telah disetujui SPV Entry dan **Tidak** apabila belum disetujui.

Action **Kirim ke SPV Entry** hanya tersedia untuk Task Entry aktif dan divalidasi ulang di domain service. Dokumen aktif `BAHAN` dan `MENU` wajib tersedia; record manual `plotting_materials` atau `plotting_menus` bukan prasyarat submit.

Nilai Approve diturunkan dari approval SPV Entry dan Status Entry `ENTRY_COMPLETED`; nilai tersebut bukan input bebas dan tidak memerlukan enum baru.

---

## 4. Entry Data

Entry menginput data ke SIHALAL.

Contoh:

- Data perusahaan
- Data produk
- Data bahan
- Data fasilitas
- Data penyelia halal
- Data pendukung lainnya

Seluruh proses dilakukan di luar PHC System.

Karena proses ini berlangsung pada SIHALAL, PHC hanya menyediakan action konfirmasi tahap. Setelah Manual SJPH selesai, pengguna menekan **Lanjut Input Bahan & Produk** untuk berpindah ke 65%. Setelah input bahan dan produk di SIHALAL selesai, action **Kirim ke SPV Entry** berpindah ke **Pengajuan ke LPH (80%)**. Tidak ada form input ulang bahan atau produk pada PHC.

---

## 5. Verifikasi

Entry memastikan:

- Seluruh data berhasil tersimpan.
- Tidak ada kesalahan input.
- Dokumen telah terunggah ke SIHALAL (jika diperlukan).

---

## 6. Submit

Apabila proses Entry selesai.

Entry memilih:

**Selesai**

Sistem akan:

- Mengubah Status Entry menjadi **Pengajuan ke LPH** (`SUBMITTED_TO_LPH`, 80%).
- Mengirim notifikasi kepada SPV Entry.
- Menutup pekerjaan Entry.

---

# Output

Entry selesai.

↓

Menunggu Review SPV.

---

# Business Rule

Entry hanya dapat dimulai apabila:

- Project berstatus Aktif.
- Dokumen wajib lengkap.

Entry tidak dapat melakukan Approval.

Entry tidak dapat mengubah Status Project.

Entry tidak dapat mengubah hasil Review SPV.

Status Entry diperbarui oleh action tahap sesuai perkembangan nyata. Dropdown bebas yang dapat melewati milestone tidak digunakan:

- Belum Dikerjakan — 0%
- Menunggu Dokumen Klien — 10%
- Dokumen Belum Lengkap — 20%
- Pembuatan Akun SiHalal — 35%
- Penyusunan Manual SJPH — 50%
- Input Bahan dan Produk — 65%
- Pengajuan ke LPH — 80%
- Revisi Dokumen — 90%
- Entry Selesai — 100%

Angka progress tidak dapat diketik dan selalu mengikuti `07-status.md`. Entry hanya dapat mengubah Project dengan Assignment aktif. Perubahan mundur wajib memiliki alasan.

Project aktif dimulai pada **Belum Dikerjakan (0%)**. Status berubah menjadi **Menunggu Dokumen Klien (10%)** ketika PIC Admin Perusahaan pertama kali menekan **Mulai Proses** pada pekerjaan dokumen. Tahap 0% tidak dilewati otomatis hanya karena Project terbentuk.

Loop **Revisi Dokumen (90%) → Pengajuan ke LPH (80%)** adalah submit ulang resmi, bukan rollback bebas. Alasan revisi berasal dari keputusan SPV sebelumnya dan tidak wajib diminta ulang saat Entry melakukan resubmit.

---

# Validasi

Sebelum Submit.

Pastikan:

- Seluruh data telah diinput.
- Tidak ada kesalahan yang diketahui.
- Dokumen telah digunakan sesuai kebutuhan.

---

# Revisi

Apabila SPV mengembalikan pekerjaan.

Status Entry

↓

Revisi

Entry melakukan perbaikan.

↓

Submit kembali.

↓

Menunggu Review SPV.

Riwayat revisi tetap disimpan.

---

# Status Progress

Pilihan resmi adalah sembilan Status Entry dan persentase pada `07-status.md`. Alur di bawah hanya ringkasan lifecycle review, bukan nilai enum atau daftar dropdown:

Belum Mulai

↓

Proses

↓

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

Dokumen belum lengkap.

↓

Entry tidak dapat dimulai.

---

Akun SIHALAL tidak tersedia.

↓

Entry ditunda.

---

Terjadi kendala pada SIHALAL.

↓

Status tetap Proses.

Catatan kendala dapat ditambahkan pada Timeline Project.

---

# Activity Log

Catat aktivitas berikut.

- Memulai Entry.
- Submit Entry.
- Submit Ulang setelah Revisi.
- Menambahkan Catatan.
- Menyelesaikan Entry.

Referensi:

database/logs.md

---

# Notification

Dokumen Lengkap

↓

Entry menerima notifikasi.

---

Submit Entry

↓

SPV Entry menerima notifikasi.

---

Entry Direvisi

↓

Entry menerima notifikasi.

Referensi:

08-notification.md

---

# KPI

Entry dapat dimonitor berdasarkan:

- Jumlah Project dikerjakan.
- Jumlah Project selesai.
- Jumlah Revisi.
- Rata-rata waktu Entry.
- Tingkat keberhasilan Entry.

---

# Hubungan Workflow

Workflow ini menerima hasil dari:

workflow/admin.md

Workflow berikutnya:

workflow/spv-entry.md

Dokumen ini hanya menjelaskan proses Entry.
