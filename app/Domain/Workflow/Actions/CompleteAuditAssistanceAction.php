<?php

namespace App\Domain\Workflow\Actions;

use App\Domain\Workflow\Support\WorkflowTransitionGuard;
use App\Enums\AuditFindingStatus;
use App\Enums\AuditorStatus;
use App\Enums\CompanionStatus;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\AuditFinding;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowHistory;
use App\Models\WorkflowStep;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CompleteAuditAssistanceAction
{
    public function __construct(private readonly WorkflowTransitionGuard $transitionGuard) {}

    public function execute(Project $project, User $actor): void
    {
        DB::transaction(function () use ($project, $actor): void {
            $task = Task::query()->where('project_id', $project->id)
                ->where('task_type', TaskType::AUDIT_ASSISTANCE->value)
                ->where('status', TaskStatus::IN_PROGRESS->value)
                ->where('assigned_to', $actor->id)->lockForUpdate()->first();
            if (! $task && ! $actor->can('Override:Workflow')) {
                throw new InvalidArgumentException('Hanya PIC Pendamping aktif yang dapat menyelesaikan pelaksanaan audit.');
            }

            $this->transition($project, $actor, 'COMPANION', CompanionStatus::AUDIT_COMPLETED->value, CompanionStatus::AUDIT_COMPLETED->getProgress());
            $hasOpenFindings = AuditFinding::query()->where('project_id', $project->id)
                ->whereNotIn('status', [AuditFindingStatus::RESOLVED->value, AuditFindingStatus::ACCEPTED->value])->exists();
            $auditorStatus = $hasOpenFindings ? AuditorStatus::NONCONFORMITY_FOUND : AuditorStatus::FIELD_AUDIT_COMPLETED;
            $this->transition($project, $actor, 'AUDITOR', $auditorStatus->value, $auditorStatus->getProgress());
        });
    }

    private function transition(Project $project, User $actor, string $track, string $status, int $progress): void
    {
        $step = WorkflowStep::query()->where('project_id', $project->id)->where('track_code', $track)->lockForUpdate()->firstOrFail();
        if ($step->status === $status) {
            return;
        }
        $from = $step->status;
        $this->transitionGuard->ensureAllowed($track, $from, $status);
        $step->update(['status' => $status, 'last_changed_by' => $actor->id]);
        WorkflowHistory::create([
            'project_id' => $project->id, 'workflow_step_id' => $step->id,
            'from_status' => $from, 'to_status' => $status, 'actor_id' => $actor->id,
            'reason' => 'Pelaksanaan audit ditandai selesai.',
            'metadata' => ['source' => 'USER', 'progress' => $progress],
        ]);
    }
}
