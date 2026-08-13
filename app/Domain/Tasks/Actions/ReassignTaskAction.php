<?php

namespace App\Domain\Tasks\Actions;

use App\Enums\TaskStatus;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\Task;
use App\Models\TaskAssignmentHistory;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ReassignTaskAction
{
    public function execute(Task $task, User $newUser, User $actor, ?string $reason = null): void
    {
        DB::transaction(function () use ($task, $newUser, $actor, $reason) {
            $lockedTask = Task::where('id', $task->id)->lockForUpdate()->first();

            if (! $newUser->can($lockedTask->task_type->getResponsiblePermission())) {
                throw new \InvalidArgumentException('PIC baru harus memiliki permission pemilik tugas.');
            }

            // Completed tasks retain their historical PIC.
            if ($lockedTask->status === TaskStatus::COMPLETED) {
                return;
            }

            $project = Project::where('id', $lockedTask->project_id)->lockForUpdate()->first();
            $now = now();

            $activeAssignment = ProjectAssignment::where('project_id', $project->id)
                ->where('assignment_role', $lockedTask->responsible_role)
                ->whereNull('ended_at')
                ->lockForUpdate()
                ->first();

            if ($activeAssignment?->user_id === $newUser->id) {
                return;
            }

            $oldUserId = $activeAssignment?->user_id;
            $activeAssignment?->update(['ended_at' => $now]);

            ProjectAssignment::create([
                'project_id' => $project->id,
                'user_id' => $newUser->id,
                'assignment_role' => $lockedTask->responsible_role,
                'assigned_by' => $actor->id,
                'assigned_at' => $now,
            ]);

            $activeTasks = Task::query()
                ->where('project_id', $project->id)
                ->where('responsible_role', $lockedTask->responsible_role)
                ->whereIn('status', [TaskStatus::TODO->value, TaskStatus::IN_PROGRESS->value])
                ->lockForUpdate()
                ->get();

            foreach ($activeTasks as $activeTask) {
                $taskOldUserId = $activeTask->assigned_to ?? $oldUserId;

                if ($taskOldUserId === $newUser->id) {
                    continue;
                }

                $activeTask->update(['assigned_to' => $newUser->id]);

                TaskAssignmentHistory::query()
                    ->where('task_id', $activeTask->id)
                    ->whereNull('ended_at')
                    ->update(['ended_at' => $now]);

                TaskAssignmentHistory::create([
                    'task_id' => $activeTask->id,
                    'from_user_id' => $taskOldUserId,
                    'to_user_id' => $newUser->id,
                    'changed_by' => $actor->id,
                    'reason' => $reason,
                    'entered_at' => $now,
                ]);
            }
        });
    }
}
