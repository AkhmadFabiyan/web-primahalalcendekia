<?php

namespace Tests\Feature\Projects;

use App\Domain\Certificates\Actions\SaveCertificateAction;
use App\Enums\AuditorStatus;
use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Enums\ProjectStatus;
use App\Enums\TaskPriority;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\Role;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowStep;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use InvalidArgumentException;
use Tests\TestCase;

class SaveCertificateActionTest extends TestCase
{
    use RefreshDatabase;

    public function test_fails_if_government_invoice_is_not_paid()
    {
        Storage::fake('public');
        Role::findOrCreate('Admin Perusahaan');

        $project = Project::factory()->create([
            'status' => ProjectStatus::WAITING_CERTIFICATE,
        ]);

        Invoice::create([
            'project_id' => $project->id,
            'invoice_number' => 'BPJPH-001',
            'invoice_type' => InvoiceType::GOVERNMENT->value,
            'billing_group_id' => Str::uuid(),
            'audience' => InvoiceAudience::GOVERNMENT->value,
            'billing_snapshot' => ['issuer_name' => 'BPJPH', 'issuer_type' => 'GOVERNMENT'],
            'partner_id' => null,
            'sequence' => 1,
            'subtotal' => 5000000,
            'discount_total' => 0,
            'status' => InvoiceStatus::PUBLISHED->value,
            'issued_at' => now(),
            'due_date' => now()->addDays(7),
        ]);

        $user = User::factory()->create();
        $user->assignRole('Admin Perusahaan');

        Task::create([
            'project_id' => $project->id,
            'responsible_role' => 'Admin Perusahaan',
            'task_type' => TaskType::CERTIFICATE_UPLOAD->value,
            'title' => 'Upload Sertifikat',
            'priority' => TaskPriority::HIGH,
            'status' => TaskStatus::IN_PROGRESS->value,
            'assigned_to' => $user->id,
            'entered_at' => now(),
            'started_at' => now(),
        ]);

        $file = UploadedFile::fake()->create('certificate.pdf', 100, 'application/pdf');

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invoice Negara harus lunas sebelum Sertifikat disimpan.');

        app(SaveCertificateAction::class)->execute(
            $project,
            $user,
            'CERT-12345',
            '2026-08-01',
            $file,
            '2030-08-01'
        );
    }

    public function test_successfully_saves_certificate_when_invoice_is_paid()
    {
        Storage::fake('public');
        Role::findOrCreate('Admin Perusahaan');

        $project = Project::factory()->create([
            'status' => ProjectStatus::WAITING_CERTIFICATE,
        ]);

        Invoice::create([
            'project_id' => $project->id,
            'invoice_number' => 'BPJPH-001',
            'invoice_type' => InvoiceType::GOVERNMENT->value,
            'billing_group_id' => Str::uuid(),
            'audience' => InvoiceAudience::GOVERNMENT->value,
            'billing_snapshot' => ['issuer_name' => 'BPJPH', 'issuer_type' => 'GOVERNMENT'],
            'partner_id' => null,
            'sequence' => 1,
            'subtotal' => 5000000,
            'discount_total' => 0,
            'status' => InvoiceStatus::PAID->value,
            'issued_at' => now(),
            'due_date' => now()->addDays(7),
        ]);

        $user = User::factory()->create();
        $user->assignRole('Admin Perusahaan');

        $task = Task::create([
            'project_id' => $project->id,
            'responsible_role' => 'Admin Perusahaan',
            'task_type' => TaskType::CERTIFICATE_UPLOAD->value,
            'title' => 'Upload Sertifikat',
            'priority' => TaskPriority::HIGH,
            'status' => TaskStatus::IN_PROGRESS->value,
            'assigned_to' => $user->id,
            'entered_at' => now(),
            'started_at' => now(),
        ]);
        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'AUDITOR_PROGRESS',
            'workflow_lane' => 'B',
            'track_code' => 'AUDITOR',
            'status' => AuditorStatus::WAITING_BPJPH_ISSUANCE,
            'is_required' => true,
        ]);

        $file = UploadedFile::fake()->create('certificate.pdf', 100, 'application/pdf');

        $action = app(SaveCertificateAction::class);
        $certificate = $action->execute(
            $project,
            $user,
            'CERT-12345',
            '2026-08-01',
            $file,
            '2030-08-01'
        );

        $this->assertDatabaseHas('certificates', [
            'id' => $certificate->id,
            'project_id' => $project->id,
            'certificate_number' => 'CERT-12345',
            'uploaded_by' => $user->id,
        ]);
        $this->assertSame('2026-08-01', $certificate->issued_at->toDateString());
        $this->assertSame('2030-08-01', $certificate->valid_until->toDateString());

        $this->assertTrue($certificate->hasMedia('certificate'));
        $this->assertStringStartsWith(
            'clients/'.$project->client->business_id.'/projects/'.str_replace('/', '-', $project->project_number).'/certificates/CERT-12345/',
            $certificate->getFirstMedia('certificate')->getPathRelativeToRoot(),
        );

        $this->assertDatabaseHas('tasks', [
            'id' => $task->id,
            'status' => TaskStatus::COMPLETED->value,
        ]);

        // EvaluateProjectCompletionAction should push it to WAITING_SETTLEMENT or COMPLETED
        // Since we didn't mock it and there are no commercial invoices, it will go to WAITING_SETTLEMENT (not complete schedule)
        $this->assertDatabaseHas('projects', [
            'id' => $project->id,
            'status' => ProjectStatus::WAITING_SETTLEMENT->value,
        ]);
    }
}
