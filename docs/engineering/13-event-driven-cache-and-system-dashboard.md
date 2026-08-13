# Event-Driven Cache and System Dashboard

## Tujuan

Menetapkan cache yang hanya berubah ketika data sumber benar-benar berubah serta Dashboard Sistem yang menerima pembaruan melalui server push tanpa browser melakukan request berulang.

## Prinsip Cache

- Cache adalah salinan yang dapat dibangun ulang, bukan sumber kebenaran.
- Tidak ada perubahan data berarti tidak ada invalidation, recompute, job, atau broadcast.
- Perubahan yang menghasilkan nilai sama dianggap no-op dan tidak memicu cache/event.
- Invalidation dilakukan setelah database transaction berhasil commit.
- Invalidation harus spesifik terhadap entity, scope, dan agregat yang terdampak.
- TTL menjadi safety net, bukan mekanisme utama sinkronisasi.
- `cache:clear`/flush seluruh cache tidak digunakan pada alur aplikasi normal.

## Jenis Cache

| Jenis | Contoh | Strategi |
|---|---|---|
| Reference | Role, Permission, Settings, Document Type | Invalidasi saat master berubah |
| Entity | Ringkasan satu Client/Project/Invoice | Invalidasi berdasarkan entity ID dan version |
| Query | Daftar Client per filter | Versioned namespace per module/scope |
| Aggregate | KPI Dashboard dan chart | Recompute hanya untuk dimensi/periode terdampak |
| Response | Endpoint read-only yang aman | ETag/version dan scope User/Client |
| Session | Data sementara User | Terisolasi per session dan tidak dipakai sebagai data bisnis |

## Alur Perubahan

```text
Write Request
    ↓
Validasi dan transaction database
    ↓
Dirty check: apakah nilai efektif berubah?
    ├── Tidak → response, tanpa event dan tanpa cache refresh
    └── Ya
         ↓
       Commit
         ↓
       Domain Event setelah commit
         ↓
       Invalidasi key/version yang terdampak
         ↓
       Update agregat terdampak melalui Queue
         ↓
       Broadcast versi/snapshot baru melalui Reverb
```

## Dirty Check

Sebelum menulis dan mengirim event:

- normalisasi input;
- bandingkan field bisnis yang diizinkan;
- abaikan perubahan teknis yang tidak mengubah hasil, kecuali dibutuhkan audit;
- jangan mengubah `updated_at` jika tidak ada perubahan efektif;
- jangan membuat Workflow History atau Activity Log perubahan jika state sama;
- endpoint idempotent mengembalikan hasil existing tanpa side effect baru.

## Cache Key dan Version

Format minimum:

```text
{environment}:{module}:{scope}:{resource}:{resourceId}:{version}
```

`resourceId` wajib UUID/ULID atau identifier aman yang disetujui; tidak boleh angka berurutan.

Contoh scope:

- `global` untuk master non-sensitif;
- `user:{userId}` untuk data personal;
- `client:{clientId}` untuk Dashboard Klien;
- `project:{projectId}` untuk Project internal;
- `dashboard:operational:{filterHash}` untuk agregat organisasi.

Version dapat berasal dari counter namespace atau versi entity. Mengubah version membuat key lama tidak lagi dibaca tanpa harus mencari wildcard key. Key lama dibersihkan melalui TTL/retention job.

## Dependency Map

Setiap cache memiliki dependency yang terdokumentasi.

| Perubahan | Cache yang terdampak |
|---|---|
| Client | Entity Client, list Client terkait, Dashboard operasional |
| Workflow tracker | Entity Project, Task, KPI/chart operasional, Dashboard Klien terkait |
| Invoice/Payment | Entity Invoice, billing group, Dashboard Finance, Dashboard Klien terkait |
| Assignment | Task/User workload dan detail Project |
| Certificate | Project, Dashboard operasional/Klien, laporan Sertifikat |
| User/Permission | User session/permission cache sesuai kebijakan keamanan |

