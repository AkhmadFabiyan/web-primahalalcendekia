<?php

namespace App\Domain\Workflow\Actions;

use App\Domain\Workflow\Events\CompanionAuditSubmitted;
use App\Domain\Workflow\Support\WorkflowTransitionGuard;
use App\Enums\AuditFindingStatus;
use App\Enums\AuditorStatus;
use App\Enums\CompanionStatus;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\AuditChecklistItem;
use App\Models\AuditFinding;
use App\Models\AuditSchedule;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowHistory;
use App\Models\WorkflowStep;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class SubmitAuditResultAction
{
    public function __construct(private readonly WorkflowTransitionGuard $transitionGuard) {}

    /**
     * Submit audit assistance result.
     */
    public function execute(Project $project, User $actor): void
    {
        $submittedProject = DB::transaction(function () use ($project, $actor) {
            $lockedProject = Project::where('id', $project->id)->lockForUpdate()->firstOrFail();

            // 1. Validate active schedule
            $activeScheduleExists = AuditSchedule::where('project_id', $lockedProject->id)
                ->where('is_current', true)
                ->lockForUpdate()
                ->exists();

            if (! $activeScheduleExists) {
                throw new InvalidArgumentException('Tidak dapat submit: belum ada jadwal audit yang aktif.');
            }

            // 2. Validate all required checklists are completed
            $uncompletedRequiredChecklists = AuditChecklistItem::where('project_id', $lockedProject->id)
                ->where('is_required', true)
                ->where('is_completed', false)
                ->lockForUpdate()
                ->exists();

            if ($uncompletedRequiredChecklists) {
                throw new InvalidArgumentException('Tidak dapat submit: terdapat checklist wajib yang belum diselesaikan.');
            }

            // Temuan OPEN merupakan hasil awal yang memang harus ditinjau Auditor.
            // Hanya tindak lanjut revisi yang masih IN_PROGRESS yang memblokir submit.
            $unresolvedFindings = AuditFinding::where('project_id', $lockedProject->id)
                ->where('status', AuditFindingStatus::IN_PROGRESS->value)
                ->lockForUpdate()
                ->exists();

            if ($unresolvedFindings) {
                throw new InvalidArgumentException('Tidak dapat submit: masih ada bukti perbaikan temuan yang belum dikirim.');
            }

            $assistanceTask = Task::where('project_id', $lockedProject->id)
                ->where('task_type', TaskType::AUDIT_ASSISTANCE->value)
                ->where('status', TaskStatus::IN_PROGRESS->value)
                ->where('assigned_to', $actor->id)
                ->lockForUpdate()->first();

            if (! $assistanceTask && ! $actor->can('Override:Workflow')) {
                throw new InvalidArgumentException('Task Temuan Audit harus diambil oleh PIC Pendamping sebelum dikirim.');
            }

            $companionStep = WorkflowStep::where('project_id', $lockedProject->id)
                ->where('track_code', 'COMPANION')->lockForUpdate()->firstOrFail();
            if (! in_array($companionStep->status, [CompanionStatus::AUDIT_COMPLETED->value, CompanionStatus::WAITING_CLIENT_CORRECTION->value], true)) {
                throw new InvalidArgumentException('Pelaksanaan audit harus ditandai Selesai sebelum dikirim ke Auditor.');
            }

            if ($assistanceTask) {
                $assistanceTask->update([
                    'status' => TaskStatus::COMPLETED->value,
                    'completed_at' => now(),
                ]);
            }

            // 5. Update Workflow Step
            if ($companionStep && $companionStep->status !== CompanionStatus::ASSISTANCE_COMPLETED->value) {
                $oldStatus = $companionStep->status;
                $this->transitionGuard->ensureAllowed('COMPANION', $oldStatus, CompanionStatus::ASSISTANCE_COMPLETED->value);
                $companionStep->update([
                    'status' => CompanionStatus::ASSISTANCE_COMPLETED->value,
                    'completed_at' => now(),
                    'last_changed_by' => $actor->id,
                ]);

                WorkflowHistory::create([
                    'project_id' => $lockedProject->id,
                    'workflow_step_id' => $companionStep->id,
                    'from_status' => $oldStatus,
                    'to_status' => CompanionStatus::ASSISTANCE_COMPLETED->value,
                    'actor_id' => $actor->id,
                    'reason' => 'Submit hasil pendampingan audit',
                    'metadata' => [
                        'source' => 'USER',
                        'progress' => CompanionStatus::ASSISTANCE_COMPLETED->getProgress(),
                    ],
                ]);
            }

            $auditorStep = WorkflowStep::where('project_id', $lockedProject->id)
                ->where('track_code', 'AUDITOR')->lockForUpdate()->first();
            if ($auditorStep && $auditorStep->status === AuditorStatus::WAITING_CORRECTIVE_EVIDENCE->value) {
                $from = $auditorStep->status;
                $this->transitionGuard->ensureAllowed('AUDITOR', $from, AuditorStatus::CORRECTION_ACCEPTED->value);
                $auditorStep->update(['status' => AuditorStatus::CORRECTION_ACCEPTED->value, 'last_changed_by' => $actor->id]);
                WorkflowHistory::create([
                    'project_id' => $lockedProject->id, 'workflow_step_id' => $auditorStep->id,
                    'from_status' => $from, 'to_status' => AuditorStatus::CORRECTION_ACCEPTED->value,
                    'actor_id' => $actor->id, 'reason' => 'Bukti perbaikan selesai dan dikirim ulang ke Auditor.',
                    'metadata' => ['source' => 'SYSTEM', 'progress' => AuditorStatus::CORRECTION_ACCEPTED->getProgress()],
                ]);
            }

            return $lockedProject;
        });

        // 6. Dispatch event after commit
        DB::afterCommit(fn () => event(new CompanionAuditSubmitted($submittedProject)));
    }
}
