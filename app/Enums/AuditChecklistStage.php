<?php

namespace App\Enums;

enum AuditChecklistStage: string
{
    case PREPARATION = 'PREPARATION';
    case EXECUTION = 'EXECUTION';

    public function label(): string
    {
        return match ($this) {
            self::PREPARATION => 'Persiapan Audit',
            self::EXECUTION => 'Pelaksanaan Audit',
        };
    }
}
