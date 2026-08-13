# Security Engineering

## Tujuan

Menetapkan kontrol keamanan minimum untuk aplikasi, API, data, file, Queue, dan operasional PHC System.

## Model Ancaman Utama

- User Klien mencoba membaca Client lain.
- User internal menjalankan action di luar Role, Permission, atau Assignment.
- Kredensial SIHALAL, password, token, atau data pembayaran bocor melalui log.
- File berbahaya diunggah sebagai dokumen atau bukti pembayaran.
- Request diulang untuk membuat Invoice, Payment, akun Klien, atau transisi status ganda.
- Query, filter, export, atau login disalahgunakan untuk menghabiskan resource.
- Dependency, secret, backup, webhook, atau konfigurasi environment disusupi.

## Authentication

- Gunakan authentication Filament 5/Laravel dan password hashing bawaan yang aman.
- Terapkan rate limit pada login, forgot password, reset password, dan endpoint sensitif.
- Rotasi session setelah login dan perubahan privilege.
- Invalidasi session saat User dinonaktifkan atau password di-reset.
- Cookie menggunakan `Secure`, `HttpOnly`, dan kebijakan `SameSite` yang sesuai.
- Aktifkan MFA untuk Super Admin dan role berisiko tinggi saat kebutuhan disetujui.

## Authorization

- Setiap endpoint melewati authentication, policy/permission, business rule, dan ownership scope.
- Role Klien selalu di-scope dari `users.client_id`; `client_id` atau `project_id` request tidak dipercaya.
- Resource di luar scope dikembalikan sebagai 404 pada API.
- Action internal memeriksa Permission dan Assignment aktif.
- Super Admin override wajib meminta alasan dan menulis Activity Log.
- UI yang menyembunyikan action bukan pengganti pemeriksaan backend.

## Data dan Secret

- Password hanya disimpan sebagai hash.
- Kredensial SIHALAL dienkripsi menggunakan application encryption.
- Secret hanya berasal dari secret manager atau environment, tidak masuk source control.
- Log, notification, exception, Queue payload, dan Activity Log tidak boleh memuat password, token, cookie, bukti identitas penuh, atau kredensial SIHALAL.
- Data sensitif pada response menggunakan allowlist field, bukan penghapusan field setelah serialisasi.
- Backup dienkripsi, aksesnya dibatasi, dan proses restore diuji berkala.

## Upload File

- Gunakan Spatie Media Library.
- Validasi ekstensi, MIME hasil inspeksi server, ukuran, dan collection tujuan.
- Nama file disanitasi dan nama storage dibuat oleh sistem.
- File tidak boleh dieksekusi dari storage publik.
- Download memakai authorization dan URL berumur pendek jika storage mendukung.
- Antivirus/virus scan menjadi gate sebelum file tersedia apabila infrastructure telah disiapkan.

## API dan Request

- Validasi dengan Form Request atau schema setara.
- Tolak mass assignment di luar allowlist.
- Gunakan CSRF untuk web session dan CORS allowlist untuk API.
- Endpoint create/transition penting mendukung idempotency.
- Batasi ukuran body, kedalaman JSON, jumlah filter, jumlah sorting, dan page size.
- Error publik tidak menampilkan stack trace, SQL, path server, atau secret.

## Database

- User database aplikasi menggunakan privilege minimum.
- Query parameterized melalui ORM/query builder.
- Perubahan status dan transaksi keuangan memakai database transaction serta row lock saat diperlukan.
- Foreign key, unique constraint, check constraint, dan index mengikuti `../database/*.md`.
- Data historis tidak dihapus melalui cascade yang tidak disetujui.

## Queue, Scheduler, dan Webhook

- Job harus idempotent, memiliki timeout, retry terbatas, backoff, dan failure log.
- Data sensitif tidak dimasukkan ke payload jika dapat direferensikan melalui ID.
- Scheduler memakai mutex agar proses tidak berjalan ganda.
- Webhook memverifikasi signature dan timestamp, menolak replay, serta menyimpan delivery status.

## Security Gate

Perubahan tidak boleh dirilis jika:

- terdapat vulnerability Critical/High tanpa risk acceptance;
- test lintas Client gagal;
- endpoint baru belum memiliki policy dan validation;
- secret terdeteksi dalam commit atau artifact;
- migration dapat merusak data tanpa backup/rollback plan;
- dependency baru belum ditinjau lisensi, maintenance, dan kompatibilitasnya.

## Klasifikasi Data

| Kelas | Contoh PHC | Penyimpanan | Logging | Akses |
|---|---|---|---|---|
| Public | aset publik dan informasi produk yang disetujui | storage/CDN publik | diperbolehkan secara terbatas | publik |
| Internal | assignment, catatan operasional umum, konfigurasi nonrahasia | database/storage privat | ID dan metadata aman | staf berwenang |
| Confidential | data Client, Invoice, Payment, dokumen legal, Nominal Mitra | database/storage privat terenkripsi sesuai kebutuhan | masking dan minimisasi | Permission + scope |
| Restricted | password, token, kredensial SIHALAL, encryption key | secret store/encrypted field | dilarang | akses khusus dan tercatat |

