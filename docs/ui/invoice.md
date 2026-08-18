# UI Detail - Invoice pada Modul Pembayaran

> **Amendment:** Invoice dan Payment komersial memakai satu navigation **Penagihan & Pembayaran** sesuai [`../16-unified-invoice-payment.md`](../16-unified-invoice-payment.md). Verifikasi Payment dilakukan pada termin di baris billing schedule yang sama.

## Tujuan

Dokumen ini menjelaskan tab dan subroute **Invoice** di dalam modul Pembayaran pada PHC System.

Halaman ini digunakan sebagai worklist penagihan per Lead/Client untuk membuat, melihat, menerbitkan, dan mengelola Invoice beserta approval pembayarannya.

Lead Draft yang siap ditagihkan sudah muncul pada worklist sebelum berstatus Deal. Baris worklist merupakan ringkasan billing schedule, bukan satu record Invoice mentah.

Navigation **Penagihan & Pembayaran** menampilkan billing schedule dan detail Invoice. Payment `PENDING` ditindak langsung pada Termin terkait; histori tetap tersedia di detail Invoice.

Route:

- Daftar Invoice: `/dashboard/invoices`
- Detail billing schedule: `/dashboard/invoices/{record}`

Routing dijelaskan pada:

- 06-routing.md

Hak akses dijelaskan pada:

- 03-role-permission.md

Workflow dijelaskan pada:

- workflow/finance.md
- workflow/pembayaran.md

---

# Referensi

Dokumen terkait

- 03-role-permission.md
- 04-database.md
- 06-routing.md
- 07-status.md

Workflow

- workflow/finance.md
- workflow/pembayaran.md

Database

- database/invoices.md
- database/payments.md

---

# Tujuan Halaman

Halaman Invoice digunakan untuk:

- melihat daftar Invoice
- memeriksa Invoice yang dibuat otomatis
- menerbitkan Invoice
- mencetak Invoice
- melihat pembayaran
- memonitor status pembayaran

Halaman ini menyediakan satu action approval pembayaran per termin. Untuk Client Mitra, action tersebut memproses pasangan Invoice Klien dan Invoice Mitra sekaligus.

---

# Hak Akses

Role yang dapat mengakses:

- Finance
- Super Admin

Read Only:

- Direktur
- Manager Operasional
- Marketing
- Admin Perusahaan

Role Klien tidak mengakses subroute Invoice; data Invoice miliknya ditampilkan melalui `/dashboard`.

---

# Struktur Halaman

Halaman terdiri dari:

1. Header
2. Ringkasan
3. Toolbar
4. Filter
5. Invoice Table
6. Drawer Detail
7. Form Invoice

---

# Header

Menampilkan:

- Judul Halaman
- Deskripsi singkat fungsi workspace

---

# Ringkasan

Menampilkan kartu **Total Penagihan**, **Perlu Diterbitkan**, **Menunggu Pembayaran**, dan **Penagihan Selesai**. Satu Lead/billing workspace dihitung satu kali pada setiap kartu dan Invoice Klien–Mitra tidak menggandakan baris. Ringkasan mengikuti scope Permission dan diperbarui melalui mekanisme realtime bersama tanpa polling widget tersendiri.

---

# Toolbar

Berisi:

- Search
- Filter
- Export
- Refresh

---

# Filter

Filter yang tersedia:

- Status
- Jenis Invoice
- Audience Invoice
- Tipe Klien
- Mitra
- Periode
- Project
- Client
- Jatuh Tempo

---

# Search

Pencarian berdasarkan:

- Nomor Invoice
- ID Klien
- Nama Perusahaan
- Nama PIC

---

# Invoice Table

Tabel utama dikelompokkan per Lead/Client dan billing schedule, bukan per record `invoices`.

| Kolom | Isi |
|---|---|
| No | Nomor urut tampilan |
| ID Klien | ID Client resmi setelah approval aktivasi; sebelum itu tampil **Belum menjadi Klien** dan reservasi internal tidak diekspos |
| Project | `project_number` dan nama Project; sebelum Deal menampilkan **Belum Terbentuk** |
| Nama | Nama perusahaan/usaha |
| Jenis Klien | Langsung atau Mitra |
| PIC Finance/Accounting | PIC Finance aktif Project atau Belum ditetapkan pada pra-Deal |
| Skema Pembayaran | Lunas Sekali Bayar atau Termin 2x/3x |
| Nominal Klien | Nilai dari `client_nominal` pada Lead/Project |
| Cashback Mitra | Nilai `partner_nominal` untuk Mitra; `Rp0` untuk Langsung |
| Hasil Bersih | `Nominal Transaksi - Cashback Mitra` |
| Termin 1 | Status Invoice, Payment, terbayar, dan action kontekstual termin pertama |
| Tenggat Termin 1 | Jatuh tempo termin pertama |
| Termin 2 | Status agregat termin kedua atau `-` |
| Tenggat Termin 2 | Jatuh tempo termin kedua atau `-` |
| Termin 3 | Status agregat termin ketiga atau `-` |
| Tenggat Termin 3 | Jatuh tempo termin ketiga atau `-` |
| Pembayaran Invoice LPH / Negara | Status Project: Belum Ada, Menunggu Pembayaran, Menunggu Verifikasi, atau Lunas |
| Aksi | Action kontekstual berdasarkan status termin |

