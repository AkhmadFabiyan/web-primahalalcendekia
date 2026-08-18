<?php

namespace App\Domain\Documents\Actions;

use App\Domain\Workflow\Actions\HandoverProjectToEntryAction;
use App\Domain\Workflow\Support\WorkflowTransitionGuard;
use App\Enums\DocumentStatus;
use App\Enums\EntryStatus;
use App\Enums\ProjectStatus;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\AuditFinding;
use App\Models\Document;
use App\Models\DocumentType;
use App\Models\Project;
use App\Models\ProjectAssignment;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowHistory;
use App\Models\WorkflowStep;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class UploadDocumentAction
{
    public function __construct(
        private readonly HandoverProjectToEntryAction $handoverProjectToEntry,
        private readonly WorkflowTransitionGuard $transitionGuard,
    ) {}

    /**
     * @param  string|UploadedFile|array<int, string|UploadedFile>  $files
     *
     * @throws \Exception
     */
    public function execute(
        Project $project,
        DocumentType $documentType,
        User $uploader,
        string|UploadedFile|array $files,
        bool $isClientVisible = false,
        ?string $auditFindingId = null
    ): Document {
        if (! $uploader->can('Manage:ProjectDocuments') && ! $uploader->can('Override:Workflow')) {
            throw new \InvalidArgumentException('Anda tidak memiliki izin mengelola dokumen Project.');
        }

        if (! in_array($project->status, [ProjectStatus::ACTIVE, ProjectStatus::OPERATIONAL], true)) {
            throw new \InvalidArgumentException('Dokumen hanya dapat diunggah untuk Project aktif.');
        }

        if (! $auditFindingId) {
            $activeDocumentTask = Task::query()
                ->where('project_id', $project->id)
                ->where('task_type', TaskType::DOCUMENT_UPLOAD->value)
                ->where('status', TaskStatus::IN_PROGRESS->value)
                ->when(! $uploader->can('Override:Workflow'), fn ($query) => $query->where('assigned_to', $uploader->id))
                ->exists();
            if (! $activeDocumentTask) {
                throw new \InvalidArgumentException('Mulai Proses dokumen terlebih dahulu sebelum mengunggah atau merevisi dokumen.');
            }

            $isAdminPic = ProjectAssignment::query()->where('project_id', $project->id)
                ->where('assignment_role', 'Admin Perusahaan')->where('user_id', $uploader->id)
                ->whereNull('ended_at')->exists();
            if (! $isAdminPic && ! $uploader->can('Override:Workflow')) {
                throw new \InvalidArgumentException('Hanya PIC Admin Perusahaan aktif yang dapat mengunggah dokumen Project.');
            }
        }

        if ($auditFindingId) {
            if ($documentType->category !== 'AUDIT_EVIDENCE') {
                throw new \InvalidArgumentException('Dokumen terkait temuan audit harus berkategori AUDIT_EVIDENCE');
            }
            // Ensure finding belongs to project
            $finding = AuditFinding::where('id', $auditFindingId)
                ->where('project_id', $project->id)
                ->first();

            if (! $finding) {
                throw new \InvalidArgumentException('Temuan audit tidak ditemukan pada project ini');
            }

            // Validasi user adalah PIC Pendamping aktif
            $isPIC = Task::where('project_id', $project->id)
                ->where('task_type', TaskType::AUDIT_ASSISTANCE->value)
                ->where('status', TaskStatus::IN_PROGRESS->value)
                ->where('assigned_to', $uploader->id)
                ->exists();

            if (! $isPIC) {
                throw new \InvalidArgumentException('Hanya PIC Pendamping aktif yang dapat mengunggah bukti audit');
            }
        }

        $files = is_array($files) ? array_values($files) : [$files];
        if ($files === []) {
            throw new \InvalidArgumentException('Minimal satu file dokumen wajib diunggah.');
        }

        return DB::transaction(function () use ($project, $documentType, $uploader, $files, $isClientVisible, $auditFindingId) {
            Project::query()->whereKey($project->id)->lockForUpdate()->firstOrFail();

            $query = Document::query()->where('project_id', $project->id)
                ->where('document_type_id', $documentType->id)
                ->whereNull('deleted_at');

            if ($auditFindingId) {
                $query->where('audit_finding_id', $auditFindingId);
            } else {
                $query->whereNull('audit_finding_id');
            }

            $versions = $query->lockForUpdate()->get();
            $nextVersion = ((int) $versions->max('version')) + 1;

            Document::query()
                ->whereKey($versions->where('status', DocumentStatus::UPLOADED)->pluck('id'))
                ->update(['status' => DocumentStatus::REPLACED->value]);

            // Create new version
            $newDocument = Document::create([
                'project_id' => $project->id,
                'document_type_id' => $documentType->id,
                'audit_finding_id' => $auditFindingId,
                'version' => $nextVersion,
                'is_client_visible' => $isClientVisible,
                'uploaded_by' => $uploader->id,
                'uploaded_at' => now(),
                'status' => DocumentStatus::UPLOADED,
            ]);

            foreach ($files as $file) {
                $media = $newDocument->addMedia($file)->toMediaCollection('document-file');
                $media->setCustomProperty('source', 'ADMIN_UPLOAD');
                $media->save();
            }

            if ($project->getDocumentModuleStatus() === 'COMPLETE') {
                $this->setEntryStatus($project, $uploader, EntryStatus::CREATING_SIHALAL_ACCOUNT, 'Dokumen wajib lengkap; lanjut input akun SIHALAL.');
            } else {
                $this->setEntryStatus($project, $uploader, EntryStatus::DOCUMENTS_INCOMPLETE, 'Dokumen wajib Project belum lengkap.');
            }

            $this->handoverProjectToEntry->execute($project, $uploader);

            return $newDocument;
        });
    }

    private function setEntryStatus(Project $project, User $actor, EntryStatus $status, string $reason): void
    {
        $step = WorkflowStep::query()->where('project_id', $project->id)->where('track_code', 'ENTRY')->lockForUpdate()->first();
        if (! $step || $step->status === $status->value) {
            return;
        }

        $currentStatus = EntryStatus::tryFrom($step->status);
        if ($currentStatus && $currentStatus->getProgress() >= EntryStatus::PREPARING_SJPH_MANUAL->getProgress()) {
            return;
        }

        $from = $step->status;
        $this->transitionGuard->ensureAllowed('ENTRY', $from, $status->value);
        $step->update(['status' => $status->value, 'last_changed_by' => $actor->id]);
        WorkflowHistory::create([
            'project_id' => $project->id, 'workflow_step_id' => $step->id,
            'from_status' => $from, 'to_status' => $status->value, 'actor_id' => $actor->id,
            'reason' => $reason, 'metadata' => ['source' => 'SYSTEM', 'progress' => $status->getProgress()],
        ]);
    }
}
