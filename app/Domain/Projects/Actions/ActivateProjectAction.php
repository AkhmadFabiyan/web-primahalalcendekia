<?php

namespace App\Domain\Projects\Actions;

use App\Domain\Projects\Events\ProjectActivated;
use App\Enums\ProjectStatus;
use App\Models\Project;
use Illuminate\Support\Facades\DB;

class ActivateProjectAction
{
    /**
     * Activate a project if it is waiting for activation.
     */
    public function execute(Project $project): void
    {
        DB::transaction(function () use ($project) {
            // Re-fetch project within transaction with lock to prevent race conditions
            $lockedProject = Project::where('id', $project->id)->lockForUpdate()->first();

            if (! $lockedProject) {
                return;
            }

            // Only process if status is WAITING_ACTIVATION (Idempotent)
            if ($lockedProject->status !== ProjectStatus::WAITING_ACTIVATION) {
                return;
            }

            $lockedProject->update([
                'status' => ProjectStatus::ACTIVE,
                'activated_at' => now(),
            ]);

            // Fire domain event after successful activation
            DB::afterCommit(fn () => event(new ProjectActivated($lockedProject)));
        });
    }
}
