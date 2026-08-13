# 01. Business

## Tujuan

Dokumen ini menjelaskan proses bisnis (Business Process) pada PHC System.

Dokumen ini hanya membahas proses bisnis tingkat tinggi dan tidak membahas implementasi teknis seperti database, API, routing, maupun UI.

---

# Referensi

Dokumen terkait:

- 00-overview.md
- 00-glossary.md
- 02-workflow.md
- 03-role-permission.md
- 07-status.md

---

# Gambaran Sistem

PHC System merupakan sistem operasional internal Prima Halal Cendekia yang digunakan untuk mengelola seluruh proses sertifikasi halal mulai dari Lead hingga Project selesai.

Seluruh aktivitas sistem berpusat pada Project.

Workflow dikontrol menggunakan status sistem sehingga setiap divisi mengetahui pekerjaan yang harus dilakukan tanpa perlu berkomunikasi secara manual.

---

# Tujuan Bisnis

PHC System dibuat untuk:

- Menyatukan seluruh data klien dalam satu sistem.
- Mengurangi penggunaan spreadsheet manual.
- Mengurangi human error.
- Mengontrol workflow antar divisi.
- Mempermudah monitoring progres Project.
- Menyediakan histori aktivitas yang lengkap.
- Mempermudah pembuatan laporan operasional.

---

# Aktor Bisnis

Sistem memiliki beberapa aktor utama.

| Aktor | Tanggung Jawab |
|--------|----------------|
| Marketing | Mencari, mencatat, dan menyiapkan Lead sampai siap ditagihkan |
| Finance | Mengelola Invoice dan Pembayaran |
| Entry | Melakukan Entry SIHALAL |
| SPV Entry | Melakukan Review Entry |
| Pendamping Auditor | Menjadwalkan dan mendampingi Audit |
| Auditor | Memvalidasi hasil Audit |
| Admin Perusahaan | Upload dokumen perusahaan, input akun SIHALAL, Upload Invoice Negara, Upload Sertifikat, dan Input Nomor Sertifikat |
| Direktur | Monitoring |
| Klien | Melihat data dan progres Project miliknya melalui Dashboard |

Detail hak akses dijelaskan pada:

03-role-permission.md

---

# Siklus Bisnis

PHC System memiliki lima fase utama.

## 1. Akuisisi

Marketing membuat Lead.

Output:

Lead

↓

Deal

Referensi:

workflow/marketing.md

---

## 2. Aktivasi

Lead Draft yang data komersialnya lengkap masuk ke worklist Invoice. Finance membuat dan menerbitkan Invoice Aktivasi; Lead baru menjadi Deal setelah pembayaran termin pertama di-approve.

Project belum dapat diproses sebelum pembayaran diverifikasi.

Output:

Project Aktif

Referensi:

workflow/finance.md

---

## 3. Operasional

Setelah Project aktif, sistem menjalankan dua workflow secara paralel.

Workflow A

- Administrasi
- Entry SIHALAL
- Review SPV

Workflow B

- Booking Audit
- Pendampingan Audit
- Review Auditor

Kedua workflow harus selesai sebelum melanjutkan ke tahap berikutnya.

Referensi:

02-workflow.md

---

## 4. Penyelesaian

Admin Perusahaan mengunggah Invoice Negara.

Finance melakukan proses pembayaran sesuai kebutuhan.

Setelah proses negara selesai:

- Upload Sertifikat
- Input Nomor Sertifikat

Referensi:

workflow/sertifikat.md

---

## 5. Penutupan

Finance menyelesaikan seluruh pembayaran.

Project diubah menjadi:

Selesai

---

# Workflow Operasional Bertahap

PHC System menggunakan dua workflow utama.

Workflow A

Admin Perusahaan

↓

Entry

↓

SPV Entry

Workflow B

Pendamping Auditor

↓

Auditor

Workflow A berjalan lebih dahulu. Setelah SPV Entry menyetujui Plotting, sistem membuka Workflow B melalui task Booking Jadwal Audit.

Tahapan berikutnya hanya dapat dimulai apabila kedua workflow telah berstatus Selesai.

---

# Model Pembayaran

Invoice dan Payment berada dalam satu modul Pembayaran.

Invoice merupakan tagihan, sedangkan Payment merupakan transaksi pembayaran terhadap tagihan tersebut. Keduanya tetap menggunakan entitas database terpisah agar histori dan rekonsiliasi terjaga.

PHC System tidak membatasi jumlah pembayaran.

Satu Project dapat memiliki:

- 1 Termin
- 2 Termin
- 3 Termin

Jumlah termin maksimal tiga sesuai skema pembayaran pada Lead/Project.

Setiap Termin menghasilkan satu Invoice.

Nominal setiap Invoice berasal dari data komersial Project dan diperiksa oleh Finance.

## Skema Klien Langsung

Client bertipe Langsung adalah Client yang menghubungi dan bekerja sama dengan PHC tanpa melalui Mitra/perantara.

