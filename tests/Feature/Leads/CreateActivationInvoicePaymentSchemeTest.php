<?php

namespace Tests\Feature\Leads;

use App\Domain\Invoices\Services\CreateActivationInvoiceService;
use App\Enums\ClientType;
use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Enums\LeadStatus;
use App\Enums\PackageType;
use App\Enums\PaymentScheme;
use App\Enums\ServiceType;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CreateActivationInvoicePaymentSchemeTest extends TestCase
{
    use RefreshDatabase;

    public function test_single_payment_creates_one_full_activation_invoice(): void
    {
        $lead = $this->lead([
            'payment_scheme' => PaymentScheme::SINGLE_PAYMENT,
            'installment_count' => 1,
        ]);

        app(CreateActivationInvoiceService::class)->execute($lead);

        $invoice = $lead->invoices()->sole();

        $this->assertSame(InvoiceType::ACTIVATION, $invoice->invoice_type);
        $this->assertSame(InvoiceAudience::CLIENT, $invoice->audience);
        $this->assertSame(InvoiceStatus::DRAFT, $invoice->status);
        $this->assertEquals(10_000_000, $invoice->subtotal);
        $this->assertNull($invoice->project_id);
        $this->assertSame(LeadStatus::DRAFT, $lead->fresh()->status);
    }

    public function test_installment_creates_only_the_first_prorated_activation_invoice(): void
    {
        $lead = $this->lead();

        app(CreateActivationInvoiceService::class)->execute($lead);

        $invoice = $lead->invoices()->sole();

        $this->assertSame(1, $invoice->sequence);
        $this->assertSame(InvoiceType::ACTIVATION, $invoice->invoice_type);
        $this->assertEquals(3_333_333, $invoice->subtotal);
    }

    public function test_partner_installment_creates_one_client_and_cashback_invoice_pair(): void
    {
        $lead = $this->lead([
            'client_type' => ClientType::PARTNER,
            'partner_nominal' => 2_000_000,
            'installment_count' => 2,
        ]);

        app(CreateActivationInvoiceService::class)->execute($lead);

        $invoices = $lead->invoices()->get()->keyBy(fn ($invoice) => $invoice->audience->value);

        $this->assertCount(2, $invoices);
        $this->assertEquals(5_000_000, $invoices[InvoiceAudience::CLIENT->value]->subtotal);
        $this->assertEquals(1_000_000, $invoices[InvoiceAudience::PARTNER->value]->subtotal);
        $this->assertSame(
            $invoices[InvoiceAudience::CLIENT->value]->billing_group_id,
            $invoices[InvoiceAudience::PARTNER->value]->billing_group_id,
        );
        $this->assertNull($invoices[InvoiceAudience::PARTNER->value]->partner_id);
        $this->assertSame(
            $invoices[InvoiceAudience::CLIENT->value]->billing_snapshot,
            $invoices[InvoiceAudience::PARTNER->value]->billing_snapshot,
        );
    }

    public function test_partner_cashback_cannot_exceed_client_nominal(): void
    {
        $lead = $this->lead([
            'client_type' => ClientType::PARTNER,
            'partner_nominal' => 11_000_000,
        ]);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Nominal Mitra tidak boleh melebihi Nominal Client.');

        app(CreateActivationInvoiceService::class)->execute($lead);
    }

    public function test_partner_identity_is_not_required_to_create_invoice_pair(): void
    {
        $lead = $this->lead([
            'client_type' => ClientType::PARTNER,
            'partner_nominal' => 2_000_000,
        ]);

        app(CreateActivationInvoiceService::class)->execute($lead);

        $this->assertCount(2, $lead->invoices()->get());
        $this->assertNull($lead->invoices()->where('audience', InvoiceAudience::PARTNER->value)->value('partner_id'));
    }

    public function test_draft_invoice_pair_stays_synchronized_when_lead_becomes_partner(): void
    {
        $lead = $this->lead([
            'payment_scheme' => PaymentScheme::SINGLE_PAYMENT,
            'installment_count' => 1,
        ]);

        $clientInvoice = $lead->invoices()->where('audience', InvoiceAudience::CLIENT->value)->sole();

        $lead->update([
            'client_type' => ClientType::PARTNER,
            'client_nominal' => 12_000_000,
            'partner_nominal' => 2_000_000,
        ]);

        $invoices = $lead->invoices()->get()->keyBy(fn ($invoice): string => $invoice->audience->value);

        $this->assertCount(2, $invoices);
        $this->assertSame($clientInvoice->billing_group_id, $invoices[InvoiceAudience::PARTNER->value]->billing_group_id);
        $this->assertEquals(12_000_000, $invoices[InvoiceAudience::CLIENT->value]->subtotal);
        $this->assertEquals(2_000_000, $invoices[InvoiceAudience::PARTNER->value]->subtotal);
        $this->assertSame(
            $invoices[InvoiceAudience::CLIENT->value]->billing_snapshot,
            $invoices[InvoiceAudience::PARTNER->value]->billing_snapshot,
        );
    }

    private function lead(array $overrides = []): Lead
    {
        return Lead::create(array_merge([
            'marketing_id' => User::factory()->create()->id,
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
            'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR,
            'status' => LeadStatus::DRAFT,
            'payment_scheme' => PaymentScheme::INSTALLMENT,
            'installment_count' => 3,
            'client_nominal' => 10_000_000,
            'partner_nominal' => null,
            'client_type' => ClientType::DIRECT,
        ], $overrides));
    }
}
