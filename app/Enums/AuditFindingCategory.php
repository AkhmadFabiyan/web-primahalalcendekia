<?php

namespace App\Enums;

enum AuditFindingCategory: string
{
    case DOCUMENT = 'DOCUMENT';
    case PROCESS = 'PROCESS';
    case FACILITY = 'FACILITY';
    case OTHER = 'OTHER';

    public function label(): string
    {
        return match ($this) {
            self::DOCUMENT => 'Dokumen',
            self::PROCESS => 'Proses',
            self::FACILITY => 'Fasilitas',
            self::OTHER => 'Lainnya',
        };
    }
}