Client bertipe Langsung menggunakan satu Nominal Klien dan satu Invoice untuk setiap event penagihan komersial. Seluruh proses sertifikasi tetap dikerjakan oleh staf PHC.

## Skema Klien Mitra

Client bertipe Mitra adalah Client yang masuk ke PHC melalui Mitra/perantara. Client tersebut terhubung ke satu Partner untuk kebutuhan sumber akuisisi dan hubungan komersial.

Mitra tidak mengambil alih pekerjaan sertifikasi. Seluruh proses dokumen, Entry, review SPV Entry, pendampingan, audit, administrasi BPJPH, Sertifikat, dan penutupan Project tetap dikerjakan oleh PHC.

Setiap event penagihan komersial menghasilkan:

- satu Invoice Client berdasarkan Nominal Klien
- satu Invoice Cashback Mitra berdasarkan Nominal Mitra sebagai kewajiban `PAYABLE` PHC

Kedua Invoice memiliki `project_id` dan ID Client yang sama. Pada KPI dan laporan, pasangan tersebut dihitung sebagai satu transaksi menggunakan Project sebagai transaction group.

Diskon tidak digunakan pada kedua Invoice dalam skema Mitra. Hasil bersih transaksi dihitung sebagai Nominal Client dikurangi Cashback Mitra dan `discount_total` tetap nol.

Status termin Mitra dianggap Lunas setelah Invoice Client Lunas. Invoice Mitra adalah Cashback `PAYABLE`; status pembayarannya dicatat terpisah dan tidak menahan Deal, aktivasi, atau penutupan Project.

Referensi:

database/invoices.md

database/payments.md

## Invoice LPH / Negara

Invoice LPH dan Invoice Negara adalah tagihan resmi pasca-audit yang sama. Admin Perusahaan mengelolanya sebagai baris proses pada worklist **Dokumen & Sertifikasi** dengan mengisi nomor, nominal, tanggal terbit, tenggat, catatan, dan dokumen resmi LPH/BPJPH.

Sistem membuat satu Invoice audience `GOVERNMENT`. Tagihan dibayar PHC, tidak ditagihkan kepada Client/Mitra, dan tidak memengaruhi Deal atau aktivasi. Payment serta verifikasi tetap dicatat agar menjadi prasyarat Sertifikat dan penyelesaian Project.

---

# Model Project

Satu Lead hanya dapat menghasilkan satu Client.

Satu Client dapat memiliki banyak Project sekaligus. Renewal, layanan tambahan, atau engagement baru dimulai dari Lead baru dan menghasilkan Project baru di bawah Client existing apabila identitas Klien sama.

Seluruh aktivitas sistem selalu terhubung ke Project.

Project menjadi pusat relasi seluruh modul.

Sebelum approval pembayaran aktivasi, tampilan Lead menggunakan ID Lead dan tidak menampilkan ID Klien cadangan. Setelah approval, seluruh tampilan operasional menggunakan ID Klien resmi dari Client serta nomor Project yang baru dibentuk.

Contoh:

Project

↓

Pembayaran

(Invoice + Payment)

↓

Document

↓

Timeline

↓

Notification

↓

Activity Log

---

# Prinsip Bisnis

## Workflow Driven

Seluruh proses dikontrol oleh Workflow.

---

## Project Centric

Seluruh data terhubung dengan Project.

---

## Modular

Setiap divisi bekerja pada modul masing-masing.

---

## Role Based

Hak akses ditentukan berdasarkan Role.

---

## Activity Log

Seluruh perubahan data dicatat oleh sistem.

Data histori tidak boleh dihapus.

---

## Single Source of Truth

PHC System menjadi sumber data utama.

Spreadsheet, chat, atau dokumen lain bukan merupakan sumber data resmi.

---

# Batasan Sistem

PHC System tidak melakukan Entry SIHALAL secara langsung.

PHC System tidak menerbitkan Sertifikat Halal.

PHC System tidak terhubung langsung dengan sistem BPJPH.

PHC System hanya mengelola workflow, data, dan monitoring proses internal.

---

# Diagram Proses Bisnis

Lead

↓

Deal

↓

Invoice Aktivasi

↓

Pembayaran Diverifikasi

↓

Project Aktif

↓

━━━━━━━━━━━━━━━━━━━━━━

Workflow A

Admin Perusahaan

↓

Entry

↓

SPV

━━━━━━━━━━━━━━━━━━━━━━

||

━━━━━━━━━━━━━━━━━━━━━━

Workflow B

Pendamping

↓

Auditor

━━━━━━━━━━━━━━━━━━━━━━

↓

Invoice Negara

↓

Upload Sertifikat

↓

Pelunasan

↓

Project Selesai

---

# Dokumen Selanjutnya

Dokumen ini menjadi dasar bagi:

- 02-workflow.md
- 03-role-permission.md
- 04-database.md
- 05-api.md
- 06-routing.md
