# Workflow - Admin Perusahaan

## Tujuan

Dokumen ini menjelaskan proses kerja Admin Perusahaan pada PHC System.

Admin Perusahaan bertanggung jawab memastikan seluruh dokumen persyaratan Project telah lengkap sebelum proses Entry SIHALAL dimulai.

Workflow ini dimulai setelah pembayaran aktivasi diverifikasi dan Project berstatus Aktif.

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

UI:

- ui/klien.md

---

# Aktor

Role utama:

- Admin Perusahaan

Role yang dapat melihat:

- Manager Operasional
- Direktur
- Super Admin

---

# Tujuan Bisnis

Admin Perusahaan bertugas:

- Memastikan Project siap diproses.
- Mengumpulkan dokumen dari klien.
- Mengunggah dokumen ke sistem.
- Memastikan seluruh dokumen wajib tersedia.
- Menginput akun SIHALAL milik klien.
- Mengelola Invoice LPH dan bukti pembayaran PHC pada Project yang ditugaskan.
- Menyerahkan Project kepada Entry.

---

# Trigger

Workflow dimulai ketika:

Pembayaran Aktivasi

↓

Diverifikasi Finance

↓

Status Project

Aktif

↓

Admin Perusahaan menerima notifikasi.

---

# Workflow

Project Aktif

↓

Upload Dokumen Wajib

↓

Upload Dokumen Opsional

↓

Input Akun SIHALAL

↓

Validasi Kelengkapan

↓

Dokumen Lengkap

↓

Entry menerima notifikasi

↓

Workflow Admin Perusahaan selesai

---

# Dokumen Wajib

Jenis dokumen wajib berikut harus tersedia sebelum Workflow Entry dapat dimulai.

- NIB
- KTP.M — KTP Mitra
- KTP.P — KTP Penyelia
- DD
- SO
- PM
- BAHAN
- MENU
- SH.A
- SH.D
- SH.T
- SLHS

Setiap jenis dokumen wajib dapat memiliki lebih dari satu file dalam satu versi aktif apabila diperlukan.

Daftar dokumen wajib mengikuti kebijakan perusahaan dan dikonfigurasi pada master Document Type.

---

# Dokumen Opsional

Admin Perusahaan dapat menambahkan dokumen lain apabila diperlukan.

Contoh:

- Sertifikat sebelumnya
- Foto tambahan
- Surat pendukung
- Dokumen internal

---

# Akun SIHALAL

Admin Perusahaan menginput informasi akun SIHALAL.

Data yang disimpan.

- Email
- Password

Akses terhadap data ini dibatasi sesuai Role.

---

# Detail Workflow

## 1. Upload Dokumen

Admin Perusahaan mengunggah seluruh dokumen persyaratan.

Ketika pembayaran aktivasi pertama disetujui dan Project dibentuk, file yang sudah dikirim melalui Formulir Publik wajib disinkronkan otomatis ke arsip `documents` Project. Pemetaan resminya adalah:

- collection Lead `nib` menjadi Document Type `NIB`;
- collection Lead `owner_ktp` menjadi Document Type `KTP.M`;
- collection Lead `penyelia_ktp` menjadi Document Type `KTP.P`;
- collection Lead `slhs` menjadi Document Type `SLHS` apabila Klien menyatakan SLHS sudah tersedia;
- collection Lead `penyelia_photo` menjadi Document Type opsional `PHOTO.PENYELIA`.

Dokumen hasil sinkronisasi langsung dihitung sebagai dokumen yang sudah terisi. Admin Perusahaan hanya mengunggah jenis dokumen yang masih kurang.

Satu kali submit pada workspace dapat mengunggah beberapa Document Type sekaligus tanpa memilih dan menyimpan jenis dokumen satu per satu. Setiap slot Document Type dapat berisi beberapa file dan tetap disimpan sebagai satu versi tersendiri untuk jenis tersebut. Admin juga dapat mengunggah ulang satu jenis dokumen secara langsung; seluruh file pada upload ulang menjadi versi aktif baru, menyimpan `uploaded_at`, mengubah versi aktif sebelumnya menjadi `REPLACED`, dan tidak menghapus file versi sebelumnya. Seluruh file pada seluruh versi harus dapat dilihat dan diunduh dari riwayat dokumen Project.

Task yang dibentuk menggunakan satu `DOCUMENT_UPLOAD` berlabel **Upload Dokumen & Akun SIHALAL**. Task yang sama juga memuat form kredensial SIHALAL; tidak dibuat task `SIHALAL_CREDENTIAL_ENTRY` baru.

