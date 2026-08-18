# UI - Dashboard

## Tujuan

Dashboard adalah halaman pertama setelah login dan menggunakan route `/dashboard`.

Dashboard memiliki tiga mode:

1. **Dashboard Progres Operasional** untuk seluruh staf internal selain Super Admin.
2. **Dashboard Administrasi Sistem** khusus Super Admin.
3. **Dashboard Klien** sebagai portal read-only khusus role Klien.

Dashboard menggunakan komponen dan API yang kompatibel dengan Filament 5, PHP 8.4.23, dan Laravel 13.8.0. Kode atau pola implementasi dari Filament, PHP, atau Laravel versi lama tidak boleh digunakan.

Referensi:

- `03-role-permission.md`
- `05-api.md`
- `06-routing.md`
- `07-status.md`
- `08-notification.md`
- `database/workflows.md`

---

# Dashboard Progres Operasional

## Pengguna

Tampilan yang sama digunakan oleh:

- Direktur
- Manager Operasional
- Marketing
- Finance
- Admin Perusahaan
- Entry
- SPV Entry
- Pendamping Auditor
- Auditor
- Admin Perusahaan

Dashboard ini menampilkan kondisi seluruh Client dan Project secara organisasi, bukan hanya Assignment pengguna. Seluruh staf internal boleh membuka detail Client dan daftar Project miliknya. Data keuangan sensitif, Nominal Mitra, Invoice Mitra, kredensial, dan catatan internal tetap mengikuti permission masing-masing.

Super Admin tidak menggunakan tampilan ini sebagai beranda.

## Header

Header mengikuti struktur visual referensi:

- Judul: **PHC Halal Progress Dashboard**
- Subjudul: **Pantau progres entry, pendampingan audit, auditor, dan penerbitan sertifikat dalam satu tampilan**
- tanggal pembaruan data terakhir
- filter periode, Jenis Pengurusan, Jenis Paket, tipe Client, PIC, dan status

Filter hanya mengubah agregat dan daftar drill-down. Filter tidak mengubah data Project.

## Kontrak Referensi Visual

Gambar **PHC Halal Progress Dashboard** yang diberikan Project Owner menjadi acuan komposisi konten untuk `/dashboard`. Acuan tersebut menetapkan hierarki informasi, urutan blok, label, dan hubungan visual antarkomponen; acuan tersebut bukan instruksi untuk menyalin spreadsheet atau AppSheet ke aplikasi.

Urutan konten Dashboard Progres Operasional wajib:

1. header ungu tua dengan judul dan subjudul;
2. KPI baris pertama: **Total Klien**, **Proses Entry**, **Menunggu Audit**, dan **Sertifikat Terbit**;
3. KPI baris kedua: **Audit 7 Hari**, **Proses Revisi**, **Perlu Follow Up**, dan **Kritis > 7 Hari**;
4. tabel **Ringkasan Tahap** di sebelah kiri dan panel **Panduan Cepat** di sebelah kanan;
5. bar chart **Distribusi Tahap Sertifikasi** di sebelah kiri dan donut chart **Kondisi Pembaruan Data** di sebelah kanan;
6. daftar prioritas sebagai kelanjutan operasional di bawah visualisasi.

Pada desktop, dua baris KPI masing-masing menggunakan empat kolom dengan lebar setara. Ringkasan Tahap lebih sempit daripada Panduan Cepat, sedangkan kedua chart menggunakan lebar setara. Pada viewport yang lebih kecil, komponen mengikuti aturan responsif pada dokumen ini tanpa mengubah urutan informasinya.

Angka `5`, `2`, `0`, `1`, dan nilai lain pada gambar hanyalah data contoh. Seluruh angka, tabel, dan chart wajib berasal dari query aplikasi sesuai scope, filter, permission, serta status resmi. Istilah `sheet Klien`, `Form AppSheet`, dan nama kolom spreadsheet pada gambar tidak digunakan di PHC System.

## Matriks Deteksi Progress Otomatis

Dashboard mendeteksi tiga pasangan status dan progress berikut untuk setiap Project. Mapping berlaku sama untuk semua role; yang berbeda hanya scope Project yang dapat dilihat dan izin untuk mengubah status.

