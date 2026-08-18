# 09. UI / UX

## Tujuan

Dokumen ini mendefinisikan prinsip User Interface (UI) dan User Experience (UX) pada PHC System.

Tujuannya adalah memastikan seluruh halaman memiliki tampilan, perilaku, dan pola interaksi yang konsisten.

Format tanggal tampilan wajib menggunakan nama hari, tanggal, nama bulan, dan tahun dalam locale Indonesia: **Rabu, 12 Agustus 2026**. Jika konteks membutuhkan waktu, jam ditambahkan setelah tanggal: **Rabu, 12 Agustus 2026 14:30**. Format penyimpanan database dan payload API tetap mengikuti kontraknya dan tidak diubah oleh aturan tampilan ini.

Seluruh teks yang terlihat pengguna wajib memakai bahasa Indonesia yang natural dan berorientasi tindakan. Kode enum, event, nama atribut, dan istilah teknis internal diterjemahkan hanya pada lapisan tampilan; nilai database, payload API, field, dan workflow tidak berubah. Gunakan kata kerja seperti **Unggah**, **Unduh**, **Salin**, **Setujui**, dan **Ubah Jadwal**, serta label **Penanggung Jawab** alih-alih istilah teknis campuran bahasa.

Dokumen ini tidak menjelaskan desain setiap halaman secara detail.

Spesifikasi masing-masing halaman terdapat pada folder `/ui`.

---

# Referensi

Dokumen terkait:

- 02-workflow.md
- 03-role-permission.md
- 06-routing.md
- 07-status.md
- 10-design-system.md

Detail Halaman:

- ui/dashboard.md
- ui/leads.md
- ui/klien.md
- ui/invoice.md
- ui/pembayaran.md
- ui/tugas.md
- ui/laporan.md
- ui/settings.md

---

# Filosofi UI

PHC System merupakan aplikasi operasional.

Prioritas utama adalah:

- Cepat digunakan
- Mudah dipahami
- Sedikit klik
- Konsisten
- Fokus pada pekerjaan

Visual menarik bukan tujuan utama.

Efisiensi operasional lebih diutamakan.


---

# Prinsip UX

Seluruh halaman mengikuti prinsip berikut.

## Simple

Informasi penting langsung terlihat.

---

## Consistent

Komponen yang sama memiliki perilaku yang sama.

---

## Efficient

Semua pekerjaan dapat diselesaikan dengan klik seminimal mungkin.

---

## Predictable

User dapat menebak lokasi tombol dan informasi.

---

## Responsive

Aplikasi dapat digunakan pada Desktop maupun Tablet.

Desktop merupakan prioritas utama.

---

# Layout Aplikasi

Layout utama terdiri dari:

Header

↓

Sidebar

↓

Content

↓

Footer (opsional)

---

# Header

Header berisi:

- Logo
- Judul Halaman
- Global Search
- Notification
- Profile Menu

Header selalu terlihat saat berpindah halaman.

---

# Sidebar

Sidebar digunakan sebagai navigasi utama.

Menu yang tampil mengikuti Role User.

Navigation sidebar menggunakan urutan resmi berikut dan setiap menu hanya dirender bila Role/Permission mengizinkan:

- Dasbor
- Klien
- Project

1. **Operasional**
   - Calon Klien
   - Penagihan & Pembayaran
   - Dokumen & Sertifikasi
   - Persiapan Data SIHALAL
   - Penjadwalan Audit
   - Temuan Audit
2. **Pemantauan**
   - Laporan
   - Laporan Masalah
3. **Pengguna & Hak Akses**
   - Pengguna
   - Peran
4. **Pengelolaan File**
   - Kelola File
   - Penyimpanan File
5. **Manajemen Sistem**
   - Riwayat Aktivitas
   - Cadangan Data
6. **Pengaturan**
   - Pengaturan Notifikasi
   - Preferensi Sistem
   - Pengaturan Sistem

Dasbor, Client, dan Project tidak berada di dalam navigation group. Urutan tidak mengubah authorization; menu yang tidak diizinkan tetap tidak dirender.

Email akun dan password SIHALAL, Invoice LPH/Negara, dan Sertifikat berada sebagai proses baris berbeda dalam satu menu **Dokumen & Sertifikasi** tanpa tab; masing-masing action tetap mengikuti Permission dan status workflow. Password tidak pernah ditampilkan sebagai plain text setelah disimpan.

Sidebar dapat:

- Expand
- Collapse

Angka pekerjaan yang belum selesai pada sidebar disebut **badge navigasi**. Badge mengambil snapshot awal saat halaman dirender, lalu diperbarui melalui event Laravel Reverb. Browser tidak melakukan polling badge berkala ketika WebSocket tersambung. Satu perubahan data mengirim sinyal invalidasi aman melalui private channel; browser melakukan maksimal satu request snapshot kecil setelah debounce untuk memperbarui seluruh badge yang dapat diakses pengguna sesuai Permission dan scope datanya. Jika Reverb terputus, fallback dimulai setelah 30 detik, memakai exponential backoff sampai lima menit, serta berhenti ketika tab tidak aktif atau browser offline.

