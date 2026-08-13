# Concurrency and Realtime

## Tujuan

Menjamin perubahan data oleh beberapa User, request, Queue worker, atau integrasi pada waktu bersamaan tidak saling menimpa dan seluruh layar aktif menerima pembaruan tanpa polling terus-menerus.

## Prinsip Utama

- Database tetap menjadi sumber kebenaran.
- Server memvalidasi ulang state pada saat write; state yang tampil di browser dapat sudah kedaluwarsa.
- Data kritis tidak menggunakan last-write-wins.
- Commit database harus selesai sebelum event, Notification, atau broadcast dikirim.
- Realtime memperbarui tampilan, bukan memindahkan business rule ke browser.
- Satu koneksi WebSocket dapat membawa banyak channel/event; jangan membuat koneksi per widget.

## Jenis Konflik

| Skenario | Risiko | Mekanisme |
|---|---|---|
| Dua User mengedit profil Client | Perubahan terakhir menimpa perubahan awal | Optimistic locking dengan `version` atau nilai `updated_at` |
| Dua Finance memverifikasi Payment | Nilai terbayar dihitung ganda | Transaction, row lock, status check, dan idempotency |
| Dua request membuat nomor Invoice | Nomor ganda | Unique constraint, atomic numbering, dan retry terbatas |
| Dua action mengubah workflow | Transisi tidak valid atau histori lompat | Lock `workflow_steps`, validasi state terkini, append history dalam satu transaction |
| Scheduler/job berjalan ganda | Notification atau Invoice ganda | Atomic lock, unique job, idempotency key |
| Browser offline lalu mengirim data lama | Data baru tertimpa | Version check dan HTTP 409 Conflict |

## Optimistic Locking

Digunakan untuk form edit yang konflik bersamaan jarang terjadi, seperti data profil Client atau master data.

Aturan:

1. Response detail mengirim `version` atau `updated_at` sebagai concurrency token.
2. Request update wajib mengirim token yang terakhir dibaca.
3. Server membandingkan token di dalam operasi update atomik.
4. Jika token berbeda, server tidak menyimpan perubahan dan mengembalikan HTTP 409.
5. Response konflik mengirim versi server terbaru dan field yang berubah tanpa membuka data terlarang.
6. UI menawarkan **Muat Data Terbaru** dan, jika aman, **Terapkan Ulang Perubahan**.

Force overwrite hanya tersedia sebagai action khusus dengan Permission, alasan wajib, dan Activity Log.

## Pessimistic Locking dan Transaction

Digunakan untuk Payment, billing group, status workflow, sequence Invoice, konversi Lead, dan invariant penting lainnya.

Urutan minimum:

1. mulai database transaction;
2. lock record terkecil yang menjadi sumber keputusan;
3. baca ulang state terkini;
4. validasi Permission, Assignment, status, nominal, dan prasyarat;
5. tulis perubahan serta histori;
6. commit;
7. dispatch event/job/broadcast setelah commit.

Transaction harus singkat. Upload file, HTTP eksternal, render PDF, dan pengiriman notifikasi tidak dijalankan saat row lock masih ditahan.

## Atomic Lock

Redis/cache atomic lock digunakan untuk pekerjaan lintas request yang tidak cukup dilindungi satu row database, misalnya scheduler singleton, generation report yang sama, atau sinkronisasi integrasi.

- Lock key memiliki scope resource yang spesifik.
- TTL harus lebih panjang dari durasi normal tetapi tetap terbatas.
- Owner token digunakan ketika melepas lock.
- Lock dilepas pada blok `finally`.
- Kegagalan memperoleh lock menghasilkan retry/backoff atau HTTP 409/423 sesuai kontrak, bukan proses paralel paksa.
- Database constraint tetap menjadi perlindungan terakhir.

## Arsitektur Server Push

Laravel Reverb menjadi transport realtime utama melalui WebSocket aman (`wss`).

Alur:

