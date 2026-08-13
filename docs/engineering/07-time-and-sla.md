# Time, Timeout, and SLA

## Tujuan

Menetapkan aturan waktu teknis agar request, Queue, scheduler, dan workflow dapat diprediksi serta diaudit.

## Waktu Sistem

- Simpan timestamp database dalam UTC.
- Tampilkan waktu menggunakan timezone aplikasi/User yang dikonfigurasi.
- Gunakan tipe waktu immutable pada domain logic bila tersedia.
- Semua log, histori, dan event menyertakan timestamp dan timezone/UTC yang tidak ambigu.
- Deadline bisnis dihitung oleh service khusus dan mempertimbangkan hari kerja/libur jika kebijakan tersebut disetujui.

## Timeout

- Database query, HTTP client, Queue job, lock, dan upload memiliki timeout eksplisit.
- Timeout HTTP eksternal dibagi menjadi connect timeout dan total timeout.
- Request web tidak menunggu job berat.
- Lock memiliki masa berlaku dan owner yang dapat dilacak.
- Nilai final timeout ditetapkan dari baseline p99 dan karakteristik dependency, bukan satu angka global.

## Retry

- Retry hanya untuk kegagalan sementara dan operasi idempotent.
- Gunakan exponential backoff dengan jitter.
- Tetapkan maksimum percobaan dan batas waktu total.
- Validation error, authorization error, dan business conflict tidak di-retry.
- Job yang gagal permanen masuk failed queue dan menghasilkan alert sesuai severity.

## SLA Teknis

SLA/SLO final disetujui sebelum production. Minimal mencakup:

- availability aplikasi;
- latency p95/p99 endpoint kritis;
- error rate;
- waktu tunggu Queue;
- keberhasilan scheduler;
- RPO dan RTO backup/restore;
- waktu deteksi dan respons insiden.

## SLA Workflow

- `entered_at`, deadline, started_at, completed_at, dan assignment history menjadi dasar perhitungan.
- Perpindahan Assignment menutup rentang sebelumnya dan membuka rentang baru.
- Pause SLA harus memiliki alasan, actor, waktu mulai, dan waktu selesai.
- Reminder dan escalation dijalankan scheduler yang idempotent.
- Perhitungan SLA tidak memakai `updated_at` umum sebagai pengganti event bisnis.

## Clock Safety

- Server menggunakan sinkronisasi waktu.
- Idempotency, signature webhook, dan token expiry memberi toleransi clock skew yang terbatas.
- Test mencakup pergantian tanggal, akhir bulan/tahun, leap year, dan timezone boundary.

## Jenis Waktu

| Istilah | Definisi | Sumber |
|---|---|---|
| Event time | waktu kejadian bisnis terjadi | server/domain event |
| Processing time | waktu event diproses worker | Queue worker |
| Entered time | waktu Task masuk antrean | workflow transition |
| Started time | waktu pekerjaan dimulai | action User |
| Completed time | waktu selesai tervalidasi | domain service |
| Deadline | batas waktu bisnis hasil kalkulasi | SLA service |
| Observed time | waktu metric/log diterima | telemetry collector |

Perbedaan event time dan processing time digunakan untuk mengukur Queue delay. Jangan mengganti event time asli saat retry.

## Deadline Calculation

Input kalkulasi deadline:

- `entered_at` yang tervalidasi;
- kebijakan SLA berdasarkan task/step/service;
- kalender kerja, hari libur, jam operasional, dan timezone yang disetujui;
- pause interval yang sah;
- escalation level.

Output menyertakan deadline UTC, timezone tampilan, policy version, dan calculation trace. Perubahan policy tidak diam-diam mengubah deadline historis; recalculation harus eksplisit dan dicatat.

## Pause dan Resume

- Pause hanya melalui reason code resmi dan catatan.
- `paused_at`, actor, scope, dan expected resume tersedia.
- Resume menutup interval pause secara append-only.
- Total elapsed, paused, dan active duration dapat direkonsiliasi.
- User tanpa Permission tidak dapat menghentikan SLA.
- Project selesai/cancelled menutup timer sesuai business rule.

## SLI dan SLO Teknis

Contoh definisi awal:

| SLI | Perhitungan | Window |
|---|---|---|
| Availability | successful eligible requests / eligible requests | rolling 28 hari |
| Latency | persentase request di bawah threshold | rolling 28 hari |
| Queue freshness | job selesai sebelum age limit | harian/rolling |
| Scheduler reliability | successful expected runs / expected runs | harian |
| Realtime delivery | event diterima/diresync dalam threshold | rolling |
| Backup freshness | backup valid dalam umur maksimum | harian |

Validation 4xx, authorization denial yang benar, health probe, dan intentional cancellation didefinisikan apakah termasuk denominator sebelum SLO disahkan.

## Error Budget

- Error budget = toleransi kegagalan yang tersisa dari SLO.
- Burn rate cepat memicu alert segera; burn rate lambat memicu review.
- Saat budget hampir habis, prioritas beralih ke reliability dan regression prevention.
- Deployment berisiko tinggi dapat ditunda bila budget habis.
- Error budget tidak membenarkan pelanggaran keamanan atau integritas data.

## Timeout Hierarchy

Timeout luar harus sedikit lebih besar dari timeout dalam agar kegagalan dapat dikontrol:

```text
Client timeout
  > Reverse proxy timeout
    > Laravel request budget
      > external/database/cache operation timeout
```

Queue `timeout` harus lebih kecil dari `retry_after`/visibility timeout dengan margin aman. Nilai mismatch dapat menyebabkan job yang sama diproses paralel.

## Escalation Timeline

| Severity | Acknowledgement | Update cadence | Target tindakan awal |
|---|---|---|---|
| Critical | segera sesuai on-call policy | rapat | containment/rollback |
| High | cepat pada jam dukungan/on-call | berkala | mitigasi dan owner |
| Medium | dalam backlog/SLA tim | sesuai milestone | workaround/fix plan |
| Low | triage periodik | tidak wajib realtime | backlog |

Angka final ditetapkan Project Owner/operasional sesuai kesiapan support.

## Test Matrix

- deadline melewati tengah malam dan timezone berbeda;
- weekend/hari libur dan perubahan kalender;
- pause bertumpuk/invalid;
- reassignment dan `entered_at` baru;
- Queue retry mempertahankan event time;
- scheduler terlambat atau berjalan ganda;
- clock skew pada webhook;
- expired token/idempotency key boundary;
- SLO denominator dan maintenance window;
- heartbeat kedaluwarsa menjadi `UNKNOWN`.

## Definition of Done

- semua timestamp memiliki semantics dan timezone;
- deadline dapat dijelaskan melalui calculation trace;
- timeout hierarchy konsisten;
- retry tidak melebihi total time budget;
- SLI/SLO memiliki query dan owner;
- alert serta escalation diuji;
- Dashboard Sistem menampilkan freshness dan last successful run.
