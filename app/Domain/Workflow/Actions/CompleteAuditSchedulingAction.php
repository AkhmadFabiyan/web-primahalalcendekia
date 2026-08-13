<?php

namespace App\Domain\Workflow\Actions;

use App\Domain\Tasks\Actions\CreateWorkflowTaskAction;
use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\AuditSchedule;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CompleteAuditSchedulingAction
{
    public function __construct(
        private readonly CreateWorkflowTaskAction $createWorkflowTask,
    ) {}

    public function execute(Project $project, User $actor): void
    {
        DB::transaction(function () use ($project, $actor): void {
            $task = Task::query()
                ->where('project_id', $project->id)
                ->where('task_type', TaskType::AUDIT_SCHEDULING->value)
                ->where('status', TaskStatus::IN_PROGRESS->value)
                ->lockForUpdate()
                ->first();

            if (! $task) {
                throw new InvalidArgumentException('Booking Jadwal Audit tidak sedang dikerjakan.');
            }

            if ($task->assigned_to !== $actor->id && ! $actor->can('Override:Workflow')) {
                throw new InvalidArgumentException('Hanya PIC Booking Jadwal Audit yang dapat menyelesaikan proses ini.');
            }

            $hasCurrentSchedule = AuditSchedule::query()
                ->where('project_id', $project->id)
                ->where('is_current', true)
                ->lockForUpdate()
                ->exists();

            if (! $hasCurrentSchedule) {
                throw new InvalidArgumentException('Jadwal audit harus disimpan sebelum proses diselesaikan.');
            }

            $task->update([
                'status' => TaskStatus::COMPLETED->value,
                'completed_at' => now(),
            ]);

            $this->createWorkflowTask->execute(
                $project,
                TaskType::AUDIT_ASSISTANCE,
                TaskPriority::HIGH,
            );
        });
    }
}