Invalidasi tidak boleh menyentuh scope Client lain yang tidak terdampak.

## Recompute

- Cache-aside: request pertama setelah invalidation menghitung nilai baru.
- Write-through/event projection: agregat kritis diperbarui oleh Queue setelah event.
- Banyak perubahan beruntun pada agregat yang sama menggunakan debounce/coalescing agar hanya job terakhir yang menghitung ulang.
- Job recompute menggunakan unique job/atomic lock untuk mencegah stampede.
- Jika cache stale masih aman, stale-while-revalidate boleh digunakan dengan fresh/stale window yang jelas.
- Nilai keuangan, authorization, dan prasyarat workflow selalu divalidasi dari sumber kebenaran sebelum write.

## Event dan Broadcast

Event invalidation minimum membawa:

- event ID;
- entity type dan ID;
- old/new version;
- changed fields yang aman;
- affected scopes/dimensions;
- occurred_at dan correlation ID.

Browser menerima event Reverb. Jika payload aman dan lengkap, state lokal diperbarui. Jika tidak, browser melakukan satu GET terotorisasi terhadap resource yang berubah.

Tidak ada broadcast jika nilai efektif tidak berubah. Event duplikat diabaikan menggunakan event ID/version.

## Dashboard Sistem

Dashboard Administrasi Sistem Super Admin memantau:

- application health dan versi runtime;
- HTTP request rate, p95/p99, dan error rate;
- database connection, slow query, lock, dan deadlock;
- Redis availability, memory, eviction, hit/miss ratio, dan lock failure;
- Queue depth, oldest job age, retry, dan failed job;
- scheduler last success dan missed run;
- Reverb connection, message rate, disconnect, dan event loop health;
- cache hit ratio, invalidation rate, recompute duration, stale serve, dan stampede prevention;
- storage usage dan upload failure;
- backup terakhir, umur backup, dan restore test terakhir;
- security event dan rate-limit rejection;
- release/build version serta waktu deployment.

Dashboard ini tidak menampilkan data bisnis sensitif yang tidak diperlukan untuk health monitoring.

## Cara Dashboard Memperoleh Data

Browser tidak memanggil endpoint health secara berkala.

1. Saat halaman dibuka, browser mengambil satu snapshot awal.
2. Server collector memperbarui `system_health_snapshot` atau metric store.
3. Hanya perubahan status atau nilai material yang dibroadcast melalui Reverb.
4. Browser menerapkan patch berdasarkan version.
5. Setelah reconnect, browser meminta satu delta/snapshot jika ada event terlewat.

## Heartbeat Infrastruktur

Health check server tetap memerlukan heartbeat terjadwal karena service yang mati tidak dapat mengirim event.

- Heartbeat dijalankan server-side, bukan polling dari setiap browser.
- Interval disesuaikan dengan kritikalitas, misalnya lebih rapat untuk database/Redis dan lebih jarang untuk backup/storage capacity.
- Hasil yang sama tidak menyebabkan broadcast berulang.
- Broadcast hanya ketika status berubah, threshold terlewati, atau summary window diperbarui.
- Jika heartbeat terlambat, status menjadi `UNKNOWN`, bukan dianggap sehat.

## Status Health

| Status | Keterangan |
|---|---|
| `HEALTHY` | Service memenuhi threshold |
| `DEGRADED` | Service tersedia tetapi mendekati/melewati warning |
| `CRITICAL` | Service gagal atau melewati threshold kritis |
| `UNKNOWN` | Heartbeat/metric tidak tersedia atau kedaluwarsa |

Status health adalah status teknis dan tidak ditambahkan ke enum bisnis `../07-status.md`.

## Alert Deduplikasi

- Alert dikirim ketika status berubah atau escalation timer tercapai.
- Kondisi sama tidak mengirim Notification berulang pada setiap heartbeat.
- Recovery menghasilkan satu event pemulihan.
- Alert memiliki fingerprint, first_seen_at, last_seen_at, count, owner, severity, dan acknowledgement.
- Flapping dikendalikan dengan hysteresis dan cooldown.

