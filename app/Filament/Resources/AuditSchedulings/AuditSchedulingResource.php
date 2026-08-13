<?php

namespace App\Filament\Resources\AuditSchedulings;

use App\Domain\Workflow\Actions\CompleteAuditSchedulingAction;
use App\Domain\Workflow\Actions\SaveAuditScheduleAction;
use App\Domain\Workflow\Actions\UpdateCompanionProgressAction;
use App\Enums\AuditMethod;
use App\Enums\CompanionStatus;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Filament\Resources\AuditFindings\AuditFindingActions;
use App\Filament\Resources\AuditSchedulings\Pages\ListAuditSchedulings;
use App\Filament\Resources\Concerns\OperationalTaskResource;
use App\Models\Task;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class AuditSchedulingResource extends OperationalTaskResource
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|\UnitEnum|null $navigationGroup = 'Operasional';

    protected static ?string $navigationLabel = 'Booking Jadwal Audit';

    protected static ?string $slug = 'audit-scheduling';

    protected static ?int $navigationSort = 5;

    protected static function taskTypes(): array
    {
        return [TaskType::AUDIT_SCHEDULING->value, TaskType::AUDIT_ASSISTANCE->value];
    }

    protected static function operationalRoles(): array
    {
        return ['Pendamping Auditor'];
    }

    protected static function workflowActions(): array
    {
        return [
            Action::make('mark_evidence_incomplete')
                ->label('Bukti Belum Lengkap')
                ->icon('heroicon-o-exclamation-triangle')
                ->color('warning')
                ->visible(fn (Task $record): bool => static::canActOn($record)
                    && static::companionStatus($record) === CompanionStatus::AUDIT_PREPARATION->value)
                ->form([
                    Textarea::make('reason')->label('Catatan Kekurangan')->required()->rows(3),
                ])
                ->action(function (Task $record, array $data): void {
                    try {
                        app(UpdateCompanionProgressAction::class)->execute(
                            $record->project,
                            auth()->user(),
                            CompanionStatus::FIELD_EVIDENCE_INCOMPLETE,
                            $data['reason'],
                        );
                        Notification::make()->title('Kekurangan bukti lapangan dicatat')->warning()->send();
                    } catch (\Throwable $exception) {
                        Notification::make()->title('Status gagal diperbarui')->body($exception->getMessage())->danger()->send();
                    }
                }),
            Action::make('schedule')
                ->label('Booking Jadwal Audit')
                ->icon('heroicon-o-calendar-days')
                ->visible(fn (Task $record): bool => static::canActOn($record)
                    && in_array(static::companionStatus($record), [
                        CompanionStatus::AUDIT_PREPARATION->value,
                        CompanionStatus::FIELD_EVIDENCE_INCOMPLETE->value,
                    ], true))
                ->form([
                    DatePicker::make('scheduled_at')->label('Tanggal Audit')->required(),
                    Select::make('audit_method')
                        ->label('Metode Audit')
                        ->options(collect(AuditMethod::cases())->mapWithKeys(fn (AuditMethod $method): array => [$method->value => $method->label()])->all())
                        ->required(),
                    TextInput::make('location')->label('Lokasi / Tautan Audit')->required(),
                    Textarea::make('notes')->label('Catatan')->rows(3),
                ])
                ->action(function (Task $record, array $data): void {
                    try {
                        app(SaveAuditScheduleAction::class)->execute(
                            $record->project,
                            auth()->user(),
                            $data,
                        );
                        Notification::make()->title('Jadwal audit tersimpan')->success()->send();
                    } catch (\Throwable $exception) {
                        Notification::make()->title('Jadwal gagal disimpan')->body($exception->getMessage())->danger()->send();
                    }
                }),
            Action::make('reschedule')
                ->label('Ubah Jadwal')
                ->icon('heroicon-o-arrow-path')
                ->color('warning')
                ->visible(fn (Task $record): bool => static::canManageCompletedSchedule($record)
                    && static::companionStatus($record) === CompanionStatus::AUDIT_SCHEDULED->value
                    && $record->project->auditSchedules()->where('is_current', true)->exists())
                ->fillForm(function (Task $record): array {
                    $schedule = $record->project->auditSchedules()->where('is_current', true)->first();

                    return [
                        'scheduled_at' => $schedule?->scheduled_at,
                        'audit_method' => $schedule?->audit_method?->value,
                        'location' => $schedule?->location,
                        'notes' => $schedule?->notes,
                    ];
                })
                ->form([
                    DatePicker::make('scheduled_at')->label('Tanggal Audit Baru')->required(),
                    Select::make('audit_method')
                        ->label('Metode Audit')
                        ->options(collect(AuditMethod::cases())->mapWithKeys(fn (AuditMethod $method): array => [$method->value => $method->label()])->all())
                        ->required(),
                    TextInput::make('location')->label('Lokasi / Tautan Audit')->required(),
                    Textarea::make('notes')->label('Catatan')->rows(3),
                    Textarea::make('reason')->label('Alasan Perubahan Jadwal')->required()->rows(3),
                ])
                ->action(function (Task $record, array $data): void {
                    try {
                        app(SaveAuditScheduleAction::class)->execute(
                            $record->project,
                            auth()->user(),
                            $data,
                            $data['reason'],
                        );
                        Notification::make()->title('Jadwal audit berhasil diubah')->success()->send();
                    } catch (\Throwable $exception) {
                        Notification::make()->title('Jadwal belum berhasil diubah')->body($exception->getMessage())->danger()->send();
                    }
                }),
            Action::make('finish_booking')
                ->label('Selesai')
                ->icon('heroicon-o-check-circle')
                ->color('success')
                ->requiresConfirmation()
                ->modalDescription('Setelah selesai, Project masuk ke antrean Temuan Audit.')
                ->visible(fn (Task $record): bool => static::canManageCompletedSchedule($record)
                    && $record->status === TaskStatus::IN_PROGRESS
                    && static::companionStatus($record) === CompanionStatus::AUDIT_SCHEDULED->value
                    && $record->project->auditSchedules()->where('is_current', true)->exists())
                ->action(function (Task $record): void {
                    try {
                        app(CompleteAuditSchedulingAction::class)->execute($record->project, auth()->user());
                        Notification::make()->title('Booking selesai dan masuk ke Temuan Audit')->success()->send();
                    } catch (\Throwable $exception) {
                        Notification::make()->title('Booking gagal diselesaikan')->body($exception->getMessage())->danger()->send();
                    }
                }),
            ...AuditFindingActions::assistance(fn (Task $task): bool => static::canActOn($task)),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->where(function (Builder $query): void {
                $query->where(function (Builder $query): void {
                    $query->where('task_type', TaskType::AUDIT_SCHEDULING->value)
                        ->whereDoesntHave('project.tasks', fn (Builder $taskQuery): Builder => $taskQuery
                            ->where('task_type', TaskType::AUDIT_ASSISTANCE->value));
                })->orWhere(function (Builder $query): void {
                    $query->where('task_type', TaskType::AUDIT_ASSISTANCE->value)
                        ->where('tasks.id', function ($latestTaskQuery): void {
                            $latestTaskQuery->select('latest_assistance.id')
                                ->from('tasks as latest_assistance')
                                ->whereColumn('latest_assistance.project_id', 'tasks.project_id')
                                ->where('latest_assistance.task_type', TaskType::AUDIT_ASSISTANCE->value)
                                ->orderByDesc('latest_assistance.entered_at')
                                ->orderByDesc('latest_assistance.created_at')
                                ->orderByDesc('latest_assistance.id')
                                ->limit(1);
                        });
                });
            });
    }

    public static function getPages(): array
    {
        return ['index' => ListAuditSchedulings::route('/')];
    }

    private static function companionStatus(Task $task): ?string
    {
        return $task->project->workflowSteps()->where('track_code', 'COMPANION')->value('status');
    }

    private static function canManageCompletedSchedule(Task $task): bool
    {
        $user = auth()->user();

        if (! $user) {
            return false;
        }

        if ($user->can('Override:Workflow')) {
            return true;
        }

        return $task->project->assignments()
            ->where('assignment_role', 'Pendamping Auditor')
            ->where('user_id', $user->id)
            ->whereNull('ended_at')
            ->exists();
    }
}
