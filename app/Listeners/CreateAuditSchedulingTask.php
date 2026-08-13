<?php

namespace App\Listeners;

use App\Domain\Projects\Events\ProjectActivated;
use App\Domain\Tasks\Actions\CreateWorkflowTaskAction;
use App\Enums\AuditorStatus;
use App\Enums\CompanionStatus;
use App\Enums\EntryStatus;
use App\Enums\TaskPriority;
use App\Enums\TaskType;
use App\Models\WorkflowHistory;
use App\Models\WorkflowStep;
use Illuminate\Support\Facades\DB;

class CreateAuditSchedulingTask
{
    public function __construct(
        private readonly CreateWorkflowTaskAction $createWorkflowTask,
    ) {}

    /**
     * Handle the event.
     */
    public function handle(ProjectActivated $event): void
    {
        DB::transaction(function () use ($event) {
            $project = $event->project;

            // Pembayaran aktivasi membuka jalur Entry dan Audit secara paralel.
            $this->createWorkflowTask->execute($project, TaskType::DOCUMENT_UPLOAD, TaskPriority::HIGH);

            $entryStep = WorkflowStep::query()
                ->where('project_id', $project->id)
                ->where('track_code', 'ENTRY')
                ->lockForUpdate()
                ->first();

            if (! $entryStep) {
                $entryStep = WorkflowStep::create([
                    'project_id' => $project->id,
                    'step_code' => 'ENTRY_PROGRESS',
                    'workflow_lane' => 'A',
                    'track_code' => 'ENTRY',
                    'status' => EntryStatus::ENTRY_NOT_STARTED->value,
                    'is_required' => true,
                ]);

                WorkflowHistory::create([
                    'project_id' => $project->id,
                    'workflow_step_id' => $entryStep->id,
                    'from_status' => null,
                    'to_status' => EntryStatus::ENTRY_NOT_STARTED->value,
                    'actor_id' => null,
                    'reason' => 'Project aktif; pekerjaan dokumen belum dimulai.',
                    'metadata' => ['source' => 'SYSTEM', 'progress' => EntryStatus::ENTRY_NOT_STARTED->getProgress()],
                ]);
            }

            // Inisialisasi Tracker Pendamping
            $workflowStep = WorkflowStep::where('project_id', $project->id)
                ->where('track_code', 'COMPANION')
                ->lockForUpdate()
                ->first();

            if (! $workflowStep) {
                $step = WorkflowStep::create([
                    'project_id' => $project->id,
                    'step_code' => 'COMPANION_PROGRESS',
                    'workflow_lane' => 'B',
                    'track_code' => 'COMPANION',
                    'status' => CompanionStatus::COMPANION_NOT_PROCESSED->value,
                    'is_required' => true,
                ]);

                WorkflowHistory::create([
                    'project_id' => $project->id,
                    'workflow_step_id' => $step->id,
                    'from_status' => null,
                    'to_status' => CompanionStatus::COMPANION_NOT_PROCESSED->value,
                    'actor_id' => null,
                    'reason' => 'Inisialisasi Workflow Audit',
                    'metadata' => [
                        'source' => 'SYSTEM',
                        'progress' => CompanionStatus::COMPANION_NOT_PROCESSED->getProgress(),
                    ],
                ]);

                $step->update([
                    'status' => CompanionStatus::WAITING_AUDIT_SCHEDULE->value,
                ]);

                WorkflowHistory::create([
                    'project_id' => $project->id,
                    'workflow_step_id' => $step->id,
                    'from_status' => CompanionStatus::COMPANION_NOT_PROCESSED->value,
                    'to_status' => CompanionStatus::WAITING_AUDIT_SCHEDULE->value,
                    'actor_id' => null,
                    'reason' => 'Project aktif; Booking Jadwal Audit dibuka paralel dengan Workflow Entry.',
                    'metadata' => [
                        'source' => 'SYSTEM',
                        'progress' => CompanionStatus::WAITING_AUDIT_SCHEDULE->getProgress(),
                    ],
                ]);
            }

            // Inisialisasi Tracker Auditor
            $auditorStep = WorkflowStep::where('project_id', $project->id)
                ->where('track_code', 'AUDITOR')
                ->lockForUpdate()
                ->first();

            if (! $auditorStep) {
                $step = WorkflowStep::create([
                    'project_id' => $project->id,
                    'step_code' => 'AUDITOR_PROGRESS',
                    'workflow_lane' => 'B',
                    'track_code' => 'AUDITOR',
                    'status' => AuditorStatus::AUDITOR_NOT_PROCESSED->value,
                    'is_required' => true,
                ]);

                WorkflowHistory::create([
                    'project_id' => $project->id,
                    'workflow_step_id' => $step->id,
                    'from_status' => null,
                    'to_status' => AuditorStatus::AUDITOR_NOT_PROCESSED->value,
                    'actor_id' => null,
                    'reason' => 'Inisialisasi Workflow Audit (Auditor)',
                    'metadata' => [
                        'source' => 'SYSTEM',
                        'progress' => AuditorStatus::AUDITOR_NOT_PROCESSED->getProgress(),
                    ],
                ]);
            }

            $this->createWorkflowTask->execute(
                $project,
                TaskType::AUDIT_SCHEDULING,
                TaskPriority::HIGH,
                'Ajukan dan kelola jadwal audit sejak Project aktif.',
            );
        });
    }
}
