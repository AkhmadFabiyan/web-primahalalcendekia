<?php

namespace App\Filament\Resources\Plottings;

use App\Domain\Workflow\Actions\ReviewEntryAction;
use App\Domain\Workflow\Actions\UpdateEntryProgressAction;
use App\Enums\DocumentStatus;
use App\Enums\EntryStatus;
use App\Enums\TaskType;
use App\Filament\Resources\Concerns\OperationalTaskResource;
use App\Filament\Resources\Plottings\Pages\ListPlottings;
use App\Models\Document;
use App\Models\Task;
use App\Support\StatusColor;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Illuminate\Database\Eloquent\Builder;

class PlottingResource extends OperationalTaskResource
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquaresPlus;

    protected static string|\UnitEnum|null $navigationGroup = 'Operasional';

    protected static ?string $navigationLabel = 'Persiapan Data SIHALAL';

    protected static ?string $slug = 'plotting';

    protected static ?int $navigationSort = 4;

    protected static function taskTypes(): array
    {
        return [TaskType::SIHALAL_ENTRY->value, TaskType::SPV_ENTRY_REVIEW->value];
    }

    protected static function operationalRoles(): array
    {
        return ['Entry', 'SPV Entry'];
    }

    protected static function workflowActions(): array
    {
        return [
            Action::make('start_material_product_input')
                ->label('Lanjut Input Bahan & Produk')
                ->icon('heroicon-o-arrow-right-circle')
                ->color('info')
                ->requiresConfirmation()
                ->modalDescription('Konfirmasi bahwa penyusunan Manual SJPH telah selesai dan proses eksternal berikutnya adalah input bahan serta produk di SIHALAL.')
                ->visible(fn (Task $record): bool => $record->task_type === TaskType::SIHALAL_ENTRY
                    && static::canActOn($record)
                    && static::entryStatus($record) === EntryStatus::PREPARING_SJPH_MANUAL->value)
                ->action(function (Task $record): void {
                    try {
                        app(UpdateEntryProgressAction::class)->execute(
                            $record->project,
                            auth()->user(),
                            EntryStatus::INPUTTING_MATERIALS_PRODUCTS,
                            'Manual SJPH selesai; lanjut input bahan dan produk pada SIHALAL.',
                        );
                        Notification::make()->title('Tahap Input Bahan & Produk dimulai')->success()->send();
                    } catch (\Throwable $exception) {
                        Notification::make()->title('Status gagal diperbarui')->body($exception->getMessage())->danger()->send();
                    }
                }),
            Action::make('submit_entry')
                ->label('Kirim ke SPV Entry')
                ->icon('heroicon-o-paper-airplane')
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn (Task $record): bool => $record->task_type === TaskType::SIHALAL_ENTRY
                    && static::canActOn($record)
                    && in_array(static::entryStatus($record), [
                        EntryStatus::INPUTTING_MATERIALS_PRODUCTS->value,
                        EntryStatus::DOCUMENT_REVISION->value,
                    ], true))
                ->form([
                    Textarea::make('reason')->label('Catatan Pengajuan')->rows(3),
                ])
                ->action(function (Task $record, array $data): void {
                    try {
                        app(UpdateEntryProgressAction::class)->execute(
                            $record->project,
                            auth()->user(),
                            EntryStatus::SUBMITTED_TO_LPH,
                            $data['reason'] ?? null,
                        );
                        Notification::make()->title('Tahap persiapan data berhasil diperbarui')->success()->send();
                    } catch (\Throwable $exception) {
                        Notification::make()->title('Status gagal diperbarui')->body($exception->getMessage())->danger()->send();
                    }
                }),
            Action::make('approve_plotting')
                ->label('Setujui Persiapan Data')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->visible(fn (Task $record): bool => $record->task_type === TaskType::SPV_ENTRY_REVIEW && static::canActOn($record))
                ->action(fn (Task $record) => static::review($record, true)),
            Action::make('revise_plotting')
                ->label('Revisi')
                ->icon('heroicon-o-arrow-uturn-left')
                ->color('warning')
                ->visible(fn (Task $record): bool => $record->task_type === TaskType::SPV_ENTRY_REVIEW && static::canActOn($record))
                ->form([Textarea::make('reason')->label('Alasan Revisi')->required()->rows(3)])
                ->action(fn (Task $record, array $data) => static::review($record, false, $data['reason'])),
        ];
    }

    public static function extraColumns(): array
    {
        return [
            static::documentColumn('MENU', 'Dokumen Menu', 'view_menu_document'),
            static::documentColumn('BAHAN', 'Dokumen Bahan', 'view_material_document'),
            TextColumn::make('approved')->label('Persetujuan')->badge()
                ->getStateUsing(fn (Task $record): string => $record->project->workflowSteps()
                    ->where('track_code', 'ENTRY')->where('status', EntryStatus::ENTRY_COMPLETED->value)->exists() ? 'Ya' : 'Tidak')
                ->color(fn (string $state): string => StatusColor::for($state === 'Ya' ? 'COMPLETED' : 'NOT_STARTED')),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with([
            'project.documents' => fn ($query) => $query
                ->where('status', DocumentStatus::UPLOADED->value)
                ->whereHas('documentType', fn (Builder $documentTypeQuery): Builder => $documentTypeQuery
                    ->whereIn('code', ['BAHAN', 'MENU'])),
            'project.documents.documentType',
            'project.documents.media',
        ]);
    }

    private static function documentColumn(string $code, string $label, string $actionName): TextColumn
    {
        return TextColumn::make(strtolower($code).'_document')
            ->label($label)
            ->state(function (Task $record) use ($code): string {
                $document = static::activeDocument($record, $code);

                return $document
                    ? 'Lihat Dokumen ('.$document->getMedia('document-file')->count().' file)'
                    : 'Belum Diunggah';
            })
            ->badge()
            ->color(fn (string $state): string => str_starts_with($state, 'Lihat Dokumen') ? 'primary' : 'gray')
            ->icon(fn (string $state): string => str_starts_with($state, 'Lihat Dokumen')
                ? 'heroicon-o-document-magnifying-glass'
                : 'heroicon-o-document-minus')
            ->action(
                Action::make($actionName)
                    ->modalHeading(fn (Task $record): string => $label.' — '.$record->project->project_number)
                    ->modalContent(fn (Task $record) => view('filament.document-history', [
                        'documents' => collect([static::activeDocument($record, $code)])->filter(),
                    ]))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup')
                    ->visible(fn (Task $record): bool => static::activeDocument($record, $code) !== null),
            );
    }

    private static function activeDocument(Task $task, string $code): ?Document
    {
        return $task->project->documents
            ->first(fn (Document $document): bool => $document->status === DocumentStatus::UPLOADED
                && $document->documentType?->code === $code);
    }

    private static function review(Task $task, bool $approved, ?string $reason = null): void
    {
        try {
            app(ReviewEntryAction::class)->execute($task, auth()->user(), $approved, $reason);
            Notification::make()->title($approved ? 'Persiapan data disetujui' : 'Persiapan data dikembalikan untuk diperbaiki')->success()->send();
        } catch (\Throwable $exception) {
            Notification::make()->title('Pemeriksaan belum berhasil')->body($exception->getMessage())->danger()->send();
        }
    }

    private static function entryStatus(Task $task): ?string
    {
        return $task->project->workflowSteps()->where('track_code', 'ENTRY')->value('status');
    }

    public static function getPages(): array
    {
        return ['index' => ListPlottings::route('/')];
    }
}
