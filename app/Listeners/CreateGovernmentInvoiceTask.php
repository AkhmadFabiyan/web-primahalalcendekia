<?php

namespace App\Listeners;

use App\Domain\Projects\Events\ProjectReadyForGovernmentInvoice;
use App\Domain\Tasks\Actions\CreateWorkflowTaskAction;
use App\Enums\TaskPriority;
use App\Enums\TaskType;
use Illuminate\Support\Facades\DB;

class CreateGovernmentInvoiceTask
{
    public function __construct(
        private readonly CreateWorkflowTaskAction $createWorkflowTask,
    ) {}

    /**
     * Handle the event.
     */
    public function handle(ProjectReadyForGovernmentInvoice $event): void
    {
        $project = $event->project;

        DB::transaction(function () use ($project) {
            $this->createWorkflowTask->execute(
                $project,
                TaskType::GOVERNMENT_INVOICE,
                TaskPriority::HIGH,
                'Unggah dan catat Invoice Negara resmi BPJPH.',
            );
        });
    }
}
