<?php

namespace App\Domain\Projects\Actions;

use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;

class ClaimProjectRoleAction
{
    public function execute(Project $project, User $actor, string $role, string $permission): ProjectAssignment
    {
        return DB::transaction(function () use ($project, $actor, $role, $permission): ProjectAssignment {
            Project::query()->lockForUpdate()->findOrFail($project->id);

            if (! $actor->can($permission) && ! $actor->can('Override:Workflow')) {
                throw new AuthorizationException("User tidak memiliki permission {$permission}.");
            }

            $assignment = ProjectAssignment::query()
                ->where('project_id', $project->id)
                ->where('assignment_role', $role)
                ->whereNull('ended_at')
                ->lockForUpdate()
                ->first();

            if ($assignment) {
                if ($assignment->user_id !== $actor->id && ! $actor->can('Override:Workflow')) {
                    throw new AuthorizationException('Pekerjaan sudah diambil PIC lain.');
                }

                return $assignment;
            }

            return ProjectAssignment::create([
                'project_id' => $project->id,
                'user_id' => $actor->id,
                'assignment_role' => $role,
                'assigned_by' => $actor->id,
                'assigned_at' => now(),
            ]);
        });
    }
}
