<?php

namespace Tests\Feature\Projects;

use App\Domain\Projects\Actions\SaveGovernmentInvoiceAction;
use App\Domain\Workflow\Events\GovernmentInvoiceRecorded;
use App\Enums\AuditorStatus;
use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Enums\ProjectStatus;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowStep;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SaveGovernmentInvoiceActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_save_government_invoice_successfully()
    {
        Event::fake([GovernmentInvoiceRecorded::class]);
        Storage::fake('public');

        $project = Project::factory()->create([
            'status' => ProjectStatus::WAITING_GOVERNMENT_INVOICE,
        ]);
        $user = User::factory()->create();
        $user->givePermissionTo('Manage:GovernmentInvoice');

        $task = Task::factory()->create([
            'project_id' => $project->id,
            'task_type' => TaskType::GOVERNMENT_INVOICE->value,
            'responsible_role' => TaskType::GOVERNMENT_INVOICE->getResponsibleRole(),
            'status' => TaskStatus::IN_PROGRESS->value,
            'assigned_to' => $user->id,
        ]);
        WorkflowStep::create([
            'project_id' => $project->id, 'step_code' => 'AUDITOR_PROGRESS',
            'workflow_lane' => 'B', 'track_code' => 'AUDITOR',
            'status' => AuditorStatus::WAITING_BPJPH_ISSUANCE->value, 'is_required' => true,
        ]);

        $file = UploadedFile::fake()->create('invoice.pdf', 100, 'application/pdf');

        $action = app(SaveGovernmentInvoiceAction::class);
        $invoice = $action->execute(
            $project,
            $user,
            'BPJPH-2026-0001',
            '2026-08-01 10:00:00',
            '2026-08-15',
            5000000,
            $file,
            'Tagihan sertifikasi halal reguler'
        );

        $this->assertDatabaseHas('invoices', [
            'id' => $invoice->id,
            'project_id' => $project->id,
            'invoice_number' => 'BPJPH-2026-0001',
            'invoice_type' => InvoiceType::GOVERNMENT->value,
            'audience' => InvoiceAudience::GOVERNMENT->value,
            'partner_id' => null,
            'subtotal' => 5000000,
            'discount_total' => 0,
            'status' => InvoiceStatus::PUBLISHED->value,
            'notes' => 'Tagihan sertifikasi halal reguler',
        ]);

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => TaskStatus::COMPLETED->value,
        ]);

        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'status' => ProjectStatus::WAITING_CERTIFICATE->value,
        ]);

        $this->assertTrue($invoice->hasMedia('government-invoice'));

        Event::assertDispatched(GovernmentInvoiceRecorded::class, function ($event) use ($project, $invoice) {
            return $event->project->id === $project->id && $event->invoice->id === $invoice->id;
        });
    }
}
