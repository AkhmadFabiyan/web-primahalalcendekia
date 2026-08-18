# Workflow - Finance

## Tujuan

Dokumen ini menjelaskan proses kerja Finance dalam PHC System.

Seluruh pengelolaan Invoice dan transaksi Payment pada workflow ini diimplementasikan dalam satu modul Payment.

Finance bertanggung jawab mengelola transaksi Invoice/Payment komersial Project, mulai dari Invoice Aktivasi, verifikasi pembayaran, Invoice Termin, Invoice Negara, hingga pelunasan Project. Invoice LPH dikelola Admin Perusahaan sebagai data Project.

Workflow ini dimulai ketika Lead Draft yang data komersialnya lengkap masuk ke worklist `/dashboard/invoices`. Deal bukan trigger awal Finance; Deal merupakan hasil otomatis setelah pembayaran termin pertama di-approve.

Finance menggunakan satu navigation **Penagihan & Pembayaran** untuk billing schedule, penerbitan, pencatatan bukti, verifikasi, atau penolakan Payment pada Termin terkait.

---

# Referensi

Dokumen terkait:

- 01-business.md
- 02-workflow.md
- 03-role-permission.md
- 07-status.md
- 08-notification.md

Database:

- database/invoices.md
- database/payments.md
- database/projects.md

UI:

- ui/invoice.md
- ui/pembayaran.md

---

# Aktor

Role utama:

- Finance

Role yang dapat melihat:

- Manager Operasional
- Direktur
- Super Admin

---

# Tujuan Bisnis

Finance bertugas:

- Memeriksa dan menerbitkan Invoice yang dibuat otomatis oleh workflow.
- Memverifikasi pembayaran.
- Mengelola pembayaran termin.
- Mengelola Invoice Negara.
- Memastikan seluruh pembayaran Project selesai.

---

# Trigger

Workflow dimulai ketika:

Lead Draft dengan data komersial lengkap

↓

Draft Invoice Aktivasi dibuat otomatis

↓

Masuk worklist Finance

↓

Finance menerima notifikasi.

---

# Workflow

Lead Draft siap ditagihkan

↓

Draft Invoice Aktivasi disiapkan pada `/dashboard/invoices`

↓

Finance memeriksa dan menerbitkan

↓

Invoice Dikirim

↓

Menunggu Pembayaran

↓

Satu aksi approval pembayaran termin pertama

↓

Lead Deal dan Project Aktif

↓

Workflow Operasional

↓

Draft Invoice Termin berikutnya disiapkan bertahap (jika diperlukan)

↓

Invoice Negara tersedia dari proses Admin Perusahaan

↓

Verifikasi Pembayaran

↓

Pelunasan

↓

Project Selesai

---

# Detail Workflow

## 1. Menyiapkan Invoice Aktivasi

Lead Draft yang data komersialnya lengkap otomatis menghasilkan Draft Invoice Aktivasi dan tampil pada worklist Invoice. Finance dapat memakai action **Atur Nominal & Skema** selama Lead dan seluruh Invoice terkait masih Draft; penyimpanannya memperbarui data komersial dan menyiapkan Draft Invoice secara otomatis bila belum ada. Finance kemudian memeriksa, menyesuaikan jatuh tempo/catatan, lalu menerbitkannya tanpa mengubah Lead menjadi Deal. UI tidak menyediakan action manual **Buat/Create Invoice**.

- Client Langsung menghasilkan satu Invoice Client.
- Client Mitra menghasilkan satu Invoice Client sebagai pembayaran masuk dan satu Invoice Mitra sebagai Cashback Mitra yang dibayar PHC.
- Kedua Invoice Mitra menggunakan satu `billing_group_id` termin yang sama.
- Status termin komersial Mitra dinyatakan Lunas ketika Invoice Client Lunas. Status pembayaran Cashback Mitra dicatat terpisah dan tidak menahan Deal.
- Status Lead tetap Draft selama Invoice Aktivasi masih Draft, Diterbitkan, Sebagian, atau masih memiliki Payment Pending.

Rule pasangan yang sama berlaku untuk Invoice Termin dan Pelunasan. Invoice Negara tidak digandakan karena merupakan dokumen eksternal resmi.

Invoice berisi:

- Penerima Invoice: Client atau Mitra
- Nominal sesuai penerima
- Termin
- Jatuh Tempo
- Catatan

Status Invoice:

Draft

↓

Diterbitkan

---

## 2. Menunggu Pembayaran

Klien melakukan pembayaran.

Status Invoice:

Belum Bayar

atau

Sebagian

---

## 3. Approval Pembayaran Termin Pertama

