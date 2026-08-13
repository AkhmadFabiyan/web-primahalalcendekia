# Codebase Hygiene and Safe Cleanup

## Tujuan

Menjaga repository tetap kecil, jelas, cepat dibangun, dan bebas dari file, kode, dependency, asset, route, migration sementara, serta konfigurasi yang tidak digunakan.

Pembersihan wajib dilakukan berdasarkan bukti. File tidak boleh dihapus hanya karena nama atau lokasinya terlihat tidak terpakai.

## Ruang Lingkup

- file source yang tidak memiliki pemakai;
- class, method, import, variable, component, view, route, event, listener, job, policy, dan test mati;
- package Composer/NPM yang tidak digunakan;
- asset duplikat atau tidak direferensikan;
- konfigurasi, feature flag, dan environment variable lama;
- cache, artifact build, file sementara, debug output, dan generated file yang tidak perlu disimpan;
- dokumentasi usang atau duplikat;
- endpoint dan compatibility layer yang telah melalui proses deprecation.

## Bukan Target Penghapusan Otomatis

- migration yang pernah dijalankan di environment bersama;
- data produksi, backup, upload User, dokumen Project, bukti pembayaran, dan Sertifikat;
- Activity Log, Workflow History, Payment, Invoice, atau data audit;
- file yang dimuat secara dinamis melalui reflection, convention, service discovery, Blade/Livewire/Filament registration, config, route, Queue, scheduler, atau deployment;
- file legal, lisensi, security policy, dan runbook;
- dokumentasi sumber kebenaran yang masih berlaku.

## Klasifikasi Kandidat

| Kelas | Contoh | Tindakan |
|---|---|---|
| Aman | import/variable mati yang dibuktikan static analysis | Hapus dalam PR kecil |
| Perlu verifikasi | component, asset, route, listener, config | Cari referensi statis dan dinamis lalu uji |
| Berisiko tinggi | migration, public API, event contract, job, data historis | Deprecation dan migration plan |
| Dilarang otomatis | upload User, backup, audit trail, data transaksi | Retention policy dan persetujuan khusus |

## Proses Safe Cleanup

### 1. Inventaris

- Buat daftar kandidat beserta path, jenis, ukuran, dan alasan.
- Catat owner module dan phase/release terakhir yang menggunakannya.
- Pisahkan source, generated artifact, cache, dependency, dan data.

### 2. Pembuktian Tidak Digunakan

- Cari import, reference, route, config key, view name, event name, command, scheduler, Queue, dan asset URL.
- Jalankan static analysis dan unused dependency analysis.
- Periksa registration Filament, Livewire, service provider, Composer autoload, build manifest, dan deployment script.
- Periksa penggunaan dinamis yang tidak terdeteksi pencarian teks.
- Verifikasi observability/log untuk endpoint atau feature yang akan dihentikan jika relevan.

Satu hasil pencarian kosong bukan bukti yang cukup untuk file berisiko tinggi.

### 3. Deprecation

Untuk public API, route, event contract, config, atau fitur yang pernah dirilis:

1. tandai deprecated;
2. beri replacement dan batas waktu;
3. pantau penggunaan;
4. komunikasikan dampak;
5. hapus pada release yang telah disetujui.

### 4. Penghapusan

- Lakukan dalam commit/PR kecil dan terpisah dari perubahan fitur besar.
- Hapus referensi, test obsolete, config, dan dependency terkait secara konsisten.
- Jangan menghapus migration lama; gunakan migration baru untuk perubahan schema.
- Jangan menjalankan recursive delete terhadap path yang belum di-resolve dan diverifikasi.
- Pastikan penghapusan dapat dipulihkan melalui version control atau backup yang sesuai.

### 5. Verifikasi

- install dependency dari lockfile;
- build production;
- lint dan static analysis;
- unit, feature, integration, authorization, dan end-to-end test sesuai dampak;
- route/config/view/event cache build;
- smoke test seluruh role dan flow terkait;
- periksa bundle size, dependency count, image size, dan deployment artifact;
- monitor error setelah release.

## Generated File dan Cache

File berikut tidak disimpan dalam repository kecuali aturan tool menyatakan lain:

- runtime cache;
- log lokal;
- temporary upload;
- coverage output;
- hasil build yang dapat dibuat ulang;
- IDE/user-specific file;
- dependency vendor hasil install.

Daftar final mengikuti `.gitignore`, deployment strategy, dan kebutuhan artifact CI.

Pembersihan runtime dilakukan oleh scheduler/retention job terkontrol, bukan recursive delete bebas.

## Dependency Cleanup

Package boleh dihapus apabila:

- tidak digunakan oleh source, config, command, provider, build, test, atau deployment;
- bukan transitive requirement yang masih diperlukan;
- lockfile diperbarui secara sengaja;
- build dan test lulus;
- license/security tooling tidak bergantung padanya;
- rollback tetap tersedia.

## Asset Cleanup