| Status Entry | Progress Entry | Status Pendamping | Progress Pendamping | Status Auditor | Progress Auditor |
|---|:---:|---|:---:|---|:---:|
| Belum Dikerjakan | 0% | Belum Diproses | 0% | Belum Diproses | 0% |
| Menunggu Dokumen Klien | 10% | Menunggu Jadwal Audit | 15% | Pemeriksaan Dokumen | 10% |
| Dokumen Belum Lengkap | 20% | Persiapan Audit | 30% | Menunggu Audit Lapangan | 20% |
| Pembuatan Akun SiHalal | 35% | Bukti Lapangan Belum Lengkap | 40% | Audit Lapangan Selesai | 35% |
| Penyusunan Manual SJPH | 50% | Jadwal Audit Ditentukan | 55% | Ada Ketidaksesuaian | 45% |
| Input Bahan dan Produk | 65% | Audit Berlangsung | 75% | Menunggu Bukti Perbaikan | 55% |
| Pengajuan ke LPH | 80% | Audit Selesai | 90% | Perbaikan Diterima | 65% |
| Revisi Dokumen | 90% | Menunggu Perbaikan Klien | 95% | Laporan Audit Selesai | 75% |
| Entry Selesai | 100% | Pendampingan Selesai | 100% | Menunggu Sidang Fatwa | 82% |
| — | — | — | — | Sidang Fatwa Selesai | 90% |
| — | — | — | — | Menunggu Penerbitan BPJPH | 95% |
| — | — | — | — | Sertifikat Halal Terbit | 100% |

Kode enum dan sumber kebenaran mapping tetap berada pada `../07-status.md`. Dashboard tidak menghitung progress dari label UI dan tidak menerima persentase dari form, query parameter, request body, spreadsheet, atau role pengguna.

Deteksi otomatis berlaku pada:

- KPI dan Ringkasan Tahap;
- chart Distribusi Tahap Sertifikasi dan Kondisi Pembaruan Data;
- daftar prioritas serta drawer drill-down;
- detail Client internal;
- Dashboard Klien secara read-only;
- monitoring operasional Super Admin;
- laporan, export, dan cache agregat yang menggunakan progress.

Ketiga pasangan Status–Progress tetap ditampilkan walaupun pengguna tidak memiliki izin mutation. Dalam kondisi tersebut status menggunakan badge/read-only, bukan dropdown.

## KPI Baris Pertama

| KPI | Definisi |
|---|---|
| Total Klien | Jumlah Client unik pada scope filter |
| Proses Entry | Project dengan Progress Entry di atas 0% dan di bawah 100% |
| Menunggu Audit | Project pada tahap menunggu atau mempersiapkan audit |
| Sertifikat Terbit | Project dengan Status Auditor `HALAL_CERTIFICATE_ISSUED` |

## KPI Baris Kedua

| KPI | Definisi |
|---|---|
| Audit 7 Hari | Audit terjadwal dari hari ini sampai tujuh hari ke depan |
| Proses Revisi | Project yang sedang revisi Entry, perbaikan pendampingan, ketidaksesuaian, atau bukti perbaikan |
| Perlu Follow Up | Deadline mendekat/terlewati atau status sedang menunggu dokumen, jadwal, maupun bukti dari pihak lain |
| Kritis > 7 Hari | Project belum selesai dan tidak mengalami pembaruan progress lebih dari tujuh hari kalender |

Klik KPI Client membuka daftar Client; KPI Project membuka daftar Project. Tampilan Project wajib memuat **ID Klien** dan `project_number`.

## Ringkasan Tahap

Tabel ringkas menggunakan kolom:

1. Tahap
2. Jumlah
3. Keterangan

Tahap agregat:

- Belum/Proses Entry
- Menunggu/Persiapan Audit
- Audit/Revisi
- Sidang Fatwa/BPJPH
- Sertifikat Terbit

Satu Project hanya dihitung pada satu tahap, yaitu tahap terjauh yang sudah dicapai:

1. Sertifikat Terbit jika status Auditor 100%.
2. Sidang Fatwa/BPJPH jika Progress Auditor 82%–95%.
3. Audit/Revisi jika Progress Pendamping minimal 75% atau Progress Auditor 10%–75%.
4. Menunggu/Persiapan Audit jika Progress Pendamping 15%–55%.
5. Belum/Proses Entry untuk kondisi lainnya.

## Panduan Cepat

Panel **Panduan Cepat** berisi:

1. Marketing membuat dan melengkapi Lead Draft; Finance menyiapkan Invoice Aktivasi, lalu approval pembayaran pertama otomatis mengubah Lead menjadi Deal dan membentuk data lanjutan.
2. Entry hanya memperbarui Status Entry dan catatan Entry pada Project yang menjadi Assignment aktifnya; persentase mengikuti status secara otomatis.
3. Pendamping Auditor memperbarui Status Pendamping, tanggal/jadwal audit, dan catatan pada Project yang menjadi Assignment aktifnya.
4. Auditor memperbarui Status Auditor dan kebutuhan revisi pada rentang kewenangannya; Admin Perusahaan memperbarui milestone pasca-audit yang menjadi tanggung jawabnya.
5. Manajemen memantau Dashboard; data merah atau Kritis wajib segera ditindaklanjuti.

