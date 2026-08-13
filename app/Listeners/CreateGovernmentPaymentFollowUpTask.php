<?php

namespace App\Listeners;

use App\Domain\Tasks\Actions\CreateWorkflowTaskAction;
use App\Domain\Workflow\Events\GovernmentInvoiceRecorded;
use App\Enums\TaskPriority;
use App\Enums\TaskType;

class CreateGovernmentPaymentFollowUpTask
{
    public function __construct(
        private readonly CreateWorkflowTaskAction $createWorkflowTask,
    ) {}

    public function handle(GovernmentInvoiceRecorded $event): void
    {
        $this->createWorkflowTask->execute(
            $event->project,
            TaskType::PAYMENT_FOLLOW_UP,
            TaskPriority::HIGH,
            'Catat dan verifikasi pembayaran Invoice Negara.',
        );
    }
}