- Gunakan hash manifest atau pencarian referensi untuk asset source.
- Periksa referensi dari Markdown, Blade, CSS, JavaScript, email, PDF, dan database template.
- Asset Media Library milik User bukan asset source dan tidak boleh dihapus menggunakan proses ini.
- Variant hasil transformasi dapat dibangun ulang hanya jika source asli dan aturan transformasi tersedia.

## Dokumentasi Cleanup

- Dokumen duplikat digabung ke sumber kebenaran dan semua link diperbarui.
- Dokumen historis yang masih diperlukan diberi label archived/deprecated, bukan langsung dihapus.
- Perubahan istilah memperbarui `../00-glossary.md` terlebih dahulu.
- Perubahan struktur folder memperbarui `../11-folder-structure.md`.

## Cleanup Gate

Penghapusan diblokir apabila:

- owner atau alasan penghapusan tidak jelas;
- masih ada referensi statis/dinamis yang belum dijelaskan;
- file termasuk data, audit, upload, atau migration historis;
- test/build tidak dapat dijalankan;
- tidak ada rollback/recovery path;
- public contract belum melewati deprecation;
- observability menunjukkan resource masih digunakan.

## Output Wajib

Setiap cleanup menghasilkan:

- daftar file/kode/dependency yang dihapus;
- alasan dan bukti tidak digunakan;
- hasil build/test;
- perubahan ukuran repository/bundle/artifact;
- risiko dan rollback plan;
- pembaruan dokumentasi terkait.

## Deletion Manifest

Setiap batch cleanup memiliki manifest:

| Field | Keterangan |
|---|---|
| Candidate | path/symbol/package/config key |
| Category | source, test, asset, dependency, config, artifact |
| Owner | module owner |
| Evidence | pencarian, static analysis, usage metric |
| Dynamic check | provider, reflection, route, event, scheduler, deployment |
| Risk | low/medium/high/forbidden |
| Replacement | jika deprecated/migrated |
| Recovery | git revert, artifact, backup, restore procedure |
| Verification | build/test/smoke/monitoring result |

Manifest masuk review dan release evidence.

## Detection Layers

### Static

- unused import/variable/method/class;
- unreachable code;
- duplicate symbol/asset;
- Composer/NPM dependency usage;
- route/view/component reference;
- config/environment key reference.

### Dynamic

- route/access metric;
- event/listener/job execution;
- feature flag usage;
- scheduler/command invocation;
- reflection/convention registration;
- production error after canary removal.

### Operational

- deployment script dan CI;
- backup/restore tool;
- monitoring/alert/runbook;
- manual finance/admin process;
- external consumer/API/webhook.

Ketiga layer diperiksa sesuai risk class.

## Staged Removal

Untuk kandidat medium/high:

1. tambahkan telemetry penggunaan;
2. tandai deprecated;
3. hentikan pembuatan referensi baru;
4. nonaktifkan di staging;
5. canary/feature flag di production jika aman;
6. observasi window;
7. hapus source/config/dependency;
8. observasi dan tutup manifest.

Feature flag lama ikut dihapus setelah rollout stabil agar tidak menjadi dead branch permanen.

## Database Cleanup Detail

- Migration lama tetap tersimpan.
- Kolom dihentikan melalui expand/migrate/contract lintas release.
- Writer berhenti menulis sebelum reader berhenti membaca bila compatibility diperlukan.
- Data backfill/reconciliation selesai sebelum constraint/column removal.
- Drop operation memiliki lock/duration analysis dan backup.
- Model, Resource, validation, export, cache, dan report diperiksa bersama schema.

## Asset dan Bundle Budget

Catat sebelum/sesudah:

- total source asset;
- JavaScript/CSS compressed size;
- font/icon variant;
- image source/derivative;
- Composer package/autoload class;
- container/deployment artifact size;
- install dan build duration.

Pengurangan ukuran bukan alasan menghapus accessibility, license, atau fallback yang masih diperlukan.

## False Positive Checklist

Sebelum menghapus kandidat yang tampak unused, periksa:

- string-based class/view/event name;
- Filament auto-discovery;
- Livewire component registration;
- Blade dynamic include;
- config-driven provider/driver;
- polymorphic relation;
- serialization/unserialization class;
- Queue job tertunda;
- scheduler/Artisan manual;
- webhook/public API consumer;
- test fixture/factory/seeder;
- deployment/restore script.

## Cleanup Metrics

- candidate ditemukan/diverifikasi/dihapus/ditolak;
- dependency count;
- source dan artifact size;
- build/install duration;
- static analysis warning;
- regression/rollback akibat cleanup;
- deprecated contract age;
- stale feature flag count.

## Definition of Ready

- manifest dan owner tersedia;
- risk class ditentukan;
- dynamic/operational usage dapat diperiksa;
- recovery path tersedia;
- observation window ditentukan untuk contract berisiko.

## Definition of Done

- referensi terkait dihapus konsisten;
- lockfile/config/dokumentasi diperbarui;
- build, test, cache build, dan smoke lulus;
- metric tidak menunjukkan penggunaan/regression;
- artifact delta tercatat;
- recovery tetap dapat dilakukan selama observation window;
- manifest ditutup reviewer.
