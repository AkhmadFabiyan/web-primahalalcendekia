<?php

namespace App\Domain\Workflow\Actions;

use App\Domain\Workflow\Events\EntrySubmittedToSpv;
use App\Domain\Workflow\Support\WorkflowTransitionGuard;
use App\Enums\DocumentStatus;
use App\Enums\EntryStatus;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowHistory;
use App\Models\WorkflowStep;
use Exception;
use Illuminate\Support\Facades\DB;

class UpdateEntryProgressAction
{
    public function __construct(private readonly WorkflowTransitionGuard $transitionGuard) {}

    /**
     * @throws Exception
     */
    public function execute(Project $project, User $actor, EntryStatus $newStatus, ?string $reason = null): WorkflowStep
    {
        return DB::transaction(function () use ($project, $actor, $newStatus, $reason) {
            $workflowStep = WorkflowStep::where('project_id', $project->id)
                ->where('track_code', 'ENTRY')
                ->lockForUpdate()
                ->first();

            if (! $workflowStep) {
                throw new Exception('Tracker Entry belum tersedia.');
            }

            // Memverifikasi Entry adalah PIC aktif/assigned
            $isAssigned = ProjectAssignment::where('project_id', $project->id)
                ->where('user_id', $actor->id)
                ->where('assignment_role', 'Entry')
                ->whereNull('ended_at')
                ->exists();

            if (! $isAssigned && ! $actor->can('Override:Workflow')) {
                throw new Exception('Hanya Entry yang ditugaskan yang dapat mengubah progress.');
            }

            $oldStatusEnum = EntryStatus::tryFrom($workflowStep->status);
            if (! $oldStatusEnum) {
                $oldStatusEnum = EntryStatus::ENTRY_NOT_STARTED; // Default fallback
            }

            $oldProgress = $oldStatusEnum->getProgress();
            $newProgress = $newStatus->getProgress();

            $isRevisionResubmission = $oldStatusEnum === EntryStatus::DOCUMENT_REVISION
                && $newStatus === EntryStatus::SUBMITTED_TO_LPH;

            // Memastikan alasan diisi bila progress mundur (rollback)
            if ($newProgress < $oldProgress && ! $isRevisionResubmission && empty(trim((string) $reason))) {
                throw new Exception('Perubahan status mundur (rollback) wajib menyertakan alasan/catatan.');
            }

            try {
                $this->transitionGuard->ensureAllowed('ENTRY', $oldStatusEnum->value, $newStatus->value);
            } catch (\InvalidArgumentException) {
                throw new Exception("Status Entry tidak dapat dilompati dari {$oldStatusEnum->getLabel()} ke {$newStatus->getLabel()}.");
            }

            // Memastikan Entry tidak menset status 90% atau 100% (kecuali Super Admin atau logic lain, tapi rule mengatakan Entry hanya sampai 80%)
            if ($newProgress > 80 && ! $actor->can('Review:Entry') && ! $actor->can('Override:Workflow')) {
                throw new Exception('Entry hanya dapat submit maksimal hingga 80% (SUBMITTED_TO_LPH).');
            }

            // Update status
            $workflowStep->update([
                'status' => $newStatus->value,
                'last_changed_by' => $actor->id,
            ]);

            // Simpan history
            WorkflowHistory::create([
                'project_id' => $project->id,
                'workflow_step_id' => $workflowStep->id,
                'from_status' => $oldStatusEnum->value,
                'to_status' => $newStatus->value,
                'actor_id' => $actor->id,
                'reason' => $reason,
                'metadata' => [
                    'source' => 'TASK',
                    'progress' => $newProgress,
                ],
            ]);

            if ($newStatus === EntryStatus::SUBMITTED_TO_LPH) {
                $plottingDocumentCodes = $project->documents()
                    ->where('status', DocumentStatus::UPLOADED->value)
                    ->whereHas('documentType', fn ($query) => $query->whereIn('code', ['BAHAN', 'MENU']))
                    ->with('documentType:id,code')
                    ->get()
                    ->pluck('documentType.code')
                    ->unique();

                if (! $plottingDocumentCodes->contains('BAHAN') || ! $plottingDocumentCodes->contains('MENU')) {
                    throw new Exception('Dokumen Bahan dan Dokumen Menu wajib tersedia sebelum dikirim ke SPV Entry.');
                }

                Task::query()
                    ->where('project_id', $project->id)
                    ->where('task_type', TaskType::SIHALAL_ENTRY->value)
                    ->where('status', TaskStatus::IN_PROGRESS->value)
                    ->where('assigned_to', $actor->id)
                    ->update([
                        'status' => TaskStatus::COMPLETED->value,
                        'completed_at' => now(),
                    ]);

                DB::afterCommit(fn () => event(new EntrySubmittedToSpv($project, $actor)));
            }

            return $workflowStep;
        });
    }
}
