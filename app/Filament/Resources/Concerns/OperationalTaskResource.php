<?php

namespace App\Filament\Resources\Concerns;

use App\Domain\Tasks\Actions\StartTaskAction;
use App\Enums\ProjectStatus;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\Task;
use App\Models\User;
use App\Support\StatusColor;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

abstract class OperationalTaskResource extends Resource
{
    protected static ?string $model = Task::class;

    public static function getModelLabel(): string
    {
        return static::$navigationLabel ?? 'Proses Operasional';
    }

    public static function getPluralModelLabel(): string
    {
        return static::getModelLabel();
    }

    /** @return array<int, string> */
    abstract protected static function taskTypes(): array;

    /** @return array<int, string> */
    abstract protected static function operationalRoles(): array;

    /** @return array<int, Action> */
    protected static function workflowActions(): array
    {
        return [];
    }

    protected static function extraColumns(): array
    {
        return [];
    }

    public static function canAccess(): bool
    {
        $user = auth()->user();

        return $user !== null && (
            $user->can('Monitor:Operations')
            || $user->can('Override:Workflow')
            || static::permittedTaskTypes($user) !== []
        );
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        if (! auth()->check()) {
            return null;
        }

        $count = static::getEloquentQuery()
            ->whereIn('status', [
                TaskStatus::TODO->value,
                TaskStatus::IN_PROGRESS->value,
            ])
            ->whereHas('project', fn (Builder $query): Builder => $query
                ->whereNotIn('status', [
                    ProjectStatus::COMPLETED->value,
                    ProjectStatus::CANCELLED->value,
                ]))
            ->distinct()
            ->count('project_id');

        return (string) $count;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('entered_at', 'desc')
            ->columns(array_merge([
                TextColumn::make('row_number')
                    ->label('No')
                    ->rowIndex(),
                TextColumn::make('entered_at')
                    ->label('Tanggal Masuk')->date()
                    ->sortable(),
                TextColumn::make('project.client.business_id')
                    ->label('ID Klien')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('project.project_number')
                    ->label('Nomor Project')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('project.client.company_name')
                    ->label('Nama Usaha')
                    ->searchable(),
                TextColumn::make('project.service_type')
                    ->label('Layanan')
                    ->badge(),
                TextColumn::make('responsible_role')
                    ->label('Penanggung Jawab')
                    ->description(fn (Task $record): string => $record->assignee
                        ? 'Ditangani oleh '.$record->assignee->name
                        : 'Belum ada '.$record->responsible_role.' yang ditugaskan'),
                TextColumn::make('title')
                    ->label('Proses')
                    ->wrap(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->color(fn ($state): string => StatusColor::for($state))
                    ->sortable(),
            ], static::extraColumns()))
            ->filters([
                SelectFilter::make('status')
                    ->options(TaskStatus::class),
            ])
            ->recordActions([
                ActionGroup::make(array_merge([
                    Action::make('start')
                        ->label('Mulai Proses')
                        ->icon('heroicon-o-play')
                        ->color('primary')
                        ->requiresConfirmation()
                        ->modalDescription(fn (Task $record): string => $record->assigned_to
                            ? 'Proses ini akan ditangani oleh '.$record->responsible_role.' yang sudah ditugaskan pada Project.'
                            : 'Belum ada '.$record->responsible_role.' yang ditugaskan. Jika dilanjutkan, Anda akan menjadi penanggung jawab untuk Project ini.')
                        ->visible(fn (Task $record): bool => $record->status === TaskStatus::TODO
                            && (auth()->user()->can($record->task_type->getResponsiblePermission())
                                || auth()->user()->can('Override:Workflow')))
                        ->action(function (Task $record): void {
                            try {
                                app(StartTaskAction::class)->execute($record, auth()->user());
                                Notification::make()->title('Proses berhasil diambil')->success()->send();
                            } catch (\Throwable $exception) {
                                Notification::make()->title('Proses tidak dapat diambil')->body($exception->getMessage())->danger()->send();
                            }
                        }),
                ], static::workflowActions()))
                    ->tooltip('Aksi'),
            ])
            ->bulkActions([])
            ->striped();
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery()
            ->with(['project.client', 'assignee'])
            ->whereIn('task_type', static::taskTypes());

        $user = auth()->user();

        if (! $user) {
            return $query->whereRaw('1 = 0');
        }

        if ($user->can('Monitor:Operations') || $user->can('Override:Workflow')) {
            return $query;
        }

        return $query
            ->whereIn('task_type', static::permittedTaskTypes($user))
            ->where(function (Builder $query) use ($user): void {
                $query->whereDoesntHave('project.assignments', function (Builder $assignmentQuery): void {
                    $assignmentQuery->whereNull('ended_at')
                        ->whereColumn('project_assignments.assignment_role', 'tasks.responsible_role');
                })->orWhereHas('project.assignments', function (Builder $assignmentQuery) use ($user): void {
                    $assignmentQuery->whereNull('ended_at')
                        ->where('user_id', $user->id)
                        ->whereColumn('project_assignments.assignment_role', 'tasks.responsible_role');
                });
            });
    }

    protected static function canActOn(Task $task): bool
    {
        $user = auth()->user();

        if (! $user || $task->status !== TaskStatus::IN_PROGRESS) {
            return false;
        }

        if ($user->can('Override:Workflow')) {
            return true;
        }

        if (! $user->can($task->task_type->getResponsiblePermission())) {
            return false;
        }

        return $task->project->assignments()
            ->where('assignment_role', $task->responsible_role)
            ->where('user_id', $user->id)
            ->whereNull('ended_at')
            ->exists();
    }

    /** @return array<int, string> */
    private static function permittedTaskTypes(User $user): array
    {
        return collect(static::taskTypes())
            ->filter(function (string $taskType) use ($user): bool {
                $type = TaskType::tryFrom($taskType);

                return $type !== null && $user->can($type->getResponsiblePermission());
            })
            ->values()
            ->all();
    }
}

