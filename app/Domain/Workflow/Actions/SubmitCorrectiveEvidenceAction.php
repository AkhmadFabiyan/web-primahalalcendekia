<?php

namespace App\Domain\Workflow\Actions;

use App\Domain\Documents\Actions\UploadDocumentAction;
use App\Enums\AuditFindingStatus;
use App\Models\AuditFinding;
use App\Models\Document;
use App\Models\DocumentType;
use App\Models\Project;
use App\Models\User;
use InvalidArgumentException;

class SubmitCorrectiveEvidenceAction
{
    public function __construct(
        private readonly UploadDocumentAction $uploadDocument,
        private readonly SaveAuditFindingAction $saveAuditFinding,
        private readonly SubmitAuditResultAction $submitAuditResult,
    ) {}

    public function execute(
        Project $project,
        User $actor,
        AuditFinding $finding,
        DocumentType $documentType,
        array $files,
        string $correctiveAction,
    ): Document {
        if ($finding->project_id !== $project->id || $finding->status !== AuditFindingStatus::IN_PROGRESS) {
            throw new InvalidArgumentException('Temuan tidak sedang menunggu bukti perbaikan.');
        }

        $document = $this->uploadDocument->execute(
            $project,
            $documentType,
            $actor,
            $files,
            false,
            $finding->id,
        );

        $this->saveAuditFinding->execute($project, $actor, [
            'status' => AuditFindingStatus::RESOLVED->value,
            'corrective_action' => $correctiveAction,
        ], $finding->id);

        $hasOtherCorrections = AuditFinding::query()
            ->where('project_id', $project->id)
            ->where('status', AuditFindingStatus::IN_PROGRESS->value)
            ->exists();

        if (! $hasOtherCorrections) {
            $this->submitAuditResult->execute($project, $actor);
        }

        return $document;
    }
}
