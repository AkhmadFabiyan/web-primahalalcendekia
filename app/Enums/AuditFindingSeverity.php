<?php

namespace App\Enums;

enum AuditFindingSeverity: string
{
    case MINOR = 'MINOR';
    case MAJOR = 'MAJOR';

    public function label(): string
    {
        return match ($this) {
            self::MINOR => 'Ringan',
            self::MAJOR => 'Berat',
        };
    }
}
