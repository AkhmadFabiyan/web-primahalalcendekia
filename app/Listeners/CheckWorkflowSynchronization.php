<?php

namespace App\Listeners;

use App\Domain\Workflow\Actions\SynchronizeWorkflowsAction;
use App\Domain\Workflow\Events\WorkflowACompleted;
use App\Domain\Workflow\Events\WorkflowBCompleted;

class CheckWorkflowSynchronization
{
    public function __construct(
        private readonly SynchronizeWorkflowsAction $synchronizeWorkflowsAction
    ) {}

    /**
     * Handle Workflow A completed event.
     */
    public function handleWorkflowACompleted(WorkflowACompleted $event): void
    {
        $this->synchronizeWorkflowsAction->execute($event->project);
    }

    /**
     * Handle Workflow B completed event.
     */
    public function handleWorkflowBCompleted(WorkflowBCompleted $event): void
    {
        $this->synchronizeWorkflowsAction->execute($event->project);
    }
}