## Cache Security

- Jangan cache response antar-User tanpa scope yang benar.
- Key tidak memuat password, token, atau data rahasia mentah.
- Nominal Mitra dan Invoice Partner tidak masuk cache Dashboard Klien.
- Permission cache diinvalidasi segera setelah perubahan privilege.
- Data sensitif tidak menggunakan cache publik/CDN.
- Serialization hanya mengizinkan tipe yang telah ditinjau.

## Failure Mode

- Cache down: read yang aman jatuh ke database dengan rate/concurrency protection.
- Recompute gagal: simpan stale value jika aman, tandai degraded, dan retry terbatas.
- Reverb down: UI menampilkan reconnecting dan fallback polling terkontrol.
- Metric collector down: status menjadi unknown dan alert dikirim melalui jalur terpisah.
- Event terlambat/terbalik: terapkan hanya version yang lebih baru.

## Test Wajib

- update no-op tidak mengubah version dan tidak memicu invalidation/broadcast;
- perubahan satu Project hanya menginvalidasi scope terkait;
- perubahan Payment memperbarui Dashboard Finance dan Client yang benar;
- burst event menghasilkan satu recompute agregat melalui debounce;
- dua cache miss paralel tidak menyebabkan stampede;
- event setelah rollback tidak mengubah cache;
- Dashboard Klien tidak menerima cache/event Client lain;
- browser tidak melakukan polling saat WebSocket sehat;
- heartbeat yang sama tidak menghasilkan broadcast berulang;
- status health berubah menjadi unknown ketika heartbeat kedaluwarsa.

## Cache Record Contract

Setiap cache material minimal memiliki metadata konseptual:

```json
{
  "schema_version": 1,
  "source_version": 42,
  "generated_at": "2026-08-01T10:00:00Z",
  "expires_at": "2026-08-01T10:15:00Z",
  "scope": "client:uuid",
  "payload": {}
}
```

`schema_version` mencegah aplikasi baru membaca format cache lama. `source_version` mencegah event terlambat mengganti nilai baru.

## Invalidation Algorithm

```text
on DomainEvent after commit:
  validate event schema and version
  load dependency map for event type
  for each affected scope:
    atomically bump namespace/entity version
    enqueue unique/debounced projection job if aggregate is materialized
  broadcast CacheProjectionUpdated only after projection succeeds
```

Jika hanya invalidasi dilakukan tanpa projection, broadcast event entity dapat membuat browser mengambil snapshot baru. Consumer wajib idempotent.

## Projection State

Projection/agregat dapat menyimpan:

- projection name dan scope;
- source/event version terakhir;
- status `READY`, `BUILDING`, `STALE`, atau `FAILED`;
- started_at/completed_at;
- generated_at;
- failure count dan error code aman;
- payload/cache key aktif.

Status projection adalah status teknis dan bukan enum bisnis.

## Consistency Level

| Data | Tingkat konsistensi |
|---|---|
| Authorization/ownership | strong; selalu verifikasi sumber kebenaran |
| Payment/Invoice balance | strong untuk write dan final decision |
| Workflow transition | strong untuk state/transisi |
| Entity detail read | read-through/cache dengan version check |
| Dashboard KPI | eventual dengan freshness indicator |
| Telemetry health | eventual/time-window dengan `UNKNOWN` jika stale |

Dashboard selalu menampilkan `generated_at`/freshness. Eventual consistency tidak boleh disamarkan sebagai data real-time tanpa indikator.

## Dashboard Metric Catalog

