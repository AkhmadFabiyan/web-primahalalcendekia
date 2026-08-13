# Laravel Performance

## Tujuan

Menjadikan aplikasi Laravel cepat pada request web, Livewire/Filament, Queue, database, dan realtime dengan optimasi yang terukur serta aman.

## Performance Budget

Target awal pada environment production-like:

| Area | Target |
|---|---:|
| Time to First Byte halaman umum p95 | ≤ 500 ms |
| Endpoint detail p95 | ≤ 300 ms |
| List/filter p95 | ≤ 500 ms |
| Dashboard agregat p95 | ≤ 1.000 ms |
| Write/transisi p95 | ≤ 750 ms |
| Error rate aplikasi | < 1% di luar validation/authorization expected |
| Query list normal | Target ≤ 15 query, diverifikasi per halaman |

Target final ditetapkan setelah baseline dengan volume data dan concurrency representatif. Optimasi dinilai menggunakan p95/p99, bukan hanya pengujian satu request lokal.

## Request Lifecycle

- Production menggunakan `APP_ENV=production` dan `APP_DEBUG=false`.
- Cache configuration, route, event, dan view melalui command optimasi Laravel yang kompatibel dengan versi terkunci.
- Composer autoloader dibuat optimized dan dependency development tidak dipasang di production.
- PHP OPcache wajib aktif dan dikonfigurasi berdasarkan memory serta ukuran codebase.
- Middleware global dijaga minimum; middleware mahal hanya pada route yang membutuhkan.
- Service provider tidak melakukan query database atau I/O berat saat boot.
- Container binding, config, dan translation tidak dibaca berulang dari disk pada hot path.

## Filament dan Livewire

- Table selalu memakai pagination dan eager loading selektif.
- Kolom, badge, accessor, dan policy tidak boleh memicu query per record.
- Search di-debounce dan request lama dibatalkan.
- Widget Dashboard dimuat bertahap tanpa request waterfall.
- Polling bawaan widget dinonaktifkan ketika data telah menggunakan Reverb.
- Payload state Livewire dijaga kecil; file dan dataset besar tidak disimpan sebagai component state.
- Drawer hanya mengambil detail ketika dibuka dan menggunakan summary data dari table untuk tampilan awal.

## Database

- Aktifkan slow query monitoring pada threshold yang ditetapkan dari baseline.
- Gunakan index berdasarkan filter/join/sort dan hasil `EXPLAIN`.
- Hilangkan N+1 melalui test query count pada halaman kritis.
- Dashboard dan laporan memakai base dataset/agregat yang sama.
- Connection limit worker web, Queue, scheduler, dan Reverb dihitung terhadap kapasitas database.
- Transaction dan row lock dibuat sesingkat mungkin.

## Redis, Cache, dan Session

- Redis digunakan untuk cache, Queue, rate limit, lock, dan dapat digunakan untuk session sesuai arsitektur environment.
- Namespace/prefix key memisahkan environment dan fungsi.
- Cache User/Client selalu memiliki scope yang aman.
- Cache stampede dicegah dengan atomic lock atau stale-while-revalidate pada data yang sesuai.
- TTL diberi jitter untuk mencegah banyak key kedaluwarsa bersamaan.
- Session blocking hanya digunakan pada route yang benar-benar membutuhkan serialisasi request session yang sama.
- Queue Redis menggunakan blocking wait yang wajar agar worker tidak terus-menerus melakukan polling kosong.
- Cache diinvalidasi berdasarkan domain event setelah commit, bukan refresh interval tetap.
- Dirty/no-op update tidak memicu invalidation, recompute, atau broadcast.
- Agregat Dashboard yang menerima burst event memakai debounce/coalescing dan unique job.
- Detail dependency map serta Dashboard Sistem mengikuti `13-event-driven-cache-and-system-dashboard.md`.

## Queue

