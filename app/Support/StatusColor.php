<?php

namespace App\Support;

use BackedEnum;

final class StatusColor
{
    public static function for(mixed $status): string
    {
        $value = strtoupper(trim((string) ($status instanceof BackedEnum ? $status->value : $status)));
        $value = str_replace([' ', '-'], '_', $value);

        return match (true) {
            self::containsAny($value, ['REJECT', 'DITOLAK', 'CANCEL', 'BATAL', 'REVISION', 'REVISI', 'ERROR', 'FAILED', 'GAGAL', 'NONCONFORMITY']) => 'danger',
            self::containsAny($value, ['DRAFT', 'BELUM', 'NOT_STARTED', 'NOT_PROCESSED', 'INACTIVE', 'TODO', 'ARCHIVED']) => 'gray',
            self::containsAny($value, ['WAITING', 'MENUNGGU', 'PENDING', 'IN_PROGRESS', 'PROSES', 'PARTIAL', 'SEBAGIAN', 'INCOMPLETE', 'OPEN']) => 'warning',
            self::containsAny($value, ['PUBLISHED', 'DITERBITKAN', 'ACTIVE', 'AKTIF', 'OPERATIONAL', 'SUBMITTED', 'SUBMIT', 'ISSUED', 'TERBIT', 'UPLOADED', 'DIUNGGAH', 'REPLACED', 'DIGANTI']) => 'info',
            self::containsAny($value, ['DEAL', 'PAID', 'LUNAS', 'VERIFIED', 'TERVERIFIKASI', 'COMPLETED', 'COMPLETE', 'SELESAI', 'RESOLVED', 'ACCEPTED', 'APPROVED', 'DISETUJUI', 'TERSIMPAN']) => 'success',
            default => 'warning',
        };
    }

    /** @param array<int, string> $needles */
    private static function containsAny(string $value, array $needles): bool
    {
        foreach ($needles as $needle) {
            if (str_contains($value, $needle)) {
                return true;
            }
        }

        return false;
    }
}