Finance memeriksa bukti pembayaran dan menjalankan satu aksi **Approve** pada termin pertama.

- Untuk Client Langsung, satu aksi memverifikasi satu Payment dan satu Invoice Klien.
- Untuk Client Mitra, satu aksi memverifikasi Payment Invoice Klien dan mengunci nominal Cashback Mitra pada Invoice Partner dalam `billing_group_id` yang sama.
- Tombol Approve tidak menunggu pembayaran Cashback Mitra karena cashback merupakan uang keluar PHC.
- Approval bersifat atomik untuk pelunasan Invoice Klien, penguncian Cashback Mitra, transisi Lead Deal, dan aktivasi Project.

Apabila valid.

Hasil approval:

- Payment menjadi Terverifikasi.
- Invoice atau pasangan Invoice termin pertama menjadi Lunas.
- Lead menjadi Deal.
- Project menjadi Aktif.

Workflow Admin Perusahaan dimulai.

---

## 4. Mengelola Invoice Termin

Apabila Project menggunakan lebih dari satu termin.

Aturan resmi pembentukan Invoice komersial:

- `SINGLE_PAYMENT` menghasilkan satu Invoice Client `ACTIVATION` sebesar 100% Nominal Klien dan, untuk tipe Mitra, satu Invoice Cashback sebesar 100% Nominal Mitra.
- `INSTALLMENT` membagi Nominal Klien dan Cashback Mitra secara mandiri ke `installment_count`. Sisa pembulatan selalu ditambahkan ke record terakhir masing-masing.
- Tagihan pertama selalu `ACTIVATION` (urutan 1).
- Tagihan antara, bila ada, bertipe `INSTALLMENT` dan hanya dibuat setelah billing group sebelumnya `PAID`.
- Tagihan terakhir bertipe `SETTLEMENT`; hanya dibuat setelah Sertifikat terbit dan seluruh billing group sebelumnya `PAID`.
- Finance menentukan `due_date` saat menerbitkan setiap draft; sistem tidak mengasumsikan jumlah hari jatuh tempo.
- Untuk Client Mitra, setiap termin memiliki Invoice Client `RECEIVABLE` dan Invoice Cashback Mitra `PAYABLE` dengan `billing_group_id` yang sama. Hasil bersih per termin merupakan selisih keduanya.

Sistem membuat draft Invoice berikutnya berdasarkan aturan ini. Finance memeriksa dan menerbitkannya.

Contoh:

Termin 2

Termin 3

Jumlah termin maksimal tiga dan mengikuti konfigurasi Lead/Project. `SINGLE_PAYMENT` menggunakan Termin 1 saja; `INSTALLMENT` menggunakan dua atau tiga termin. Draft termin berikutnya dibuat bertahap setelah billing group sebelumnya Lunas.

---

## 5. Memantau Invoice LPH / Negara

Setelah Workflow Operasional selesai.

Admin Perusahaan mengunggah Invoice Negara resmi dari BPJPH.

Admin Perusahaan menyimpan bukti pembayaran pada Project. Finance hanya melihat indikator statusnya di workspace Penagihan & Pembayaran; data ini tidak menjadi Invoice atau Payment komersial.

Setelah Invoice Negara diunggah, Status Project berubah menjadi:

Menunggu Sertifikat

---

## 6. Status Pembayaran Negara

Setelah Admin Perusahaan menyimpan bukti pembayaran pada Project, indikator berubah menjadi **Lunas**.

Status Project tetap Menunggu Sertifikat sampai sertifikat diunggah.

---

## 7. Pelunasan

Sistem membuat draft Invoice terakhir apabila masih terdapat sisa pembayaran. Finance memeriksa dan menerbitkannya.

Setelah seluruh Invoice wajib komersial dan Invoice Negara lunas. Data LPH pada Project dilaporkan terpisah dan tidak memblokir penyelesaian Project.

Apabila Sertifikat telah terbit, Status Project berubah menjadi:

Selesai

Apabila masih ada Invoice lain yang belum lunas setelah Sertifikat terbit, Status Project menjadi Menunggu Pelunasan.

---

# Output

Invoice dibuat.

↓

Pembayaran diverifikasi.

↓

Project aktif.

↓

Project selesai.

---

# Business Rule

Lead Draft yang lengkap wajib dapat masuk ke worklist Invoice sebelum berstatus Deal. Implementasi boleh menggunakan proyeksi worklist sebelum record Invoice tersedia, tetapi record Invoice yang diterbitkan wajib memiliki relasi bisnis yang konsisten dan tidak boleh menghasilkan Client aktif prematur.

Invoice Aktivasi wajib dibuat sebelum Workflow Operasional dimulai.

