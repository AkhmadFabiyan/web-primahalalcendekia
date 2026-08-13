<?php

namespace App\Listeners;

use App\Domain\Tasks\Actions\CreateWorkflowTaskAction;
use App\Domain\Workflow\Events\EntrySubmittedToSpv;
use App\Enums\TaskType;
use Illuminate\Support\Facades\DB;

class CreateSpvEntryReviewTask
{
    public function __construct(
        private readonly CreateWorkflowTaskAction $createWorkflowTask,
    ) {}

    /**
     * Handle the event.
     */
    public function handle(EntrySubmittedToSpv $event): void
    {
        DB::transaction(function () use ($event) {
            $project = $event->project;

            $this->createWorkflowTask->execute($project, TaskType::SPV_ENTRY_REVIEW);
        });
    }
}