Status Modul Dokumen

↓

Proses

---

## 2. Validasi Kelengkapan

Sistem memeriksa apakah seluruh dokumen wajib tersedia.

Apabila masih ada yang kurang.

Status

↓

Proses

Apabila lengkap.

Status

↓

Lengkap

---

## 3. Input Akun SIHALAL

Admin Perusahaan memasukkan akun SIHALAL yang akan digunakan oleh Entry.

Form akun berada pada Task `DOCUMENT_UPLOAD` yang sama dengan upload dokumen di navigation **Dokumen & Sertifikasi**. Form menyimpan email akun serta password SIHALAL sesuai kontrak terenkripsi pada `database/sihalal-credentials.md`.

Workspace menampilkan ringkasan kelengkapan dokumen pada tabel utama. PIC membuka drawer **Kelola Dokumen** untuk melihat seluruh jenis dokumen persyaratan aktif dan file versi aktif; jenis yang belum tersedia memiliki action **Upload**, sedangkan jenis yang sudah tersedia memiliki action **Revisi**. Revisi selalu membuat versi baru dan seluruh versi sebelumnya tetap tersedia melalui Riwayat Dokumen.

---

## 4. Serahkan ke Entry

Apabila seluruh syarat terpenuhi.

Sistem:

- Mengubah Status Modul Dokumen menjadi Lengkap.
- Mengirim notifikasi kepada Entry.
- Membuka Workflow Entry.

## 5. Invoice LPH / Negara

Invoice LPH dan Invoice Negara adalah tagihan resmi pasca-audit yang sama. Pekerjaan tersedia sebagai baris proses pada navigation **Dokumen & Sertifikasi** setelah Project memenuhi prasyarat pasca-audit, tanpa membuka tab atau workspace terpisah.

PIC Admin Perusahaan mengisi nomor, nominal, tanggal terbit, tenggat, catatan, dan dokumen resmi LPH/BPJPH. Sistem membuat satu Invoice audience `GOVERNMENT`. Pembayaran dilakukan PHC melalui alur Finance dan tidak ditagihkan kepada Klien.

---

# Output

Dokumen lengkap.

↓

Akun SIHALAL tersedia.

↓

Entry dapat memulai pekerjaannya.

---

# Business Rule

Project harus berstatus Aktif.

Seluruh dokumen wajib harus tersedia sebelum Workflow Entry dimulai.

Admin Perusahaan tidak dapat melakukan Entry SIHALAL.

Admin Perusahaan tidak dapat melakukan Approval Entry.

Admin Perusahaan tidak dapat melakukan Audit.

Hanya PIC Admin Perusahaan aktif pada Project atau Super Admin yang dapat mengunggah Invoice LPH / Negara.

---

# Validasi

Seluruh dokumen wajib harus diunggah.

Format file harus sesuai.

Ukuran file mengikuti batas sistem.

Email SIHALAL harus valid.

Password SIHALAL wajib diisi.

---

# Exception

Project belum Aktif.

↓

Tidak dapat upload dokumen.

---

Dokumen wajib belum lengkap.

↓

Workflow tidak dapat diteruskan.

---

File gagal diunggah.

↓

Dokumen tetap berstatus belum lengkap.

---

# Status Modul

Belum Mulai

↓

Proses

↓

Lengkap

atau

↓

Revisi

↓

Proses

↓

Lengkap

Referensi:

07-status.md

---

# Activity Log

Catat aktivitas berikut.

- Upload Dokumen
- Hapus Dokumen
- Ganti Dokumen
- Input Akun SIHALAL
- Upload/ubah Invoice LPH
- Catat tanggal dan bukti pembayaran LPH
- Dokumen Lengkap

Referensi:

database/logs.md

---

# Notification

Pembayaran Aktivasi Diverifikasi

↓

Admin Perusahaan menerima notifikasi.

---

Dokumen Lengkap

↓

Entry menerima notifikasi.

Referensi:

08-notification.md

---

# KPI

Admin Perusahaan dapat dimonitor berdasarkan:

- Jumlah Project diproses
- Jumlah Dokumen diunggah
- Kelengkapan Dokumen
- Rata-rata waktu kelengkapan dokumen
- Project siap Entry

---

# Hubungan Workflow

Workflow ini menerima hasil dari:

workflow/finance.md

Workflow berikutnya:

workflow/entry.md

Dokumen ini hanya menjelaskan proses input dokumen dan akun SIHALAL oleh Admin Perusahaan.
