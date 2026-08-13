<?php

namespace App\Domain\Tasks\Actions;

use App\Enums\TaskStatus;
use App\Events\TaskStarted;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\Task;
use App\Models\TaskAssignmentHistory;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;

class StartTaskAction
{
    public function execute(Task $task, User $user): void
    {
        $startedTask = DB::transaction(function () use ($task, $user) {
            // Lock the task to prevent race condition on "Kerjakan"
            $lockedTask = Task::where('id', $task->id)->lockForUpdate()->firstOrFail();

            // Only process if status is TODO
            if ($lockedTask->status !== TaskStatus::TODO) {
                return null;
            }

            if (! $user->can($lockedTask->task_type->getResponsiblePermission()) && ! $user->can('Override:Workflow')) {
                throw new AuthorizationException('User tidak berwenang mengambil tugas ini.');
            }

            // Lock the project to serialize assignments for this project
            $project = Project::where('id', $lockedTask->project_id)->lockForUpdate()->first();

            $now = now();

            // ProjectAssignment is the authoritative PIC for this Project and role.
            $activeAssignment = ProjectAssignment::where('project_id', $project->id)
                ->where('assignment_role', $lockedTask->responsible_role)
                ->whereNull('ended_at')
                ->lockForUpdate()
                ->first();

            if ($activeAssignment) {
                if ($activeAssignment->user_id !== $user->id) {
                    throw new AuthorizationException('Project sudah memiliki PIC aktif untuk role ini. Gunakan reassignment beralasan untuk mengganti PIC.');
                }
            } else {
                ProjectAssignment::create([
                    'project_id' => $project->id,
                    'user_id' => $user->id,
                    'assignment_role' => $lockedTask->responsible_role,
                    'assigned_by' => $user->id,
                    'assigned_at' => $now,
                ]);
            }

            $lockedTask->update([
                'status' => TaskStatus::IN_PROGRESS,
                'assigned_to' => $user->id,
                'started_at' => $now,
            ]);

            // Keep every active task for the same Project role in sync with its PIC.
            Task::query()
                ->where('project_id', $project->id)
                ->where('responsible_role', $lockedTask->responsible_role)
                ->whereKeyNot($lockedTask->id)
                ->whereIn('status', [TaskStatus::TODO->value, TaskStatus::IN_PROGRESS->value])
                ->update(['assigned_to' => $user->id]);

            TaskAssignmentHistory::create([
                'task_id' => $lockedTask->id,
                'from_user_id' => null,
                'to_user_id' => $user->id,
                'changed_by' => $user->id,
                'reason' => null,
                'entered_at' => $now,
            ]);

            return $lockedTask->fresh();
        });

        if ($startedTask) {
            event(new TaskStarted($startedTask, $user));
        }
    }
}
