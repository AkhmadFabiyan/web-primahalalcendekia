<?php

namespace Tests\Feature;

use App\Domain\Invoices\Actions\ReserveClientIdAction;
use App\Domain\Invoices\Services\ConfigureLeadBillingService;
use App\Domain\Invoices\Services\CreateActivationInvoiceService;
use App\Enums\ClientType;
use App\Enums\FinancialDirection;
use App\Enums\InvoiceAudience;
use App\Enums\InvoiceType;
use App\Enums\LeadStatus;
use App\Enums\PackageType;
use App\Enums\PaymentScheme;
use App\Enums\ServiceType;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateActivationInvoiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_reserve_client_id_idempotently()
    {
        $lead = Lead::create([
            'company_name' => 'Test Company',
            'client_type' => ClientType::DIRECT,
            'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR,
            'client_nominal' => 15000000,
            'payment_scheme' => PaymentScheme::INSTALLMENT,
            'installment_count' => 3,
            'status' => LeadStatus::DRAFT,
            'reserved_client_id' => null,
            'pic_name' => 'Test PIC',
            'marketing_id' => User::factory()->create()->id,
        ]);

        $action = app(ReserveClientIdAction::class);
        $reserved1 = $action->execute($lead);
        $reserved2 = $action->execute($lead);

        $this->assertEquals($reserved1, $reserved2);
        $this->assertStringStartsWith('PHC-HAL-'.date('Y').'-', $reserved1);
    }

    public function test_complete_commercial_lead_automatically_creates_one_idempotent_activation_invoice()
    {
        $lead = Lead::create([
            'company_name' => 'Test Company',
            'client_type' => ClientType::DIRECT,
            'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR,
            'client_nominal' => 15000000,
            'payment_scheme' => PaymentScheme::INSTALLMENT,
            'installment_count' => 3,
            'status' => LeadStatus::DRAFT,
            'pic_name' => 'Test PIC',
            'marketing_id' => User::factory()->create()->id,
        ]);

        $lead->refresh();
        $this->assertNotNull($lead->reserved_client_id);

        app(CreateActivationInvoiceService::class)->execute($lead);

        $invoices = Invoice::where('lead_id', $lead->id)->get();
        $this->assertCount(1, $invoices);

        $invoice = $invoices->first();
        $this->assertEquals(InvoiceType::ACTIVATION, $invoice->invoice_type);
        $this->assertEquals(InvoiceAudience::CLIENT, $invoice->audience);
        $this->assertEquals(FinancialDirection::RECEIVABLE, $invoice->financial_direction);
        $this->assertEquals(5000000, $invoice->subtotal); // 15M / 3 = 5M
        $this->assertEquals(1, $invoice->sequence);
        $this->assertStringStartsWith('INV/PHC', $invoice->invoice_number);
    }

    public function test_incomplete_commercial_lead_does_not_create_activation_invoice(): void
    {
        $lead = Lead::create([
            'company_name' => 'Incomplete Company',
            'client_type' => ClientType::DIRECT,
            'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR,
            'client_nominal' => 0,
            'payment_scheme' => PaymentScheme::SINGLE_PAYMENT,
            'installment_count' => 1,
            'status' => LeadStatus::DRAFT,
            'pic_name' => 'Test PIC',
            'marketing_id' => User::factory()->create()->id,
        ]);

        $this->assertFalse($lead->invoices()->exists());
        $this->assertNull($lead->reserved_client_id);
    }

    public function test_finance_can_configure_nominal_and_automatically_prepare_draft_invoice(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $finance = User::factory()->create();
        $finance->assignRole('Finance');
        $lead = Lead::create([
            'company_name' => 'Configurable Company',
            'client_type' => ClientType::DIRECT,
            'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR,
            'client_nominal' => 0,
            'payment_scheme' => PaymentScheme::SINGLE_PAYMENT,
            'installment_count' => 1,
            'status' => LeadStatus::DRAFT,
            'pic_name' => 'Test PIC',
            'marketing_id' => User::factory()->create()->id,
        ]);

        $invoice = app(ConfigureLeadBillingService::class)->execute(
            $lead,
            $finance,
            15_000_000,
            null,
            PaymentScheme::INSTALLMENT,
            3,
        );

        $lead->refresh();
        $this->assertSame(15_000_000.0, (float) $lead->client_nominal);
        $this->assertSame(PaymentScheme::INSTALLMENT, $lead->payment_scheme);
        $this->assertSame(3, $lead->installment_count);
        $this->assertSame(5_000_000.0, (float) $invoice->subtotal);
        $this->assertSame('DRAFT', $invoice->status->value);
        $this->assertCount(1, $lead->invoices);
    }
}
