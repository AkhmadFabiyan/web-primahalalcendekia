<?php

namespace App\Domain\Workflow\Actions;

use App\Domain\Workflow\Support\WorkflowTransitionGuard;
use App\Enums\AuditorStatus;
use App\Enums\LphInstitute;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\User;
use App\Models\WorkflowHistory;
use App\Models\WorkflowStep;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class UpdateAuditorProgressAction
{
    public function __construct(private readonly WorkflowTransitionGuard $transitionGuard) {}

    public function execute(
        Project $project,
        User $actor,
        AuditorStatus $newStatus,
        string $auditorName,
        LphInstitute $lphInstitute,
        ?string $reason = null
    ): void {
        DB::transaction(function () use ($project, $actor, $newStatus, $auditorName, $lphInstitute, $reason) {
            $lockedProject = Project::where('id', $project->id)->lockForUpdate()->firstOrFail();

            $auditorStep = WorkflowStep::where('project_id', $lockedProject->id)
                ->where('track_code', 'AUDITOR')
                ->lockForUpdate()
                ->firstOrFail();

            $oldStatus = $auditorStep->status;
            $oldProgress = AuditorStatus::from($oldStatus)->getProgress();
            $newProgress = $newStatus->getProgress();

            $isOverride = $actor->can('Override:Workflow');
            $hasAllowedPermission = $newProgress <= 75
                ? $actor->can('Review:Audit')
                : $actor->can('Advance:PostAudit');

            if (! $isOverride && ! $hasAllowedPermission) {
                throw new AuthorizationException(
                    $newProgress <= 75
                        ? 'Progres Auditor 0%–75% hanya dapat diubah oleh Auditor.'
                        : 'Milestone Auditor 82%–100% hanya dapat diubah oleh Admin Perusahaan.'
                );
            }

            if (! $isOverride) {
                $assignmentRole = $newProgress <= 75 ? 'Auditor' : 'Admin Perusahaan';
                $isAssignedPic = ProjectAssignment::query()
                    ->where('project_id', $lockedProject->id)
                    ->where('assignment_role', $assignmentRole)
                    ->where('user_id', $actor->id)
                    ->whereNull('ended_at')
                    ->exists();

                if (! $isAssignedPic) {
                    throw new AuthorizationException("Status hanya dapat diubah oleh PIC {$assignmentRole} Project.");
                }
            }

            if ($isOverride && blank($reason)) {
                throw new InvalidArgumentException('Override workflow wajib menyertakan alasan.');
            }

            if ($newProgress < $oldProgress && blank($reason)) {
                throw new InvalidArgumentException('Perubahan status mundur wajib menyertakan alasan.');
            }

            if ($newStatus === AuditorStatus::HALAL_CERTIFICATE_ISSUED && ! $lockedProject->certificate()->exists()) {
                throw new InvalidArgumentException('Status Sertifikat Halal Terbit memerlukan sertifikat yang sudah diunggah.');
            }

            if ($oldStatus === $newStatus->value) {
                return;
            }

            $this->transitionGuard->ensureAllowed('AUDITOR', $oldStatus, $newStatus->value);

            $auditorStep->update([
                'status' => $newStatus->value,
            ]);

            WorkflowHistory::create([
                'project_id' => $lockedProject->id,
                'workflow_step_id' => $auditorStep->id,
                'from_status' => $oldStatus,
                'to_status' => $newStatus->value,
                'actor_id' => $actor->id,
                'reason' => $reason ?? 'Update progres audit',
                'metadata' => [
                    'source' => 'USER',
                    'from_progress' => $oldProgress,
                    'to_progress' => $newProgress,
                    'override' => $isOverride,
                    'auditor_name' => $auditorName,
                    'lph_name' => $lphInstitute->value,
                ],
            ]);
        });
    }
}
