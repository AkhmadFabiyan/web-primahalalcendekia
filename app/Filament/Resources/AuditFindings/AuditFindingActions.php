<?php

namespace App\Filament\Resources\AuditFindings;

use App\Domain\Workflow\Actions\ApproveAuditReportAction;
use App\Domain\Workflow\Actions\FinishAuditAssistanceAction;
use App\Domain\Workflow\Actions\RejectAuditReviewAction;
use App\Domain\Workflow\Actions\SaveAuditChecklistAction;
use App\Domain\Workflow\Actions\SaveAuditFindingAction;
use App\Domain\Workflow\Actions\SubmitCorrectiveEvidenceAction;
use App\Enums\AuditChecklistStage;
use App\Enums\AuditFindingCategory;
use App\Enums\AuditFindingSeverity;
use App\Enums\AuditFindingStatus;
use App\Enums\CompanionStatus;
use App\Enums\LphInstitute;
use App\Enums\TaskType;
use App\Models\AuditFinding;
use App\Models\DocumentType;
use App\Models\Task;
use Closure;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;

class AuditFindingActions
{
    public static function make(Closure $canActOn): array
    {
        return [...self::assistance($canActOn), ...self::auditor($canActOn)];
    }

    public static function assistance(Closure $canActOn): array
    {
        return [
            Action::make('checklist')->label('Daftar Pemeriksaan Audit')->icon('heroicon-o-list-bullet')
                ->visible(fn (Task $record): bool => self::isActiveAssistance($record, $canActOn))
                ->form([
                    Select::make('stage')->options(self::enumOptions(AuditChecklistStage::cases()))->required(),
                    TextInput::make('label')->label('Poin Pemeriksaan')->required(),
                    Toggle::make('is_required')->label('Wajib'),
                    Toggle::make('is_completed')->label('Selesai'),
                    Textarea::make('notes')->label('Catatan'),
                ])
                ->action(fn (Task $record, array $data) => self::run('Daftar pemeriksaan audit berhasil disimpan', fn () => app(SaveAuditChecklistAction::class)->execute(
                    $record->project, auth()->user(), AuditChecklistStage::from($data['stage']), $data['label'],
                    (bool) ($data['is_completed'] ?? false), (bool) ($data['is_required'] ?? false), $data['notes'] ?? null,
                ))),
            Action::make('finding')->label('Catat Temuan')->icon('heroicon-o-exclamation-triangle')
                ->visible(fn (Task $record): bool => self::isActiveAssistance($record, $canActOn))
                ->form([
                    TextInput::make('title')->label('Judul Temuan')->required(),
                    Textarea::make('description')->label('Deskripsi')->required(),
                    Select::make('category')->options(self::enumOptions(AuditFindingCategory::cases()))->required(),
                    Select::make('severity')->options(self::enumOptions(AuditFindingSeverity::cases()))->required(),
                    Textarea::make('corrective_action')->label('Tindakan Perbaikan'),
                    DatePicker::make('due_date')->label('Tenggat Perbaikan'),
                ])
                ->action(fn (Task $record, array $data) => self::run('Temuan audit tersimpan', fn () => app(SaveAuditFindingAction::class)->execute($record->project, auth()->user(), $data))),
            Action::make('submit_corrective_evidence')
                ->label('Kirim Bukti Perbaikan')
                ->icon('heroicon-o-arrow-up-tray')
                ->color('warning')
                ->visible(fn (Task $record): bool => self::isActiveAssistance($record, $canActOn)
                    && self::companionStatus($record) === CompanionStatus::WAITING_CLIENT_CORRECTION->value
                    && $record->project->auditFindings()->where('status', AuditFindingStatus::IN_PROGRESS->value)->exists())
                ->form(fn (Task $record): array => [
                    Select::make('finding_id')
                        ->label('Temuan yang Diperbaiki')
                        ->options($record->project->auditFindings()->where('status', AuditFindingStatus::IN_PROGRESS->value)->pluck('title', 'id'))
                        ->required(),
                    Select::make('document_type_id')
                        ->label('Jenis Bukti Audit')
                        ->options(DocumentType::query()->where('category', 'AUDIT_EVIDENCE')->where('is_active', true)->pluck('name', 'id'))
                        ->required(),
                    Textarea::make('corrective_action')->label('Tindakan Perbaikan')->required()->rows(3),
                    FileUpload::make('files')->label('File Bukti Perbaikan')->multiple()->storeFiles(false)->required(),
                ])
                ->action(fn (Task $record, array $data) => self::run('Bukti perbaikan dikirim ke Auditor', fn () => app(SubmitCorrectiveEvidenceAction::class)->execute(
                    $record->project,
                    auth()->user(),
                    AuditFinding::query()->findOrFail($data['finding_id']),
                    DocumentType::query()->findOrFail($data['document_type_id']),
                    $data['files'],
                    $data['corrective_action'],
                ))),
            Action::make('finish_audit')->label('Selesai')->icon('heroicon-o-check-circle')->color('success')->requiresConfirmation()
                ->modalDescription('Daftar pemeriksaan dan seluruh temuan akan diselesaikan, lalu dikirim kepada Auditor untuk diperiksa.')
                ->visible(fn (Task $record): bool => $record->task_type === TaskType::AUDIT_ASSISTANCE && $canActOn($record)
                    && self::companionStatus($record) === CompanionStatus::AUDIT_IN_PROGRESS->value)
                ->action(fn (Task $record) => self::run('Audit selesai dan dikirim ke Auditor', fn () => app(FinishAuditAssistanceAction::class)->execute($record->project, auth()->user()))),
        ];
    }