```text
User A melakukan perubahan
        ↓
Laravel memvalidasi dan commit database
        ↓
Event dibroadcast setelah commit melalui Queue
        ↓
Laravel Reverb mendorong event ke private channel
        ↓
Browser User B memperbarui state atau mengambil satu snapshot terbaru
```

Browser tidak melakukan GET berkala hanya untuk mencari perubahan.

## Desain Channel

Gunakan channel privat yang diotorisasi server:

- `user.{userId}` untuk Notification dan Task personal;
- `project.{projectId}` untuk detail Project internal;
- `client.{clientId}` untuk Dashboard Klien miliknya;
- channel agregat dashboard hanya jika audience dan volumenya jelas.

Role Klien hanya boleh subscribe ke channel yang `clientId`-nya sama dengan `users.client_id`. Nama channel bukan authorization; callback authorization channel tetap wajib.

## Desain Event

Event membawa data minimum:

- `event_id` unik;
- `event_type` dan `occurred_at`;
- entity type dan ID;
- `version` terbaru;
- field ringkas yang aman atau instruksi invalidasi;
- correlation ID bila diperlukan.

Jangan broadcast credential, password, token, Nominal Mitra kepada Klien, file mentah, atau catatan internal ke channel yang tidak berwenang.

Untuk data sensitif/kompleks, event hanya memberi sinyal bahwa resource berubah. Browser lalu melakukan satu GET terotorisasi untuk snapshot terbaru.

## Reconnect dan Event Hilang

- Client melakukan reconnect dengan exponential backoff dan jitter.
- Setelah reconnect, client mengirim versi/cursor event terakhir.
- Jika delta masih tersedia, server mengirim perubahan yang tertinggal.
- Jika delta tidak tersedia, client melakukan satu resync snapshot.
- Event duplicate diabaikan berdasarkan `event_id` atau `version`.
- UI menampilkan status koneksi: tersambung, menyambung ulang, atau offline.

## Fallback

Polling hanya boleh digunakan ketika WebSocket tidak tersedia:

- interval awal minimum 30 detik;
- exponential backoff sampai maksimum yang dikonfigurasi;
- berhenti saat tab tidak aktif atau browser offline;
- gunakan ETag/`If-None-Match` atau cursor agar response dapat 304/kecil;
- kembali ke WebSocket segera setelah koneksi pulih.

Long polling per widget dan refresh seluruh halaman dilarang.

## Event Delivery

- Broadcast dan Notification dikirim setelah database commit.
- Event handler harus idempotent.
- Event penting memiliki retry, failure log, dan dead-letter/failed queue handling.
- Jika jaminan event tidak boleh hilang dibutuhkan, gunakan transactional outbox: simpan event dalam transaction yang sama, lalu worker menerbitkannya.
- Urutan event dinilai per entity berdasarkan `version`, bukan hanya waktu tiba di browser.

## Test Wajib

- dua update dengan version sama: satu berhasil, satu mendapat 409;
- dua verifikasi Payment paralel tidak menggandakan saldo;
- dua nomor Invoice paralel tetap unik;
- workflow tidak melewati transisi yang tidak valid;
- event hanya terkirim setelah commit dan tidak terkirim setelah rollback;
- channel lintas Client ditolak;
- reconnect, duplicate event, out-of-order event, dan fallback diuji;
- load test mencakup jumlah koneksi WebSocket dan broadcast rate target.

## Concurrency Token Contract

Response resource yang dapat diedit mengirim:

```json
{
  "id": "resource-uuid",
  "version": 7,
  "updated_at": "2026-08-01T10:00:00Z"
}
```

Request mutation mengirim token yang sama melalui body atau header contract resmi. Version integer lebih disukai untuk urutan yang eksplisit; `updated_at` harus memiliki presisi yang cukup jika digunakan.

Response 409 minimum:

```json
{
  "success": false,
  "error": {
    "code": "RESOURCE_VERSION_CONFLICT",
    "message": "Data telah berubah. Muat versi terbaru.",
    "current_version": 8
  }
}
```

Payload konflik tidak mengirim data yang tidak boleh dilihat actor.

