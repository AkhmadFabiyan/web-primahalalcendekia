<?php

namespace App\Domain\Tasks\Actions;

use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\Task;

class CreateWorkflowTaskAction
{
    public function execute(
        Project $project,
        TaskType $taskType,
        TaskPriority $priority = TaskPriority::MEDIUM,
        ?string $description = null,
    ): Task {
        $existingTask = Task::query()
            ->where('project_id', $project->id)
            ->where('task_type', $taskType->value)
            ->whereIn('status', [TaskStatus::TODO->value, TaskStatus::IN_PROGRESS->value])
            ->lockForUpdate()
            ->first();

        $responsibleRole = $taskType->getResponsibleRole();
        $projectPicId = ProjectAssignment::query()
            ->where('project_id', $project->id)
            ->where('assignment_role', $responsibleRole)
            ->whereNull('ended_at')
            ->value('user_id');

        if ($existingTask) {
            if ($projectPicId && $existingTask->assigned_to !== $projectPicId) {
                $existingTask->update(['assigned_to' => $projectPicId]);
            }

            return $existingTask;
        }

        return Task::create([
            'project_id' => $project->id,
            'assigned_to' => $projectPicId,
            'responsible_role' => $responsibleRole,
            'task_type' => $taskType->value,
            'title' => $taskType->getLabel(),
            'description' => $description,
            'priority' => $priority->value,
            'status' => TaskStatus::TODO->value,
            'entered_at' => now(),
        ]);
    }
}
