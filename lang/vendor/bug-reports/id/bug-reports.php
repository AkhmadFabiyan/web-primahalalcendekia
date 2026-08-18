<?php

declare(strict_types=1);

return [
    'navigation_label' => 'Laporan Masalah',
    'model_label' => 'Laporan Masalah',
    'plural_model_label' => 'Laporan Masalah',
    'report_button' => 'Laporkan Masalah',

    'priority' => [
        'low' => 'Rendah',
        'medium' => 'Sedang',
        'high' => 'Tinggi',
        'urgent' => 'Mendesak',
    ],

    'create' => [
        'title' => 'Laporkan Masalah',
        'breadcrumb' => 'Buat Laporan',
        'actions' => [
            'create' => 'Kirim Laporan',
            'create_another' => 'Kirim dan Buat Laporan Lain',
        ],
    ],

    'form' => [
        'title' => 'Masalah apa yang Anda temukan?',
        'title_placeholder' => 'Ceritakan masalahnya secara singkat, misalnya “Data tidak dapat disimpan”',
        'steps' => 'Apa yang Anda lakukan sebelum masalah muncul?',
        'steps_helper' => 'Tuliskan langkahnya secara berurutan agar masalah lebih mudah diperiksa.',
        'step_placeholder' => 'Contoh: Saya membuka halaman Penagihan & Pembayaran',
        'add_step' => 'Tambah Langkah',
        'screenshot' => 'Tangkapan Layar (Opsional)',
        'screenshot_helper' => 'Tangkapan layar membantu kami memahami masalah dengan lebih cepat.',
        'priority' => 'Tingkat Kepentingan',
        'priority_helper' => 'Seberapa mendesak masalah ini perlu ditangani?',
    ],

    'table' => [
        'problem' => 'Masalah',
        'priority' => 'Tingkat Kepentingan',
        'github' => 'GitHub',
        'state' => 'Penanganan',
        'state_pending' => 'Sedang Ditangani',
        'state_resolved' => 'Selesai',
        'screenshot' => 'Tangkapan Layar',
        'version' => 'Versi Aplikasi',
        'reported_by' => 'Dilaporkan Oleh',
        'reported_at' => 'Tanggal Laporan',
        'empty' => 'Belum ada laporan masalah',
        'untriaged' => 'Belum Diperiksa',
    ],

    'stats' => [
        'untriaged' => 'Menunggu Pemeriksaan',
        'untriaged_description' => 'Laporan baru yang belum diperiksa',
        'burning' => 'Penting dan Mendesak',
        'burning_description' => 'Masalah aktif yang perlu segera ditangani',
        'in_progress' => 'Sedang Ditangani',
        'in_progress_description' => 'Sudah dibuatkan tiket penanganan',
        'resolved' => 'Selesai',
        'resolved_description' => 'Masalah telah ditutup',
    ],

    'filters' => [
        'priority' => 'Tingkat Kepentingan',
        'validated' => 'Masalah Terkonfirmasi',
        'validated_true' => 'Sudah dikonfirmasi',
        'validated_false' => 'Belum ditangani',
    ],

    'actions' => [
        'mark_as_real' => 'Konfirmasi Masalah',
        'mark_as_real_heading' => 'Konfirmasi sebagai masalah yang perlu ditangani?',
        'mark_as_real_description' => 'Tiket GitHub akan dibuat berdasarkan rincian laporan dan tingkat kepentingan di bawah ini.',
        'mark_as_real_submit' => 'Buat Tiket',
        'delete' => 'Hapus Laporan',
        'sync' => 'Selaraskan dengan GitHub',
        'open_issue' => 'Buka Tiket',
    ],

    'notifications' => [
        'reported' => 'Terima kasih. Laporan masalah berhasil dikirim.',
        'issue_created' => 'Tiket GitHub berhasil dibuat.',
        'issue_created_body' => 'Nomor tiket: #:number',
        'issue_failed' => 'Tiket GitHub belum berhasil dibuat.',
        'deleted' => 'Laporan masalah berhasil dihapus.',
        'synced' => 'Laporan berhasil diselaraskan dengan GitHub.',
        'synced_body' => ':count laporan berhasil diperbarui.',
        'sync_failed' => 'Laporan belum berhasil diselaraskan.',
    ],

    'issue' => [
        'not_configured' => 'Integrasi GitHub belum dikonfigurasi.',
        'details' => 'Rincian',
        'reported_by' => 'Dilaporkan oleh',
        'priority' => 'Tingkat kepentingan',
        'app_version' => 'Versi aplikasi',
        'reported_at' => 'Tanggal laporan',
        'steps' => 'Langkah untuk mengulang masalah',
        'no_steps' => '_Langkah belum diberikan._',
        'screenshot' => 'Tangkapan layar',
        'no_screenshot' => '_Tangkapan layar tidak tersedia._',
        'footer' => '_Dibuat otomatis dari laporan masalah dalam aplikasi #:id._',
        'unknown_reporter' => 'Tidak diketahui',
    ],
];
