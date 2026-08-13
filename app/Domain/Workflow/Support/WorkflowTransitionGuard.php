<?php

namespace App\Domain\Workflow\Support;

use App\Enums\AuditorStatus;
use App\Enums\CompanionStatus;
use App\Enums\EntryStatus;
use InvalidArgumentException;

class WorkflowTransitionGuard
{
    public function ensureAllowed(string $trackCode, ?string $fromStatus, string $toStatus): void
    {
        if ($fromStatus === $toStatus) {
            return;
        }

        $allowedTargets = $this->transitions()[$trackCode][$fromStatus ?? '__INITIAL__'] ?? [];

        if (! in_array($toStatus, $allowedTargets, true)) {
            throw new InvalidArgumentException("Transisi status {$trackCode} dari ".($fromStatus ?? 'awal')." ke {$toStatus} tidak diizinkan.");
        }
    }

    /** @return array<string, array<string, array<int, string>>> */
    private function transitions(): array
    {
        return [
            'ENTRY' => [
                '__INITIAL__' => [EntryStatus::ENTRY_NOT_STARTED->value],
                EntryStatus::ENTRY_NOT_STARTED->value => [EntryStatus::WAITING_CLIENT_DOCUMENTS->value],
                EntryStatus::WAITING_CLIENT_DOCUMENTS->value => [
                    EntryStatus::DOCUMENTS_INCOMPLETE->value,
                    EntryStatus::CREATING_SIHALAL_ACCOUNT->value,
                ],
                EntryStatus::DOCUMENTS_INCOMPLETE->value => [
                    EntryStatus::WAITING_CLIENT_DOCUMENTS->value,
                    EntryStatus::CREATING_SIHALAL_ACCOUNT->value,
                ],
                EntryStatus::CREATING_SIHALAL_ACCOUNT->value => [
                    EntryStatus::DOCUMENTS_INCOMPLETE->value,
                    EntryStatus::PREPARING_SJPH_MANUAL->value,
                ],
                EntryStatus::PREPARING_SJPH_MANUAL->value => [EntryStatus::INPUTTING_MATERIALS_PRODUCTS->value],
                EntryStatus::INPUTTING_MATERIALS_PRODUCTS->value => [EntryStatus::SUBMITTED_TO_LPH->value],
                EntryStatus::SUBMITTED_TO_LPH->value => [
                    EntryStatus::DOCUMENT_REVISION->value,
                    EntryStatus::ENTRY_COMPLETED->value,
                ],
                EntryStatus::DOCUMENT_REVISION->value => [EntryStatus::SUBMITTED_TO_LPH->value],
            ],
            'COMPANION' => [
                '__INITIAL__' => [CompanionStatus::COMPANION_NOT_PROCESSED->value],
                CompanionStatus::COMPANION_NOT_PROCESSED->value => [CompanionStatus::WAITING_AUDIT_SCHEDULE->value],
                CompanionStatus::WAITING_AUDIT_SCHEDULE->value => [CompanionStatus::AUDIT_PREPARATION->value],
                CompanionStatus::AUDIT_PREPARATION->value => [
                    CompanionStatus::FIELD_EVIDENCE_INCOMPLETE->value,
                    CompanionStatus::AUDIT_SCHEDULED->value,
                ],
                CompanionStatus::FIELD_EVIDENCE_INCOMPLETE->value => [CompanionStatus::AUDIT_SCHEDULED->value],
                CompanionStatus::AUDIT_SCHEDULED->value => [CompanionStatus::AUDIT_IN_PROGRESS->value],
                CompanionStatus::AUDIT_IN_PROGRESS->value => [CompanionStatus::AUDIT_COMPLETED->value],
                CompanionStatus::AUDIT_COMPLETED->value => [CompanionStatus::ASSISTANCE_COMPLETED->value],
                CompanionStatus::ASSISTANCE_COMPLETED->value => [CompanionStatus::WAITING_CLIENT_CORRECTION->value],
                CompanionStatus::WAITING_CLIENT_CORRECTION->value => [CompanionStatus::ASSISTANCE_COMPLETED->value],
            ],
            'AUDITOR' => [
                '__INITIAL__' => [AuditorStatus::AUDITOR_NOT_PROCESSED->value],
                AuditorStatus::AUDITOR_NOT_PROCESSED->value => [AuditorStatus::DOCUMENT_REVIEW->value],
                AuditorStatus::DOCUMENT_REVIEW->value => [AuditorStatus::WAITING_FIELD_AUDIT->value],
                AuditorStatus::WAITING_FIELD_AUDIT->value => [
                    AuditorStatus::FIELD_AUDIT_COMPLETED->value,
                    AuditorStatus::NONCONFORMITY_FOUND->value,
                ],
                AuditorStatus::FIELD_AUDIT_COMPLETED->value => [
                    AuditorStatus::WAITING_CORRECTIVE_EVIDENCE->value,
                    AuditorStatus::AUDIT_REPORT_COMPLETED->value,
                ],
                AuditorStatus::NONCONFORMITY_FOUND->value => [
                    AuditorStatus::WAITING_CORRECTIVE_EVIDENCE->value,
                    AuditorStatus::AUDIT_REPORT_COMPLETED->value,
                ],
                AuditorStatus::WAITING_CORRECTIVE_EVIDENCE->value => [AuditorStatus::CORRECTION_ACCEPTED->value],
                AuditorStatus::CORRECTION_ACCEPTED->value => [
                    AuditorStatus::WAITING_CORRECTIVE_EVIDENCE->value,
                    AuditorStatus::AUDIT_REPORT_COMPLETED->value,
                ],
                AuditorStatus::AUDIT_REPORT_COMPLETED->value => [AuditorStatus::WAITING_FATWA_SESSION->value],
                AuditorStatus::WAITING_FATWA_SESSION->value => [AuditorStatus::FATWA_SESSION_COMPLETED->value],
                AuditorStatus::FATWA_SESSION_COMPLETED->value => [AuditorStatus::WAITING_BPJPH_ISSUANCE->value],
                AuditorStatus::WAITING_BPJPH_ISSUANCE->value => [AuditorStatus::HALAL_CERTIFICATE_ISSUED->value],
            ],
        ];
    }
}
