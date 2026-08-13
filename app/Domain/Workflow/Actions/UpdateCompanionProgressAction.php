<?php

namespace App\Domain\Workflow\Actions;

use App\Domain\Workflow\Support\WorkflowTransitionGuard;
use App\Enums\CompanionStatus;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\User;
use App\Models\WorkflowHistory;
use App\Models\WorkflowStep;
use Illuminate\Support\Facades\DB;

class UpdateCompanionProgressAction
{
    public function __construct(private readonly WorkflowTransitionGuard $transitionGuard) {}

    public function execute(Project $project, User $actor, CompanionStatus $newStatus, ?string $reason = null): void
    {
        DB::transaction(function () use ($project, $actor, $newStatus, $reason) {
            $lockedProject = Project::where('id', $project->id)->lockForUpdate()->firstOrFail();

            $companionStep = WorkflowStep::where('project_id', $lockedProject->id)
                ->where('track_code', 'COMPANION')
                ->lockForUpdate()
                ->firstOrFail();

            $oldStatus = $companionStep->status;

            if ($oldStatus === $newStatus->value) {
                return;
            }

            $isAssigned = ProjectAssignment::query()
                ->where('project_id', $lockedProject->id)
                ->where('assignment_role', 'Pendamping Auditor')
                ->where('user_id', $actor->id)
                ->whereNull('ended_at')
                ->exists();

            if (! $isAssigned && ! $actor->can('Override:Workflow')) {
                throw new \InvalidArgumentException('Hanya PIC Pendamping Auditor aktif yang dapat mengubah status Pendamping.');
            }

            $oldProgress = CompanionStatus::from($oldStatus)->getProgress();
            if ($newStatus->getProgress() < $oldProgress && blank($reason)) {
                throw new \InvalidArgumentException('Perubahan status mundur wajib menyertakan alasan.');
            }

            $this->transitionGuard->ensureAllowed('COMPANION', $oldStatus, $newStatus->value);

            $companionStep->update([
                'status' => $newStatus->value,
            ]);

            WorkflowHistory::create([
                'project_id' => $lockedProject->id,
                'workflow_step_id' => $companionStep->id,
                'from_status' => $oldStatus,
                'to_status' => $newStatus->value,
                'actor_id' => $actor->id,
                'reason' => $reason ?? 'Update status pendamping manual',
                'metadata' => [
                    'source' => 'USER',
                    'progress' => $newStatus->getProgress(),
                ],
            ]);
        });
    }
}
