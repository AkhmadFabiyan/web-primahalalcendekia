<?php

namespace Tests\Feature;

use App\Domain\Payments\Events\TermPaymentApproved;
use App\Domain\Projects\Events\ProjectReadyForGovernmentInvoice;
use App\Domain\Workflow\Events\GovernmentInvoiceRecorded;
use App\Enums\FinancialDirection;
use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Enums\PaymentStatus;
use App\Enums\ProjectStatus;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateGovernmentInvoiceTaskTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_creates_government_invoice_task_when_event_is_dispatched()
    {
        $project = Project::factory()->create([
            'status' => ProjectStatus::WAITING_GOVERNMENT_INVOICE,
        ]);

        event(new ProjectReadyForGovernmentInvoice($project));

        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'task_type' => TaskType::GOVERNMENT_INVOICE->value,
            'status' => TaskStatus::TODO->value,
            'assigned_to' => null,
        ]);
    }

    public function test_it_is_idempotent_and_does_not_create_duplicate_open_task()
    {
        $project = Project::factory()->create([
            'status' => ProjectStatus::WAITING_GOVERNMENT_INVOICE,
        ]);

        Task::factory()->create([
            'project_id' => $project->id,
            'task_type' => TaskType::GOVERNMENT_INVOICE->value,
            'status' => TaskStatus::TODO->value,
            'assigned_to' => null,
        ]);

        // Dispatch again
        event(new ProjectReadyForGovernmentInvoice($project));

        $this->assertEquals(1, Task::where('project_id', $project->id)
            ->where('task_type', TaskType::GOVERNMENT_INVOICE->value)
            ->count());
    }

    public function test_government_payment_follow_up_precedes_certificate_upload(): void
    {
        $project = Project::factory()->create(['status' => ProjectStatus::WAITING_CERTIFICATE]);
        $invoice = Invoice::create([
            'project_id' => $project->id, 'invoice_number' => 'BPJPH-2026-0099',
            'invoice_type' => InvoiceType::GOVERNMENT, 'audience' => InvoiceAudience::GOVERNMENT,
            'financial_direction' => FinancialDirection::PAYABLE, 'billing_group_id' => fake()->uuid(),
            'billing_snapshot' => ['issuer_name' => 'BPJPH', 'issuer_type' => 'GOVERNMENT'],
            'sequence' => 1, 'subtotal' => 1_000_000, 'discount_total' => 0,
            'status' => InvoiceStatus::PUBLISHED, 'issued_at' => now(), 'due_date' => now()->addDays(7),
        ]);

        event(new GovernmentInvoiceRecorded($project, $invoice));

        $this->assertDatabaseHas('tasks', ['project_id' => $project->id, 'task_type' => TaskType::PAYMENT_FOLLOW_UP->value]);
        $this->assertDatabaseMissing('tasks', ['project_id' => $project->id, 'task_type' => TaskType::CERTIFICATE_UPLOAD->value]);

        $invoice->update(['status' => InvoiceStatus::PAID, 'paid_at' => now()]);
        $payment = Payment::create([
            'invoice_id' => $invoice->id, 'payment_number' => 'PAY/2026/009999',
            'payment_date' => now(), 'amount' => 1_000_000, 'payment_method' => 'BANK_TRANSFER',
            'status' => PaymentStatus::VERIFIED,
        ]);
        event(new TermPaymentApproved($payment, $invoice->fresh(), null, $project));

        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id, 'task_type' => TaskType::PAYMENT_FOLLOW_UP->value,
            'status' => TaskStatus::COMPLETED->value,
        ]);
        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id, 'task_type' => TaskType::CERTIFICATE_UPLOAD->value,
            'status' => TaskStatus::TODO->value,
        ]);
    }
}
