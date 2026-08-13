<?php

namespace App\Domain\Workflow\Actions;

use App\Domain\Tasks\Actions\StartTaskAction;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\AuditFinding;
use App\Models\AuditSchedule;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Support\Carbon;
use InvalidArgumentException;

class RecordScheduledAuditFindingAction
{
    public function __construct(
        private readonly StartTaskAction $startTask,
        private readonly SaveAuditFindingAction $saveAuditFinding,
    ) {}

    public function execute(Project $project, User $actor, array $data): AuditFinding
    {
        $schedule = AuditSchedule::query()
            ->where('project_id', $project->id)
            ->where('is_current', true)
            ->firstOrFail();

        $scheduledDate = Carbon::parse($schedule->getRawOriginal('scheduled_at'))->toDateString();

        if ($scheduledDate > today()->toDateString()) {
            throw new InvalidArgumentException('Temuan baru dapat dicatat pada hari audit atau setelahnya.');
        }

        $task = Task::query()
            ->where('project_id', $project->id)
            ->where('task_type', TaskType::AUDIT_ASSISTANCE->value)
            ->whereIn('status', [TaskStatus::TODO->value, TaskStatus::IN_PROGRESS->value])
            ->firstOrFail();

        if ($task->status === TaskStatus::TODO) {
            $this->startTask->execute($task, $actor);
            $task->refresh();
        }

        if ($task->status !== TaskStatus::IN_PROGRESS || ($task->assigned_to !== $actor->id && ! $actor->can('Override:Workflow'))) {
            throw new InvalidArgumentException('Hanya PIC Pendamping Auditor aktif yang dapat mencatat temuan.');
        }

        return $this->saveAuditFinding->execute($project, $actor, $data);
    }
}
