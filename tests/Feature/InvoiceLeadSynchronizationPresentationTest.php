<?php

namespace Tests\Feature;

use App\Enums\ClientType;
use App\Enums\FinancialDirection;
use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Enums\LeadStatus;
use App\Enums\PackageType;
use App\Enums\PaymentScheme;
use App\Enums\ServiceType;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Filament\Resources\Invoices\Tables\InvoiceTableState;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class InvoiceLeadSynchronizationPresentationTest extends TestCase
{
    use RefreshDatabase;

    public function test_payment_frequency_label_is_read_directly_from_lead(): void
    {
        $lead = new Lead([
            'payment_scheme' => PaymentScheme::SINGLE_PAYMENT,
            'installment_count' => 1,
        ]);

        $this->assertSame('Sekali Bayar (1x)', InvoiceTableState::paymentSchemeLabel($lead));

        $lead->payment_scheme = PaymentScheme::INSTALLMENT;
        $lead->installment_count = 3;

        $this->assertSame('Termin 3x', InvoiceTableState::paymentSchemeLabel($lead));
    }

    public function test_current_term_progress_advances_only_after_the_client_invoice_is_paid(): void
    {
        $marketing = User::factory()->create();
        $lead = Lead::create([
            'company_name' => 'Progres Termin',
            'client_type' => ClientType::DIRECT,
            'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR,
            'client_nominal' => 9_000_000,
            'payment_scheme' => PaymentScheme::INSTALLMENT,
            'installment_count' => 3,
            'status' => LeadStatus::DRAFT,
            'pic_name' => 'PIC',
            'marketing_id' => $marketing->id,
        ]);
        $lead->load('invoices');

        $this->assertSame('Termin 1/3', InvoiceTableState::currentTermLabel($lead));
        $this->assertSame(InvoiceStatus::DRAFT, InvoiceTableState::currentTermStatus($lead));

        $lead->invoices->first()->update(['status' => InvoiceStatus::PAID]);
        $lead->load('invoices');

        $this->assertSame('Termin 2/3', InvoiceTableState::currentTermLabel($lead));
        $this->assertSame('Belum Dibentuk', InvoiceTableState::currentTermStatus($lead));
        $this->assertNull(InvoiceTableState::currentTermInvoice($lead));
    }

    public function test_missing_government_invoice_links_authorized_user_to_unified_worklist(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $user = User::factory()->create();
        $user->assignRole('Super Admin');
        $this->actingAs($user);

        $lead = $this->createLeadWithProject();

        $this->assertSame('Belum Ada', InvoiceTableState::governmentInvoiceColumnState($lead));
        $this->assertNull(InvoiceTableState::governmentInvoiceProcessUrl($lead));

        Task::factory()->create([
            'project_id' => $lead->project->id,
            'task_type' => TaskType::GOVERNMENT_INVOICE,
            'responsible_role' => TaskType::GOVERNMENT_INVOICE->getResponsibleRole(),
            'status' => TaskStatus::TODO,
        ]);
        $lead->load('project.tasks');

        $this->assertSame('Unggah Invoice Negara', InvoiceTableState::governmentInvoiceColumnState($lead));
        $this->assertStringContainsString('/dashboard/document-sihalal', InvoiceTableState::governmentInvoiceProcessUrl($lead));
        $this->assertStringContainsString('tableSearch=', InvoiceTableState::governmentInvoiceProcessUrl($lead));

        Invoice::create([
            'project_id' => $lead->project->id,
            'invoice_number' => 'INV-BPJPH-001',
            'invoice_type' => InvoiceType::GOVERNMENT,
            'billing_group_id' => Str::uuid(),
            'audience' => InvoiceAudience::GOVERNMENT,
            'financial_direction' => FinancialDirection::PAYABLE,
            'billing_snapshot' => ['issuer_name' => 'BPJPH'],
            'sequence' => 1,
            'subtotal' => 1_000_000,
            'discount_total' => 0,
            'status' => InvoiceStatus::PUBLISHED,
            'issued_at' => now(),
            'due_date' => now()->addWeek(),
        ]);

        $lead->load('project.invoices');

        $this->assertSame('Menunggu Pembayaran', InvoiceTableState::governmentInvoiceColumnState($lead));
        $this->assertNull(InvoiceTableState::governmentInvoiceProcessUrl($lead));
    }

    private function createLeadWithProject(): Lead
    {
        $marketing = User::factory()->create();
        $lead = Lead::create([
            'company_name' => 'Sinkron Invoice',
            'client_type' => ClientType::DIRECT,
            'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR,
            'client_nominal' => 10_000_000,
            'payment_scheme' => PaymentScheme::INSTALLMENT,
            'installment_count' => 2,
            'status' => LeadStatus::DRAFT,
            'pic_name' => 'PIC',
            'marketing_id' => $marketing->id,
        ]);
        $project = Project::factory()->create([
            'payment_scheme' => PaymentScheme::INSTALLMENT->value,
            'installment_count' => 2,
        ]);
        $lead->invoices()->firstOrFail()->update(['project_id' => $project->id]);

        return $lead->fresh()->load(['project.invoices', 'project.tasks']);
    }
}
