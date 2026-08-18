<?php

namespace App\Filament\Resources\DocumentSihalals\Pages;

use App\Domain\Documents\Actions\UploadDocumentAction;
use App\Filament\Concerns\HasWorkspacePageStructure;
use App\Filament\Concerns\RefreshesOnRealtimeDataChange;
use App\Filament\Resources\DocumentSihalals\DocumentSihalalResource;
use App\Models\DocumentType;
use App\Models\Task;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

class ListDocumentSihalals extends ListRecords
{
    use HasWorkspacePageStructure;
    use RefreshesOnRealtimeDataChange;
    use WithFileUploads;

    /** @var array<string, array<string, array<int, TemporaryUploadedFile>>> */
    public array $documentUploads = [];

    protected static string $resource = DocumentSihalalResource::class;

    protected function workspaceDescription(): string
    {
        return 'Kelola dokumen Project, akun SIHALAL, Invoice Negara, dan Sertifikat.';
    }

    protected function workspaceSummaryType(): string
    {
        return 'tasks';
    }

    public function openDocumentManager(Task $record): void
    {
        $this->mountTableAction('manage_documents', (string) $record->getKey());
    }

    public function saveDocumentUpload(string $taskId, string $documentTypeId): void
    {
        $files = data_get($this->documentUploads, "{$taskId}.{$documentTypeId}", []);

        if (blank($files)) {
            return;
        }

        try {
            $task = Task::query()->with('project')->findOrFail($taskId);

            abort_unless(DocumentSihalalResource::canManageProjectDocuments($task), 403);

            $documentType = DocumentType::query()
                ->whereKey($documentTypeId)
                ->where('category', 'CLIENT_REQUIREMENT')
                ->where('is_active', true)
                ->firstOrFail();

            app(UploadDocumentAction::class)->execute(
                $task->project,
                $documentType,
                auth()->user(),
                $files,
            );

            data_forget($this->documentUploads, "{$taskId}.{$documentTypeId}");

            $mountedRecord = $this->getMountedAction()?->getRecord();

            if ($mountedRecord instanceof Task && $mountedRecord->is($task)) {
                $mountedRecord->unsetRelation('project');
            }

            $this->flushCachedTableRecords();
            $this->dispatch('document-upload-saved')->self();

            Notification::make()
                ->title($documentType->name.' berhasil disimpan')
                ->success()
                ->send();
        } catch (\Throwable $exception) {
            data_forget($this->documentUploads, "{$taskId}.{$documentTypeId}");

            Notification::make()
                ->title('Dokumen gagal diunggah')
                ->body($exception->getMessage())
                ->danger()
                ->send();
        }
    }
}