- Email, broadcast, Notification, export, import, render PDF besar, webhook, dan integrasi eksternal diproses Queue.
- Job dikirim setelah commit jika bergantung pada data transaction.
- Pisahkan Queue berdasarkan karakteristik, misalnya `critical`, `default`, `broadcast`, `notifications`, `exports`, dan `integrations`.
- Worker memiliki concurrency, memory limit, timeout, retry, dan `retry_after` yang konsisten.
- Priority Queue mencegah export besar menahan broadcast atau Payment event.
- Deployment me-restart Queue worker agar memuat kode baru.

## Reverb

- Gunakan satu koneksi WebSocket per browser/application context.
- Private channel authorization dibuat ringan dan di-cache secara aman bila perlu.
- Broadcast payload kecil dan tidak membawa model graph lengkap.
- Broadcast masuk Queue prioritas agar response write tidak menunggu fan-out.
- Monitor connection count, message rate, memory, event loop lag, disconnect, dan reconnect.
- Reverse proxy mendukung WebSocket upgrade, timeout koneksi panjang, TLS, dan batas koneksi yang telah diuji.
- Scale horizontal Reverb hanya setelah load test menunjukkan kebutuhan; semua node memakai Redis/pub-sub yang konsisten sesuai arsitektur resmi.

## Response dan Asset

- Aktifkan Brotli/gzip untuk HTML, CSS, JavaScript, JSON, dan SVG yang layak dikompresi.
- Static asset menggunakan fingerprint/hash dan cache-control jangka panjang.
- Gambar diubah ke ukuran/format yang sesuai dan lazy-loaded.
- CDN dipertimbangkan untuk static/media setelah pola trafik jelas.
- Endpoint read-only publik atau scope aman dapat memakai response cache/ETag.
- Response berisi field yang diperlukan; relasi besar memakai endpoint/pagination tersendiri.

## Laravel Octane

Octane bukan syarat awal. Gunakan hanya jika profiling menunjukkan bootstrap/request lifecycle PHP-FPM menjadi bottleneck setelah query, payload, cache, dan Queue sudah dibenahi.

Sebelum mengaktifkan Octane:

- lakukan benchmark PHP-FPM versus Octane;
- audit singleton dan state mutable agar tidak bocor antar-request;
- audit memory growth dan worker recycling;
- pastikan package kompatibel dengan Laravel/PHP terkunci;
- sediakan restart dan rollback procedure;
- jalankan concurrency serta isolation test.

## Deployment Cepat dan Aman

- Build artifact dilakukan di CI, bukan pada request pertama production.
- Deployment bersifat atomic atau zero-downtime sesuai infrastructure.
- Warm cache setelah release.
- Restart/reload PHP worker, Queue worker, Reverb, dan Octane jika digunakan.
- Health/readiness baru hijau setelah migration, cache, worker, dan dependency siap.
- Pantau error, p95/p99, slow query, Queue age, memory, dan WebSocket setelah release.

## Performance Gate

Release diblokir apabila:

- endpoint kritis melewati budget secara material tanpa risk acceptance;
- terjadi N+1 pada halaman utama;
- query baru tidak memiliki index/plan yang layak;
- polling tetap aktif pada fitur yang sudah menerima event Reverb;
- proses berat masih menahan request sinkron;
- cache menyimpan data lintas scope User/Client;
- worker panjang tidak memiliki restart, memory limit, atau monitoring.

## Codebase Hygiene

File, package, provider, route, listener, component, asset, dan konfigurasi yang tidak digunakan menambah waktu discovery, install, build, cache, serta risiko maintenance. Audit cleanup dilakukan pada akhir phase dan sebelum release besar sesuai `12-codebase-hygiene.md`.

## Production Topology Baseline

```text
Client
  → TLS Reverse Proxy
    → PHP-FPM Laravel/Filament/Livewire
      → MySQL/MariaDB
      → Redis Cache/Lock/Queue
      → Object/Local Storage
    → Queue Workers
    → Scheduler singleton
    → Laravel Reverb
```

Jumlah instance, CPU, memory, worker, dan connection limit ditentukan melalui capacity test. Setiap process type memiliki health check, log, restart policy, dan resource limit.