Panduan Cepat bersifat petunjuk ringkas dan tidak menyediakan action yang melewati workspace, Assignment, permission, atau prerequisite workflow.

## Visualisasi

Dashboard menampilkan:

- bar chart **Distribusi Tahap Sertifikasi**
- donut chart **Kondisi Pembaruan Data**

Kondisi pembaruan dibagi menjadi:

- **Terkini**: pembaruan terakhir maksimal tujuh hari
- **Perlu Follow Up**: deadline atau status memerlukan tindak lanjut
- **Kritis**: tidak ada pembaruan lebih dari tujuh hari dan Project belum selesai
- **Selesai**: sertifikat telah terbit atau Project telah selesai

Kategori bernilai nol boleh tidak digambar sebagai irisan donut, tetapi ringkasan tekstual dan filter drill-down tetap harus mampu menjelaskan seluruh kategori. Karena itu, contoh visual dapat hanya menampilkan legenda **Kritis** dan **Selesai** ketika kategori lain bernilai nol.

Klik batang, bagian donut, atau legenda membuka daftar Client yang sesuai. Nilai chart dan KPI harus berasal dari query agregat yang sama agar tidak berbeda.

## Daftar Prioritas

Di bawah chart ditampilkan daftar ringkas Project Kritis dan Perlu Follow Up:

- ID Klien
- Nama Client
- Tahap
- Status Entry
- Status Pendamping
- Status Auditor
- pembaruan terakhir
- PIC
- deadline
- aksi **Buka Detail**

Dashboard tidak menyediakan Bulk Action, Create, atau Delete.

---

# Deteksi Progress Otomatis dan Perubahan Status

## Lokasi

Tiga pasangan Status–Progress ditampilkan secara read-only. Perubahan dilakukan melalui action bisnis pada workspace role terkait, bukan dropdown status bebas:

- pada detail Client internal, tab **Workflow**
- pada drawer detail dari KPI/chart Dashboard
- pada detail Tugas apabila pengguna memiliki permission perubahan

Dropdown yang tidak boleh diubah oleh pengguna ditampilkan sebagai badge/read-only. Action yang tidak berizin tidak dirender. Request langsung tanpa izin diarahkan ke `/dashboard` untuk web atau diperlakukan sebagai resource tidak tersedia untuk API sesuai `05-api.md`; pengguna tidak melihat halaman 403.

## Aturan

- Pengguna menjalankan **action bisnis tahap**, bukan memilih status dari dropdown bebas atau mengetik persentase.
- Persentase bersifat read-only dan diturunkan dari mapping resmi di `07-status.md`.
- Request API tidak menerima `progress_percent`.
- Konfirmasi manual hanya tersedia melalui action yang sesuai pemilik jalur, PIC Project, permission, status saat ini, dan prasyarat tahap.
- Perubahan mundur atau penurunan progress wajib meminta catatan alasan dan konfirmasi.
- Setiap perubahan menyimpan status sebelum/sesudah, aktor, waktu, catatan, dan metadata sumber.
- Perubahan menulis `workflow_histories`, Activity Log, waktu pembaruan terakhir, dan memperbarui cache Dashboard.
- Setiap action divalidasi server terhadap PIC Project, transition map, dan prasyarat sertifikat atau workflow.

## Pemilik Perubahan

| Jalur | Pengubah Utama | Pengubah Tambahan |
|---|---|---|
| Entry | Entry yang ditugaskan | SPV Entry untuk review/koreksi |
| Pendamping | Pendamping Auditor yang ditugaskan | Tidak ada |
| Auditor | Auditor yang ditugaskan | Admin Perusahaan hanya untuk milestone pasca-audit |
| Seluruh jalur | — | Super Admin dapat override dengan alasan wajib |

Milestone pasca-audit milik Admin Perusahaan:

- Menunggu Sidang Fatwa
- Sidang Fatwa Selesai
- Menunggu Penerbitan BPJPH
- Sertifikat Halal Terbit

Role Direktur, Manager Operasional, Marketing, Finance, dan Admin Perusahaan hanya membaca ketiga status kecuali mendapat permission eksplisit tambahan.

## Tampilan Nilai

Setiap jalur menampilkan:

- label status
- persentase otomatis
- progress bar
- waktu pembaruan terakhir
- nama pengubah terakhir
- catatan terakhir
- tombol histori

---

# Dashboard Administrasi Sistem

Dashboard khusus Super Admin berfokus pada kesehatan dan administrasi sistem:

- jumlah User aktif/nonaktif
- Role dan permission
- queue, failed job, dan scheduler
- storage dan backup terakhir
- application health
- Activity Log terbaru
- versi runtime: PHP 8.4.23, Laravel 13.8.0, Filament 5.x
- shortcut User Management dan Settings