Sinyal realtime yang sama memperbarui komponen progres, status, KPI, tabel operasional, dan drawer Project yang sedang terlihat melalui event Livewire terarah. Browser tidak me-reload halaman dan tidak membuat polling terpisah untuk setiap widget. Perubahan beruntun digabung oleh debounce menjadi satu siklus sinkronisasi.

---

# Content Area

Content merupakan area kerja utama.

Setiap halaman memiliki:

- Page Title
- Breadcrumb
- Action Bar
- Content

---

# Struktur Halaman

Setiap halaman menggunakan struktur berikut.

Page Header

↓

Filter

↓

Action

↓

Table / Card

↓

Pagination

---

# Navigasi

User tidak boleh melakukan navigasi yang berlebihan.

Target maksimal:

3 klik menuju informasi utama.

---

# Dashboard

Dashboard menampilkan Dashboard Progres Operasional organisasi untuk seluruh staf internal selain Super Admin, Dashboard Administrasi Sistem untuk Super Admin, dan ringkasan data milik sendiri untuk role Klien.

Dashboard Progres Operasional mengikuti susunan:

- header PHC Halal Progress Dashboard
- dua baris KPI
- ringkasan tahap dan panduan cepat
- bar chart distribusi tahap sertifikasi
- donut chart kondisi pembaruan data
- daftar Project prioritas

Susunan tersebut mengikuti referensi visual **PHC Halal Progress Dashboard** yang disetujui Project Owner. Referensi dipakai sebagai kontrak komposisi dan hierarki informasi, bukan sebagai perintah menyalin spreadsheet/AppSheet, nilai contoh, atau istilah kolom lama. Detail label, definisi agregat, layout desktop, dan perilaku responsif berada pada `ui/dashboard.md`.

Dashboard bukan halaman CRUD. Perubahan status dilakukan melalui action tahap pada workspace role; dropdown bebas yang dapat melompati milestone tidak digunakan. Persentase selalu otomatis mengikuti status.

Ketiga pasangan Status Entry–Progress Entry, Status Pendamping–Progress Pendamping, dan Status Auditor–Progress Auditor tersedia bagi seluruh pengguna yang dapat melihat Project sesuai scope datanya. Mapping progress tidak berbeda berdasarkan role. Pengguna tanpa permission mutation melihat status dan persentase sebagai komponen read-only.

Untuk role Klien, Dashboard adalah satu-satunya halaman aplikasi dan seluruh informasi bersifat read-only.

Dashboard berisi:

- Statistik
- Progress
- Notifikasi
- Tugas
- Aktivitas Terbaru

Dashboard Klien juga berisi detail Client, progress Project, dokumen publik, Pembayaran, Sertifikat, dan Timeline miliknya.

Action, dropdown, tab, shortcut, dan menu yang tidak berizin tidak dirender. Navigasi langsung ke web route yang tidak berizin kembali ke `/dashboard`, sehingga tidak ada halaman 403 yang terlihat oleh pengguna.

Referensi:

ui/dashboard.md

---

# Halaman Master

Contoh:

- Leads
- Clients
- Users

Menggunakan tampilan:

Filter

↓

Table

↓

Drawer Detail

↓

Modal Edit

Tidak menggunakan halaman detail terpisah kecuali diperlukan.

---

# Halaman Operasional

Contoh:

Clients

Projects

Workflow

Menggunakan:

Table

↓

Drawer

↓

Tab

↓

Action

User tidak perlu berpindah halaman untuk pekerjaan umum.

---

# Drawer

Drawer digunakan untuk:

- Melihat Detail
- Edit Ringan
- Progress
- Timeline
- Activity Log

Drawer lebih diutamakan daripada halaman baru.

Pada detail Project di halaman Klien, navigasi drawer dibatasi menjadi enam tab utama: **Ringkasan, Proses, Dokumen, Operasional, Keuangan, dan Riwayat**. Informasi yang lebih spesifik menggunakan subtab di dalam kelompoknya. Header ringkas Project tetap ditempatkan di atas tab agar identitas, status, progress, dan PIC tidak hilang ketika pengguna berpindah bagian.

---

# Modal

Modal digunakan untuk:

- Konfirmasi
- Form Singkat
- Upload
- Approval
- Revisi

Modal tidak digunakan untuk Form yang panjang.

---

# Form

Form mengikuti prinsip berikut.

- Label jelas
- Placeholder seperlunya
- Validasi langsung
- Error di bawah field
- Required diberi tanda (*)

---

# Tabel

Sebagian besar data menggunakan Table.

Tabel mendukung:

- Search
- Filter
- Sorting
- Pagination
- Column Resize (opsional)
- Column Hide (opsional)

---

# Search

