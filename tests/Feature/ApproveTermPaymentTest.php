<?php

namespace Tests\Feature;

use App\Domain\Invoices\Services\CreateActivationInvoiceService;
use App\Domain\Payments\Services\ApproveTermPaymentService;
use App\Enums\ClientType;
use App\Enums\InvoiceStatus;
use App\Enums\LeadStatus;
use App\Enums\PackageType;
use App\Enums\PaymentScheme;
use App\Enums\PaymentStatus;
use App\Enums\ProjectStatus;
use App\Enums\ServiceType;
use App\Models\Document;
use App\Models\DocumentType;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Payment;
use App\Models\Project;
use App\Models\Role;
use App\Models\Task;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\DocumentTypeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ApproveTermPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
        $this->seed(DocumentTypeSeeder::class);
    }

    public function test_approval_converts_lead_to_deal_and_creates_project()
    {
        Storage::fake('public');

        $lead = Lead::create([
            'company_name' => 'Test Company',
            'client_type' => ClientType::DIRECT,
            'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR,
            'client_nominal' => 15000000,
            'payment_scheme' => PaymentScheme::SINGLE_PAYMENT,
            'installment_count' => 1,
            'status' => LeadStatus::DRAFT,
            // Required commercial fields
            'address' => 'Test Address',
            'city' => 'Test City',
            'province' => 'Test Province',
            'postal_code' => '12345',
            'pic_name' => 'Test PIC',
            'pic_phone' => '08123456789',
            'pic_email' => 'pic@example.test',
            'marketing_id' => User::factory()->create()->id,
        ]);

        $nibType = DocumentType::query()->where('code', 'NIB')->firstOrFail();
        $lead->addMedia(UploadedFile::fake()->create('nib-publik.pdf', 100, 'application/pdf'))
            ->toMediaCollection('nib');

        $service = app(CreateActivationInvoiceService::class);
        $service->execute($lead);

        $invoice = Invoice::where('lead_id', $lead->id)->first();
        $invoice->update(['status' => InvoiceStatus::PUBLISHED]);

        $payment = Payment::create([
            'invoice_id' => $invoice->id,
            'payment_number' => 'PAY/2026/000001',
            'amount' => 15000000,
            'payment_method' => 'BANK_TRANSFER',
            'status' => PaymentStatus::PENDING,
            'payment_date' => now(),
        ]);

        $payment->addMedia(UploadedFile::fake()->image('proof.jpg'))->toMediaCollection('payment-proofs');

        $financeUser = User::factory()->create();
        Role::findOrCreate('Finance', 'web');
        $financeUser->assignRole('Finance');

        $approveService = app(ApproveTermPaymentService::class);
        $approveService->execute($payment, $financeUser);

        $lead->refresh();
        $this->assertEquals(LeadStatus::DEAL, $lead->status);
        $this->assertNotNull($lead->client_id);

        $project = Project::where('client_id', $lead->client_id)->first();
        $this->assertNotNull($project);
        $this->assertEquals(ProjectStatus::ACTIVE, $project->status);

        $invoice->refresh();
        $this->assertEquals(InvoiceStatus::PAID, $invoice->status);
        $this->assertEquals($project->id, $invoice->project_id);
        $this->assertStringStartsWith('PRJ/PHC/', $project->project_number);
        $this->assertTrue(Task::query()->where('project_id', $project->id)->where('task_type', 'DOCUMENT_UPLOAD')->exists());
        $this->assertFalse(Task::query()->where('project_id', $project->id)->where('task_type', 'SIHALAL_CREDENTIAL_ENTRY')->exists());
        $this->assertTrue(Task::query()->where('project_id', $project->id)->where('task_type', 'AUDIT_SCHEDULING')->exists());

        $publicDocument = Document::query()
            ->where('project_id', $project->id)
            ->where('document_type_id', $nibType->id)
            ->firstOrFail();
        $this->assertSame(1, $publicDocument->version);
        $this->assertSame('nib-publik.pdf', $publicDocument->getFirstMedia('document-file')->file_name);
        $this->assertSame('PUBLIC_FORM', $publicDocument->getFirstMedia('document-file')->getCustomProperty('source'));
    }

    public function test_paid_first_installment_creates_next_term_as_draft(): void
    {
        Storage::fake('public');
        $marketing = User::factory()->create();
        $lead = Lead::create([
            'company_name' => 'Test Cicilan', 'company_type' => 'PT', 'business_sector' => 'Food',
            'client_type' => ClientType::DIRECT, 'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR, 'client_nominal' => 15_000_000,
            'payment_scheme' => PaymentScheme::INSTALLMENT, 'installment_count' => 3,
            'status' => LeadStatus::DRAFT, 'address' => 'Alamat', 'city' => 'Kota',
            'province' => 'Provinsi', 'postal_code' => '12345', 'pic_name' => 'PIC',
            'pic_phone' => '0812', 'pic_email' => 'pic@example.test', 'marketing_id' => $marketing->id,
        ]);
        app(CreateActivationInvoiceService::class)->execute($lead);
        $invoice = Invoice::query()->where('lead_id', $lead->id)->where('sequence', 1)->firstOrFail();
        $invoice->update(['status' => InvoiceStatus::PUBLISHED]);
        $payment = Payment::create([
            'invoice_id' => $invoice->id, 'payment_number' => 'PAY/2026/000002',
            'amount' => 5_000_000, 'payment_method' => 'BANK_TRANSFER',
            'status' => PaymentStatus::PENDING, 'payment_date' => now(),
        ]);
        $payment->addMedia(UploadedFile::fake()->image('proof.jpg'))->toMediaCollection('payment-proofs');
        Role::findOrCreate('Finance', 'web');
        $finance = User::factory()->create();
        $finance->assignRole('Finance');

        app(ApproveTermPaymentService::class)->execute($payment, $finance);

        $next = Invoice::query()->where('project_id', $lead->fresh()->project->id)->where('sequence', 2)->where('audience', 'CLIENT')->first();
        $this->assertNotNull($next);
        $this->assertSame(InvoiceStatus::DRAFT, $next->status);
        $this->assertEquals(5_000_000, $next->subtotal);
    }

    public function test_document_synchronization_failure_does_not_rollback_payment_verification(): void
    {
        Storage::fake('public');
        DocumentType::query()->where('code', 'NIB')->delete();
        $marketing = User::factory()->create();
        $lead = Lead::create([
            'company_name' => 'Pembayaran Independen Dokumen',
            'client_type' => ClientType::DIRECT,
            'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR,
            'client_nominal' => 4_000_000,
            'payment_scheme' => PaymentScheme::SINGLE_PAYMENT,
            'installment_count' => 1,
            'status' => LeadStatus::DRAFT,
            'pic_name' => 'PIC',
            'marketing_id' => $marketing->id,
        ]);
        $lead->addMedia(UploadedFile::fake()->create('nib.pdf', 100, 'application/pdf'))->toMediaCollection('nib');
        $invoice = $lead->invoices()->where('audience', 'CLIENT')->firstOrFail();
        $invoice->update(['status' => InvoiceStatus::PUBLISHED]);
        $payment = Payment::create([
            'invoice_id' => $invoice->id,
            'payment_number' => 'PAY/2026/DOC-INDEPENDENT',
            'amount' => 4_000_000,
            'payment_method' => 'BANK_TRANSFER',
            'status' => PaymentStatus::PENDING,
            'payment_date' => now(),
        ]);
        $payment->addMedia(UploadedFile::fake()->image('proof.jpg'))->toMediaCollection('payment-proofs');
        $finance = User::factory()->create();
        $finance->assignRole('Finance');

        app(ApproveTermPaymentService::class)->execute($payment, $finance);

        $this->assertSame(PaymentStatus::VERIFIED, $payment->fresh()->status);
        $this->assertSame(InvoiceStatus::PAID, $invoice->fresh()->status);
        $this->assertSame(LeadStatus::DEAL, $lead->fresh()->status);
        $this->assertNotNull($lead->fresh()->project);
    }

    public function test_partner_activation_uses_one_client_approval_and_links_cashback_invoice(): void
    {
        Storage::fake('public');
        $marketing = User::factory()->create();
        $lead = Lead::create([
            'company_name' => 'Usaha Mitra', 'company_type' => 'PT', 'business_sector' => 'Food',
            'client_type' => ClientType::PARTNER, 'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR, 'client_nominal' => 15_000_000,
            'partner_nominal' => 3_000_000, 'payment_scheme' => PaymentScheme::SINGLE_PAYMENT,
            'installment_count' => 1, 'status' => LeadStatus::DRAFT, 'address' => 'Alamat',
            'city' => 'Kota', 'province' => 'Provinsi', 'postal_code' => '12345',
            'pic_name' => 'PIC', 'pic_phone' => '0812', 'pic_email' => 'pic@example.test',
            'marketing_id' => $marketing->id,
        ]);
        app(CreateActivationInvoiceService::class)->execute($lead);
        $clientInvoice = Invoice::query()->where('lead_id', $lead->id)->where('audience', 'CLIENT')->firstOrFail();
        $clientInvoice->update(['status' => InvoiceStatus::PUBLISHED]);
        $payment = Payment::create([
            'invoice_id' => $clientInvoice->id, 'payment_number' => 'PAY/2026/000003',
            'amount' => 15_000_000, 'payment_method' => 'BANK_TRANSFER',
            'status' => PaymentStatus::PENDING, 'payment_date' => now(),
        ]);
        $payment->addMedia(UploadedFile::fake()->image('proof.jpg'))->toMediaCollection('payment-proofs');
        Role::findOrCreate('Finance', 'web');
        $finance = User::factory()->create();
        $finance->assignRole('Finance');

        app(ApproveTermPaymentService::class)->execute($payment, $finance);

        $lead->refresh();
        $cashbackInvoice = Invoice::query()->where('lead_id', $lead->id)->where('audience', 'PARTNER')->firstOrFail();
        $this->assertNull($lead->partner_id);
        $this->assertSame($lead->project->id, $cashbackInvoice->project_id);
        $this->assertNull($cashbackInvoice->partner_id);
        $this->assertSame($lead->company_name, $cashbackInvoice->billing_snapshot['company_name']);
        $this->assertSame(InvoiceStatus::DRAFT, $cashbackInvoice->status);
        $this->assertSame(LeadStatus::DEAL, $lead->status);
    }
}
