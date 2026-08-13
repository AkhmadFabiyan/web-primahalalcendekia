# 16. Unified Invoice and Payment Workspace

## Tujuan

Menyatukan Invoice komersial dan Payment dalam satu workspace Finance bernama **Penagihan & Pembayaran**. Satu baris adalah satu billing schedule Lead/Project; penerbitan Invoice, pencatatan bukti, serta verifikasi Payment dilakukan dari baris termin yang sama. Invoice LPH / Negara tetap data Project yang dikelola Admin Perusahaan dan bukan Invoice komersial di workspace ini.

## Navigasi Finance

- `Penagihan & Pembayaran` (`/dashboard/invoices`).

## Halaman Penagihan & Pembayaran

### Tabel utama

| Kolom | Aturan |
|---|---|
| No | Nomor urut tampilan |
| ID Klien | `clients.business_id`; kosong/**Belum menjadi Klien** sebelum pembayaran aktivasi disetujui |
| Project | Nomor Project; **Belum Terbentuk** sebelum Project tersedia |
| Nama | Nama perusahaan/usaha |
| Jenis Klien | Langsung atau Mitra |
| PIC Finance/Accounting | PIC Finance aktif Project; **Belum ditetapkan** pada Lead pra-Deal |
| Skema / Termin Saat Ini | Ringkasan progres berupa Sekali Bayar `1/1` atau Termin `x/x` |
| Status Termin Saat Ini | Status Invoice Klien pada termin aktif |
| Tenggat Termin Saat Ini | Jatuh tempo termin aktif; `-` bila belum ditentukan |
| Aksi | Tombol **Detail & Proses** berada pada kolom paling kanan dan menjadi satu-satunya pintu seluruh data serta proses penagihan |

### Detail Invoice

Drawer **Detail & Proses** wajib memuat tanpa pengecualian:

1. ringkasan identitas Lead/Client, Project, PIC Finance, skema, termin aktif, seluruh nominal komersial, hasil bersih, dan status Invoice LPH/Negara;
2. pengaturan nominal dan skema, penentuan tenggat manual per termin, edit Draft, serta penerbitan Invoice;
3. satu action **Catat Pembayaran** untuk memilih Invoice Klien atau Invoice Mitra, upload bukti transfer, lihat bukti, verifikasi, dan penolakan sesuai permission;
4. seluruh Invoice Klien/Mitra per termin beserta nomor, audience, arah finansial, tipe, subtotal, diskon, total, status, tanggal, tenggat, dan catatan;
5. seluruh riwayat Payment beserta nomor, tanggal transfer, nominal, metode, referensi, status, verifier, waktu serta catatan verifikasi, dan bukti transfer;
6. download Invoice yang telah diterbitkan.

Tabel utama tidak mengulang rincian tersebut. Seluruh mutation tetap melalui action Filament di dalam drawer dan visibility-nya mengikuti permission serta status workflow.

## Verifikasi Payment pada Termin

Payment `PENDING` ditampilkan pada grup Termin 1, 2, atau 3 di baris billing schedule yang sama. Finance memilih **Lihat Bukti Termin**, **Verifikasi Pembayaran Termin**, atau **Tolak Pembayaran Termin** tanpa berpindah navigation. Approval pertama menetapkan PIC Finance ketika Project terbentuk; setelah itu hanya PIC tersebut atau Super Admin yang dapat melakukan mutation.

## Aturan penerbitan

- Lead Draft yang data komersialnya lengkap otomatis menghasilkan record Draft Invoice Aktivasi secara idempoten. Pengguna tidak menekan action Create/Buat Invoice.
- Untuk tipe Mitra, sistem otomatis membentuk pasangan Invoice Klien dan Invoice Mitra dengan identitas Klien yang sama pada satu `billing_group_id`.
- Invoice termin berikutnya otomatis dibentuk setelah Invoice Client termin sebelumnya lunas dan Project aktif masih memiliki termin lanjutan.
- Pembentukan record Invoice merupakan proses sistem berdasarkan lifecycle Lead/Project; permission Finance mengatur pemeriksaan, penerbitan, pencatatan, dan verifikasi, bukan memicu pembentukan record.
- Invoice `DRAFT` dapat diperiksa Finance.
- Nomor Invoice unik dan dibuat server-side.
- Billing snapshot tidak berubah ketika data master berubah.
- `client_nominal`, `partner_nominal`, `payment_scheme`, dan `installment_count` dapat ditentukan melalui form komersial yang berizin sebelum Invoice diterbitkan. Nilai tersebut bukan konstanta/hardcode source code.
- Discount untuk pasangan Invoice Mitra mengikuti kontrak dan tidak dapat diedit bebas.
- Publish mengunci field finansial utama.
- Invoice terbit memperoleh `published_at`.
- PDF Invoice hanya dapat dibuka/download setelah status `PUBLISHED`, `PARTIAL`, atau `PAID`; Invoice `DRAFT` tidak dapat diunduh.
- Invoice yang sudah menerima Payment tidak dapat dibatalkan tanpa prosedur koreksi resmi.

## Aturan nominal Payment

```text
invoice_total = subtotal - discount_total
verified_total = sum(payment.amount where payment.status = VERIFIED)
remaining_amount = invoice_total - verified_total
```

- Payment hanya dapat dibuat untuk Invoice `PUBLISHED` atau `PARTIAL`.
- `invoice_total`, `verified_total`, dan `remaining_amount` dihitung server.
- Form menampilkan nilai tersebut sebagai read-only.
- Nominal Payment default sama dengan `remaining_amount`.
- Nominal tidak boleh nol, negatif, atau lebih besar dari `remaining_amount`.
- Rekomendasi default PHC: nominal dikunci sama dengan sisa tagihan.
- Jika pembayaran sebagian dipertahankan, pengguna harus memilih action khusus `Catat Pembayaran Sebagian`; nilainya harus lebih kecil dari sisa dan alasan/catatan wajib.
- Cicilan bukan Payment sebagian. Setiap termin menghasilkan Invoice sendiri dengan nominal resminya.
- Sisa pembulatan cicilan masuk Invoice terakhir.
- Payment number dibuat server-side dan unik.

## Form Catat Pembayaran

UI hanya menyediakan satu action **Catat Pembayaran**. Pengguna memilih Invoice yang dibayar dari daftar Invoice Klien dan Invoice Mitra yang masih memiliki sisa. Form, bukti transfer, metode, tanggal, referensi, dan catatan yang digunakan sama; audience serta arah finansial berasal dari Invoice terpilih dan tidak dipilih melalui action terpisah.

Read-only:

- nomor Invoice;
- jenis Invoice (Klien atau Mitra);
- urutan termin;
- nama Klien;
- jenis/audience Invoice;
- total Invoice;
- terverifikasi;
- sisa tagihan.

Input:

- tanggal pembayaran;
- metode pembayaran resmi;
- nomor referensi bila tersedia;
- bukti pembayaran wajib;
- catatan;
- nominal hanya editable pada flow pembayaran sebagian yang diizinkan.

Metode resmi:

- `BANK_TRANSFER`;
- `VIRTUAL_ACCOUNT`;
- `QRIS`;
- `CASH`;
- `PAYMENT_GATEWAY`.

## Verifikasi dan penolakan

Payment baru berstatus `PENDING`.

### Approve

Finance wajib memvalidasi ulang di dalam transaction:

- Payment masih `PENDING`;
- Invoice tidak `DRAFT`, `PAID`, atau `CANCELLED`;
- bukti tersedia;
- amount valid;
- sum terverifikasi terbaru tidak menyebabkan overpayment;
- user berwenang.

Sistem menyimpan `verified_by`, `verified_at`, dan catatan. Invoice menjadi `PARTIAL` atau `PAID` berdasarkan total terverifikasi.

UI hanya menyediakan satu action approval per termin untuk Payment Invoice Klien. Pada Client Mitra, action yang sama mengunci nilai Cashback Mitra dalam transaction atomik; pembayaran cashback keluar PHC tidak menahan Deal dan tidak memiliki action approval termin kedua.

Form pemeriksaan pembayaran memiliki satu submit **Verifikasi Diterima** tanpa dialog konfirmasi kedua. Service tetap mengunci Payment dan hanya menerima status `PENDING`, sehingga pengiriman ulang atau verifikasi ganda ditolak oleh server.

### Tolak

Sistem menyimpan verifier, waktu, dan alasan. Payment menjadi `REJECTED`; nilai tidak dihitung sebagai pembayaran Invoice. Finance dapat mencatat Payment baru dengan bukti yang benar.

## Aksi berdasarkan status

| Status | Aksi utama |
|---|---|
| `DRAFT` | Edit jatuh tempo/catatan, Terbitkan |
| `PUBLISHED` tanpa Payment | Catat Pembayaran, Cetak |
| Payment `PENDING` | Lihat Bukti, Approve, Tolak |
| `PARTIAL` | Catat Sisa Pembayaran, Riwayat |
| `PAID` | Cetak, Riwayat |
| `CANCELLED` | Riwayat |

Semua aksi dijalankan dari tombol **Detail & Proses** pada baris billing schedule. Drawer tersebut menampilkan ringkasan, seluruh termin, seluruh Payment dan bukti, serta action yang tersedia. Drawer Edit/Publish wajib menampilkan nomor serta nominal read-only dan mengisi jatuh tempo/catatan saat ini. Publish meminta konfirmasi dan menyimpan perubahan Draft bersama transisi status dalam satu transaksi. Drawer pencatatan/verifikasi Payment wajib menampilkan total, terverifikasi, sisa, serta identitas transaksi sebelum action dijalankan.

Visibility pengaturan, edit, publish, dan satu action pencatatan Payment mengikuti Permission `Manage:Invoices`. Visibility verifikasi dan penolakan mengikuti Permission `Verify:Payments`. Keduanya tetap melewati validasi PIC Project; `Override:Workflow` mengikuti ketentuan alasan override.

## Aktivasi Project

- Direct: Project aktif setelah Invoice Aktivasi yang dipersyaratkan lunas sesuai kontrak aktivasi.
- Partner: Invoice Client termin pertama harus lunas; Invoice Partner adalah Cashback Mitra `PAYABLE` dan tidak menahan aktivasi.
- Approval termin pertama otomatis mengubah Lead menjadi Deal serta membuat atau mengaktifkan Client dan Project.
- Sinkronisasi dokumen Formulir Publik dijalankan setelah transaksi pembayaran berhasil commit. Kegagalan storage atau master Document tidak boleh membatalkan Payment yang sudah valid; proses sinkronisasi bersifat idempoten dan dapat dijalankan ulang.
- Listener wajib idempoten dan hanya terdaftar satu kali.
- Aktivasi dan pembukaan pekerjaan operasional terjadi setelah transaction commit.

## Invoice LPH / Negara

- Dikelola Admin Perusahaan sebagai data dan media pada Project, termasuk bukti pembayarannya.
- Tidak dibuat sebagai Invoice/Payment komersial dan tidak dapat dicatat atau diverifikasi dari `/dashboard/invoices`.
- Workspace Finance hanya menampilkan indikator read-only status pembayarannya agar konteks Project tetap terlihat.

## Concurrency

- Invoice dikunci `FOR UPDATE` saat verifikasi.
- Total Payment dihitung ulang di transaction, bukan mempercayai nilai browser.
- Verifikasi ganda harus menghasilkan satu perubahan valid.
- Unique payment number tetap menjadi database constraint.
- Event pembayaran dikirim setelah commit.

## Authorization

- Finance dan Super Admin dapat mencatat/verifikasi Payment.
- Role monitoring hanya read-only.
- Klien hanya melihat Invoice/Payment miliknya.
- URL langsung tetap melewati policy dan domain authorization.
- Override Super Admin wajib alasan untuk perubahan yang melampaui flow normal.

## Audit trail

Catat:

- penerbit Invoice;
- waktu publish;
- nilai final;
- pencatat Payment;
- verifier/penolak;
- waktu verifikasi;
- before/after status;
- alasan reject/cancel/override;
- reference number;
- subject Invoice, Payment, Project, dan Client.

## Acceptance criteria

- Finance memiliki satu pintu kerja: **Penagihan & Pembayaran** untuk billing schedule, pencatatan, dan approval Payment.
- Invoice Draft tidak dapat menerima Payment.
- Nominal default berasal dari sisa Invoice dan bukan input kosong.
- Overpayment ditolak di server.
- Invoice dan Payment history terlihat pada satu detail.
- Pasangan Invoice Partner dihitung per billing group dengan arah `RECEIVABLE` untuk Klien dan `PAYABLE` untuk Cashback Mitra.
- Status Invoice LPH / Negara Project dapat dipantau read-only tanpa memengaruhi termin komersial.
- Status Invoice selalu konsisten dengan Payment terverifikasi.
- Seluruh action memiliki policy, transaction, audit trail, dan test.

## Test wajib

- publish Draft berhasil dan mengunci field;
- Payment Draft Invoice ditolak;
- full payment mengubah Invoice menjadi `PAID`;
- partial payment mengubah Invoice menjadi `PARTIAL` bila fitur diaktifkan;
- overpayment ditolak;
- rejected payment tidak mengubah total terverifikasi;
- double verification tidak menggandakan nilai;
- dua Invoice Partner harus sama-sama lunas sebelum aktivasi;
- satu action approval Partner memverifikasi Payment Klien dan mengunci Cashback Mitra secara atomik;
- Klien tidak dapat melihat atau mengubah data Invoice LPH / Negara;
- unauthorized user menerima 403;
- PDF Invoice Client dan Partner berhasil dirender.
