<?php

namespace App\Domain\Workflow\Actions;

use App\Domain\Workflow\Support\WorkflowTransitionGuard;
use App\Enums\AuditorStatus;
use App\Enums\CompanionStatus;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\AuditSchedule;
use App\Models\AuditScheduleHistory;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowHistory;
use App\Models\WorkflowStep;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class SaveAuditScheduleAction
{
    public function __construct(
        private readonly WorkflowTransitionGuard $transitionGuard,
    ) {}

    /**
     * Create or update audit schedule.
     */
    public function execute(
        Project $project,
        User $actor,
        array $data,
        ?string $reason = null
    ): AuditSchedule {
        return DB::transaction(function () use ($project, $actor, $data, $reason) {
            $lockedProject = Project::where('id', $project->id)->lockForUpdate()->firstOrFail();

            $existingSchedule = AuditSchedule::where('project_id', $lockedProject->id)
                ->where('is_current', true)
                ->lockForUpdate()
                ->first();

            $schedulingTask = Task::query()
                ->where('project_id', $lockedProject->id)
                ->where('task_type', TaskType::AUDIT_SCHEDULING->value)
                ->where('assigned_to', $actor->id)
                ->lockForUpdate()
                ->first();

            $isActivePic = ProjectAssignment::query()
                ->where('project_id', $lockedProject->id)
                ->where('assignment_role', 'Pendamping Auditor')
                ->where('user_id', $actor->id)
                ->whereNull('ended_at')
                ->exists();

            if (! $existingSchedule && $schedulingTask?->status !== TaskStatus::IN_PROGRESS && ! $actor->can('Override:Workflow')) {
                throw new InvalidArgumentException('Task Booking Jadwal Audit harus diambil oleh PIC sebelum jadwal disimpan.');
            }

            if ($existingSchedule && ! $isActivePic && ! $actor->can('Override:Workflow')) {
                throw new InvalidArgumentException('Hanya PIC Pendamping Auditor aktif yang dapat melakukan reschedule.');
            }

            if ($existingSchedule && empty($reason)) {
                throw new InvalidArgumentException('Perubahan jadwal wajib menyertakan alasan.');
            }

            if ($existingSchedule) {
                $companionStatus = WorkflowStep::query()
                    ->where('project_id', $lockedProject->id)
                    ->where('track_code', 'COMPANION')
                    ->value('status');

                if ($companionStatus !== CompanionStatus::AUDIT_SCHEDULED->value) {
                    throw new InvalidArgumentException('Jadwal hanya dapat diubah sebelum audit dimulai.');
                }
            }

            // Create new schedule
            $newSchedule = AuditSchedule::create([
                'project_id' => $lockedProject->id,
                // Jadwal audit bersifat tanggal kalender; jam tidak diinput pengguna.
                'scheduled_at' => Carbon::parse($data['scheduled_at'])->startOfDay(),
                'location' => $data['location'],
                'audit_method' => $data['audit_method'],
                'notes' => $data['notes'] ?? null,
                'is_current' => true,
                'created_by' => $actor->id,
            ]);

            // Save history
            AuditScheduleHistory::create([
                'audit_schedule_id' => $newSchedule->id,
                'project_id' => $lockedProject->id,
                'previous_snapshot' => $existingSchedule ? $existingSchedule->toArray() : null,
                'reason' => $reason,
                'changed_by' => $actor->id,
            ]);

            // Deactivate old schedule if exists
            if ($existingSchedule) {
                $existingSchedule->update(['is_current' => false]);
            }

            $this->updateWorkflowAndTasks($lockedProject, $actor);

            return $newSchedule;
        });
    }

    private function updateWorkflowAndTasks(Project $project, User $actor): void
    {
        // 1. Update WorkflowStep to AUDIT_SCHEDULED
        $companionStep = WorkflowStep::where('project_id', $project->id)
            ->where('track_code', 'COMPANION')
            ->lockForUpdate()
            ->first();

        if ($companionStep && $companionStep->status !== CompanionStatus::AUDIT_SCHEDULED->value) {
            $oldStatus = $companionStep->status;
            $this->transitionGuard->ensureAllowed('COMPANION', $oldStatus, CompanionStatus::AUDIT_SCHEDULED->value);
            $companionStep->update(['status' => CompanionStatus::AUDIT_SCHEDULED->value]);

            WorkflowHistory::create([
                'project_id' => $project->id,
                'workflow_step_id' => $companionStep->id,
                'from_status' => $oldStatus,
                'to_status' => CompanionStatus::AUDIT_SCHEDULED->value,
                'actor_id' => $actor->id,
                'reason' => 'Jadwal audit telah ditetapkan',
                'metadata' => [
                    'source' => 'SYSTEM',
                    'progress' => CompanionStatus::AUDIT_SCHEDULED->getProgress(),
                ],
            ]);
        }

        $this->advanceAuditorToWaitingFieldAudit($project, $actor);

    }

    private function advanceAuditorToWaitingFieldAudit(Project $project, User $actor): void
    {
        $auditorStep = WorkflowStep::where('project_id', $project->id)
            ->where('track_code', 'AUDITOR')
            ->lockForUpdate()
            ->first();

        if (! $auditorStep || $auditorStep->status === AuditorStatus::WAITING_FIELD_AUDIT->value) {
            return;
        }

        foreach ([AuditorStatus::DOCUMENT_REVIEW, AuditorStatus::WAITING_FIELD_AUDIT] as $nextStatus) {
            if ($auditorStep->status === $nextStatus->value) {
                continue;
            }

            $oldStatus = $auditorStep->status;
            $this->transitionGuard->ensureAllowed('AUDITOR', $oldStatus, $nextStatus->value);
            $auditorStep->update([
                'status' => $nextStatus->value,
                'last_changed_by' => $actor->id,
            ]);

            WorkflowHistory::create([
                'project_id' => $project->id,
                'workflow_step_id' => $auditorStep->id,
                'from_status' => $oldStatus,
                'to_status' => $nextStatus->value,
                'actor_id' => $actor->id,
                'reason' => 'Jadwal audit telah ditetapkan.',
                'metadata' => [
                    'source' => 'SYSTEM',
                    'progress' => $nextStatus->getProgress(),
                ],
            ]);
        }
    }
}
