<?php

namespace App\Filament\Resources\DocumentSihalals\Actions;

use App\Domain\Certificates\Actions\SaveCertificateAction;
use App\Enums\AuditorStatus;
use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Enums\ProjectStatus;
use App\Enums\TaskType;
use App\Models\Task;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;

class CertificateActions
{
    /** @return array<int, Action> */
    public static function make(callable $canActOn): array
    {
        return [self::upload($canActOn)];
    }

    public static function upload(callable $canActOn): Action
    {
        return Action::make('save_certificate')
            ->label('Unggah Sertifikat')
            ->icon('heroicon-o-arrow-up-tray')
            ->visible(fn (Task $record): bool => $record->task_type === TaskType::CERTIFICATE_UPLOAD
                && $canActOn($record)
                && self::isReadyForCertificate($record)
                && (auth()->user()->can('Manage:Certificates') || auth()->user()->can('Override:Workflow')))
            ->form([
                TextInput::make('certificate_number')->label('Nomor Sertifikat')->required(),
                DatePicker::make('issued_at')->label('Tanggal Terbit')->required(),
                FileUpload::make('file')->label('File Sertifikat')->storeFiles(false)->required(),
            ])
            ->action(function (Task $record, array $data): void {
                try {
                    app(SaveCertificateAction::class)->execute(
                        $record->project,
                        auth()->user(),
                        $data['certificate_number'],
                        $data['issued_at'],
                        $data['file'],
                        null,
                    );
                    Notification::make()->title('Sertifikat berhasil disimpan')->success()->send();
                } catch (\Throwable $exception) {
                    Notification::make()->title('Sertifikat gagal disimpan')->body($exception->getMessage())->danger()->send();
                }
            });
    }

    private static function isReadyForCertificate(Task $record): bool
    {
        if ($record->project->status !== ProjectStatus::WAITING_CERTIFICATE) {
            return false;
        }

        $auditorReady = $record->project->workflowSteps()
            ->where('track_code', 'AUDITOR')
            ->where('status', AuditorStatus::WAITING_BPJPH_ISSUANCE->value)
            ->exists();
        if (! $auditorReady) {
            return false;
        }

        return $record->project->invoices()
            ->where('invoice_type', InvoiceType::GOVERNMENT->value)
            ->where('audience', InvoiceAudience::GOVERNMENT->value)
            ->where('status', InvoiceStatus::PAID->value)
            ->exists();
    }
}
