<?php

namespace App\Support;

use App\Enums\AuditorStatus;
use App\Enums\CompanionStatus;
use App\Enums\EntryStatus;
use BackedEnum;
use Filament\Support\Contracts\HasLabel;

final class UiText
{
    public static function label(mixed $value): string
    {
        if ($value instanceof HasLabel) {
            return (string) $value->getLabel();
        }

        if ($value instanceof BackedEnum) {
            $value = $value->value;
        }

        if (! is_string($value) || $value === '') {
            return '—';
        }

        foreach ([EntryStatus::class, CompanionStatus::class, AuditorStatus::class] as $enum) {
            if ($case = $enum::tryFrom($value)) {
                return (string) $case->getLabel();
            }
        }

        return match ($value) {
            'ENTRY' => 'Entry',
            'COMPANION' => 'Pendamping',
            'AUDITOR' => 'Auditor',
            'created' => 'Dibuat',
            'updated' => 'Diperbarui',
            'deleted' => 'Dihapus',
            'restored' => 'Dipulihkan',
            'auth' => 'Akun & Keamanan',
            'login' => 'Masuk ke sistem',
            'logout' => 'Keluar dari sistem',
            'NOT_STARTED' => 'Belum Dimulai',
            'IN_PROGRESS' => 'Sedang Diproses',
            'COMPLETE', 'COMPLETED' => 'Selesai',
            default => $value,
        };
    }

    public static function activityDescription(?string $description, ?string $event = null): string
    {
        $knownEvent = self::label($event);

        if ($event && $knownEvent !== $event) {
            return $knownEvent;
        }

        return $description ?: 'Aktivitas sistem';
    }

    public static function activity(?string $subjectType, ?string $event, ?string $description = null): string
    {
        $subject = self::model($subjectType);

        return match ($event) {
            'created' => $subject.' ditambahkan',
            'updated' => $subject.' diperbarui',
            'deleted' => $subject.' dihapus',
            'restored' => $subject.' dipulihkan',
            default => self::activityDescription($description, $event),
        };
    }

    public static function model(?string $className): string
    {
        return match (class_basename((string) $className)) {
            'Activity' => 'Aktivitas',
            'AuditChecklistItem' => 'Daftar Pemeriksaan Audit',
            'AuditFinding' => 'Temuan Audit',
            'AuditSchedule' => 'Jadwal Audit',
            'Certificate' => 'Sertifikat',
            'Client' => 'Klien',
            'Document' => 'Dokumen',
            'Invoice' => 'Invoice',
            'Lead' => 'Calon Klien',
            'Payment' => 'Pembayaran',
            'Project' => 'Project',
            'Task' => 'Tugas',
            'User' => 'Pengguna',
            'WorkflowStep' => 'Tahap Proses',
            default => class_basename((string) $className) ?: 'Data',
        };
    }
}