Finance tidak dapat mengubah Workflow.

Finance tidak dapat mengunggah Sertifikat.

Approval pembayaran termin pertama otomatis mengubah Lead menjadi Deal dan Project menjadi Aktif dalam satu transaksi yang idempoten.

Approval selalu membuat satu Project baru dengan `project_number` unik. Project dapat dikaitkan ke Client existing sehingga beberapa Project milik Client yang sama dapat aktif bersamaan.

---

# Validasi

Nominal lebih dari nol.

Untuk Client Mitra:

- Nominal Client dan Cashback Mitra wajib tersedia.
- Invoice Client menggunakan Nominal Client sebagai `RECEIVABLE`.
- Invoice Mitra menggunakan Nominal Mitra sebagai Cashback `PAYABLE` PHC.
- `discount_total` wajib nol pada kedua Invoice.
- Pasangan Invoice tidak boleh dihitung sebagai dua transaksi pada KPI.
- Hasil bersih transaksi adalah `Nominal Client - Cashback Mitra`.
- Cashback Mitra tidak boleh melebihi Nominal Client.
- Project Mitra aktif setelah Invoice Client termin pertama Lunas dan di-approve; pembayaran cashback tidak menjadi prasyarat.

Tanggal jatuh tempo wajib diisi.

Jenis Invoice wajib dipilih.

Project aktif wajib tersedia untuk Invoice setelah Invoice Aktivasi. Draft awal pada worklist dapat berasal dari Lead Draft yang belum Deal.

---

# Jenis Invoice

PHC System mendukung beberapa jenis Invoice.

- Invoice Aktivasi
- Invoice Termin
- Invoice Negara
- Invoice Pelunasan

Jenis baru dapat ditambahkan apabila diperlukan.

Invoice LPH tidak termasuk jenis Invoice pada modul Finance. Data tersebut mengikuti kontrak Project pada `database/projects.md`.

---

# Pembayaran

Satu Invoice dapat memiliki lebih dari satu Payment.

Pada Client Mitra, Invoice Client dan Invoice Cashback tetap terpisah untuk nominal, arah uang, bukti, dan audit. UI hanya menyediakan satu action approval utama per `billing_group_id` dan termin untuk pembayaran masuk Klien. Cashback dicatat sebagai pembayaran keluar PHC tanpa action approval termin tambahan.

Contoh.

Invoice

↓

Transfer pertama

↓

Transfer kedua

↓

Transfer ketiga

↓

Lunas

---

# Status Invoice

Draft

↓

Diterbitkan

↓

Sebagian

↓

Lunas

atau

↓

Dibatalkan

Referensi:

07-status.md

---

# Status Payment

Menunggu Verifikasi

↓

Terverifikasi

atau

↓

Ditolak

Referensi:

07-status.md

---

# Exception

Nominal tidak sesuai.

↓

Payment ditolak.

---

Invoice telah lunas.

↓

Tidak dapat menerima Payment baru.

---

Invoice dibatalkan.

↓

Tidak dapat diverifikasi.

---

Project dibatalkan.

↓

Sistem tidak menghasilkan Invoice baru.

---

Lead Draft dibatalkan.

↓

Seluruh Invoice Klien dan Invoice Mitra yang belum lunas dibatalkan dalam transaksi yang sama. Payment yang masih Menunggu Verifikasi menjadi Ditolak dengan alasan pembatalan, sedangkan histori Payment yang sudah diproses tetap dipertahankan.

---

# Activity Log

Catat aktivitas berikut.

- Memeriksa Invoice
- Mengubah Invoice
- Menerbitkan Invoice
- Membatalkan Invoice
- Verifikasi Payment
- Menolak Payment

Referensi:

database/logs.md

---

# Notification

Lead Draft siap ditagihkan

↓

Finance menerima notifikasi untuk memeriksa Draft Invoice Aktivasi yang dibuat otomatis.

---

Invoice diterbitkan

↓

Marketing menerima notifikasi.

---

Pembayaran diverifikasi

↓

Admin Perusahaan menerima notifikasi.

---

Workflow selesai

↓

Finance menerima notifikasi.

Referensi:

08-notification.md

---

# KPI

Finance dapat dimonitor berdasarkan:

- Jumlah Invoice
- Jumlah Payment
- Total Nilai Invoice
- Total Biaya LPH
- Invoice Lunas
- Invoice Jatuh Tempo
- Outstanding Payment
- Waktu Verifikasi Pembayaran

---

# Hubungan Workflow

Workflow ini menerima hasil dari:

workflow/marketing.md

Workflow ini memicu:

workflow/admin.md

Dokumen ini hanya menjelaskan proses Finance.
