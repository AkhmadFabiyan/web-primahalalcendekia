<?php

namespace App\Domain\Certificates\Actions;

use App\Domain\Projects\Actions\EvaluateProjectCompletionAction;
use App\Domain\Workflow\Support\WorkflowTransitionGuard;
use App\Enums\AuditorStatus;
use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Enums\ProjectStatus;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\Certificate;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowHistory;
use App\Models\WorkflowStep;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class SaveCertificateAction
{
    public function __construct(
        private readonly EvaluateProjectCompletionAction $evaluateProjectCompletion,
        private readonly WorkflowTransitionGuard $transitionGuard,
    ) {}

    public function execute(
        Project $project,
        User $actor,
        string $certificateNumber,
        string $issuedAt,
        UploadedFile $file,
        ?string $validUntil = null,
    ): Certificate {
        $certificate = DB::transaction(function () use ($project, $actor, $certificateNumber, $issuedAt, $file, $validUntil) {
            $lockedProject = Project::query()->lockForUpdate()->findOrFail($project->id);

            if (! $actor->can('Manage:Certificates') && ! $actor->can('Override:Workflow')) {
                throw new AuthorizationException('Anda tidak memiliki izin mengelola sertifikat.');
            }

            if ($lockedProject->status !== ProjectStatus::WAITING_CERTIFICATE) {
                throw new InvalidArgumentException('Project belum berada pada tahap Menunggu Sertifikat.');
            }

            $governmentInvoicePaid = $lockedProject->invoices()
                ->where('invoice_type', InvoiceType::GOVERNMENT->value)
                ->where('audience', InvoiceAudience::GOVERNMENT->value)
                ->where('status', InvoiceStatus::PAID->value)
                ->exists();

            if (! $governmentInvoicePaid) {
                throw new InvalidArgumentException('Invoice Negara harus lunas sebelum Sertifikat disimpan.');
            }

            $auditorStep = WorkflowStep::query()->where('project_id', $lockedProject->id)
                ->where('track_code', 'AUDITOR')->lockForUpdate()->first();
            if (! $auditorStep || $auditorStep->status !== AuditorStatus::WAITING_BPJPH_ISSUANCE->value) {
                throw new InvalidArgumentException('Status harus Menunggu Penerbitan BPJPH sebelum Sertifikat disimpan.');
            }

            $task = Task::query()
                ->where('project_id', $lockedProject->id)
                ->where('task_type', TaskType::CERTIFICATE_UPLOAD->value)
                ->where('status', TaskStatus::IN_PROGRESS->value)
                ->where('assigned_to', $actor->id)
                ->lockForUpdate()
                ->firstOrFail();

            $certificate = Certificate::create([
                'project_id' => $lockedProject->id,
                'certificate_number' => $certificateNumber,
                'issued_at' => $issuedAt,
                'valid_until' => $validUntil,
                'uploaded_by' => $actor->id,
            ]);

            $certificate->addMedia($file)->toMediaCollection('certificate');

            $task->update([
                'status' => TaskStatus::COMPLETED->value,
                'completed_at' => now(),
            ]);

            $lockedProject->update(['status' => ProjectStatus::CERTIFICATE_ISSUED->value]);

            if ($auditorStep && $auditorStep->status !== AuditorStatus::HALAL_CERTIFICATE_ISSUED->value) {
                $from = $auditorStep->status;
                $this->transitionGuard->ensureAllowed('AUDITOR', $from, AuditorStatus::HALAL_CERTIFICATE_ISSUED->value);
                $auditorStep->update([
                    'status' => AuditorStatus::HALAL_CERTIFICATE_ISSUED->value,
                    'completed_at' => now(), 'last_changed_by' => $actor->id,
                ]);
                WorkflowHistory::create([
                    'project_id' => $lockedProject->id, 'workflow_step_id' => $auditorStep->id,
                    'from_status' => $from, 'to_status' => AuditorStatus::HALAL_CERTIFICATE_ISSUED->value,
                    'actor_id' => $actor->id, 'reason' => 'Sertifikat Halal diunggah.',
                    'metadata' => ['source' => 'USER', 'progress' => AuditorStatus::HALAL_CERTIFICATE_ISSUED->getProgress()],
                ]);
            }

            return $certificate;
        });

        $this->evaluateProjectCompletion->execute($project);

        return $certificate;
    }
}
