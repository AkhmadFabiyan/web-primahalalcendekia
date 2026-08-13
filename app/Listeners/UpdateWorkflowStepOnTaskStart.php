<?php

namespace App\Listeners;

use App\Domain\Workflow\Support\WorkflowTransitionGuard;
use App\Enums\CompanionStatus;
use App\Enums\EntryStatus;
use App\Enums\ProjectStatus;
use App\Enums\TaskType;
use App\Events\TaskStarted;
use App\Models\WorkflowHistory;
use App\Models\WorkflowStep;
use Illuminate\Support\Facades\DB;

class UpdateWorkflowStepOnTaskStart
{
    public function __construct(private readonly WorkflowTransitionGuard $transitionGuard) {}

    /**
     * Handle the event.
     */
    public function handle(TaskStarted $event): void
    {
        if (! in_array($event->task->task_type, [TaskType::DOCUMENT_UPLOAD, TaskType::SIHALAL_ENTRY, TaskType::AUDIT_SCHEDULING, TaskType::AUDIT_ASSISTANCE], true)) {
            return;
        }

        DB::transaction(function () use ($event) {
            $project = $event->task->project;

            $trackCode = in_array($event->task->task_type, [TaskType::DOCUMENT_UPLOAD, TaskType::SIHALAL_ENTRY], true)
                ? 'ENTRY'
                : 'COMPANION';
            $workflowStep = WorkflowStep::where('project_id', $project->id)
                ->where('track_code', $trackCode)
                ->lockForUpdate()
                ->first();

            if ($workflowStep && is_null($workflowStep->started_at)) {
                $workflowStep->update([
                    'started_at' => now(),
                    'last_changed_by' => $event->user->id,
                ]);
            }

            $nextStatus = match ($event->task->task_type) {
                TaskType::DOCUMENT_UPLOAD => $workflowStep?->status === EntryStatus::ENTRY_NOT_STARTED->value
                    ? EntryStatus::WAITING_CLIENT_DOCUMENTS
                    : null,
                TaskType::AUDIT_SCHEDULING => $workflowStep?->status === CompanionStatus::WAITING_AUDIT_SCHEDULE->value
                    ? CompanionStatus::AUDIT_PREPARATION
                    : null,
                TaskType::AUDIT_ASSISTANCE => $workflowStep?->status === CompanionStatus::AUDIT_SCHEDULED->value
                    ? CompanionStatus::AUDIT_IN_PROGRESS
                    : null,
                default => null,
            };

            if ($workflowStep && $nextStatus && $workflowStep->status !== $nextStatus->value) {
                $from = $workflowStep->status;
                $this->transitionGuard->ensureAllowed($trackCode, $from, $nextStatus->value);
                $workflowStep->update(['status' => $nextStatus->value, 'last_changed_by' => $event->user->id]);
                WorkflowHistory::create([
                    'project_id' => $project->id, 'workflow_step_id' => $workflowStep->id,
                    'from_status' => $from, 'to_status' => $nextStatus->value,
                    'actor_id' => $event->user->id, 'reason' => 'Pekerjaan workflow mulai dikerjakan.',
                    'metadata' => ['source' => 'TASK', 'progress' => $nextStatus->getProgress()],
                ]);
            }

            // Change project status from ACTIVE to OPERATIONAL
            if ($project->status === ProjectStatus::ACTIVE) {
                $project->update(['status' => ProjectStatus::OPERATIONAL->value]);
            }
        });
    }
}
