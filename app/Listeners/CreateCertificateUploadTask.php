<?php

namespace App\Listeners;

use App\Domain\Payments\Events\TermPaymentApproved;
use App\Domain\Tasks\Actions\CreateWorkflowTaskAction;
use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\Task;
use Illuminate\Support\Facades\DB;

class CreateCertificateUploadTask
{
    public function __construct(
        private readonly CreateWorkflowTaskAction $createWorkflowTask,
    ) {}

    public function handle(TermPaymentApproved $event): void
    {
        if (
            ! $event->project
            || $event->invoice->audience !== InvoiceAudience::GOVERNMENT
            || $event->invoice->status !== InvoiceStatus::PAID
        ) {
            return;
        }

        DB::transaction(function () use ($event): void {
            Task::query()
                ->where('project_id', $event->project->id)
                ->where('task_type', TaskType::PAYMENT_FOLLOW_UP->value)
                ->whereIn('status', [TaskStatus::TODO->value, TaskStatus::IN_PROGRESS->value])
                ->update(['status' => TaskStatus::COMPLETED->value, 'completed_at' => now()]);

            $this->createWorkflowTask->execute(
                $event->project,
                TaskType::CERTIFICATE_UPLOAD,
                TaskPriority::HIGH,
                'Unggah Sertifikat Halal setelah Invoice Negara berstatus Lunas.',
            );
        });
    }
}
