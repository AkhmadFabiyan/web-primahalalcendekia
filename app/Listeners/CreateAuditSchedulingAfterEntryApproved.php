<?php

namespace App\Listeners;

use App\Domain\Tasks\Actions\CreateWorkflowTaskAction;
use App\Domain\Workflow\Events\WorkflowACompleted;
use App\Domain\Workflow\Support\WorkflowTransitionGuard;
use App\Enums\CompanionStatus;
use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\Task;
use App\Models\WorkflowHistory;
use App\Models\WorkflowStep;
use Illuminate\Support\Facades\DB;

class CreateAuditSchedulingAfterEntryApproved
{
    public function __construct(
        private readonly CreateWorkflowTaskAction $createWorkflowTask,
        private readonly WorkflowTransitionGuard $transitionGuard,
    ) {}

    public function handle(WorkflowACompleted $event): void
    {
        DB::transaction(function () use ($event): void {
            $auditTaskExists = Task::query()
                ->where('project_id', $event->project->id)
                ->whereIn('task_type', [
                    TaskType::AUDIT_SCHEDULING->value,
                    TaskType::AUDIT_ASSISTANCE->value,
                    TaskType::AUDITOR_REVIEW->value,
                ])
                ->whereIn('status', [
                    TaskStatus::TODO->value,
                    TaskStatus::IN_PROGRESS->value,
                    TaskStatus::COMPLETED->value,
                ])
                ->exists();

            if ($auditTaskExists) {
                return;
            }

            // Fallback untuk Project lama yang aktif sebelum workflow paralel berlaku.
            $this->advanceTracker($event, 'COMPANION', CompanionStatus::WAITING_AUDIT_SCHEDULE->value, CompanionStatus::WAITING_AUDIT_SCHEDULE->getProgress());
            $this->createWorkflowTask->execute(
                $event->project,
                TaskType::AUDIT_SCHEDULING,
                TaskPriority::HIGH,
                'Booking jadwal audit untuk Project lama yang belum memiliki antrean audit.',
            );
        });
    }

    private function advanceTracker(WorkflowACompleted $event, string $track, string $status, int $progress): void
    {
        $step = WorkflowStep::query()->where('project_id', $event->project->id)->where('track_code', $track)->lockForUpdate()->firstOrFail();
        if ($step->status === $status) {
            return;
        }
        $from = $step->status;
        $this->transitionGuard->ensureAllowed($track, $from, $status);
        $step->update(['status' => $status, 'last_changed_by' => $event->actor->id]);
        WorkflowHistory::create([
            'project_id' => $event->project->id, 'workflow_step_id' => $step->id,
            'from_status' => $from, 'to_status' => $status, 'actor_id' => $event->actor->id,
            'reason' => 'Plotting disetujui; tahap audit dibuka.',
            'metadata' => ['source' => 'SYSTEM', 'progress' => $progress],
        ]);
    }
}
