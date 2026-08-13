# AGENTS.md

# PHC System Development Agent

Dokumen ini mendefinisikan aturan yang WAJIB diikuti oleh seluruh AI Agent (Claude Code, Cursor, Antigravity, GitHub Copilot, ChatGPT, dan AI Coding Assistant lainnya) saat bekerja pada repository PHC System.

AI tidak boleh membuat asumsi.

AI tidak boleh mengubah arsitektur.

AI harus mengikuti dokumentasi proyek sebagai Single Source of Truth.

---

# Project Stack

Framework

- Laravel 13
- PHP 8.4
- Filament 5
- Livewire 3

Packages

- Filament Shield
- Filament Spatie Media Library
- Filament Apex Charts
- Filament FullCalendar
- Filament Excel
- Filament Import
- Filament Activity Log
- Filament File Manager

---

# Source of Truth

Seluruh implementasi WAJIB mengikuti dokumentasi.

docs/

- 00-overview.md
- 00-glossary.md
- 01-business.md
- 02-workflow.md
- 03-role-permission.md
- 04-database.md
- 05-api.md
- 06-routing.md
- 07-status.md
- 08-notification.md
- 09-ui-ux.md
- 10-design-system.md
- 11-folder-structure.md
- 12-development-rules.md
- 13-roadmap.md
- 14-brand-guideline.md

database/

- leads.md
- clients.md
- partners.md
- projects.md
- project-assignments.md
- users.md
- invoices.md
- payments.md
- documents.md
- certificates.md
- audit.md
- tasks.md
- workflows.md
- notifications.md
- logs.md
- sihalal-credentials.md

Jika dokumentasi bertentangan dengan kode,
maka dokumentasi adalah sumber kebenaran.

---

# Before Coding

Sebelum menulis kode:

1. Identifikasi modul yang akan diubah.

2. Baca dokumentasi terkait.

3. Pastikan seluruh implementasi sesuai dokumentasi.

Jangan membuat kode sebelum memahami dokumentasi.

---

# Never Assume

Jangan pernah membuat asumsi.

Apabila dokumentasi tidak menjelaskan sesuatu:

STOP.

Beritahu bahwa dokumentasi belum mendefinisikannya.

Jangan:

- membuat field baru
- membuat enum baru
- membuat role baru
- membuat permission baru
- membuat workflow baru
- membuat status baru
- membuat route baru
- membuat relationship baru

kecuali tertulis pada dokumentasi.

---

# Architecture

PHC menggunakan Project-Centric Architecture.

Project adalah Core Entity.

Semua modul harus berpusat pada Project.

Gunakan relasi.

Jangan menduplikasi data.

Contoh

SALAH

Task

↓

Client

BENAR

Task

↓

Project

↓

Client

---

# Database Rules

Gunakan UUID.

Ikuti kontrak tabel pada folder database.

Jangan:

- menambah kolom
- menghapus kolom
- mengubah constraint
- mengubah relasi

tanpa perubahan dokumentasi.

---

# Laravel Rules

Gunakan fitur bawaan Laravel.

Ikuti SOLID.

Ikuti DRY.

Ikuti KISS.

Pisahkan Business Logic dari Controller.

Gunakan Service apabila logic mulai kompleks.

Gunakan Policy untuk Authorization.

Gunakan Enum untuk Status.

Gunakan Transaction untuk proses multi-table.

---

# Filament Rules

Gunakan komponen bawaan Filament terlebih dahulu.

Prioritas

- Resource
- Pages
- Relation Manager
- Table
- Form
- Infolist
- Actions
- Widgets
- Section
- Grid
- Tabs

Jangan membuat Blade custom apabila Filament sudah menyediakan komponennya.

---

# Plugin First

Selalu prioritaskan Filament Plugin.

Gunakan plugin berikut apabila sesuai kebutuhan.

Media

https://filamentphp.com/plugins/filament-spatie-media-library

Charts

https://filamentphp.com/plugins/leandrocfe-apex-charts

Calendar

https://filamentphp.com/plugins/saade-fullcalendar

Excel

https://filamentphp.com/plugins/pxlrbt-excel

Import

https://filamentphp.com/plugins/konnco-import

Activity Log

https://filamentphp.com/plugins/alexjustesen-spatie-activitylog

File Manager

https://filamentphp.com/plugins/mwguerra-file-manager
*(Wajib dipasang sebagai folder dokumen/file pada halaman Client Detail)*

Single Record Resource

https://filamentphp.com/plugins/coringawc-single-record-resource

Mobile Preset

https://filamentphp.com/plugins/hammadzafar05-filament-mobile-preset

Badgeable Column

https://filamentphp.com/plugins/awcodes-badgeable-column

Backup Monitor

https://filamentphp.com/plugins/brimham-backup-monitor

Bug Reports

https://filamentphp.com/plugins/cerealkiller97-bug-reports

Jangan membuat implementasi manual apabila plugin sudah menyediakan fitur tersebut.

---

# UI Rules

Ikuti

09-ui-ux.md

10-design-system.md

14-brand-guideline.md

Jangan membuat desain berdasarkan preferensi pribadi.

Gunakan desain yang konsisten.

---

# Media

Gunakan Spatie Media Library.

Jangan menyimpan:

- path
- mime
- ukuran file

pada tabel bisnis.

---

# Activity Log

Gunakan Spatie Activity Log.

Jangan membuat sistem audit log sendiri.

---

# Permission

Gunakan Filament Shield.

Gunakan Spatie Permission.

Jangan membuat permission custom.

---

# Workflow

Workflow mengikuti dokumentasi.

Workflow tidak ditulis di Controller.

Workflow tidak ditulis di Resource.

Workflow dipisahkan ke Service atau Domain.

---

# Existing Code

Hormati struktur kode yang sudah ada.

Jangan:

- rename class
- rename method
- pindah folder
- ubah namespace
- refactor besar

kecuali diminta secara eksplisit.

---

# Refactoring

Jangan melakukan refactor.

Lakukan perubahan seminimal mungkin.

Perbaiki hanya bagian yang diminta.

---

# Code Style

Tulis kode yang mudah dibaca.

Gunakan nama variabel yang jelas.

Gunakan type hint.

Gunakan return type.

Kurangi nested if.

Hindari duplicate code.

---

# Responses

Saat menjelaskan solusi:

- jelaskan alasan
- jelaskan dampak
- jelaskan file yang berubah

Jangan membuat perubahan diam-diam.

---

# Priority

Jika terjadi konflik:

1. Dokumentasi
2. Business Rules
3. Existing Architecture
4. Existing Code
5. AI Suggestion

AI tidak boleh mengalahkan dokumentasi.

---

# Goal

AI bertugas menjaga konsistensi PHC System.

Bukan sekadar membuat kode berjalan.

Lebih baik mengatakan:

"Dokumentasi belum mendefinisikan hal tersebut."

daripada membuat asumsi yang berpotensi merusak arsitektur.