| Domain | Metric | Type | Refresh source |
|---|---|---|---|
| HTTP | rate, error, p95/p99 | counter/histogram | request telemetry |
| DB | connections, slow query, locks | gauge/counter | collector/driver |
| Redis | memory, eviction, hit ratio | gauge/counter | collector |
| Queue | depth, oldest age, failed | gauge/counter | Queue events/collector |
| Reverb | connections, messages, disconnect | gauge/counter | Reverb telemetry |
| Cache | hit/miss, invalidation, recompute | counter/histogram | cache events |
| Scheduler | last success, missed | state/counter | scheduler event/heartbeat |
| Storage | usage, upload failure | gauge/counter | storage collector/event |
| Backup | freshness, restore drill | state/gauge | backup event/collector |
| Security | auth rejection, rate limit, anomaly | counter/state | security event |

## Heartbeat Policy

| Check class | Contoh | Pola |
|---|---|---|
| Critical dependency | database, Redis | interval pendek server-side |
| Worker | Queue, scheduler, Reverb | heartbeat dan event lifecycle |
| Capacity | disk/storage growth | interval menengah |
| Recovery | backup/restore proof | interval panjang berbasis jadwal |

Nilai interval ditentukan dari SLO dan biaya. Browser count tidak mengalikan jumlah check.

## Freshness dan Staleness

- `fresh_until`: data dianggap terkini.
- `stale_until`: data boleh disajikan dengan label stale sambil refresh.
- setelah `stale_until`: jangan tampilkan sebagai healthy; gunakan unknown/error.
- Perubahan status penting dapat bypass debounce.
- Nilai identik dapat memperbarui heartbeat timestamp internal tanpa broadcast payload ke browser.

## Stampede Protection

1. request melihat cache miss/stale;
2. satu owner memperoleh atomic lock;
3. owner menghitung projection;
4. request lain serve stale jika aman atau menunggu singkat;
5. owner menyimpan value/version lalu melepas lock;
6. failure tidak menghapus stale value yang masih dalam safety window.

Lock key, TTL, owner, wait limit, dan failure metric wajib tersedia.

## Dashboard Authorization

- Dashboard Sistem utama hanya untuk Super Admin.
- Direktur/Manager hanya menerima panel yang secara eksplisit diizinkan.
- Metric tidak memuat query text/data Client mentah jika tidak diperlukan.
- Link drill-down ke log/resource tetap melewati Permission dan scope.
- Channel Reverb health menggunakan private authorization.
- Export telemetry mengikuti classification dan retention.

## Reconciliation

Secara terjadwal dan setelah incident:

- hitung ulang projection dari database sumber;
- bandingkan nilai cache/materialized aggregate;
- catat mismatch dan scope;
- perbaiki atomik dengan version baru;
- telusuri event hilang/duplikat/out-of-order;
- tambah test atau control.

Reconciliation server-side bukan refresh browser dan tidak membroadcast bila hasil identik.

## Operational Runbook

### Hit Ratio Turun

1. identifikasi key/scope dan release;
2. cek invalidation terlalu luas atau TTL terlalu pendek;
3. cek schema/version churn;
4. verifikasi memory eviction;
5. perbaiki dependency map tanpa melakukan global flush rutin.

### Projection Tertinggal

1. cek Queue age/failed job;
2. cek debounce/unique lock macet;
3. ukur source version versus projection version;
4. jalankan rebuild scoped;
5. broadcast satu version terbaru setelah sukses.

### Dashboard Tidak Update

1. cek source event dan outbox;
2. cek projection/cache version;
3. cek Queue broadcast dan Reverb;
4. cek authorization channel;
5. lakukan resync snapshot;
6. jangan mengaktifkan polling agresif sebagai perbaikan permanen.

## Definition of Ready

- data source dan consistency level ditentukan;
- dependency map serta scope keamanan tersedia;
- metric freshness dan failure mode ditentukan;
- Reverb channel/event contract tersedia;
- rebuild/reconciliation strategy tersedia.

## Definition of Done

- no-op tidak memicu pekerjaan;
- invalidation tepat scope dan setelah commit;
- stampede/debounce/ordering test lulus;
- snapshot, push, reconnect, dan resync berfungsi;
- Dashboard menampilkan freshness dan unknown state;
- heartbeat server-side tidak menggandakan request browser;
- metric, alert, runbook, dan rebuild command tersedia.
