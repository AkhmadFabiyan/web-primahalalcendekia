# API Gateway Efficiency

## Tujuan

Menetapkan lapisan masuk yang aman, ringan, dan konsisten untuk web/API tanpa menambah infrastructure sebelum diperlukan.

## Arsitektur Bertahap

### Tahap Awal

Gunakan middleware Laravel sebagai application gateway untuk:

- authentication dan authorization;
- request ID;
- rate limiting;
- CORS/CSRF;
- ukuran request;
- version routing;
- structured access log;
- timeout dan error normalization.

### Tahap Integrasi

API gateway/reverse proxy terpisah dipertimbangkan pada Phase 38–39 hanya jika diperlukan untuk public API, banyak consumer, webhook, routing beberapa service, WAF, atau quota terpusat.

Keputusan menggunakan gateway terpisah wajib memiliki data trafik, model ancaman, biaya operasional, dan rollback plan.

## Rate Limit Class

Nilai final ditetapkan melalui load test dan konfigurasi environment.

| Kelas | Contoh | Kebijakan awal |
|---|---|---|
| Auth | Login/reset | Ketat per IP dan identitas |
| Read | List/detail/dashboard | Per User/token dan endpoint |
| Write | Update/upload | Lebih rendah dari read |
| Critical | Payment/status/account | Sangat ketat dan idempotent |
| Export | PDF/Excel | Quota rendah, diproses Queue |
| Webhook | Callback eksternal | Per provider, signature, dan replay guard |

Response limit menggunakan HTTP 429 dan header retry yang konsisten.

## Idempotency

Wajib untuk:

- konversi Lead menjadi Client/Project;
- pembuatan akun Klien;
- pembuatan Invoice otomatis;
- pencatatan Payment eksternal;
- perubahan status akibat callback;
- webhook masuk dan keluar.

Idempotency key diikat pada actor/consumer, endpoint, dan payload hash serta memiliki masa simpan yang ditentukan.

## Resilience

- Tetapkan timeout koneksi dan response; jangan menunggu tanpa batas.
- Retry hanya untuk operasi aman atau idempotent.
- Gunakan exponential backoff dengan jitter.
- Circuit breaker diterapkan hanya pada integrasi eksternal yang terbukti membutuhkan.
- Request eksternal yang tidak harus sinkron dipindahkan ke Queue.
- Gateway tidak menyimpan business rule PHC.

## Payload dan Kompresi

- Gunakan JSON ringkas dengan field allowlist.
- Aktifkan kompresi response teks di reverse proxy bila ukurannya menguntungkan.
- Jangan meneruskan upload besar melalui banyak hop tanpa kebutuhan.
- Terapkan pagination dan batas page size.
- Gunakan cache header/ETag hanya pada resource read-only yang aman.

## Request Pipeline

```text
TLS termination
  → trusted proxy validation
  → request ID
  → size/method/path validation
  → global/IP rate limit
  → authentication
  → token/Role/Permission limit
  → route policy dan ownership
  → schema validation
  → domain service
  → response normalization/compression
  → access metric dan audit yang sesuai
```

Urutan menempatkan pemeriksaan murah sebelum operasi database mahal tanpa mengurangi authorization pada resource.

## Routing dan Versioning

- Public API menggunakan prefix versi yang terdokumentasi.
- Versi menunjukkan perubahan contract, bukan versi deployment internal.
- Route lama memiliki deprecation date, usage metric, dan removal gate.
- Gateway tidak melakukan rewrite field bisnis tersembunyi yang membuat contract berbeda dari Laravel.
- Route internal dan public dipisahkan pada authentication, quota, dan observability.

## Quota Dimensions

Rate limit dapat disusun dari:

- IP untuk abuse sebelum authentication;
- User/session untuk web action;
- token/consumer untuk public API;
- endpoint class untuk operasi mahal;
- Client/Project untuk action idempotent tertentu;
- provider/event type untuk webhook.

Key tidak boleh hanya berdasarkan IP setelah authentication karena NAT dapat menghukum banyak User sah. Limit harus atomik dan response menyertakan informasi retry yang aman.

## Timeout Budget

Total timeout request dibagi ke setiap hop:

| Hop | Aturan |
|---|---|
| Proxy ke Laravel | lebih besar dari budget aplikasi dengan margin kecil |
| Laravel ke database/cache | timeout eksplisit dan lebih kecil dari total request |
| Laravel ke service eksternal | connect dan total timeout terpisah |
| Queue integration | timeout/retry independen dari request User |

Proxy timeout yang sangat panjang tidak boleh menutupi endpoint lambat. Export/import dipindahkan ke Queue dan mengembalikan job ID/status.

## Failure Contract

| Kondisi | Response/aksi |
|---|---|
| Rate limit | 429 dan retry metadata |
| Payload terlalu besar | 413 |
| Unsupported media | 415 |
| Validation | 422 dengan field error aman |
| Resource di luar scope | 404 |
| Version conflict | 409 |
| Dependency sementara gagal | 503 bila request tidak dapat dipenuhi |
| Timeout gateway | 504 dengan correlation ID |

Error body menggunakan format API resmi dan tidak membocorkan topology, exception, atau secret.

## WebSocket Gateway

- Endpoint Reverb dipisahkan dari HTTP biasa tetapi berada di bawah TLS/origin policy yang sama ketat.
- Reverse proxy mendukung upgrade header dan connection timeout panjang.
- Authentication channel dilakukan Laravel; gateway hanya melindungi transport.
- Connection limit dibedakan dari HTTP request rate.
- Monitor connection count, handshake rejection, message rate, disconnect, dan memory per connection.

## Observability dan Capacity

Per route/consumer catat request rate, accepted/rejected, latency upstream, response size, timeout, retry, dan status code. Capacity test mencakup burst, sustained traffic, slow client, large header/body, dan WebSocket connection target.

## Gateway Decision Record

Gateway terpisah hanya disetujui jika dokumen keputusan memuat:

- masalah dan bukti bottleneck/risk;
- alternatif middleware/reverse proxy yang ditolak;
- throughput dan connection target;
- availability, scaling, dan failure mode;
- biaya, owner, skill operasional, dan rollback;
- security boundary dan observability.

## Test Matrix

- bypass authentication/authorization melalui route alternatif;
- spoofed proxy header dan origin;
- rate limit concurrency dan counter atomik;
- duplicate idempotency key;
- body/header terlalu besar;
- timeout dan retry storm;
- malformed compression/content type;
- WebSocket unauthorized channel dan connection flood;
- graceful degradation ketika Redis/gateway/upstream gagal.
