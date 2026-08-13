<?php

namespace App\Domain\Documents\Actions;

use App\Enums\DocumentStatus;
use App\Models\Document;
use App\Models\DocumentType;
use App\Models\Lead;
use App\Models\Project;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Spatie\MediaLibrary\MediaCollections\Models\Media;

class SyncPublicLeadDocumentsAction
{
    /** @var array<string, string> */
    private const COLLECTION_DOCUMENT_TYPES = [
        'nib' => 'NIB',
        'owner_ktp' => 'KTP.M',
        'penyelia_ktp' => 'KTP.P',
        'slhs' => 'SLHS',
        'penyelia_photo' => 'PHOTO.PENYELIA',
    ];

    public function execute(Lead $lead, Project $project, User $actor): void
    {
        DB::transaction(function () use ($lead, $project, $actor): void {
            Project::query()->whereKey($project->id)->lockForUpdate()->firstOrFail();

            foreach (self::COLLECTION_DOCUMENT_TYPES as $collection => $documentTypeCode) {
                $sourceFiles = $lead->getMedia($collection);

                if ($sourceFiles->isEmpty()) {
                    continue;
                }

                $documentType = DocumentType::query()->where('code', $documentTypeCode)->first();

                if (! $documentType) {
                    throw ValidationException::withMessages([
                        'documents' => "Document Type {$documentTypeCode} belum tersedia untuk sinkronisasi Formulir Publik.",
                    ]);
                }

                $this->copyAsNewVersion($sourceFiles, $project, $documentType, $actor);
            }
        });
    }

    /** @param Collection<int, Media> $sourceFiles */
    private function copyAsNewVersion(Collection $sourceFiles, Project $project, DocumentType $documentType, User $actor): void
    {
        $alreadyImported = $sourceFiles->every(fn (Media $sourceFile): bool => Document::query()
            ->where('project_id', $project->id)
            ->where('document_type_id', $documentType->id)
            ->whereHas('media', fn ($query) => $query
                ->where('collection_name', 'document-file')
                ->where('custom_properties->public_form_media_id', $sourceFile->id))
            ->exists());

        if ($alreadyImported) {
            return;
        }

        $versions = Document::query()
            ->where('project_id', $project->id)
            ->where('document_type_id', $documentType->id)
            ->whereNull('audit_finding_id')
            ->lockForUpdate()
            ->get();

        $nextVersion = ((int) $versions->max('version')) + 1;

        Document::query()
            ->whereKey($versions->where('status', DocumentStatus::UPLOADED)->pluck('id'))
            ->update(['status' => DocumentStatus::REPLACED->value]);

        $document = Document::query()->create([
            'project_id' => $project->id,
            'document_type_id' => $documentType->id,
            'audit_finding_id' => null,
            'version' => $nextVersion,
            'is_client_visible' => false,
            'uploaded_by' => $actor->id,
            'uploaded_at' => $sourceFiles->min('created_at') ?? now(),
            'status' => DocumentStatus::UPLOADED,
        ]);

        foreach ($sourceFiles as $sourceFile) {
            $copiedFile = $sourceFile->copy($document, 'document-file');
            $copiedFile->setCustomProperty('source', 'PUBLIC_FORM');
            $copiedFile->setCustomProperty('public_form_media_id', $sourceFile->id);
            $copiedFile->save();
        }
    }
}
