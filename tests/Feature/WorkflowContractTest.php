<?php

namespace Tests\Feature;

use App\Domain\Certificates\Actions\SaveCertificateAction;
use App\Domain\Invoices\Services\CreateActivationInvoiceService;
use App\Domain\Workflow\Events\WorkflowBCompleted;
use App\Enums\AuditorStatus;
use App\Enums\ClientType;
use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Enums\LeadStatus;
use App\Enums\PackageType;
use App\Enums\ProjectStatus;
use App\Enums\ServiceType;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Partner;
use App\Models\Project;
use App\Models\Role;
use App\Models\Task;
use App\Models\User;
use App\Models\WorkflowStep;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class WorkflowContractTest extends TestCase
{
    use RefreshDatabase;

    public function test_partner_conversion_generates_code_and_first_installment_pair(): void
    {
        $marketing = User::factory()->create();
        $lead = Lead::create([
            'company_name' => 'PT Pangan Uji',
            'company_type' => 'PT',
            'business_sector' => 'Makanan',
            'address' => 'Jl. Uji 1',
            'city' => 'Jakarta',
            'province' => 'DKI Jakarta',
            'postal_code' => '12345',
            'pic_name' => 'Budi',
            'pic_phone' => '08123456789',
            'pic_email' => 'budi@example.test',
            'client_type' => ClientType::PARTNER,
            'partner_name' => 'Mitra Uji',
            'partner_pic_name' => 'Siti',
            'partner_phone' => '08987654321',
            'partner_email' => 'mitra@example.test',
            'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR,
            'client_nominal' => 1_000,
            'partner_nominal' => 500,
            'payment_scheme' => 'INSTALLMENT',
            'installment_count' => 3,
            'marketing_id' => $marketing->id,
            'status' => LeadStatus::DRAFT,
        ]);

        app(CreateActivationInvoiceService::class)->execute($lead);

        $this->assertMatchesRegularExpression('/^PHC-HAL-\d{4}-0001$/', $lead->fresh()->reserved_client_id);
        $this->assertSame(2, $lead->invoices()->count());
        $this->assertEquals(333, $lead->invoices()->where('audience', InvoiceAudience::CLIENT)->value('subtotal'));
        $this->assertEquals(166, $lead->invoices()->where('audience', InvoiceAudience::PARTNER)->value('subtotal'));
        $this->assertSame(LeadStatus::DRAFT, $lead->fresh()->status);
        $this->assertNull($lead->fresh()->project);
    }

    public function test_certificate_completes_project_only_when_all_invoices_are_paid(): void
    {
        Event::fake([WorkflowBCompleted::class]);
        Storage::fake('public');
        Role::findOrCreate('Admin Perusahaan');
        $admin = User::factory()->create();
        $admin->assignRole('Admin Perusahaan');
        $project = Project::factory()->create(['status' => ProjectStatus::WAITING_CERTIFICATE]);

        $this->invoice($project, InvoiceType::ACTIVATION, InvoiceAudience::CLIENT, InvoiceStatus::PAID, 'INV-001');
        $this->invoice($project, InvoiceType::GOVERNMENT, InvoiceAudience::GOVERNMENT, InvoiceStatus::PAID, 'BPJPH-001');

        Task::factory()->create([
            'project_id' => $project->id,
            'task_type' => TaskType::CERTIFICATE_UPLOAD,
            'status' => TaskStatus::IN_PROGRESS,
            'assigned_to' => $admin->id,
        ]);
        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'AUDITOR_PROGRESS',
            'workflow_lane' => 'B',
            'track_code' => 'AUDITOR',
            'status' => AuditorStatus::WAITING_BPJPH_ISSUANCE,
            'is_required' => true,
        ]);

        $certificate = app(SaveCertificateAction::class)->execute(
            $project,
            $admin,
            'SH-2026-001',
            now()->toDateString(),
            UploadedFile::fake()->create('sertifikat.pdf', 100, 'application/pdf'),
        );

        $this->assertTrue($certificate->hasMedia('certificate'));
        $this->assertSame(ProjectStatus::COMPLETED, $project->fresh()->status);
        $this->assertNotNull($project->fresh()->completed_at);
        $this->assertDatabaseHas('workflow_steps', [
            'project_id' => $project->id,
            'track_code' => 'AUDITOR',
            'status' => AuditorStatus::HALAL_CERTIFICATE_ISSUED->value,
        ]);
    }

    public function test_unpaid_partner_cashback_does_not_block_project_completion(): void
    {
        Storage::fake('public');
        Role::findOrCreate('Admin Perusahaan');
        $admin = User::factory()->create();
        $admin->assignRole('Admin Perusahaan');
        $project = Project::factory()->create([
            'status' => ProjectStatus::WAITING_CERTIFICATE,
            'installment_count' => 1,
        ]);
        $partner = Partner::create([
            'partner_code' => 'PARTNER-2026-TEST',
            'name' => 'Mitra Pengujian',
            'pic_name' => 'PIC Mitra',
            'phone' => '081200000001',
            'email' => 'mitra-workflow@example.test',
        ]);
        $project->client->update([
            'client_type' => ClientType::PARTNER,
            'partner_id' => $partner->id,
        ]);

        $this->invoice($project, InvoiceType::ACTIVATION, InvoiceAudience::CLIENT, InvoiceStatus::PAID, 'INV-CLIENT-001');
        $this->invoice($project, InvoiceType::ACTIVATION, InvoiceAudience::PARTNER, InvoiceStatus::DRAFT, 'INV-PARTNER-001');
        $this->invoice($project, InvoiceType::GOVERNMENT, InvoiceAudience::GOVERNMENT, InvoiceStatus::PAID, 'BPJPH-002');

        Task::factory()->create([
            'project_id' => $project->id,
            'task_type' => TaskType::CERTIFICATE_UPLOAD,
            'status' => TaskStatus::IN_PROGRESS,
            'assigned_to' => $admin->id,
        ]);
        WorkflowStep::create([
            'project_id' => $project->id,
            'step_code' => 'AUDITOR_PROGRESS',
            'workflow_lane' => 'B',
            'track_code' => 'AUDITOR',
            'status' => AuditorStatus::WAITING_BPJPH_ISSUANCE,
            'is_required' => true,
        ]);

        app(SaveCertificateAction::class)->execute(
            $project,
            $admin,
            'SH-2026-002',
            now()->toDateString(),
            UploadedFile::fake()->create('sertifikat-mitra.pdf', 100, 'application/pdf'),
        );

        $this->assertSame(ProjectStatus::COMPLETED, $project->fresh()->status);
    }

    private function invoice(
        Project $project,
        InvoiceType $type,
        InvoiceAudience $audience,
        InvoiceStatus $status,
        string $number,
    ): Invoice {
        return Invoice::create([
            'project_id' => $project->id,
            'invoice_number' => $number,
            'invoice_type' => $type,
            'billing_group_id' => Str::uuid(),
            'audience' => $audience,
            'partner_id' => $audience === InvoiceAudience::PARTNER
                ? $project->client->partner_id
                : null,
            'billing_snapshot' => $audience === InvoiceAudience::GOVERNMENT
                ? ['issuer_name' => 'BPJPH', 'issuer_type' => 'GOVERNMENT']
                : ['company_name' => $project->client->company_name],
            'sequence' => 1,
            'subtotal' => 1_000,
            'discount_total' => 0,
            'status' => $status,
            'issued_at' => now(),
            'due_date' => now()->addDays(7),
        ]);
    }
}
