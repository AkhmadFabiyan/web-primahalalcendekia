# 11. Folder Structure

## Tujuan

Dokumen ini menetapkan struktur source code PHC System sebagai Laravel monolith berbasis Filament 5, Livewire 4, Volt, Blade, dan Alpine.js.

Dokumen ini menggantikan pola SPA React/TypeScript. File `.tsx`, React Hook, Axios client, React Provider, dan folder `src/` tidak digunakan.

---

# Arsitektur Kanonik

- Panel operasional dibuat dengan Filament 5.
- Interaksi UI internal dibuat dengan Filament Action, Livewire, atau Volt; UI tidak memanggil REST API PHC sendiri melalui Axios/fetch.
- Blade dipakai untuk view, layout, dan komponen pendukung.
- Alpine.js hanya untuk interaksi ringan di browser.
- REST API pada `routes/api.php` dan `app/Http/Controllers/Api/V1/` disediakan untuk integrasi atau konsumen eksternal yang disetujui, bukan sebagai backend khusus UI internal.
- Business rule berada pada Action/Service/Domain layer dan dipakai bersama oleh Filament, Livewire, queue, dan API controller.

Referensi kontrak integrasi: `05-api.md`.

---

# Struktur Root

```text
app/
bootstrap/
config/
database/
public/
resources/
routes/
storage/
tests/
```

Struktur mengikuti konvensi Laravel. Tidak ada folder root `src/`.

---

# Struktur `app/`

```text
app/
├── Actions/
├── Domain/
│   ├── Clients/
│   ├── Leads/
│   ├── Partners/
│   ├── Projects/
│   ├── Documents/
│   ├── Workflow/
│   ├── Tasks/
│   ├── Payments/
│   ├── Certificates/
│   ├── Notifications/
│   ├── Reports/
│   └── Settings/
├── Enums/
├── Events/
├── Filament/
│   ├── Pages/
│   ├── Resources/
│   └── Widgets/
├── Http/
│   ├── Controllers/
│   │   └── Api/
│   │       └── V1/
│   ├── Middleware/
│   └── Requests/
├── Jobs/
├── Listeners/
├── Livewire/
├── Models/
├── Notifications/
├── Policies/
├── Providers/
└── Support/
```

## Domain

Setiap domain bisnis berada di `app/Domain/{Domain}/`. Struktur internal dibuat hanya bila domain membutuhkannya:

```text
app/Domain/Projects/
├── Actions/
├── Data/
├── Queries/
├── Services/
└── Support/
```

Tidak semua domain wajib memiliki semua folder. Jangan membuat folder kosong atau domain baru tanpa kebutuhan yang didokumentasikan.

## Filament

- `app/Filament/Resources/`: Resource CRUD/panel yang diizinkan.
- `app/Filament/Pages/`: halaman panel yang bukan Resource.
- `app/Filament/Widgets/`: widget Dashboard.
- Form, table, action, dan infolist berada dekat Resource/Page yang menggunakannya sesuai konvensi Filament 5.

## HTTP

- `app/Http/Controllers/`: controller web bila diperlukan.
- `app/Http/Controllers/Api/V1/`: controller API integrasi yang mengikuti `05-api.md`.
- `app/Http/Requests/`: validasi request HTTP/API.
- `app/Http/Middleware/`: middleware Laravel.

## Livewire dan Volt

- `app/Livewire/`: class Livewire bila tidak memakai Volt.
- `resources/views/livewire/`: view atau single-file component Volt.
- Komponen tidak menyimpan business rule; panggil Action/Service domain.

## Model dan Data Pendukung

- `app/Models/`: Eloquent model dan relation.
- `app/Enums/`: enum yang telah didefinisikan pada `07-status.md` atau dokumen resmi lain.
- `app/Policies/`: otorisasi model/action.
- `app/Notifications/`: notifikasi Laravel.
- `app/Events/`, `app/Listeners/`, dan `app/Jobs/`: event-driven process dan pekerjaan asynchronous.
- `app/Support/`: helper lintas domain yang tidak mengandung business rule spesifik.

---

# Struktur `resources/`

```text
resources/
├── css/
│   └── app.css
├── js/
│   ├── app.js
│   └── bootstrap.js
└── views/
    ├── components/
    ├── filament/
    ├── livewire/
    └── layouts/
```

- Tailwind CSS dan asset frontend dibangun melalui Vite.
- JavaScript hanya untuk bootstrap, Alpine, atau kebutuhan browser yang tidak dapat ditangani Livewire/Filament.
- Jangan membuat API client Axios, React component, React hook, atau TypeScript SPA layer.

---

# Struktur `routes/`

```text
routes/
├── web.php
├── api.php
├── console.php
└── channels.php
```

- `web.php`: route web non-Filament bila diperlukan.
- Panel dan route Filament mengikuti konfigurasi panel Filament, bukan daftar route React.
- `api.php`: endpoint integrasi yang telah disetujui pada `05-api.md`.
- `channels.php`: authorization Reverb/broadcasting.

---

# Struktur `database/`

```text
database/
├── factories/
├── migrations/
└── seeders/
```

Migration hanya merealisasikan kontrak pada `04-database.md` dan seluruh file `database/*.md`. Seeder hanya membuat master data yang telah ditetapkan dokumentasi.

---

# Struktur `tests/`

```text
tests/
├── Feature/
│   ├── Filament/
│   ├── Http/
│   └── Livewire/
└── Unit/
    └── Domain/
```

Gunakan test Feature untuk panel, policy, route, dan API; gunakan test Unit untuk Action, Service, enum, dan rule domain.

---

# Konvensi Penamaan

- Namespace PHP mengikuti PSR-4 dan PascalCase: `App\Domain\Projects\Actions`.
- Nama class memakai PascalCase: `ActivateProjectAction`.
- Nama file PHP sama dengan class: `ActivateProjectAction.php`.
- Nama Blade menggunakan kebab-case: `project-summary.blade.php`.
- Nama migration mengikuti standar Laravel.
- Nama route memakai kebab-case dan parameter aman sesuai `06-routing.md`.
- Enum, role, status, dan task type tidak boleh dibuat sendiri; gunakan sumber resmi dokumentasi.

---

# Aturan Dependency

- Filament/Livewire/HTTP controller hanya mengorkestrasi input, authorization, dan response/UI.
- Action/Service domain menjadi pemilik business rule.
- Domain tidak memanggil Resource Filament atau komponen Livewire.
- API controller, Filament Action, Livewire component, Job, dan Listener menggunakan Action/Service domain yang sama.
- Resource antar domain berkomunikasi melalui Action, Event, relation model, atau query yang terdokumentasi; bukan melalui HTTP request internal ke API sendiri.

---

# Larangan

- Tidak menggunakan React, Next.js, React Hook, `.tsx`, atau React Provider.
- Tidak menggunakan Axios atau API service untuk UI internal.
- Tidak menggunakan folder root `src/`.
- Tidak menaruh business rule pada Blade, Filament Resource, Livewire component, controller, atau JavaScript.
- Tidak membuat route, tabel, enum, role, atau folder domain baru tanpa dokumentasi.

---

# Referensi

- `05-api.md`
- `06-routing.md`
- `10-design-system.md`
- `12-development-rules.md`