    public static function auditor(Closure $canActOn): array
    {
        return [
            Action::make('approve_audit')->label('Setujui Laporan')->icon('heroicon-o-check-badge')->color('success')
                ->visible(fn (Task $record): bool => $record->task_type === TaskType::AUDITOR_REVIEW && $canActOn($record))
                ->form(self::auditorForm())
                ->action(fn (Task $record, array $data) => self::run('Laporan audit disetujui', fn () => app(ApproveAuditReportAction::class)->execute(
                    $record->project, auth()->user(), $data['auditor_name'], LphInstitute::from($data['lph_name']), $data['reason'] ?? null,
                ))),
            Action::make('revise_audit')->label('Minta Revisi')->icon('heroicon-o-arrow-uturn-left')->color('warning')
                ->visible(fn (Task $record): bool => $record->task_type === TaskType::AUDITOR_REVIEW && $canActOn($record))
                ->form(fn (Task $record): array => [
                    Select::make('finding_ids')->label('Temuan yang Direvisi')->multiple()
                        ->options(AuditFinding::query()->where('project_id', $record->project_id)->pluck('title', 'id'))
                        ->required()
                        ->minItems(1),
                    ...self::auditorForm(true),
                ])
                ->action(fn (Task $record, array $data) => self::run('Revisi dikirim ke Pendamping', fn () => app(RejectAuditReviewAction::class)->execute(
                    $record->project, auth()->user(), $data['finding_ids'] ?? [], $data['auditor_name'],
                    LphInstitute::from($data['lph_name']), $data['reason'],
                ))),
        ];
    }

    private static function advanceFinding(string $name, string $label, AuditFindingStatus $from, AuditFindingStatus $to, string $success, Closure $canActOn): Action
    {
        return Action::make($name)->label($label)->icon($to === AuditFindingStatus::RESOLVED ? 'heroicon-o-check' : 'heroicon-o-wrench-screwdriver')
            ->visible(fn (Task $record): bool => $record->task_type === TaskType::AUDIT_ASSISTANCE && $canActOn($record)
                && $record->project->auditFindings()->where('status', $from->value)->exists())
            ->form(fn (Task $record): array => [
                Select::make('finding_id')->label('Temuan')->options($record->project->auditFindings()->where('status', $from->value)->pluck('title', 'id'))->required(),
            ])
            ->action(fn (Task $record, array $data) => self::run($success, fn () => app(SaveAuditFindingAction::class)->advanceStatus(
                $record->project, auth()->user(), $data['finding_id'], $to,
            )));
    }

    private static function isActiveAssistance(Task $task, Closure $canActOn): bool
    {
        return $task->task_type === TaskType::AUDIT_ASSISTANCE
            && $canActOn($task)
            && in_array(self::companionStatus($task), [
                CompanionStatus::AUDIT_IN_PROGRESS->value,
                CompanionStatus::AUDIT_COMPLETED->value,
                CompanionStatus::WAITING_CLIENT_CORRECTION->value,
            ], true);
    }

    private static function companionStatus(Task $task): ?string
    {
        return $task->project->workflowSteps()->where('track_code', 'COMPANION')->value('status');
    }

    private static function auditorForm(bool $reasonRequired = false): array
    {
        return [
            TextInput::make('auditor_name')->label('Nama Auditor')->required(),
            Select::make('lph_name')->label('LPH')->options(array_combine(LphInstitute::values(), LphInstitute::values()))->required(),
            Textarea::make('reason')->label($reasonRequired ? 'Alasan Revisi' : 'Catatan')->required($reasonRequired),
        ];
    }

    private static function enumOptions(array $cases): array
    {
        return collect($cases)->mapWithKeys(fn ($case): array => [$case->value => $case->label()])->all();
    }

    private static function run(string $successTitle, callable $callback): void
    {
        try {
            $callback();
            Notification::make()->title($successTitle)->success()->send();
        } catch (\Throwable $exception) {
            Notification::make()->title('Proses gagal')->body($exception->getMessage())->danger()->send();
        }
    }
}