Klasifikasi ditentukan sebelum field atau file baru dibuat. Perubahan klasifikasi harus meninjau API Resource, cache, Queue payload, export, backup, notification, dan retention.

## Trust Boundary

```text
Browser / Client eksternal
        ↓ TLS
Reverse Proxy / WAF / Rate Limit
        ↓
Laravel Authentication + Authorization + Validation
        ↓
Domain Service + Transaction
        ↓
Database / Redis / Storage / Queue
        ↓
Integrasi eksternal terotorisasi
```

Setiap perpindahan boundary wajib memiliki autentikasi/identitas, validasi format, pembatasan ukuran, timeout, dan structured audit yang sesuai. Data dari Queue, cache, webhook, dan service internal tetap dianggap tidak tepercaya sampai divalidasi terhadap kontraknya.

## Matriks Kontrol

| Risiko | Preventif | Detektif | Recovery |
|---|---|---|---|
| Akses lintas Client | ownership query scope dan policy | authorization anomaly log | revoke session dan audit impact |
| Duplicate Payment | idempotency, transaction, unique constraint | reconciliation alert | correction workflow resmi |
| Credential leak | encryption, redaction, secret scanning | log/DLP review | rotate secret dan invalidate session |
| Malicious upload | MIME inspection, size limit, isolated storage | malware scan failure metric | quarantine dan revoke URL |
| Brute force | rate limit, MFA, lockout policy | auth failure alert | temporary block dan investigation |
| Dependency compromise | lockfile, review, minimal package | vulnerability scan | pin/rollback/patch |
| Data loss | constraint, backup, least privilege | integrity/backup check | tested restore dan reconciliation |

## Security Header dan Transport

- TLS wajib untuk seluruh environment yang dapat diakses jaringan tidak tepercaya.
- HSTS diaktifkan setelah seluruh subdomain siap HTTPS.
- Content Security Policy menggunakan allowlist dan dievaluasi bersama Filament/Livewire/Reverb.
- `X-Content-Type-Options: nosniff`, frame protection, dan referrer policy ditetapkan terpusat.
- WebSocket hanya menggunakan `wss` di production dan origin Reverb menggunakan allowlist eksplisit.
- Proxy meneruskan IP/protocol hanya dari trusted proxy yang dikonfigurasi.

## Key dan Credential Lifecycle

1. Secret dibuat menggunakan generator aman.
2. Secret disimpan di secret manager/environment terkontrol.
3. Akses secret mengikuti least privilege.
4. Penggunaan dan kegagalan akses dicatat tanpa nilainya.
5. Rotasi memiliki overlap window jika dependency memerlukan.
6. Secret lama dicabut setelah verifikasi.
7. Insiden kebocoran memicu rotasi darurat dan impact analysis.

Application encryption key tidak dirotasi tanpa rencana re-encryption data. Backup key dipisahkan dari backup data.

## Incident Response Minimum

| Tahap | Output |
|---|---|
| Detect | alert dengan waktu, service, scope, dan evidence |
| Triage | severity, owner, data/Client terdampak |
| Contain | blok token, endpoint, User, integration, atau release |
| Eradicate | perbaikan akar masalah dan rotasi credential |
| Recover | restore service/data dan verifikasi kontrol |
| Learn | timeline, root cause, action item, owner, due date |

Evidence tidak boleh diubah atau dihapus. Akses terhadap evidence dibatasi dan chain of custody dicatat apabila dibutuhkan.

## Test Matrix

- unauthenticated request untuk setiap protected route;
- Role tanpa Permission dan User tanpa Assignment;
- User Klien mencoba ID Client/Project lain melalui path, query, body, dan nested relation;
- mass assignment field sensitif;
- replay idempotency key dengan payload sama dan berbeda;
- upload dengan ekstensi palsu, MIME salah, ukuran berlebih, dan nama berbahaya;
- log redaction untuk exception, Queue, Notification, dan Activity Log;
- session fixation, reset password, deaktivasi User, dan perubahan Role;
- webhook signature invalid, timestamp kedaluwarsa, dan duplicate delivery;
- backup restore dan kehilangan dependency utama.

## Definition of Ready

- data classification dan threat scenario tersedia;
- actor, scope, Permission, dan Assignment telah dipetakan;
- secret, upload, integration, serta retention impact dianalisis;
- negative test dan recovery scenario ditentukan.

## Definition of Done

- preventif, detektif, dan recovery control diterapkan;
- test matrix relevan lulus;
- log/metric/alert tidak membocorkan data;
- runbook dan owner tersedia;
- vulnerability scan lulus;
- risk residual terdokumentasi dan disetujui sesuai severity.
