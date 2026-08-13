<?php

namespace App\Domain\Workflow\Actions;

use App\Domain\Tasks\Actions\CreateWorkflowTaskAction;
use App\Domain\Workflow\Support\WorkflowTransitionGuard;
use App\Enums\AuditFindingStatus;
use App\Enums\AuditorStatus;
use App\Enums\CompanionStatus;
use App\Enums\LphInstitute;
use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\AuditFinding;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowHistory;
use App\Models\WorkflowStep;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class RejectAuditReviewAction
{
    public function __construct(
        private readonly CreateWorkflowTaskAction $createWorkflowTask,
        private readonly WorkflowTransitionGuard $transitionGuard,
    ) {}

    public function execute(
        Project $project,
        User $actor,
        array $findingIds,
        string $auditorName,
        LphInstitute $lphInstitute,
        string $reason
    ): void {
        if ($findingIds === []) {
            throw new InvalidArgumentException('Pilih minimal satu temuan yang perlu direvisi.');
        }

        DB::transaction(function () use ($project, $actor, $findingIds, $auditorName, $lphInstitute, $reason) {
            $lockedProject = Project::where('id', $project->id)->lockForUpdate()->firstOrFail();

            $auditorTask = Task::where('project_id', $lockedProject->id)
                ->where('task_type', TaskType::AUDITOR_REVIEW->value)
                ->where('status', TaskStatus::IN_PROGRESS->value)
                ->where('assigned_to', $actor->id)
                ->lockForUpdate()->first();
            if (! $auditorTask && ! $actor->can('Override:Workflow')) {
                throw new InvalidArgumentException('Task Review Auditor harus diambil oleh PIC Auditor sebelum meminta revisi.');
            }

            // 1. Set findings back to IN_PROGRESS
            if (! empty($findingIds)) {
                AuditFinding::where('project_id', $lockedProject->id)
                    ->whereIn('id', $findingIds)
                    ->lockForUpdate()
                    ->update([
                        'status' => AuditFindingStatus::IN_PROGRESS->value,
                    ]);
            }

            // 2. Complete AUDITOR_REVIEW task
            if ($auditorTask) {
                $auditorTask->update([
                    'status' => TaskStatus::COMPLETED->value,
                ]);
            }

            // 3. Set Auditor tracker to WAITING_CORRECTIVE_EVIDENCE
            $auditorStep = WorkflowStep::where('project_id', $lockedProject->id)
                ->where('track_code', 'AUDITOR')
                ->lockForUpdate()
                ->firstOrFail();

            $oldAuditorStatus = $auditorStep->status;
            if ($oldAuditorStatus !== AuditorStatus::WAITING_CORRECTIVE_EVIDENCE->value) {
                $this->transitionGuard->ensureAllowed('AUDITOR', $oldAuditorStatus, AuditorStatus::WAITING_CORRECTIVE_EVIDENCE->value);
                $auditorStep->update([
                    'status' => AuditorStatus::WAITING_CORRECTIVE_EVIDENCE->value,
                ]);

                WorkflowHistory::create([
                    'project_id' => $lockedProject->id,
                    'workflow_step_id' => $auditorStep->id,
                    'from_status' => $oldAuditorStatus,
                    'to_status' => AuditorStatus::WAITING_CORRECTIVE_EVIDENCE->value,
                    'actor_id' => $actor->id,
                    'reason' => $reason,
                    'metadata' => [
                        'source' => 'USER',
                        'progress' => AuditorStatus::WAITING_CORRECTIVE_EVIDENCE->getProgress(),
                        'auditor_name' => $auditorName,
                        'lph_name' => $lphInstitute->value,
                    ],
                ]);
            }

            // 4. Set Companion tracker to WAITING_CLIENT_CORRECTION
            $companionStep = WorkflowStep::where('project_id', $lockedProject->id)
                ->where('track_code', 'COMPANION')
                ->lockForUpdate()
                ->firstOrFail();

            $oldCompanionStatus = $companionStep->status;
            if ($oldCompanionStatus !== CompanionStatus::WAITING_CLIENT_CORRECTION->value) {
                $this->transitionGuard->ensureAllowed('COMPANION', $oldCompanionStatus, CompanionStatus::WAITING_CLIENT_CORRECTION->value);
                $companionStep->update([
                    'status' => CompanionStatus::WAITING_CLIENT_CORRECTION->value,
                ]);

                WorkflowHistory::create([
                    'project_id' => $lockedProject->id,
                    'workflow_step_id' => $companionStep->id,
                    'from_status' => $oldCompanionStatus,
                    'to_status' => CompanionStatus::WAITING_CLIENT_CORRECTION->value,
                    'actor_id' => $actor->id,
                    'reason' => 'Revisi dikembalikan oleh Auditor: '.$reason,
                    'metadata' => [
                        'source' => 'SYSTEM',
                        'progress' => CompanionStatus::WAITING_CLIENT_CORRECTION->getProgress(),
                    ],
                ]);
            }

            // 5. Create new AUDIT_ASSISTANCE task (idempotent for TODO/IN_PROGRESS)
            $this->createWorkflowTask->execute(
                $lockedProject,
                TaskType::AUDIT_ASSISTANCE,
                TaskPriority::HIGH,
                'Tindak lanjuti revisi dan bukti perbaikan dari Auditor.',
            );
        });
    }
}
