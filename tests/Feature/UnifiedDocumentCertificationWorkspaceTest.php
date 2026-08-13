<?php

namespace Tests\Feature;

use App\Enums\AuditorStatus;
use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Enums\ProjectStatus;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Filament\Resources\Certificates\CertificateResource;
use App\Filament\Resources\DocumentSihalals\DocumentSihalalResource;
use App\Filament\Resources\DocumentSihalals\Pages\ListDocumentSihalals;
use App\Filament\Resources\GovernmentInvoices\GovernmentInvoiceResource;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowStep;
use Database\Seeders\DocumentTypeSeeder;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class UnifiedDocumentCertificationWorkspaceTest extends TestCase
{
    use RefreshDatabase;

    public function test_unified_workspace_contains_all_admin_document_lifecycle_tasks(): void
    {
        $user = User::factory()->create();
        $user->assignRole('Super Admin');
        $this->actingAs($user);
        $this->seed(DocumentTypeSeeder::class);

        foreach ([
            TaskType::DOCUMENT_UPLOAD,
            TaskType::GOVERNMENT_INVOICE,
            TaskType::CERTIFICATE_UPLOAD,
        ] as $taskType) {
            $project = Project::factory()->create(['status' => ProjectStatus::ACTIVE]);
            $task = Task::factory()->create([
                'project_id' => $project->id,
                'task_type' => $taskType,
                'responsible_role' => $taskType->getResponsibleRole(),
            ]);
        }

        $this->assertEqualsCanonicalizing(
            [
                TaskType::DOCUMENT_UPLOAD,
                TaskType::GOVERNMENT_INVOICE,
                TaskType::CERTIFICATE_UPLOAD,
            ],
            DocumentSihalalResource::getEloquentQuery()->pluck('task_type')->all(),
        );

        $this->get('/dashboard/document-sihalal')
            ->assertOk()
            ->assertSee('Invoice LPH / Negara')
            ->assertSee('Sertifikat')
            ->assertSee('0/12 lengkap')
            ->assertDontSee('Nomor Induk Berusaha')
            ->assertSee('Belum Dimulai');

        Livewire::actingAs($user)
            ->test(ListDocumentSihalals::class)
            ->mountTableAction('manage_documents', $task)
            ->assertMountedActionModalSee([
                'Kelola Dokumen',
                'Nomor Induk Berusaha',
                'Unggah Dokumen',
            ]);
    }

    public function test_legacy_resources_are_not_registered_in_navigation(): void
    {
        $this->assertFalse(GovernmentInvoiceResource::shouldRegisterNavigation());
        $this->assertFalse(CertificateResource::shouldRegisterNavigation());
    }

    public function test_invoice_and_certificate_uploads_have_dedicated_columns(): void
    {
        $columns = collect(DocumentSihalalResource::extraColumns())->keyBy(fn ($column): string => $column->getName());

        $documentColumn = $columns->get('document_summary');
        $invoiceColumn = $columns->get('government_invoice_upload');
        $certificateColumn = $columns->get('certificate_upload');

        $this->assertNotNull($documentColumn);
        $this->assertNotNull($invoiceColumn);
        $this->assertNotNull($certificateColumn);
        $this->assertSame('manage_documents', $documentColumn->getAction()?->getName());
        $this->assertSame('save_government_invoice', $invoiceColumn->getAction()?->getName());
        $this->assertSame('save_certificate', $certificateColumn->getAction()?->getName());
    }

    public function test_unified_workspace_shows_only_the_latest_admin_task_for_each_project(): void
    {
        $user = User::factory()->create();
        $user->assignRole('Super Admin');
        $this->actingAs($user);
        $project = Project::factory()->create();

        $documentTask = Task::factory()->create([
            'project_id' => $project->id,
            'task_type' => TaskType::DOCUMENT_UPLOAD,
            'entered_at' => now()->subMinutes(2),
        ]);
        $governmentTask = Task::factory()->create([
            'project_id' => $project->id,
            'task_type' => TaskType::GOVERNMENT_INVOICE,
            'entered_at' => now()->subMinute(),
        ]);
        $certificateTask = Task::factory()->create([
            'project_id' => $project->id,
            'task_type' => TaskType::CERTIFICATE_UPLOAD,
            'entered_at' => now(),
        ]);

        $this->assertSame([$certificateTask->id], DocumentSihalalResource::getEloquentQuery()->pluck('id')->all());
        $this->assertFalse(DocumentSihalalResource::getEloquentQuery()->whereKey($documentTask->id)->exists());
        $this->assertFalse(DocumentSihalalResource::getEloquentQuery()->whereKey($governmentTask->id)->exists());
    }

    public function test_certificate_upload_repairs_missing_task_and_completes_it_in_one_action(): void
    {
        Storage::fake('public');
        $this->seed(RolePermissionSeeder::class);
        $admin = User::factory()->create();
        $admin->assignRole('Admin Perusahaan');
        $project = Project::factory()->create(['status' => ProjectStatus::WAITING_CERTIFICATE]);

        Invoice::create([
            'project_id' => $project->id,
            'invoice_number' => 'BPJPH-UI-001',
            'invoice_type' => InvoiceType::GOVERNMENT,
            'billing_group_id' => Str::uuid(),
            'audience' => InvoiceAudience::GOVERNMENT,
            'billing_snapshot' => ['issuer_name' => 'BPJPH', 'issuer_type' => 'GOVERNMENT'],
            'sequence' => 1,
            'subtotal' => 500000,
            'discount_total' => 0,
            'status' => InvoiceStatus::PAID,
            'issued_at' => now(),
            'due_date' => now()->addDays(7),
        ]);
        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'AUDITOR_PROGRESS',
            'workflow_lane' => 'B',
            'track_code' => 'AUDITOR',
            'status' => AuditorStatus::WAITING_BPJPH_ISSUANCE,
            'is_required' => true,
        ]);
        $task = Task::factory()->create([
            'project_id' => $project->id,
            'task_type' => TaskType::GOVERNMENT_INVOICE,
            'responsible_role' => 'Admin Perusahaan',
            'status' => TaskStatus::COMPLETED,
        ]);

        Livewire::actingAs($admin)
            ->test(ListDocumentSihalals::class)
            ->mountTableAction('save_certificate', $task)
            ->assertMountedActionModalSee('Unggah Sertifikat')
            ->setTableActionData([
                'certificate_number' => 'SH-UI-2026-001',
                'issued_at' => '2026-08-12',
                'valid_until' => '2030-08-12',
                'file' => UploadedFile::fake()->create('sertifikat.pdf', 100, 'application/pdf'),
            ])
            ->callMountedTableAction()
            ->assertHasNoTableActionErrors();

        $this->assertDatabaseHas('certificates', [
            'project_id' => $project->id,
            'certificate_number' => 'SH-UI-2026-001',
            'uploaded_by' => $admin->id,
        ]);
        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'task_type' => TaskType::CERTIFICATE_UPLOAD->value,
            'status' => TaskStatus::COMPLETED->value,
            'assigned_to' => $admin->id,
        ]);
    }
}