Pembaruan Dashboard Administrasi Sistem menggunakan pola berikut:

- satu snapshot awal ketika halaman dibuka;
- perubahan metric/status didorong oleh server melalui Laravel Reverb;
- browser tidak melakukan polling health endpoint secara terus-menerus;
- health collector dan heartbeat berjalan server-side;
- hasil heartbeat yang tidak berubah tidak dibroadcast ulang;
- heartbeat yang terlambat menghasilkan status **Tidak Diketahui**;
- cache Dashboard hanya diinvalidasi atau dihitung ulang apabila dependency berubah.

Monitoring tambahan mencakup HTTP latency/error, database, Redis/cache, Queue, scheduler, Reverb, storage, backup, security event, dan versi release.

Referensi:

- `../engineering/08-observability.md`
- `../engineering/10-concurrency-and-realtime.md`
- `../engineering/13-event-driven-cache-and-system-dashboard.md`

Super Admin tetap dapat membuka laporan atau halaman Client untuk melihat dashboard operasional dan melakukan override, tetapi beranda `/dashboard` miliknya bukan Dashboard Progres Operasional.

---

# Dashboard Klien

Role Klien hanya mengakses `/dashboard`. Semua informasi bersifat read-only dan dibatasi oleh `users.client_id`.

Dashboard Klien menampilkan:

- detail Client
- ID Klien, `project_number`, dan selector Project bila Client memiliki lebih dari satu Project
- status Project
- Status dan Progress Entry, Pendamping, serta Auditor
- tahap saat ini dan pembaruan terakhir
- dokumen dengan `is_client_visible = true`
- Invoice audience Client dan histori Payment
- Sertifikat
- Timeline dengan `is_client_visible = true`
- notifikasi milik User

Status publik menggunakan label yang sama, tetapi catatan internal, Assignment internal, alasan revisi internal, Nominal Mitra, dan Invoice Partner tidak ditampilkan.

Jika akun belum terhubung ke Client, tampilkan empty state aman tanpa data. Request role Klien tidak boleh menerima `client_id` atau `project_id` sebagai penentu scope.

---

# Loading, Empty, dan Error State

- Gunakan skeleton loader, bukan spinner satu halaman.
- Widget tanpa data menampilkan empty state yang menjelaskan scope filter.
- Kegagalan query menampilkan pesan ringkas dan tombol **Muat Ulang**.
- Data terakhir yang berhasil dimuat boleh ditampilkan dengan penanda bahwa pembaruan gagal.

---

# Responsive dan Aksesibilitas

- Desktop: KPI empat kolom, ringkasan dan panduan dua kolom, chart dua kolom.
- Tablet: dua kolom.
- Mobile: satu kolom dan tabel menjadi card list.
- Warna bukan satu-satunya pembeda status; selalu sertakan label dan angka.
- Chart harus memiliki legenda, tooltip, dan ringkasan tekstual.
- Dropdown dapat dioperasikan dengan keyboard dan menampilkan konfirmasi perubahan mundur.

---

# Business Rule

- Satu Client dapat memiliki banyak Project; KPI Client dan KPI Project tidak boleh disamakan.
- Dashboard dan seluruh drill-down menggunakan ID Klien sebagai identitas tampilan.
- Seluruh staf internal non–Super Admin melihat dataset progres organisasi yang sama; action tetap mengikuti permission dan Assignment.
- Dashboard tidak menampilkan action yang tidak diizinkan.
- Penyembunyian UI bukan pengganti policy, middleware, dan query scope.
- Dashboard tidak menyediakan Create, Delete, atau Bulk Action.
- Tanggal pembaruan progress berasal dari histori transisi terbaru, bukan dari perubahan profil Client.
- Query agregat harus menghindari penghitungan ganda akibat Invoice pasangan Mitra atau banyak Assignment.

---

# Future Enhancement

- saved filter
- export dashboard sesuai permission
- SLA trend
- comparison period
- dashboard builder setelah struktur utama stabil

## Pembaruan Realtime

- Dashboard mengambil snapshot awal saat halaman dibuka.
- Perubahan data material setelah commit dikirim melalui satu koneksi Laravel Reverb.
- Browser melakukan debounce 750 milidetik, mengambil satu snapshot terotorisasi, lalu meminta hanya komponen Livewire aktif yang menampilkan progres untuk merender ulang.
- Tidak ada reload halaman, polling per widget, atau polling berkala ketika WebSocket sehat.
- Saat Reverb terputus, fallback dimulai setelah 30 detik dan memakai exponential backoff maksimal lima menit; fallback berhenti ketika tab tidak aktif atau browser offline.
