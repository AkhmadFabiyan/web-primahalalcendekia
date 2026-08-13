# Request Efficiency

## Tujuan

Mengurangi latency, bandwidth, query, dan pekerjaan sinkron pada setiap request.

## Performance Budget Awal

Budget ini adalah target teknis awal dan harus dikalibrasi melalui baseline production-like.

| Jenis operasi | Target p95 server-side |
|---|---:|
| Health/readiness | 100 ms |
| Detail sederhana | 300 ms |
| List terfilter | 500 ms |
| Dashboard agregat | 1.000 ms |
| Write/transisi status | 750 ms |
| Penerimaan upload | 1.500 ms di luar waktu transfer |

Proses yang konsisten melebihi 2 detik dan tidak harus langsung selesai dipindahkan ke Queue.

## Daftar dan Pencarian

- Pagination default 25 dan maksimum 100 record, kecuali endpoint khusus.
- Sorting hanya pada kolom allowlist yang memiliki dukungan index bila dibutuhkan.
- Filter memiliki jumlah, format, dan rentang tanggal maksimum.
- Search menggunakan kolom yang terdokumentasi; wildcard bebas pada banyak kolom dihindari.
- Response list menggunakan summary resource, bukan detail lengkap.
- Count mahal dipisahkan atau di-cache jika tidak wajib real-time.

## Dashboard

- Semua KPI/chart pada scope sama berasal dari base query/dataset yang sama.
- Hitung Project unik untuk mencegah duplikasi Assignment, Document, atau pasangan Invoice Mitra.
- Agregat mahal dapat diprecompute setelah event dan dibangun ulang.
- Gunakan lazy loading per panel, tetapi hindari waterfall request.
- Refresh otomatis memiliki interval wajar, berhenti saat tab tidak aktif, dan menggunakan backoff saat gagal.

## Write Request

- Validasi murah dilakukan sebelum query/lock mahal.
- Transaction dibuat sesingkat mungkin.
- Notification dan integrasi dikirim setelah commit.
- Request tidak menunggu pengiriman email, export, atau webhook.
- Response mengembalikan resource yang diperlukan, bukan reload seluruh halaman tanpa alasan.

## Frontend

- Debounce search dan batalkan request lama.
- Deduplicate request identik yang masih berjalan.
- Hindari refetch setelah mutation bila response telah membawa data final.
- Gunakan Laravel Reverb untuk server push; polling berkala bukan mekanisme utama pembaruan data.
- Event realtime membawa versi terbaru atau sinyal invalidasi sehingga browser hanya melakukan satu refetch bila diperlukan.
- Gunakan skeleton per bagian, bukan blocking spinner satu halaman.
- Prefetch hanya pada navigasi yang memiliki probabilitas tinggi dan tidak sensitif.

## Pengukuran

Setiap endpoint kritis mencatat:

- route name dan method;
- status code;
- latency;
- jumlah/durasi query;
- ukuran request/response;
- cache hit/miss;
- User/Client dalam bentuk ID aman bila diperlukan;
- request/correlation ID.

Aturan concurrency, reconnect, dan fallback dijelaskan pada `10-concurrency-and-realtime.md`.

## End-to-End Budget

Latency User dibagi menjadi:

```text
DNS/TLS + network upload + gateway + Laravel boot/middleware
+ authorization/validation + database/cache + serialization
+ network download + browser render
```

Server-side p95 saja tidak cukup. Halaman kritis juga mengukur TTFB, LCP, interaction latency, jumlah request, total transfer, dan waktu Livewire round trip.

## Request Inventory

Setiap halaman memiliki daftar request resmi:

| Item | Wajib dicatat |
|---|---|
| Initial page | route, payload, query count, cache behavior |
| Widget | trigger, dependency, lazy/realtime behavior |
| Search/filter | debounce, cancellation, page reset |
| Mutation | idempotency, conflict, response patch |
| Download/export | sync/Queue, ukuran maksimum, authorization |
| Realtime | channel, event, version, resync rule |

Request baru yang menduplikasi data existing harus dihapus atau digabung.

## Conditional Request

- Resource read-only dapat mengirim ETag/version.
- Client mengirim `If-None-Match`; server dapat mengembalikan 304 tanpa body.
- ETag User/Client-specific tidak boleh dipakai lintas scope.
- Mutation menggunakan concurrency token terpisah sesuai `10-concurrency-and-realtime.md`.
- Realtime event tidak selalu membutuhkan refetch jika patch aman dan version lengkap.

## Retry dari Client

- GET dapat di-retry terbatas untuk network failure dengan backoff/jitter.
- POST/PATCH hanya di-retry otomatis jika memiliki idempotency key dan contract mendukung.
- 4xx validation/authorization/conflict tidak di-retry tanpa perubahan input/state.
- Retry berhenti ketika tab offline, request dibatalkan, atau total retry budget habis.
- Banyak component tidak boleh melakukan retry storm terhadap dependency yang sama.

## Batching dan Coalescing

- Gabungkan request untuk data yang selalu tampil bersama jika authorization dan cache scope sama.
- Pisahkan payload besar/opsional agar initial render tidak tertahan.
- Burst perubahan filter hanya mengeksekusi request terakhir.
- Burst domain event pada satu agregat menghasilkan satu recompute job.
- Jangan membuat endpoint serba besar yang menggabungkan module dengan lifecycle berbeda.

## Upload dan Download

- Validasi ukuran sebelum transfer bila browser mengetahui ukuran file.
- Gunakan streaming untuk download besar.
- Signed URL berumur pendek dapat digunakan untuk storage yang mendukung setelah authorization.
- Progress upload berasal dari transfer event, bukan polling status terlalu rapat.
- Processing pasca-upload berjalan Queue dan statusnya didorong melalui Reverb.

## Failure Budget

| Masalah | Perilaku |
|---|---|
| Cache miss | satu recompute, request lain menunggu/serve stale |
| Database lambat | timeout, trace, dan circuit protection di layer yang sesuai |
| Reverb putus | reconnect lalu satu resync; polling fallback terkontrol |
| Request duplicate | deduplicate/idempotent response |
| Partial widget gagal | widget error state; halaman lain tetap berfungsi |
| Export lama | Queue dan progress event |

## Performance Test Scenario

- cold cache dan warm cache;
- list halaman pertama/terakhir dengan filter kombinasi;
- search saat User mengetik cepat;
- dashboard dengan data dan Assignment/Invoice banyak;
- upload maksimum dan koneksi lambat;
- concurrent mutation pada resource sama;
- Reverb disconnect/reconnect;
- degraded Redis/database/Queue;
- mobile network dan payload compression.

## Acceptance Criteria

- jumlah request initial page dan transfer size memiliki baseline;
- endpoint kritis memenuhi p95/p99 yang disetujui;
- tidak ada polling ketika WebSocket sehat;
- mutation tidak melakukan full-page refetch tanpa alasan;
- request duplicate dan retry tidak menggandakan side effect;
- trace dapat menghubungkan browser, HTTP, query, job, dan broadcast.
