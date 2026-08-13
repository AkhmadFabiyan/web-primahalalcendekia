<?php

namespace App\Enums;

use App\Support\StatusColor;
use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum AuditorStatus: string implements HasColor, HasLabel
{
    case AUDITOR_NOT_PROCESSED = 'AUDITOR_NOT_PROCESSED';
    case DOCUMENT_REVIEW = 'DOCUMENT_REVIEW';
    case WAITING_FIELD_AUDIT = 'WAITING_FIELD_AUDIT';
    case FIELD_AUDIT_COMPLETED = 'FIELD_AUDIT_COMPLETED';
    case NONCONFORMITY_FOUND = 'NONCONFORMITY_FOUND';
    case WAITING_CORRECTIVE_EVIDENCE = 'WAITING_CORRECTIVE_EVIDENCE';
    case CORRECTION_ACCEPTED = 'CORRECTION_ACCEPTED';
    case AUDIT_REPORT_COMPLETED = 'AUDIT_REPORT_COMPLETED';
    case WAITING_FATWA_SESSION = 'WAITING_FATWA_SESSION';
    case FATWA_SESSION_COMPLETED = 'FATWA_SESSION_COMPLETED';
    case WAITING_BPJPH_ISSUANCE = 'WAITING_BPJPH_ISSUANCE';
    case HALAL_CERTIFICATE_ISSUED = 'HALAL_CERTIFICATE_ISSUED';

    public function getLabel(): ?string
    {
        return match ($this) {
            self::AUDITOR_NOT_PROCESSED => 'Belum Diproses',
            self::DOCUMENT_REVIEW => 'Pemeriksaan Dokumen',
            self::WAITING_FIELD_AUDIT => 'Menunggu Audit Lapangan',
            self::FIELD_AUDIT_COMPLETED => 'Audit Lapangan Selesai',
            self::NONCONFORMITY_FOUND => 'Ada Ketidaksesuaian',
            self::WAITING_CORRECTIVE_EVIDENCE => 'Menunggu Bukti Perbaikan',
            self::CORRECTION_ACCEPTED => 'Perbaikan Diterima',
            self::AUDIT_REPORT_COMPLETED => 'Laporan Audit Selesai',
            self::WAITING_FATWA_SESSION => 'Menunggu Sidang Fatwa',
            self::FATWA_SESSION_COMPLETED => 'Sidang Fatwa Selesai',
            self::WAITING_BPJPH_ISSUANCE => 'Menunggu Penerbitan BPJPH',
            self::HALAL_CERTIFICATE_ISSUED => 'Sertifikat Halal Terbit',
        };
    }

    public function getProgress(): int
    {
        return match ($this) {
            self::AUDITOR_NOT_PROCESSED => 0,
            self::DOCUMENT_REVIEW => 10,
            self::WAITING_FIELD_AUDIT => 20,
            self::FIELD_AUDIT_COMPLETED => 35,
            self::NONCONFORMITY_FOUND => 45,
            self::WAITING_CORRECTIVE_EVIDENCE => 55,
            self::CORRECTION_ACCEPTED => 65,
            self::AUDIT_REPORT_COMPLETED => 75,
            self::WAITING_FATWA_SESSION => 82,
            self::FATWA_SESSION_COMPLETED => 90,
            self::WAITING_BPJPH_ISSUANCE => 95,
            self::HALAL_CERTIFICATE_ISSUED => 100,
        };
    }

    public function getColor(): string|array|null
    {
        return StatusColor::for($this);
    }
}
