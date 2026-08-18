<?php

return [
    'navigation_label' => 'Cadangan Data',
    'title' => 'Riwayat Cadangan Data',

    'columns' => [
        'when' => 'Waktu Proses',
        'type' => 'Jenis Proses',
        'status' => 'Status',
        'backup' => 'Nama Cadangan',
        'disk' => 'Lokasi Penyimpanan',
        'size' => 'Ukuran',
        'message' => 'Keterangan',
    ],

    'types' => [
        'backup' => 'Pencadangan',
        'health_check' => 'Pemeriksaan Kondisi',
        'cleanup' => 'Pembersihan Arsip',
    ],

    'statuses' => [
        'success' => 'Berhasil',
        'failed' => 'Gagal',
        'healthy' => 'Baik',
        'unhealthy' => 'Perlu Diperiksa',
    ],

    'widget' => [
        'heading' => 'Cadangan Terakhir di Setiap Lokasi',
        'empty_title' => 'Belum ada cadangan data',
        'empty_value' => 'Belum ada proses yang tercatat',
        'empty_description' => 'Riwayat akan tampil setelah pencadangan pertama selesai dijalankan.',
        'failed' => 'Gagal',
        'default_disk' => 'Lokasi Utama',
        'unknown' => 'Tidak diketahui',
    ],
];