## Conflict UX

| Data | Perilaku UI |
|---|---|
| Profil/master nonkritis | tampilkan field berubah dan opsi apply ulang |
| Workflow/status | tutup action, muat state baru, jelaskan transisi terbaru |
| Payment/Invoice | jangan merge otomatis; tampilkan hasil server dan reconciliation action |
| Dokumen | simpan sebagai versi baru bila rule mengizinkan, bukan overwrite file lama |
| Setting/Permission | minta reload dan approval ulang |

Merge otomatis hanya untuk field independen yang telah dianalisis. Keuangan, status, permission, dan credential tidak di-merge di browser.

## Lock Ordering

Untuk mengurangi deadlock, resource dikunci dalam urutan konsisten, misalnya:

```text
Project → Billing Group → Invoice → Payment
Project → Workflow Step → Task
Client → User Klien
```

Jika operasi membutuhkan lebih dari satu Project, urutkan berdasarkan UUID/string canonical. Lock order final dicatat di service terkait dan diuji concurrency.

## Transactional Outbox

Untuk event yang tidak boleh hilang antara commit database dan Queue/broadcast, gunakan outbox.

Struktur minimum:

- `id`/event ID;
- aggregate type dan ID;
- aggregate version;
- event type;
- payload aman;
- occurred_at;
- available_at;
- attempts;
- published_at;
- last_error yang telah disanitasi.

Record outbox dibuat dalam transaction bisnis yang sama. Worker mengambil record dengan locking aman, menerbitkan secara idempotent, lalu menandai `published_at`. Consumer tetap deduplicate karena exactly-once end-to-end tidak diasumsikan.

## Event Ordering

- Urutan dinilai per aggregate/entity menggunakan version.
- Event version lebih kecil/sama dari state lokal diabaikan.
- Lompatan version memicu delta fetch atau snapshot resync.
- Clock/timestamp tidak digunakan sebagai satu-satunya ordering karena clock skew dan Queue delay.
- Event lintas aggregate tidak dijanjikan memiliki urutan global.

## Presence dan Connection Lifecycle

- Presence channel hanya digunakan jika daftar User online benar-benar dibutuhkan.
- Disconnect tidak dianggap logout; session authentication tetap sumber identitas.
- Connection heartbeat mendeteksi koneksi mati.
- Browser background dapat mengalami throttling; reconnect/resync harus toleran.
- Deploy Reverb melakukan graceful restart dan client reconnect.

## Capacity Model Realtime

Perkirakan:

- concurrent connected browser;
- channel subscription per browser;
- event per second normal dan burst;
- average/max payload;
- fan-out recipient per event;
- memory/file descriptor per connection;
- Queue latency broadcast;
- reconnect storm setelah deploy/outage.

Load test harus mencakup reconnect storm dan authorization channel, bukan hanya koneksi idle.

## Failure Runbook

### Conflict Meningkat

1. identifikasi entity/action;
2. periksa duplicate UI submit/retry;
3. periksa transaction/lock duration;
4. verifikasi version token dan event ordering;
5. mitigasi tanpa menonaktifkan integrity check.

### Reverb Tidak Tersedia

1. UI menandai reconnecting;
2. aktifkan fallback terkontrol;
3. periksa proxy, process, Redis, connection limit;
4. restart graceful bila diperlukan;
5. client melakukan satu resync setelah pulih.

### Outbox Menumpuk

1. ukur oldest unpublished event;
2. hentikan retry storm;
3. periksa publisher/Queue/Reverb;
4. proses ulang secara idempotent;
5. reconciliation version memastikan tidak ada state terlewat.

## Definition of Done

- concurrency strategy ditetapkan per mutation;
- lock order dan transaction boundary terdokumentasi;
- 409 contract serta UX tersedia;
- event dikirim setelah commit/outbox sesuai criticality;
- channel authorization dan data minimization lulus;
- reconnect/resync/duplicate/out-of-order test lulus;
- capacity dan alert threshold tersedia.
