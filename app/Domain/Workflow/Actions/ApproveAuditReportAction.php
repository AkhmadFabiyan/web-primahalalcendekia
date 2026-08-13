<?php

namespace App\Domain\Workflow\Actions;

use App\Domain\Workflow\Events\WorkflowBCompleted;
use App\Domain\Workflow\Support\WorkflowTransitionGuard;
use App\Enums\AuditFindingStatus;
use App\Enums\AuditorStatus;
use App\Enums\CompanionStatus;
use App\Enums\LphInstitute;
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

class ApproveAuditReportAction
{
    public function __construct(private readonly WorkflowTransitionGuard $transitionGuard) {}

    public function execute(
        Project $project,
        User $actor,
        string $auditorName,
        LphInstitute $lphInstitute,
        ?string $reason = null
    ): void {
        $submittedProject = DB::transaction(function () use ($project, $actor, $auditorName, $lphInstitute, $reason) {
            $lockedProject = Project::where('id', $project->id)->lockForUpdate()->firstOrFail();

            $auditorTask = Task::where('project_id', $lockedProject->id)
                ->where('task_type', TaskType::AUDITOR_REVIEW->value)
                ->where('status', TaskStatus::IN_PROGRESS->value)
                ->where('assigned_to', $actor->id)
                ->lockForUpdate()->first();
            if (! $auditorTask && ! $actor->can('Override:Workflow')) {
                throw new \InvalidArgumentException('Task Review Auditor harus diambil oleh PIC Auditor sebelum approval.');
            }

            $hasActiveSchedule = AuditSchedule::query()
                ->where('project_id', $lockedProject->id)
                ->where('is_current', true)
                ->lockForUpdate()
                ->exists();

            if (! $hasActiveSchedule) {
                throw new \InvalidArgumentException('Audit belum memiliki jadwal aktif.');
            }

            if (AuditChecklistItem::query()
                ->where('project_id', $lockedProject->id)
                ->where('is_required', true)
                ->where('is_completed', false)
                ->lockForUpdate()
                ->exists()) {
                throw new \InvalidArgumentException('Checklist audit wajib belum lengkap.');
            }

            if (AuditFinding::query()
                ->where('project_id', $lockedProject->id)
                ->where('status', AuditFindingStatus::IN_PROGRESS->value)
                ->lockForUpdate()
                ->exists()) {
                throw new \InvalidArgumentException('Bukti perbaikan temuan belum seluruhnya dikirim.');
            }

            AuditFinding::query()->where('project_id', $lockedProject->id)
                ->whereIn('status', [AuditFindingStatus::OPEN->value, AuditFindingStatus::RESOLVED->value])
                ->update(['status' => AuditFindingStatus::ACCEPTED->value]);

            $companionCompleted = WorkflowStep::query()
                ->where('project_id', $lockedProject->id)
                ->where('track_code', 'COMPANION')
                ->where('status', CompanionStatus::ASSISTANCE_COMPLETED->value)
                ->lockForUpdate()
                ->exists();

            if (! $companionCompleted) {
                throw new \InvalidArgumentException('Pendampingan harus berstatus Selesai sebelum laporan audit disetujui.');
            }

            // 1. Complete AUDITOR_REVIEW task
            if ($auditorTask) {
                $auditorTask->update([
                    'status' => TaskStatus::COMPLETED->value,
                    'completed_at' => now(),
                ]);
            }

            // 2. Set Auditor tracker to AUDIT_REPORT_COMPLETED (75%)
            $auditorStep = WorkflowStep::where('project_id', $lockedProject->id)
                ->where('track_code', 'AUDITOR')
                ->lockForUpdate()
                ->firstOrFail();

            $oldAuditorStatus = $auditorStep->status;
            if ($oldAuditorStatus !== AuditorStatus::AUDIT_REPORT_COMPLETED->value) {
                $this->transitionGuard->ensureAllowed('AUDITOR', $oldAuditorStatus, AuditorStatus::AUDIT_REPORT_COMPLETED->value);
                $auditorStep->update([
                    'status' => AuditorStatus::AUDIT_REPORT_COMPLETED->value,
                    'completed_at' => now(),
                    'last_changed_by' => $actor->id,
                ]);

                WorkflowHistory::create([
                    'project_id' => $lockedProject->id,
                    'workflow_step_id' => $auditorStep->id,
                    'from_status' => $oldAuditorStatus,
                    'to_status' => AuditorStatus::AUDIT_REPORT_COMPLETED->value,
                    'actor_id' => $actor->id,
                    'reason' => $reason ?? 'Approval Laporan Audit',
                    'metadata' => [
                        'source' => 'USER',
                        'progress' => AuditorStatus::AUDIT_REPORT_COMPLETED->getProgress(),
                        'auditor_name' => $auditorName,
                        'lph_name' => $lphInstitute->value,
                    ],
                ]);
            }

            return $lockedProject;
        });

        // 3. Dispatch WorkflowBCompleted event after commit
        DB::afterCommit(fn () => event(new WorkflowBCompleted($submittedProject)));
    }
}
