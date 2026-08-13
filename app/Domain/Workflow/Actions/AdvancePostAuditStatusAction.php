<?php

namespace App\Domain\Workflow\Actions;

use App\Domain\Workflow\Support\WorkflowTransitionGuard;
use App\Enums\AuditorStatus;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowHistory;
use App\Models\WorkflowStep;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class AdvancePostAuditStatusAction
{
    public function __construct(private readonly WorkflowTransitionGuard $transitionGuard) {}

    public function execute(Project $project, User $actor, AuditorStatus $nextStatus): WorkflowStep
    {
        if (! $actor->can('Advance:PostAudit') && ! $actor->can('Override:Workflow')) {
            throw new AuthorizationException('Anda tidak memiliki izin memperbarui milestone pasca-audit.');
        }

        return DB::transaction(function () use ($project, $actor, $nextStatus): WorkflowStep {
            $task = Task::query()->where('project_id', $project->id)
                ->where('task_type', TaskType::GOVERNMENT_INVOICE->value)
                ->where('status', TaskStatus::IN_PROGRESS->value)
                ->where('assigned_to', $actor->id)->lockForUpdate()->first();
            if (! $task && ! $actor->can('Override:Workflow')) {
                throw new InvalidArgumentException('Task Invoice Negara harus diambil oleh PIC Admin Perusahaan.');
            }

            $step = WorkflowStep::query()->where('project_id', $project->id)
                ->where('track_code', 'AUDITOR')->lockForUpdate()->firstOrFail();
            $current = AuditorStatus::from($step->status);
            $allowed = [
                AuditorStatus::AUDIT_REPORT_COMPLETED->value => AuditorStatus::WAITING_FATWA_SESSION,
                AuditorStatus::WAITING_FATWA_SESSION->value => AuditorStatus::FATWA_SESSION_COMPLETED,
                AuditorStatus::FATWA_SESSION_COMPLETED->value => AuditorStatus::WAITING_BPJPH_ISSUANCE,
            ];
            if (($allowed[$current->value] ?? null) !== $nextStatus) {
                throw new InvalidArgumentException("Tahap pasca-audit tidak dapat dilompati dari {$current->getLabel()} ke {$nextStatus->getLabel()}.");
            }

            $this->transitionGuard->ensureAllowed('AUDITOR', $current->value, $nextStatus->value);

            $step->update(['status' => $nextStatus->value, 'last_changed_by' => $actor->id]);
            WorkflowHistory::create([
                'project_id' => $project->id, 'workflow_step_id' => $step->id,
                'from_status' => $current->value, 'to_status' => $nextStatus->value,
                'actor_id' => $actor->id, 'reason' => $nextStatus->getLabel(),
                'metadata' => ['source' => 'USER', 'progress' => $nextStatus->getProgress()],
            ]);

            return $step;
        });
    }
}