Search selalu berada di atas Table.

Search bersifat realtime atau menggunakan tombol Search.

---

# Filter

Filter ditempatkan sebelum Table.

Contoh:

- Status
- Marketing
- Tahun
- Jenis Pengurusan
- Jenis Paket

Filter dapat digabungkan.

---

# Sorting

Setiap kolom yang relevan dapat diurutkan.

Contoh:

- Nama
- Tanggal
- Nominal
- Status

---

# Pagination

Pagination berada di bawah Table.

Informasi yang ditampilkan:

- Total Data
- Halaman
- Data per Halaman

---

# Empty State

Apabila tidak ada data.

Tampilkan:

- Ilustrasi sederhana
- Pesan
- Tombol aksi (jika diperlukan)

Contoh:

```
Belum ada Invoice.
```

---

# Loading State

Saat mengambil data.

Gunakan:

- Skeleton
- Loading Spinner

Hindari halaman kosong.

---

# Error State

Jika terjadi kesalahan.

Tampilkan:

- Pesan Error
- Tombol Muat Ulang

---

# Success Feedback

Setelah aksi berhasil.

Gunakan:

- Toast Notification

Contoh:

```
Invoice berhasil dibuat.
```

---

# Confirmation

Aksi penting memerlukan konfirmasi.

Contoh:

- Delete
- Cancel
- Approve
- Reject

---

# Aturan Aksi Data

- Seluruh action per baris tabel ditampilkan dalam satu dropdown ikon titik tiga agar tabel tetap ringkas; isi action tetap mengikuti Permission dan status record.
- Bulk Action dinonaktifkan pada halaman operasional.
- Delete tidak ditampilkan.
- Create manual hanya tersedia pada menu Leads.
- Invoice Aktivasi dibuat otomatis ketika data komersial Lead Draft lengkap. Client dan Project dibuat otomatis setelah approval pembayaran termin pertama.
- Invoice LPH diunggah melalui navigation menu khusus Admin Perusahaan dan disimpan pada Project, bukan melalui `/dashboard/invoices`.
- Context action seperti **Buat Akun**, Publish, Submit, Approve, Revisi, Verifikasi, dan Selesai tetap tersedia sesuai Permission dan status. Tidak ada action Create/Buat Invoice manual.

---

# Visibility Berdasarkan Permission

- Komponen yang tidak diizinkan tidak dirender.
- Berlaku untuk navigation menu, tombol, tab, action, shortcut, widget, dan link.
- User tidak melihat halaman penolakan akses.
- Akses URL langsung diarahkan ke halaman aman yang dapat diakses, dengan prioritas Dashboard.
- Tampilkan pesan netral tanpa membocorkan nama resource atau permission internal.
- Backend tetap wajib menjalankan authorization dan ownership scope.

---

# Status

Status menggunakan Badge.

Pemetaan warna wajib konsisten di seluruh tabel dan detail:

- Draft/Belum: abu-abu (`gray`)
- Proses/Menunggu: kuning (`warning`)
- Terbit/Aktif: biru (`info`)
- Selesai/Lunas: hijau (`success`)
- Batal/Ditolak: merah (`danger`)

Contoh:

Aktif

Selesai

Review

Revisi

Lunas

Referensi:

07-status.md

---

# Workflow

Workflow ditampilkan dalam bentuk Step Progress.

Contoh:

Dokumen

↓

Entry

↓

SPV

↓

Audit

↓

Sertifikat

↓

Selesai

---

# Activity Log

Activity Log umum dapat ditampilkan dalam Timeline. Pada detail Project, tabel utama dibuat ringkas dengan kolom Tanggal, Aktivitas, Perubahan Status, Dilakukan Oleh, dan Aksi. Menu titik tiga **Lihat Detail Aktivitas** wajib menyediakan ID Log, tanggal, ID Klien, Nomor Project, Nama Klien, bagian, aktivitas, Status Sebelumnya, Status Terbaru, catatan, dan pelaku.

Urutan:

Terbaru di atas.

Log bersifat read-only dan tidak menyediakan Create, Edit, Delete, atau Bulk Action.

---

# Notification

Notification menggunakan:

- Bell Icon
- Badge
- Dropdown
- Halaman Semua Notifikasi

Referensi:

08-notification.md

---

# Aksesibilitas

Seluruh halaman harus:

- Mendukung navigasi keyboard
- Memiliki kontras yang baik
- Menggunakan ukuran teks yang mudah dibaca
- Memiliki label pada seluruh input

---

# Responsive

Prioritas tampilan:

1. Desktop
2. Tablet

Mobile hanya mendukung fungsi dasar.

---

# Konsistensi

Komponen yang sama harus memiliki:

- Warna yang sama
- Ukuran yang sama
- Posisi yang sama
- Perilaku yang sama

---

# Detail Halaman

Dokumen ini hanya menjelaskan prinsip UI.

Detail setiap halaman terdapat pada folder:

ui/
