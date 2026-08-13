# Code Efficiency

## Tujuan

Menjaga kode mudah dibaca, hemat resource, mudah diuji, dan tidak memiliki kompleksitas yang tidak diperlukan.

## Urutan Optimasi

1. Pastikan hasil business rule benar.
2. Hilangkan pekerjaan atau request yang tidak diperlukan.
3. Perbaiki algoritma dan query.
4. Kurangi serialisasi, alokasi, dan transfer data.
5. Tambahkan cache hanya dengan aturan invalidation yang jelas.
6. Tambahkan concurrency atau infrastructure setelah bottleneck terbukti.

## Aturan Implementasi

- Business rule berada pada domain/service, bukan Component UI.
- Controller, Action, atau Livewire component dibuat tipis.
- Hindari query di loop dan pemanggilan service yang sama berulang dalam satu request.
- Gunakan eager loading selektif dan pilih kolom yang diperlukan.
- Gunakan iterator/chunk/cursor untuk dataset besar.
- Export, import, notifikasi massal, render PDF besar, dan integrasi eksternal berjalan di Queue.
- Enum, DTO, Form Request, Policy, dan service digunakan sesuai kebutuhan nyata.
- Jangan membuat abstraction sebelum terdapat pola berulang yang stabil.
- Jangan menambah compatibility layer untuk versi runtime di luar version lock.

## Batas Kompleksitas

Indikator refactor:

- method memiliki lebih dari satu tujuan bisnis;
- branch authorization/business rule tersebar di banyak layer;
- query yang sama disalin ke dashboard dan laporan;
- satu perubahan status membutuhkan modifikasi di banyak lokasi;
- dependency circular atau module mengakses internal module lain secara langsung.

## Cache

- Cache hanya untuk read-heavy data yang dapat dibangun ulang.
- Setiap key memiliki owner, TTL, scope tenant/Client, dan trigger invalidation.
- Permission, setting, master data, dan agregat Dashboard boleh di-cache sesuai risiko.
- Status workflow, saldo Invoice, dan data authorization tetap divalidasi dari sumber kebenaran.
- Cache miss harus aman dan menghasilkan data benar.

## Review Efisiensi

Review wajib memeriksa:

- jumlah query dan potensi N+1;
- payload dan field response;
- pekerjaan sinkron yang dapat dipindahkan ke Queue;
- operasi berulang dan duplikasi logic;
- kebutuhan index;
- invalidation cache;
- penggunaan memory pada import/export;
- adanya benchmark sebelum dan sesudah optimasi material.

## Arsitektur Eksekusi

```text
HTTP / Livewire Action
        ↓
Form Request / Input DTO
        ↓
Policy + Ownership + Assignment
        ↓
Application/Domain Service
        ↓
Repository/Query Object bila benar-benar dibutuhkan
        ↓
Model + Database Transaction
        ↓
Event/Job setelah commit
```

Layer tidak boleh melompati authorization atau menulis database dari presentation helper. Query object dipakai untuk query kompleks yang digunakan ulang, bukan sebagai wrapper kosong atas setiap model.

## Complexity Budget

Angka berikut adalah indikator review, bukan target untuk memecah kode secara mekanis:

| Indikator | Tindakan review |
|---|---|
| Method > 40 baris logika | periksa pemisahan tanggung jawab |
| Branch bersarang > 3 level | gunakan guard clause/state transition |
| Constructor dependency > 7 | periksa tanggung jawab service |
| Query > 3 lokasi | bentuk query object/base dataset |
| Business rule muncul > 1 layer | pindahkan ke satu domain service |
| Satu class berubah untuk banyak alasan | pecah berdasarkan capability |

Pengecualian wajib dijelaskan dalam review. Class kecil yang hanya meneruskan call tanpa memberi boundary atau nilai tidak perlu dibuat.

## Data Structure dan Algorithm

- Gunakan map/set untuk lookup berulang, bukan pencarian linear di loop besar.
- Hindari nested loop terhadap dataset database; pindahkan join/agregasi ke query yang terukur.
- Jangan memuat Collection penuh hanya untuk mengambil count, exists, min, atau max.
- Gunakan operasi bulk/upsert hanya jika business rule, event, dan audit tetap benar.
- Hindari serialisasi model graph; gunakan DTO/Resource dengan field eksplisit.
- Ubah data satu kali di boundary, bukan format ulang berulang pada setiap komponen.

## Profiling Workflow

1. Tetapkan endpoint/use case dan dataset representatif.
2. Rekam baseline latency, CPU, memory, query count, query time, dan payload.
3. Identifikasi bottleneck terbesar melalui profiler/trace.
4. Ubah satu kelompok penyebab.
5. Jalankan correctness dan performance test yang sama.
6. Bandingkan p50/p95/p99 serta resource cost.
7. Simpan hasil dan rollback jika tradeoff tidak layak.

Optimasi tanpa baseline tidak boleh menjadi alasan menambah cache, Queue, Octane, read replica, atau service baru.

## Memory dan Long-Running Worker

- Job tidak menyimpan model/collection besar lebih lama dari diperlukan.
- Lepaskan file handle, stream, dan temporary resource.
- Chunk size ditentukan melalui pengukuran memory dan query cost.
- Worker memiliki memory limit dan recycle policy.
- Singleton tidak menyimpan state request/User.
- Static cache lokal worker hanya untuk data immutable dan memiliki invalidation/restart strategy.

## Dependency Efficiency

Package baru harus menjawab:

- capability apa yang tidak layak dibuat dengan framework/core package;
- ukuran dependency tree dan autoload impact;
- maintenance, security, lisensi, dan compatibility;
- runtime boot/query/asset impact;
- cara menghapus atau menggantinya.

Satu helper kecil tidak membenarkan package besar. Package yang tidak digunakan mengikuti `12-codebase-hygiene.md`.

## Test dan Gate

- characterization test tersedia sebelum refactor berisiko;
- output business rule sebelum/sesudah identik;
- query-count test melindungi dari N+1;
- benchmark menggunakan warm dan cold cache;
- memory test mencakup dataset besar;
- static analysis tidak menambah error/baseline debt;
- perubahan mencatat keuntungan dan biaya kompleksitasnya.

## Definition of Done

- boundary dan ownership logika jelas;
- tidak ada duplikasi rule material;
- bottleneck yang ditargetkan memiliki bukti perbaikan;
- test fungsional dan performa relevan lulus;
- tidak ada dependency/abstraction baru tanpa alasan;
- observability cukup untuk mendeteksi regression.
