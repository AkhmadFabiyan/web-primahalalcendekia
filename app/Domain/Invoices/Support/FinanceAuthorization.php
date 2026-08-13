<?php

namespace App\Domain\Invoices\Support;

use App\Domain\Projects\Actions\ClaimProjectRoleAction;
use App\Enums\TaskType;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;

final class FinanceAuthorization
{
    public static function assignmentRole(): string
    {
        return TaskType::PAYMENT_FOLLOW_UP->getResponsibleRole();
    }

    public static function ensureCapability(User $actor, string $permission): void
    {
        if (! $actor->can($permission)) {
            throw new AuthorizationException('User tidak memiliki permission untuk menjalankan proses keuangan ini.');
        }
    }

    public static function ensureProjectOwnership(
        ?Project $project,
        User $actor,
        string $permission,
        bool $claimWhenAvailable = true,
    ): void {
        self::ensureCapability($actor, $permission);

        if (! $project || $actor->can('Override:Workflow')) {
            return;
        }

        $role = self::assignmentRole();
        $assignment = ProjectAssignment::query()
            ->where('project_id', $project->id)
            ->where('assignment_role', $role)
            ->whereNull('ended_at')
            ->first();

        if ($assignment && $assignment->user_id !== $actor->id) {
            throw new AuthorizationException('Project ini sudah ditangani PIC keuangan lain.');
        }

        if (! $assignment && $claimWhenAvailable) {
            app(ClaimProjectRoleAction::class)->execute($project, $actor, $role, $permission);
        }
    }

    public static function canManageProject(?User $actor, ?Project $project, string $permission): bool
    {
        if (! $actor?->can($permission)) {
            return false;
        }

        if (! $project || $actor->can('Override:Workflow')) {
            return true;
        }

        $assignments = $project->assignments()
            ->where('assignment_role', self::assignmentRole())
            ->whereNull('ended_at');

        return ! (clone $assignments)->exists()
            || $assignments->where('user_id', $actor->id)->exists();
    }
}