Jumlah termin maksimal tiga. `SINGLE_PAYMENT` hanya menggunakan Termin 1; kolom termin yang tidak digunakan menampilkan `-`.

Badge navigation **Penagihan & Pembayaran** menghitung satu kali setiap Lead/Project yang masih memiliki pekerjaan Invoice Klien, Mitra, atau LPH/Negara berstatus Draft, Diterbitkan, atau Sebagian. Payment yang masih menunggu verifikasi tetap dihitung melalui Invoice yang belum Lunas. Setelah seluruh Invoice terkait Lunas atau Project selesai/dibatalkan, record tidak lagi masuk badge.

Untuk Client Mitra, satu sel termin menampilkan status agregat dan detail dua Invoice dapat dibuka dari baris yang sama. Invoice Klien dan Invoice Mitra tidak menjadi dua baris utama yang terpisah.

Invoice Klien adalah pembayaran masuk. Invoice Mitra adalah Cashback Mitra yang menjadi kewajiban keluar PHC. Status utama Termin 1–3 mengikuti Invoice Klien; status pembayaran cashback ditampilkan pada detail pasangan dan tidak menahan Deal.

Invoice LPH/Negara tidak menjadi termin komersial. Kolom **Pembayaran Invoice LPH / Negara** menampilkan status data Project; file resmi Invoice dikelola Admin Perusahaan melalui worklist **Dokumen & Sertifikasi**. Sistem tidak membuat atau mencetak ulang Invoice LPH/Negara/Pemerintah; pengguna hanya dapat melihat atau mengunduh file resmi yang telah diunggah. Setelah file Invoice Negara dicatat, Finance mencatat pembayarannya dari action **Catat Pembayaran** yang sama dengan Invoice Klien/Mitra dengan memilih Invoice Pemerintah. Bukti pending diverifikasi atau ditolak dari drawer penagihan yang sama. Verifikasi lunas otomatis membuka Task **Upload Sertifikat**.

---

# Action

Seluruh action berada pada menu titik tiga **Aksi Penagihan** di setiap baris dan ditampilkan sesuai kondisi:

- Draft Invoice Aktivasi tampil otomatis setelah data komersial Lead lengkap; tidak ada tombol **Buat Invoice Aktivasi**.
- **Lihat Detail Penagihan** tersedia sebagai drawer read-only berisi ringkasan Lead/Client/Project, nominal, serta Invoice dan Payment Termin 1â€“3.
- **Atur Nominal & Skema** tersedia bagi pengguna dengan Permission `Manage:Invoices` selama Lead masih Draft dan seluruh Invoice terkait masih Draft. Penyimpanan konfigurasi ini memicu penyiapan Invoice Draft secara otomatis; action tersebut bukan Create Invoice manual.
- **Edit Invoice Draft** membuka drawer yang sudah terisi nomor Invoice, nominal Klien/Cashback, jatuh tempo, dan catatan saat ini. Hanya jatuh tempo serta catatan yang dapat diedit dari action ini.
- **Terbitkan Invoice** membuka drawer pemeriksaan yang sama, meminta konfirmasi, dan menyimpan jatuh tempo serta catatan bersama penerbitan billing group secara atomik.
- **Catat Pembayaran**, **Lihat**, dan **Cetak** untuk Invoice Diterbitkan atau Sebagian.
- **Catat Pembayaran** menampilkan nomor Invoice, total, nilai terverifikasi, dan sisa tagihan secara read-only. Nominal Payment otomatis sama dengan sisa tagihan.
- **Lihat Bukti Termin**, **Verifikasi Pembayaran Termin**, dan **Tolak Pembayaran Termin** tersedia pada baris billing schedule ketika Payment termin menunggu tindakan.
- Drawer verifikasi/penolakan menampilkan nomor Payment, nomor Invoice, nominal, tanggal, metode, dan referensi sebelum Finance mengambil keputusan. Visibility action approval mengikuti Permission `Verify:Payments`, sedangkan pengaturan/penerbitan/pencatatan mengikuti `Manage:Invoices`.
- Draft Invoice termin berikutnya dibentuk otomatis setelah billing group sebelumnya Lunas dan Project aktif masih memiliki termin lanjutan.
- **Lihat** dan **Cetak** untuk termin Lunas.
- **Catat Pembayaran** merupakan satu action untuk Invoice Klien, Invoice Mitra, dan Invoice LPH/Negara. Pengguna memilih Invoice tujuan pada form yang sama; bukti transfer, tanggal, metode, referensi, dan catatan tidak menggunakan action pencatatan terpisah. Invoice Mitra tetap tidak memerlukan action approval termin tambahan, sedangkan Invoice Negara mengikuti verifikasi Finance sebelum membuka Upload Sertifikat.

