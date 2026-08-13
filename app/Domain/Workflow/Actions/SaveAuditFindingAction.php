<?php

namespace App\Domain\Workflow\Actions;

use App\Enums\AuditFindingStatus;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\AuditFinding;
use App\Models\AuditSchedule;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class SaveAuditFindingAction
{
    public function execute(
        Project $project,
        User $actor,
        array $data,
        ?string $findingId = null
    ): AuditFinding {
        return DB::transaction(function () use ($project, $actor, $data, $findingId) {
            $lockedProject = Project::where('id', $project->id)->lockForUpdate()->firstOrFail();
            $isAssigned = Task::query()->where('project_id', $lockedProject->id)
                ->where('task_type', TaskType::AUDIT_ASSISTANCE->value)
                ->where('status', TaskStatus::IN_PROGRESS->value)
                ->where('assigned_to', $actor->id)->exists();
            if (! $isAssigned && ! $actor->can('Override:Workflow')) {
                throw new InvalidArgumentException('Hanya PIC Pendamping aktif yang dapat mengubah temuan audit.');
            }

            $activeSchedule = AuditSchedule::where('project_id', $lockedProject->id)
                ->where('is_current', true)
                ->lockForUpdate()
                ->first();

            if (! $activeSchedule) {
                throw new InvalidArgumentException('Tidak dapat mengubah temuan: belum ada jadwal audit yang aktif.');
            }

            $scheduledDate = Carbon::parse($activeSchedule->getRawOriginal('scheduled_at'))->toDateString();
            if (! $findingId && $scheduledDate > today()->toDateString()) {
                throw new InvalidArgumentException('Temuan baru dapat dicatat pada hari audit atau setelahnya.');
            }

            if ($findingId) {
                $finding = AuditFinding::where('id', $findingId)
                    ->where('project_id', $lockedProject->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // If status transitions to RESOLVED or ACCEPTED
                $status = AuditFindingStatus::from($data['status']);
                $currentStatus = $finding->status instanceof AuditFindingStatus ? $finding->status : AuditFindingStatus::from($finding->status);
                if (in_array($status, [AuditFindingStatus::RESOLVED, AuditFindingStatus::ACCEPTED]) &&
                    ! in_array($currentStatus, [AuditFindingStatus::RESOLVED, AuditFindingStatus::ACCEPTED], true)) {
                    $resolvedBy = $actor->id;
                    $resolvedAt = now();
                } else {
                    $resolvedBy = $finding->resolved_by;
                    $resolvedAt = $finding->resolved_at;
                }

                $finding->update([
                    'title' => $data['title'] ?? $finding->title,
                    'description' => $data['description'] ?? $finding->description,
                    'category' => $data['category'] ?? $finding->category,
                    'severity' => $data['severity'] ?? $finding->severity,
                    'status' => $data['status'] ?? $finding->status,
                    'corrective_action' => $data['corrective_action'] ?? $finding->corrective_action,
                    'due_date' => $data['due_date'] ?? $finding->due_date,
                    'resolved_by' => $resolvedBy,
                    'resolved_at' => $resolvedAt,
                ]);

                return $finding;
            }

            // Create new finding
            $maxFindingNumber = AuditFinding::where('project_id', $lockedProject->id)->max('finding_number') ?? 0;

            $finding = AuditFinding::create([
                'project_id' => $lockedProject->id,
                'audit_schedule_id' => $activeSchedule->id,
                'finding_number' => $maxFindingNumber + 1,
                'title' => $data['title'],
                'description' => $data['description'],
                'category' => $data['category'],
                'severity' => $data['severity'],
                'status' => AuditFindingStatus::OPEN->value,
                'corrective_action' => $data['corrective_action'] ?? null,
                'due_date' => $data['due_date'] ?? null,
                'created_by' => $actor->id,
            ]);

            return $finding;
        });
    }

    public function advanceStatus(Project $project, User $actor, string $findingId, AuditFindingStatus $newStatus): AuditFinding
    {
        return DB::transaction(function () use ($project, $actor, $findingId, $newStatus): AuditFinding {
            $finding = AuditFinding::query()->where('project_id', $project->id)->lockForUpdate()->findOrFail($findingId);
            $current = $finding->status instanceof AuditFindingStatus ? $finding->status : AuditFindingStatus::from($finding->status);
            $allowed = [
                AuditFindingStatus::OPEN->value => AuditFindingStatus::IN_PROGRESS,
                AuditFindingStatus::IN_PROGRESS->value => AuditFindingStatus::RESOLVED,
            ];
            if (($allowed[$current->value] ?? null) !== $newStatus) {
                throw new InvalidArgumentException("Status temuan tidak dapat dilompati dari {$current->value} ke {$newStatus->value}.");
            }

            $this->execute($project, $actor, ['status' => $newStatus->value], $finding->id);

            return $finding->fresh();
        });
    }
}
