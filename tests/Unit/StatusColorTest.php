<?php

namespace Tests\Unit;

use App\Support\StatusColor;
use PHPUnit\Framework\TestCase;

class StatusColorTest extends TestCase
{
    public function test_global_status_colors_are_consistent(): void
    {
        $groups = [
            'gray' => [
                'DRAFT', 'TODO', 'ENTRY_NOT_STARTED', 'COMPANION_NOT_PROCESSED',
                'AUDITOR_NOT_PROCESSED', 'INACTIVE', 'ARCHIVED', 'Belum Tersimpan',
            ],
            'warning' => [
                'IN_PROGRESS', 'PENDING', 'PARTIAL', 'OPEN', 'WAITING_ACTIVATION',
                'DOCUMENTS_INCOMPLETE', 'Menunggu Pembayaran',
            ],
            'info' => [
                'PUBLISHED', 'ACTIVE', 'OPERATIONAL', 'SUBMITTED_TO_LPH', 'UPLOADED',
                'REPLACED', 'CERTIFICATE_ISSUED', 'HALAL_CERTIFICATE_ISSUED',
            ],
            'success' => [
                'DEAL', 'PAID', 'VERIFIED', 'COMPLETED', 'ENTRY_COMPLETED',
                'ASSISTANCE_COMPLETED', 'RESOLVED', 'ACCEPTED', 'Tersimpan', 'Lunas',
            ],
            'danger' => [
                'REJECTED', 'CANCELLED', 'DOCUMENT_REVISION', 'NONCONFORMITY_FOUND',
                'Ditolak', 'Batal', 'Error',
            ],
        ];

        foreach ($groups as $expectedColor => $statuses) {
            foreach ($statuses as $status) {
                $this->assertSame($expectedColor, StatusColor::for($status), $status);
            }
        }
    }
}
