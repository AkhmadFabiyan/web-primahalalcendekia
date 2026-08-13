# Observability

## Tujuan

Membuat keamanan, performa, kegagalan, dan kapasitas sistem dapat dilihat serta ditindaklanjuti.

## Pilar

- Metrics untuk tren dan alert.
- Structured logs untuk investigasi.
- Trace/correlation ID untuk perjalanan request dan job.
- Health checks untuk dependency kritis.
- Activity Log untuk aktivitas bisnis; terpisah dari application log.

## Metrik Minimum

### HTTP

- request count dan rate;
- p50, p95, p99 latency;
- error rate per route/status;
- request/response size;
- rate-limit rejection.

### Database

- query count dan slow query;
- connection utilization;
- lock wait/deadlock;
- replication lag jika digunakan.

### Queue dan Scheduler

- queue depth dan oldest job age;
- processing duration;
- retry dan failed job;
- scheduler success/missed run.

### Business

- approval pembayaran pertama dan transisi Lead Deal berhasil/gagal;
- Project activation;
- Payment verification;
- workflow transition;
- Invoice/billing group completion;
- Certificate issuance.

Business metric harus menggunakan grain Project unik agar pasangan Invoice Mitra tidak menggandakan transaksi.

## Logging

- Gunakan JSON/structured log pada environment terkelola.
- Sertakan timestamp, level, environment, request ID, route/job, dan error code.
- Jangan mencatat credential, token, password, cookie, isi dokumen, atau bukti pembayaran.
- Gunakan sampling untuk log volume tinggi; error dan security event kritis tidak disampling.
- Retention dan akses log mengikuti klasifikasi data.

## Alert

Alert harus actionable dan memiliki owner, severity, threshold, runbook, serta jalur escalation.

Contoh kondisi:

- error rate/latency melewati SLO;
- failed job atau oldest job age tinggi;
- database connection/lock bermasalah;
- storage hampir penuh;
- backup atau scheduler gagal;
- login abuse, signature invalid, atau authorization anomaly.

## Dashboard Sistem dan Cache

- Browser mengambil satu snapshot lalu menerima perubahan melalui Laravel Reverb.
- Collector health berjalan server-side; browser tidak polling setiap service.
- Cache dan agregat diperbarui hanya setelah perubahan efektif.
- Heartbeat dengan hasil sama tidak menghasilkan broadcast berulang.
- Pantau cache hit/miss, invalidation, recompute duration, stale serve, eviction, dan lock contention.
- Detail event-driven cache dan Dashboard Sistem mengikuti `13-event-driven-cache-and-system-dashboard.md`.

## Runbook

Setiap alert Critical/High memiliki langkah:

1. konfirmasi dampak;
2. batasi kerusakan;
3. identifikasi release/dependency terkait;
4. rollback atau mitigasi;
5. verifikasi pemulihan;
6. catat timeline dan tindak lanjut.

## Telemetry Contract

Setiap telemetry record menggunakan field konsisten:

- timestamp UTC;
- environment dan service;
- release/build version;
- request/correlation/trace ID;
- route, command, job, atau event name;
- severity/status;
- duration dan outcome;
- actor/entity ID aman bila dibutuhkan;
- error code stabil;
- sampling indicator.

Nama field tidak boleh berbeda-beda antar module untuk konsep yang sama.

## Correlation Flow

```text
Browser action
  → HTTP request_id / trace_id
  → database transaction
  → domain event event_id
  → queued job dengan parent trace
  → broadcast/webhook delivery_id
  → client acknowledgement/resync
```

Trace lintas Queue tidak menyimpan session/token. Correlation ID bukan secret dan tidak menggantikan authorization.

## Log Level

| Level | Penggunaan |
|---|---|
| Debug | development/troubleshooting sementara; nonaktif atau sampling ketat di production |
| Info | lifecycle penting yang normal |
| Notice/Warning | kondisi tidak ideal tetapi service masih berjalan |
| Error | operasi gagal dan membutuhkan tindak lanjut |
| Critical | keamanan, integritas data, atau availability utama terdampak |

Business Activity Log tidak digandakan ke application log dengan payload lengkap.

## Metric Design

- Counter hanya naik, misalnya request/error/event total.
- Gauge untuk nilai saat ini, misalnya Queue depth atau connection count.
- Histogram untuk latency/size agar p50/p95/p99 dapat dihitung.
- Label dibatasi; jangan memakai User ID, Client ID, URL bebas, atau exception message sebagai label metric berkardinalitas tinggi.
- Detail entity berada di log/trace terkontrol, bukan metric label.

## Dashboard Layer

| Dashboard | Audience | Fokus |
|---|---|---|
| Executive health | Super Admin/Direktur terbatas | availability, incident, capacity, release |
| Application | Engineering | HTTP, error, PHP worker, dependency |
| Database | Engineering/DB owner | connection, slow query, lock, growth |
| Queue/Reverb | Engineering/Operations | age, failure, throughput, connection/message |
| Security | authorized security/admin | auth abuse, denial, secret/dependency finding |
| Business flow | owner operasional | event success/failure tanpa data sensitif |

Dashboard UI aplikasi mengikuti `13-event-driven-cache-and-system-dashboard.md`; telemetry backend dapat memakai collector/metric store khusus sesuai phase.

## Alert Quality

Alert yang baik memiliki:

- dampak User/bisnis;
- threshold dan observation window;
- evidence link/query;
- owner/on-call;
- runbook;
- deduplication fingerprint;
- recovery condition.

Hindari alert untuk setiap error tunggal yang tidak actionable. Gunakan rate, burn rate, age, atau state transition sesuai kasus.

## Retention

Retention dibedakan berdasarkan telemetry type, volume, klasifikasi data, kebutuhan audit, dan biaya. Security/audit evidence tidak mengikuti retention debug log. Penghapusan telemetry berjalan sebagai job terkontrol dan terukur.

## Observability Failure

- Telemetry pipeline gagal tidak boleh menjatuhkan request bisnis kecuali audit wajib tidak dapat dipenuhi pada action kritis.
- Buffer/retry memiliki batas agar memory/disk tidak penuh.
- Drop/sampling telemetry dicatat sebagai metric.
- Health collector yang hilang membuat status `UNKNOWN`.
- Alert jalur utama memiliki fallback channel untuk kegagalan monitoring kritis.

## Verification

- synthetic request menghasilkan trace lengkap;
- error sengaja menghasilkan alert sesuai threshold;
- log redaction diuji otomatis;
- label cardinality dan volume diuji;
- Queue trace terhubung ke request/event asal;
- release version muncul pada metric/log;
- monitoring failure tidak menyebabkan cascade;
- runbook drill menghasilkan recovery evidence.

## Definition of Done

- SLI dan telemetry contract tersedia;
- metric/log/trace cukup untuk menjelaskan kegagalan;
- data sensitif tidak terekam;
- dashboard dan alert memiliki owner;
- retention serta capacity telemetry ditetapkan;
- runbook diuji dan diperbarui dari incident/drill.
