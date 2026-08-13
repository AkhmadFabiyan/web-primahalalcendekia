<?php

namespace App\Domain\Workflow\Actions;

use App\Domain\Tasks\Actions\CreateWorkflowTaskAction;
use App\Domain\Workflow\Events\WorkflowACompleted;
use App\Domain\Workflow\Support\WorkflowTransitionGuard;
use App\Enums\EntryStatus;
use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowHistory;
use App\Models\WorkflowStep;
use Exception;
use Illuminate\Support\Facades\DB;

class ReviewEntryAction
{
    public function __construct(
        private readonly CreateWorkflowTaskAction $createWorkflowTask,
        private readonly WorkflowTransitionGuard $transitionGuard,
    ) {}

    /**
     * @throws Exception
     */
    public function execute(Task $task, User $actor, bool $isApproved, ?string $reason = null): void
    {
        DB::transaction(function () use ($task, $actor, $isApproved, $reason) {
            $lockedTask = Task::where('id', $task->id)->lockForUpdate()->first();

            if (! $lockedTask) {
                throw new Exception('Task tidak ditemukan.');
            }

            if ($lockedTask->task_type !== TaskType::SPV_ENTRY_REVIEW) {
                throw new Exception('Tipe task tidak valid.');
            }

            if ($lockedTask->status !== TaskStatus::IN_PROGRESS) {
                throw new Exception('Task belum dikerjakan (IN_PROGRESS).');
            }

            if ($lockedTask->assigned_to !== $actor->id && ! $actor->can('Override:Workflow')) {
                throw new Exception('Hanya SPV yang ditugaskan atau Super Admin yang dapat melakukan review.');
            }

            $project = Project::where('id', $lockedTask->project_id)->lockForUpdate()->first();

            $workflowStep = WorkflowStep::where('project_id', $project->id)
                ->where('track_code', 'ENTRY')
                ->lockForUpdate()
                ->first();

            if (! $workflowStep) {
                throw new Exception('Tracker Entry belum tersedia.');
            }

            if ($workflowStep->status !== EntryStatus::SUBMITTED_TO_LPH->value) {
                throw new Exception('Review hanya valid jika status Entry saat ini adalah SUBMITTED_TO_LPH.');
            }

            $oldStatusValue = $workflowStep->status;

            if ($isApproved) {
                $newStatus = EntryStatus::ENTRY_COMPLETED;
                $reasonText = $reason ?: 'Approve hasil Entry.';
            } else {
                if (empty(trim((string) $reason))) {
                    throw new Exception('Alasan revisi wajib diisi saat menolak (Revisi).');
                }
                $newStatus = EntryStatus::DOCUMENT_REVISION;
                $reasonText = trim($reason);
            }

            // Update status tracker
            $this->transitionGuard->ensureAllowed('ENTRY', $oldStatusValue, $newStatus->value);
            $workflowStep->update([
                'status' => $newStatus->value,
                'last_changed_by' => $actor->id,
            ]);

            // Create history
            WorkflowHistory::create([
                'project_id' => $project->id,
                'workflow_step_id' => $workflowStep->id,
                'from_status' => $oldStatusValue,
                'to_status' => $newStatus->value,
                'actor_id' => $actor->id,
                'reason' => $reasonText,
                'metadata' => [
                    'source' => 'TASK',
                    'progress' => $newStatus->getProgress(),
                ],
            ]);

            // Complete SPV Task
            $lockedTask->update([
                'status' => TaskStatus::COMPLETED->value,
                'completed_at' => now(),
            ]);

            if ($isApproved) {
                // Dispatch WorkflowACompleted event after commit
                DB::afterCommit(function () use ($project, $actor) {
                    event(new WorkflowACompleted($project, $actor));
                });
            } else {
                // Create new SIHALAL_ENTRY task for resubmit, assigned_to = null
                $this->createWorkflowTask->execute(
                    $project,
                    TaskType::SIHALAL_ENTRY,
                    TaskPriority::HIGH,
                    'Revisi Entry SIHALAL',
                );
            }
        });
    }
}