Hanya ada satu tombol **Approve** per termin. Untuk Client Mitra, tombol ini memverifikasi pembayaran masuk dari Klien, melunasi Invoice Klien, dan mengunci nilai Cashback Mitra dalam transaction yang sama. Pembayaran cashback oleh PHC dicatat terpisah tanpa menjadi syarat Deal.

Action mengikuti status Invoice.

---

# Drawer Detail

Drawer terdiri dari beberapa tab.

---

## Tab Ringkasan

Menampilkan:

- Nomor Invoice
- Project
- Client
- Tipe Klien
- Audience Invoice
- Mitra, untuk audience Mitra
- Billing Group
- Jenis Invoice
- Nominal
- Status

---

## Tab Pembayaran

Menampilkan:

- Histori Payment
- Total Dibayar
- Sisa Tagihan
- Status Verifikasi

Tombol:

- Lihat Pembayaran

---

## Tab Timeline

Menampilkan:

- Invoice Dibuat
- Invoice Publish
- Pembayaran Masuk
- Invoice Lunas

---

## Tab Activity

Menampilkan Audit Trail terkait Invoice.

---

# Form Invoice

Minimal terdiri dari:

## Informasi Project

- Project
- Client

---

## Informasi Invoice

- Jenis Invoice
- Audience Invoice
- Mitra, jika audience Mitra
- Nominal
- Discount, hanya untuk Client Langsung jika diizinkan
- Tanggal Terbit
- Jatuh Tempo

---

## Catatan

- Keterangan

---

# Status Badge

Menggunakan label badge sesuai:

- Draft
- Diterbitkan
- Sebagian
- Lunas
- Dibatalkan

Referensi status terdapat pada:

07-status.md

---

# Empty State

Belum ada Invoice.

---

# Badge Navigasi

Menu **Penagihan & Pembayaran** menampilkan jumlah Lead yang masih memiliki pekerjaan penagihan komersial belum selesai.

- Satu Lead dihitung satu kali apabila memiliki Invoice audience Client atau Partner berstatus `DRAFT`, `PUBLISHED`, atau `PARTIAL`.
- Invoice `PAID` dan `CANCELLED` tidak masuk hitungan.
- Pasangan Invoice Client–Partner dalam satu billing schedule tidak menggandakan angka.
- Project `COMPLETED` atau `CANCELLED` tidak masuk hitungan. Invoice Aktivasi pra-Deal tetap dihitung karena Project memang belum terbentuk.
- Badge tetap ditampilkan apabila hasil hitungan nol.

---

# Loading State

Gunakan Skeleton Table.

Drawer menggunakan Skeleton Detail.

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

Invoice dibuka menggunakan Drawer.

Form pengaturan, edit Draft, penerbitan, pencatatan pembayaran, Cashback Mitra, verifikasi, dan penolakan juga dibuka menggunakan Drawer agar konteks baris tetap terlihat.

Nomor Invoice selalu terlihat.

Status menggunakan Badge.

Nominal menggunakan format mata uang.

Invoice yang telah Published tidak dapat diedit.

Halaman tidak menyediakan Create generik, action **Buat Invoice**, Delete, atau Bulk Action. Invoice dibuat idempoten oleh lifecycle Lead/Project; pengguna hanya memeriksa, menerbitkan, mencatat pembayaran, dan memverifikasi sesuai Permission.

Untuk penagihan komersial Client Mitra, tampilkan Invoice Client dan Invoice Mitra sebagai pasangan dalam satu billing group. Field Discount disembunyikan dan nilainya selalu nol. Invoice Negara tidak dipasangkan.

Invoice LPH bukan bagian billing schedule komersial dan tidak tersedia pada route `/dashboard/invoices`.

---

# Business Rule

Invoice Aktivasi disiapkan dari Lead Draft yang lengkap melalui worklist. Invoice termin setelah aktivasi dibuat dari Project aktif.

Nomor Invoice dibuat otomatis.

Invoice Published tidak dapat diubah.

Invoice Paid tidak dapat dibatalkan.

Status Invoice dihitung dari Payment yang telah diverifikasi.

Lead tetap Draft sampai action Approve termin pertama berhasil. Keberhasilan approval otomatis mengubah Lead menjadi Deal dan Project menjadi Aktif.

Untuk Client Mitra, status agregat termin menjadi Lunas ketika Invoice Klien Lunas. Invoice Cashback Mitra memiliki status pembayaran tersendiri dan tidak memengaruhi status termin.

Data LPH pada Project tidak memengaruhi status agregat termin maupun transisi Lead menjadi Deal.

---

# Future Enhancement

Mendukung:

- PDF Preview
- Email Invoice
- WhatsApp Invoice
- Digital Signature
- Tax
- Credit Note
- Multi Currency
- Payment Gateway

---

# Hubungan Dokumen

Workflow

- workflow/finance.md
- workflow/pembayaran.md

Database

- database/invoices.md
- database/payments.md

UI

- ui/klien.md
- ui/pembayaran.md
