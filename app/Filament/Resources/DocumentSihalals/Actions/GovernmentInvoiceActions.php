<?php

namespace App\Filament\Resources\DocumentSihalals\Actions;

use App\Domain\Projects\Actions\SaveGovernmentInvoiceAction;
use App\Domain\Workflow\Actions\AdvancePostAuditStatusAction;
use App\Enums\AuditorStatus;
use App\Enums\TaskType;
use App\Filament\Forms\Components\RupiahInput;
use App\Models\Task;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;

class GovernmentInvoiceActions
{
    /** @return array<int, Action> */
    public static function make(callable $canActOn): array
    {
        return [
            ...self::milestones($canActOn),
            self::upload($canActOn),
        ];
    }

    /** @return array<int, Action> */
    public static function milestones(callable $canActOn): array
    {
        return [
            self::milestoneAction('waiting_fatwa', 'Mulai Menunggu Sidang Fatwa', AuditorStatus::AUDIT_REPORT_COMPLETED, AuditorStatus::WAITING_FATWA_SESSION, $canActOn),
            self::milestoneAction('fatwa_completed', 'Tandai Sidang Fatwa Selesai', AuditorStatus::WAITING_FATWA_SESSION, AuditorStatus::FATWA_SESSION_COMPLETED, $canActOn),
            self::milestoneAction('waiting_bpjph', 'Lanjut Menunggu Penerbitan BPJPH', AuditorStatus::FATWA_SESSION_COMPLETED, AuditorStatus::WAITING_BPJPH_ISSUANCE, $canActOn),
        ];
    }

    public static function upload(callable $canActOn): Action
    {
        return Action::make('save_government_invoice')
            ->label('Unggah Invoice LPH / Negara')
            ->icon('heroicon-o-arrow-up-tray')
            ->visible(fn (Task $record): bool => $record->task_type === TaskType::GOVERNMENT_INVOICE
                && $canActOn($record)
                && (auth()->user()->can('Manage:GovernmentInvoice') || auth()->user()->can('Override:Workflow'))
                && self::auditorStatus($record) === AuditorStatus::WAITING_BPJPH_ISSUANCE->value)
            ->form([
                TextInput::make('invoice_number')->label('Nomor Invoice')->required(),
                DatePicker::make('issued_at')->label('Tanggal Terbit')->required(),
                DatePicker::make('due_date')->label('Jatuh Tempo')->required(),
                RupiahInput::make('subtotal')->label('Nominal')->minValue(1)->required(),
                FileUpload::make('file')
                    ->label('File Invoice Resmi')
                    ->helperText('Unggah file asli yang diterbitkan oleh LPH/BPJPH/Pemerintah. Sistem tidak membuat ulang invoice ini.')
                    ->storeFiles(false)
                    ->required(),
                Textarea::make('notes')->label('Catatan'),
            ])
            ->action(function (Task $record, array $data): void {
                try {
                    app(SaveGovernmentInvoiceAction::class)->execute(
                        $record->project,
                        auth()->user(),
                        $data['invoice_number'],
                        $data['issued_at'],
                        $data['due_date'],
                        (float) $data['subtotal'],
                        $data['file'],
                        $data['notes'] ?? null,
                    );
                    Notification::make()->title('File Invoice LPH / Negara tersimpan')->success()->send();
                } catch (\Throwable $exception) {
                    Notification::make()->title('Invoice LPH / Negara gagal disimpan')->body($exception->getMessage())->danger()->send();
                }
            });
    }

    private static function milestoneAction(
        string $name,
        string $label,
        AuditorStatus $current,
        AuditorStatus $next,
        callable $canActOn,
    ): Action {
        return Action::make($name)
            ->label($label)
            ->icon('heroicon-o-arrow-right-circle')
            ->visible(fn (Task $record): bool => $record->task_type === TaskType::GOVERNMENT_INVOICE
                && $canActOn($record)
                && (auth()->user()->can('Advance:PostAudit') || auth()->user()->can('Override:Workflow'))
                && self::auditorStatus($record) === $current->value)
            ->requiresConfirmation()
            ->action(function (Task $record) use ($next, $label): void {
                try {
                    app(AdvancePostAuditStatusAction::class)->execute($record->project, auth()->user(), $next);
                    Notification::make()->title($label)->success()->send();
                } catch (\Throwable $exception) {
                    Notification::make()->title('Tahap tidak dapat diperbarui')->body($exception->getMessage())->danger()->send();
                }
            });
    }

    private static function auditorStatus(Task $task): ?string
    {
        return $task->project->workflowSteps()->where('track_code', 'AUDITOR')->value('status');
    }
}