## PHP-FPM Tuning

- Process manager dipilih sesuai pola traffic dan memory per worker.
- `pm.max_children` dihitung dari memory tersedia, memory non-PHP, dan peak worker memory.
- Request timeout/recycle mencegah worker macet atau memory leak tanpa memotong request normal.
- OPcache memory dan max accelerated files cukup untuk codebase.
- Realpath cache disesuaikan dengan deployment layout.
- Development extension/profiler tidak aktif di production kecuali sampling terkontrol.

Konfigurasi tidak disalin dari internet tanpa benchmark pada artifact dan server target.

## Laravel Boot Audit

Audit waktu boot mencakup:

- jumlah service provider;
- package discovery;
- event/listener discovery;
- route count/cache;
- config read;
- view compilation;
- container binding mahal;
- filesystem/network/database access saat boot.

Command deployment membangun cache resmi framework dan smoke test memastikan tidak ada config closure/dynamic behavior yang rusak.

## Benchmark Methodology

### Dataset

- jumlah Client/Project representatif;
- distribusi status/workflow;
- banyak Assignment, Document, Invoice, dan Payment;
- Client Mitra dengan pasangan Invoice;
- histori panjang dan filter periode.

### Traffic Model

- read/write ratio;
- concurrent User per Role;
- ramp-up bertahap;
- sustained load;
- burst Dashboard/login/event;
- WebSocket connection dan fan-out;
- background Queue bersamaan.

### Hasil

Catat throughput, p50/p95/p99, error, CPU, memory, DB/Redis connection, query, lock, Queue age, cache hit, dan Reverb delivery. Benchmark yang mengabaikan Queue/realtime bukan representasi beban produksi.

## Page Budget Filament

| Komponen | Budget review |
|---|---|
| Table initial | pagination, summary field, query count |
| Filter/search | index, debounce, cancellation |
| Drawer | lazy detail, no duplicate full table query |
| Widget | shared aggregate, no polling jika realtime |
| Form | validation round trip minimal dan scoped |
| Action | transaction singkat, side effect Queue |

Setiap resource kritis memiliki query-count assertion atau profiling evidence.

## Cache Warmup

- Warm hanya key yang pasti digunakan dan aman.
- Jangan melakukan full-table warmup yang memperlambat deploy.
- Versioned key mencegah serving schema/payload lama.
- Warmup failure tidak boleh menandai release sehat tanpa fallback teruji.
- Recompute agregat besar dapat dilakukan sebelum traffic switch jika version baru terisolasi.

## Capacity Threshold

Warning/critical ditetapkan untuk CPU, memory, disk, DB connection, Redis memory/eviction, Queue age, Reverb connection, file descriptor, error rate, dan p95/p99. Threshold memiliki hysteresis agar alert tidak flapping.

## Regression Policy

- Bandingkan perubahan terhadap baseline build sebelumnya.
- Regression material pada endpoint kritis memblokir release atau membutuhkan risk acceptance.
- Perbaikan satu percentile tidak boleh menyembunyikan error/timeout meningkat.
- Kemenangan cache warm tetap diuji bersama cold cache.
- Hasil benchmark disimpan dengan commit, config, dataset, dan tool version.

## Performance Incident Runbook

1. tentukan scope route/User/release;
2. lihat saturation CPU/memory/connection;
3. pecah latency ke gateway, Laravel, query/cache, Queue, dan client;
4. periksa deploy/config/cache terbaru;
5. mitigasi melalui rollback, traffic protection, atau menonaktifkan fitur nonkritis;
6. verifikasi recovery terhadap SLO;
7. buat regression test dan capacity action.

## Definition of Done

- topology dan resource budget terdokumentasi;
- production config/caches tervalidasi;
- halaman kritis memenuhi p95/p99 dan query budget;
- Queue/realtime diuji bersama HTTP load;
- cold/warm cache serta failure mode diuji;
- metric, threshold, dan runbook tersedia;
- optimasi dapat diulang dari benchmark evidence.
