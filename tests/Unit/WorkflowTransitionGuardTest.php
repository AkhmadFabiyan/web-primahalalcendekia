<?php

namespace Tests\Unit;

use App\Domain\Workflow\Support\WorkflowTransitionGuard;
use App\Enums\AuditorStatus;
use App\Enums\CompanionStatus;
use App\Enums\EntryStatus;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class WorkflowTransitionGuardTest extends TestCase
{
    public function test_it_accepts_valid_main_and_revision_transitions(): void
    {
        $guard = new WorkflowTransitionGuard;

        $guard->ensureAllowed('ENTRY', EntryStatus::ENTRY_NOT_STARTED->value, EntryStatus::WAITING_CLIENT_DOCUMENTS->value);
        $guard->ensureAllowed('ENTRY', EntryStatus::DOCUMENT_REVISION->value, EntryStatus::SUBMITTED_TO_LPH->value);
        $guard->ensureAllowed('COMPANION', CompanionStatus::AUDIT_PREPARATION->value, CompanionStatus::FIELD_EVIDENCE_INCOMPLETE->value);
        $guard->ensureAllowed('COMPANION', CompanionStatus::ASSISTANCE_COMPLETED->value, CompanionStatus::WAITING_CLIENT_CORRECTION->value);
        $guard->ensureAllowed('AUDITOR', AuditorStatus::WAITING_FIELD_AUDIT->value, AuditorStatus::NONCONFORMITY_FOUND->value);
        $guard->ensureAllowed('AUDITOR', AuditorStatus::CORRECTION_ACCEPTED->value, AuditorStatus::AUDIT_REPORT_COMPLETED->value);

        $this->addToAssertionCount(6);
    }

    public function test_it_rejects_status_jumps(): void
    {
        $guard = new WorkflowTransitionGuard;

        foreach ([
            ['ENTRY', EntryStatus::ENTRY_NOT_STARTED->value, EntryStatus::INPUTTING_MATERIALS_PRODUCTS->value],
            ['COMPANION', CompanionStatus::COMPANION_NOT_PROCESSED->value, CompanionStatus::AUDIT_SCHEDULED->value],
            ['AUDITOR', AuditorStatus::DOCUMENT_REVIEW->value, AuditorStatus::FIELD_AUDIT_COMPLETED->value],
        ] as [$track, $from, $to]) {
            try {
                $guard->ensureAllowed($track, $from, $to);
                $this->fail("Transisi {$track} seharusnya ditolak.");
            } catch (InvalidArgumentException) {
                $this->addToAssertionCount(1);
            }
        }
    }
}
