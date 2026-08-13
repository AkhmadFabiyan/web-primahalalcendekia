<?php

namespace App\Domain\Workflow\Actions;

use App\Enums\AuditChecklistStage;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\AuditChecklistItem;
use App\Models\AuditSchedule;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class SaveAuditChecklistAction
{
    public function execute(
        Project $project,
        User $actor,
        AuditChecklistStage $stage,
        string $label,
        bool $isCompleted,
        bool $isRequired = false,
        ?string $notes = null
    ): AuditChecklistItem {
        return DB::transaction(function () use ($project, $actor, $stage, $label, $isCompleted, $isRequired, $notes) {
            $lockedProject = Project::where('id', $project->id)->lockForUpdate()->firstOrFail();
            $isAssigned = Task::query()->where('project_id', $lockedProject->id)
                ->where('task_type', TaskType::AUDIT_ASSISTANCE->value)
                ->where('status', TaskStatus::IN_PROGRESS->value)
                ->where('assigned_to', $actor->id)->exists();
            if (! $isAssigned && ! $actor->can('Override:Workflow')) {
                throw new InvalidArgumentException('Hanya PIC Pendamping aktif yang dapat mengubah checklist audit.');
            }

            $activeSchedule = AuditSchedule::where('project_id', $lockedProject->id)
                ->where('is_current', true)
                ->lockForUpdate()
                ->first();

            if (! $activeSchedule) {
                throw new InvalidArgumentException('Tidak dapat mengubah checklist: belum ada jadwal audit yang aktif.');
            }

            // Find existing checklist item or create a new one
            $checklistItem = AuditChecklistItem::where('project_id', $lockedProject->id)
                ->where('audit_schedule_id', $activeSchedule->id)
                ->where('stage', $stage->value)
                ->where('label', $label)
                ->lockForUpdate()
                ->first();

            if ($checklistItem) {
                $checklistItem->update([
                    'is_completed' => $isCompleted,
                    'notes' => $notes,
                    'completed_by' => $isCompleted ? $actor->id : null,
                    'completed_at' => $isCompleted ? now() : null,
                ]);
            } else {
                $checklistItem = AuditChecklistItem::create([
                    'project_id' => $lockedProject->id,
                    'audit_schedule_id' => $activeSchedule->id,
                    'stage' => $stage->value,
                    'label' => $label,
                    'is_required' => $isRequired,
                    'is_completed' => $isCompleted,
                    'notes' => $notes,
                    'completed_by' => $isCompleted ? $actor->id : null,
                    'completed_at' => $isCompleted ? now() : null,
                ]);
            }

            return $checklistItem;
        });
    }
}
