<?php

namespace App\Listeners;

use App\Domain\Tasks\Actions\CreateWorkflowTaskAction;
use App\Domain\Workflow\Events\CompanionAuditSubmitted;
use App\Enums\TaskPriority;
use App\Enums\TaskType;
use App\Models\Project;
use Illuminate\Support\Facades\DB;

class CreateAuditorReviewTask
{
    public function __construct(
        private readonly CreateWorkflowTaskAction $createWorkflowTask,
    ) {}

    /**
     * Handle the event.
     */
    public function handle(CompanionAuditSubmitted $event): void
    {
        $project = $event->project;

        DB::transaction(function () use ($project) {
            $lockedProject = Project::query()->lockForUpdate()->findOrFail($project->id);

            $this->createWorkflowTask->execute(
                $lockedProject,
                TaskType::AUDITOR_REVIEW,
                TaskPriority::HIGH,
                'Review hasil pendampingan, checklist, dan temuan audit.',
            );
        });
    }
}
