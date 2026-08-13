<?php

namespace App\Domain\Workflow\Actions;

use App\Domain\Tasks\Actions\CreateWorkflowTaskAction;
use App\Domain\Workflow\Events\EntryHandoverCompleted;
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
use Illuminate\Support\Facades\DB;

class HandoverProjectToEntryAction
{
    public function __construct(
        private readonly CreateWorkflowTaskAction $createWorkflowTask,
        private readonly WorkflowTransitionGuard $transitionGuard,
    ) {}

    public function execute(Project $project, User $actor): bool
    {
        if (! $project->sihalalCredential()->exists() || $project->getDocumentModuleStatus() !== 'COMPLETE') {
            return false;
        }

        $step = WorkflowStep::query()
            ->where('project_id', $project->id)
            ->where('track_code', 'ENTRY')
            ->lockForUpdate()
            ->first();

        $entryTaskAlreadyExists = Task::query()
            ->where('project_id', $project->id)
            ->where('task_type', TaskType::SIHALAL_ENTRY->value)
            ->exists();

        if ($entryTaskAlreadyExists) {
            return false;
        }

        if (! $step) {
            throw new \InvalidArgumentException('Tracker Entry belum tersedia untuk handover.');
        }

        $previousStatus = $step->status;
        $this->transitionGuard->ensureAllowed('ENTRY', $step->status, EntryStatus::PREPARING_SJPH_MANUAL->value);

        $step->update([
            'status' => EntryStatus::PREPARING_SJPH_MANUAL->value,
            'last_changed_by' => $actor->id,
        ]);

        WorkflowHistory::create([
            'project_id' => $project->id,
            'workflow_step_id' => $step->id,
            'from_status' => $previousStatus,
            'to_status' => EntryStatus::PREPARING_SJPH_MANUAL->value,
            'actor_id' => $actor->id,
            'reason' => 'Dokumen dan akun SIHALAL lengkap; diserahkan ke Entry.',
            'metadata' => [
                'source' => 'SYSTEM',
                'from_progress' => null,
                'to_progress' => EntryStatus::PREPARING_SJPH_MANUAL->getProgress(),
                'override' => false,
            ],
        ]);

        $this->createWorkflowTask->execute(
            $project,
            TaskType::SIHALAL_ENTRY,
            TaskPriority::HIGH,
            'Lakukan Entry SIHALAL berdasarkan dokumen Project yang telah lengkap.',
        );

        Task::query()
            ->where('project_id', $project->id)
            ->whereIn('task_type', [
                TaskType::DOCUMENT_UPLOAD->value,
            ])
            ->whereIn('status', [TaskStatus::TODO->value, TaskStatus::IN_PROGRESS->value])
            ->update([
                'status' => TaskStatus::COMPLETED->value,
                'completed_at' => now(),
            ]);

        DB::afterCommit(
            fn () => event(new EntryHandoverCompleted($project, $actor)),
        );

        return true;
    }
}
