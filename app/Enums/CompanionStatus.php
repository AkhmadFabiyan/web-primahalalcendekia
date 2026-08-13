<?php

namespace App\Enums;

use App\Support\StatusColor;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum CompanionStatus: string implements HasColor, HasLabel
{
    case COMPANION_NOT_PROCESSED = 'COMPANION_NOT_PROCESSED';
    case WAITING_AUDIT_SCHEDULE = 'WAITING_AUDIT_SCHEDULE';
    case AUDIT_PREPARATION = 'AUDIT_PREPARATION';
    case FIELD_EVIDENCE_INCOMPLETE = 'FIELD_EVIDENCE_INCOMPLETE';
    case AUDIT_SCHEDULED = 'AUDIT_SCHEDULED';
    case AUDIT_IN_PROGRESS = 'AUDIT_IN_PROGRESS';
    case AUDIT_COMPLETED = 'AUDIT_COMPLETED';
    case WAITING_CLIENT_CORRECTION = 'WAITING_CLIENT_CORRECTION';
    case ASSISTANCE_COMPLETED = 'ASSISTANCE_COMPLETED';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::COMPANION_NOT_PROCESSED => 'Belum Diproses',
            self::WAITING_AUDIT_SCHEDULE => 'Menunggu Jadwal Audit',
            self::AUDIT_PREPARATION => 'Persiapan Audit',
            self::FIELD_EVIDENCE_INCOMPLETE => 'Bukti Lapangan Belum Lengkap',
            self::AUDIT_SCHEDULED => 'Jadwal Audit Ditentukan',
            self::AUDIT_IN_PROGRESS => 'Audit Berlangsung',
            self::AUDIT_COMPLETED => 'Audit Selesai',
            self::WAITING_CLIENT_CORRECTION => 'Menunggu Perbaikan Klien',
            self::ASSISTANCE_COMPLETED => 'Pendampingan Selesai',
        };
    }

    public function getProgress(): int
    {
        return match ($this) {
            self::COMPANION_NOT_PROCESSED => 0,
            self::WAITING_AUDIT_SCHEDULE => 15,
            self::AUDIT_PREPARATION => 30,
            self::FIELD_EVIDENCE_INCOMPLETE => 40,
            self::AUDIT_SCHEDULED => 55,
            self::AUDIT_IN_PROGRESS => 75,
            self::AUDIT_COMPLETED => 90,
            self::WAITING_CLIENT_CORRECTION => 95,
            self::ASSISTANCE_COMPLETED => 100,
        };
    }

    public function getColor(): string|array|null
    {
        return StatusColor::for($this);
    }
}
