<?php

namespace App\Domain\Projects\Actions;

use App\Domain\Workflow\Events\GovernmentInvoiceRecorded;
use App\Enums\AuditorStatus;
use App\Enums\FinancialDirection;
use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Enums\ProjectStatus;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowStep;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class SaveGovernmentInvoiceAction
{
    public function execute(
        Project $project,
        User $actor,
        string $invoiceNumber,
        string $issuedAt,
        string $dueDate,
        float $subtotal,
        UploadedFile $file,
        ?string $notes = null
    ): Invoice {
        if (! $actor->can('Manage:GovernmentInvoice') && ! $actor->can('Override:Workflow')) {
            throw new AuthorizationException('Anda tidak memiliki izin mengelola Invoice LPH / Negara.');
        }

        return DB::transaction(function () use (
            $project,
            $actor,
            $invoiceNumber,
            $issuedAt,
            $dueDate,
            $subtotal,
            $file,
            $notes
        ) {
            $lockedProject = Project::where('id', $project->id)->lockForUpdate()->firstOrFail();

            if ($lockedProject->status !== ProjectStatus::WAITING_GOVERNMENT_INVOICE) {
                throw new InvalidArgumentException('Project belum berada pada tahap Menunggu Invoice Negara.');
            }

            $readyForBpJph = WorkflowStep::query()->where('project_id', $lockedProject->id)
                ->where('track_code', 'AUDITOR')
                ->where('status', AuditorStatus::WAITING_BPJPH_ISSUANCE->value)
                ->exists();
            if (! $readyForBpJph) {
                throw new InvalidArgumentException('Tahap Sidang Fatwa harus selesai sebelum Invoice Negara diunggah.');
            }

            $task = Task::where('project_id', $lockedProject->id)
                ->where('task_type', TaskType::GOVERNMENT_INVOICE->value)
                ->where('status', TaskStatus::IN_PROGRESS->value)
                ->where('assigned_to', $actor->id)
                ->lockForUpdate()
                ->firstOrFail();

            $sequence = Invoice::where('project_id', $lockedProject->id)
                ->where('invoice_type', InvoiceType::GOVERNMENT->value)
                ->where('audience', InvoiceAudience::GOVERNMENT->value)
                ->max('sequence') ?? 0;

            $invoice = Invoice::create([
                'project_id' => $lockedProject->id,
                'invoice_number' => $invoiceNumber,
                'invoice_type' => InvoiceType::GOVERNMENT->value,
                'audience' => InvoiceAudience::GOVERNMENT->value,
                'financial_direction' => FinancialDirection::PAYABLE->value,
                'partner_id' => null,
                'billing_group_id' => Str::uuid(),
                'billing_snapshot' => [
                    'issuer_name' => 'BPJPH',
                    'issuer_type' => 'GOVERNMENT',
                ],
                'sequence' => $sequence + 1,
                'subtotal' => $subtotal,
                'discount_total' => 0,
                'status' => InvoiceStatus::PUBLISHED->value,
                'issued_at' => $issuedAt,
                'due_date' => $dueDate,
                'published_at' => now(),
                'notes' => $notes,
            ]);

            $invoice->addMedia($file)->toMediaCollection('government-invoice');

            $task->update([
                'status' => TaskStatus::COMPLETED->value,
                'completed_at' => now(),
            ]);

            $lockedProject->update([
                'status' => ProjectStatus::WAITING_CERTIFICATE,
            ]);

            DB::afterCommit(fn () => event(new GovernmentInvoiceRecorded($lockedProject, $invoice)));

            return $invoice;
        });
    }
}
