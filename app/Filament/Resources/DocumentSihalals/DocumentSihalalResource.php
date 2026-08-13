<?php

namespace App\Filament\Resources\DocumentSihalals;

use App\Domain\Documents\Actions\SaveSihalalCredentialAction;
use App\Domain\Documents\Actions\UploadDocumentAction;
use App\Enums\AuditorStatus;
use App\Enums\DocumentStatus;
use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Enums\ProjectStatus;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Filament\Resources\Concerns\OperationalTaskResource;
use App\Filament\Resources\DocumentSihalals\Actions\CertificateActions;
use App\Filament\Resources\DocumentSihalals\Actions\GovernmentInvoiceActions;
use App\Filament\Resources\DocumentSihalals\Pages\ListDocumentSihalals;
use App\Models\DocumentType;
use App\Models\Task;
use App\Support\DateFormat;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;

class DocumentSihalalResource extends OperationalTaskResource
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFolderOpen;

    protected static string|\UnitEnum|null $navigationGroup = 'Operasional';

    protected static ?string $navigationLabel = 'Dokumen & Sertifikasi';

    protected static ?string $slug = 'document-sihalal';

    protected static ?int $navigationSort = 3;

    protected static function taskTypes(): array
    {
        return [
            TaskType::DOCUMENT_UPLOAD->value,
            TaskType::GOVERNMENT_INVOICE->value,
            TaskType::CERTIFICATE_UPLOAD->value,
        ];
    }

    protected static function operationalRoles(): array
    {
        return ['Admin Perusahaan'];
    }

    public static function extraColumns(): array
    {
        return [
            TextColumn::make('document_summary')
                ->label('Dokumen')
                ->state(function (Task $record): string {
                    $requiredTypeIds = once(fn () => DocumentType::query()
                        ->where('category', 'CLIENT_REQUIREMENT')
                        ->where('is_required', true)
                        ->where('is_active', true)
                        ->pluck('id'));
                    $uploaded = $record->project->documents
                        ->where('status', DocumentStatus::UPLOADED)
                        ->whereIn('document_type_id', $requiredTypeIds)
                        ->unique('document_type_id')
                        ->count();

                    return $uploaded.'/'.$requiredTypeIds->count().' lengkap';
                })
                ->description(function (Task $record): string {
                    $lastUpload = $record->project->documents->max('uploaded_at');

                    return $lastUpload
                        ? 'Terakhir diunggah '.DateFormat::dateTime($lastUpload)
                        : 'Belum ada dokumen yang diunggah';
                })
                ->badge()
                ->color(fn (Task $record): string => $record->project->getDocumentModuleStatus() === 'COMPLETE' ? 'success' : 'warning')
                ->icon('heroicon-o-folder-open')
                ->tooltip('Klik untuk melihat, mengunggah, atau merevisi dokumen')
                ->action(
                    Action::make('manage_documents')
                        ->label('Kelola Dokumen')
                        ->modalHeading(fn (Task $record): string => 'Kelola Dokumen — '.$record->project->project_number)
                        ->modalContent(fn (Task $record) => view('filament.tables.columns.document-matrix', ['record' => $record]))
                        ->slideOver()
                        ->modalWidth('7xl')
                        ->modalSubmitAction(false)
                        ->modalCancelActionLabel('Tutup'),
                ),
            TextColumn::make('government_invoice_upload')
                ->label('Invoice LPH / Negara')
                ->state(fn (Task $record): string => static::governmentInvoiceState($record))
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'Sudah Diunggah' => 'success',
                    'Unggah Invoice' => 'primary',
                    'Menunggu Tahap Audit' => 'warning',
                    default => 'gray',
                })
                ->icon(fn (string $state): ?string => $state === 'Unggah Invoice' ? 'heroicon-o-arrow-up-tray' : null)
                ->action(GovernmentInvoiceActions::upload(fn (Task $record): bool => static::canActOn($record))),
            TextColumn::make('certificate_upload')
                ->label('Sertifikat')
                ->state(fn (Task $record): string => static::certificateState($record))
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'Sudah Diunggah' => 'success',
                    'Unggah Sertifikat' => 'primary',
                    default => 'gray',
                })
                ->icon(fn (string $state): ?string => $state === 'Unggah Sertifikat' ? 'heroicon-o-arrow-up-tray' : null)
                ->action(CertificateActions::upload(fn (Task $record): bool => static::canActOn($record))),
        ];
    }

    protected static function workflowActions(): array
    {
        return [
            Action::make('document_history')
                ->label('Riwayat Dokumen')
                ->icon('heroicon-o-clock')
                ->color('gray')
                ->visible(fn (): bool => auth()->user()->can('Manage:ProjectDocuments') || auth()->user()->can('Override:Workflow'))
                ->modalHeading(fn (Task $record): string => 'Riwayat Dokumen — '.$record->project->project_number)
                ->modalContent(fn (Task $record) => view('filament.document-history', [
                    'documents' => $record->project->documents()
                        ->with(['documentType', 'uploader', 'media'])
                        ->orderBy('document_type_id')
                        ->orderByDesc('version')
                        ->get(),
                ]))
                ->modalSubmitAction(false)
                ->modalCancelActionLabel('Tutup'),
            Action::make('upload_document_type')
                ->label('Unggah / Revisi Dokumen')
                ->icon('heroicon-o-arrow-up-tray')
                ->visible(fn (Task $record): bool => static::canManageProjectDocuments($record))
                ->fillForm(fn (array $arguments): array => [
                    'document_type_id' => $arguments['document_type_id'] ?? null,
                ])
                ->form([
                    Select::make('document_type_id')
                        ->label('Jenis Dokumen')
                        ->options(function (Task $record) {
                            $activeVersions = $record->project->documents()
                                ->where('status', DocumentStatus::UPLOADED)
                                ->pluck('version', 'document_type_id');

                            return DocumentType::query()
                                ->where('category', 'CLIENT_REQUIREMENT')
                                ->where('is_active', true)
                                ->orderBy('sort_order')
                                ->get()
                                ->mapWithKeys(fn (DocumentType $type): array => [
                                    $type->id => $type->name.($activeVersions->has($type->id)
                                        ? ' — sudah tersedia (versi '.$activeVersions->get($type->id).')'
                                        : ' — belum diunggah'),
                                ]);
                        })
                        ->searchable()
                        ->disabled()
                        ->dehydrated()
                        ->required(),
                    FileUpload::make('file')
                        ->label('File Dokumen (boleh lebih dari satu)')
                        ->multiple()
                        ->storeFiles(false)
                        ->required(),
                ])
                ->action(function (Task $record, array $data): void {
                    try {
                        app(UploadDocumentAction::class)->execute(
                            $record->project,
                            DocumentType::findOrFail($data['document_type_id']),
                            auth()->user(),
                            $data['file'],
                        );
                        Notification::make()->title('Dokumen berhasil disimpan sebagai satu versi multi-file')->success()->send();
                    } catch (\Throwable $exception) {
                        Notification::make()->title('Dokumen gagal diunggah')->body($exception->getMessage())->danger()->send();
                    }
                }),
            Action::make('save_sihalal')
                ->label('Isi Akun SIHALAL')
                ->icon('heroicon-o-key')
                ->visible(fn (Task $record): bool => static::canManageProjectDocuments($record)
                    && (auth()->user()->can('Manage:SihalalCredentials') || auth()->user()->can('Override:Workflow')))
                ->form([
                    TextInput::make('email')->label('Email Akun SIHALAL')->email()->required(),
                    TextInput::make('password')->label('Kata Sandi SIHALAL')->password()->revealable()->required(),
                ])
                ->action(function (Task $record, array $data): void {
                    try {
                        app(SaveSihalalCredentialAction::class)->execute(
                            $record->project,
                            auth()->user(),
                            $data['email'],
                            $data['password'],
                        );
                        Notification::make()->title('Akun SIHALAL tersimpan')->success()->send();
                    } catch (\Throwable $exception) {
                        Notification::make()->title('Akun SIHALAL gagal disimpan')->body($exception->getMessage())->danger()->send();
                    }
                }),
            ...GovernmentInvoiceActions::milestones(fn (Task $record): bool => static::canActOn($record)),
        ];
    }

    public static function getPages(): array
    {
        return ['index' => ListDocumentSihalals::route('/')];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()
            ->where('tasks.id', function ($latestTaskQuery): void {
                $latestTaskQuery->select('latest_admin_task.id')
                    ->from('tasks as latest_admin_task')
                    ->whereColumn('latest_admin_task.project_id', 'tasks.project_id')
                    ->whereIn('latest_admin_task.task_type', static::taskTypes())
                    ->orderByDesc('latest_admin_task.entered_at')
                    ->orderByDesc('latest_admin_task.created_at')
                    ->orderByDesc('latest_admin_task.id')
                    ->limit(1);
            });
        $user = auth()->user();

        $query->with([
            'project.documents.documentType',
            'project.documents.uploader',
            'project.documents.media',
            'project.tasks',
        ]);

        if ($user?->can('Manage:GovernmentInvoice') || $user?->can('Override:Workflow')) {
            $query->with([
                'project.invoices' => fn ($invoiceQuery) => $invoiceQuery
                    ->where('invoice_type', InvoiceType::GOVERNMENT->value),
                'project.workflowSteps',
            ]);
        }

        if ($user?->can('Manage:Certificates') || $user?->can('Override:Workflow')) {
            $query->with('project.certificate');
        }

        return $query;
    }

    private static function governmentInvoiceState(Task $task): string
    {
        if ($task->project->invoices->isNotEmpty()) {
            return 'Sudah Diunggah';
        }

        $governmentTask = $task->project->tasks->firstWhere('task_type', TaskType::GOVERNMENT_INVOICE);
        if (! $governmentTask) {
            return 'Menunggu Tahap Audit';
        }

        if ($governmentTask->status === TaskStatus::TODO) {
            return 'Belum Dimulai';
        }

        $auditorStatus = $task->project->workflowSteps
            ->firstWhere('track_code', 'AUDITOR')?->status;

        return $auditorStatus === AuditorStatus::WAITING_BPJPH_ISSUANCE->value
            ? 'Unggah Invoice'
            : 'Menunggu Tahap Audit';
    }

    private static function certificateState(Task $task): string
    {
        if ($task->project->certificate !== null) {
            return 'Sudah Diunggah';
        }

        $auditorStatus = $task->project->workflowSteps
            ->firstWhere('track_code', 'AUDITOR')?->status;
        if ($auditorStatus !== AuditorStatus::WAITING_BPJPH_ISSUANCE->value) {
            return 'Menunggu Penerbitan BPJPH';
        }

        $governmentInvoice = $task->project->invoices->first(fn ($invoice): bool => $invoice->invoice_type === InvoiceType::GOVERNMENT
            && $invoice->audience === InvoiceAudience::GOVERNMENT);
        if (! $governmentInvoice) {
            return 'Menunggu Invoice Negara';
        }

        if ($governmentInvoice->status !== InvoiceStatus::PAID) {
            return 'Menunggu Invoice Negara Lunas';
        }

        $certificateTask = $task->project->tasks->firstWhere('task_type', TaskType::CERTIFICATE_UPLOAD);

        return ! $certificateTask || in_array($certificateTask->status, [TaskStatus::TODO, TaskStatus::IN_PROGRESS], true)
            ? 'Unggah Sertifikat'
            : 'Belum Dimulai';
    }

    public static function canManageProjectDocuments(Task $task): bool
    {
        $user = auth()->user();

        if (! $user || (! $user->can('Manage:ProjectDocuments') && ! $user->can('Override:Workflow'))) {
            return false;
        }

        if (! in_array($task->project->status, [ProjectStatus::ACTIVE, ProjectStatus::OPERATIONAL], true)) {
            return false;
        }

        if ($user->can('Override:Workflow')) {
            return true;
        }

        return $task->project->assignments()
            ->where('assignment_role', 'Admin Perusahaan')
            ->where('user_id', $user->id)
            ->whereNull('ended_at')
            ->exists();
    }
}
