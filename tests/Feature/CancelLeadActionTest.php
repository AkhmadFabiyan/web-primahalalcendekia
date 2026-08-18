<?php

namespace Tests\Feature;

use App\Domain\Leads\Actions\CancelLeadAction;
use App\Enums\ClientType;
use App\Enums\InvoiceStatus;
use App\Enums\LeadStatus;
use App\Enums\PackageType;
use App\Enums\PaymentScheme;
use App\Enums\PaymentStatus;
use App\Enums\ServiceType;
use App\Models\Lead;
use App\Models\Payment;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class CancelLeadActionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);
    }

    public function test_cancelling_a_lead_cancels_all_invoices_and_rejects_only_pending_payments(): void
    {
        $marketing = User::factory()->create();
        $marketing->assignRole('Marketing');
        $lead = $this->createPartnerLead($marketing);
        $invoices = $lead->invoices()->orderBy('audience')->get();

        foreach ($invoices as $invoice) {
            $invoice->update(['status' => InvoiceStatus::PUBLISHED]);
        }

        $pendingPayment = Payment::query()->create([
            'invoice_id' => $invoices->first()->id,
            'payment_number' => 'PAY/CANCEL/0001',
            'payment_date' => today(),
            'amount' => 1_000_000,
            'status' => PaymentStatus::PENDING,
        ]);
        $verifiedPayment = Payment::query()->create([
            'invoice_id' => $invoices->last()->id,
            'payment_number' => 'PAY/CANCEL/0002',
            'payment_date' => today(),
            'amount' => 500_000,
            'status' => PaymentStatus::VERIFIED,
            'verified_by' => $marketing->id,
            'verified_at' => now(),
        ]);

        app(CancelLeadAction::class)->execute($lead, $marketing, 'Klien tidak melanjutkan kerja sama.');

        $this->assertSame(LeadStatus::CANCELLED, $lead->fresh()->status);
        $this->assertCount(2, $lead->invoices);
        $this->assertTrue($lead->invoices->every(
            fn ($invoice): bool => $invoice->status === InvoiceStatus::CANCELLED && $invoice->cancelled_at !== null
        ));
        $this->assertSame(PaymentStatus::REJECTED, $pendingPayment->fresh()->status);
        $this->assertSame($marketing->id, $pendingPayment->fresh()->verified_by);
        $this->assertStringContainsString('Klien tidak melanjutkan', $pendingPayment->fresh()->verification_notes);
        $this->assertSame(PaymentStatus::VERIFIED, $verifiedPayment->fresh()->status);
        $this->assertDatabaseHas('activity_log', [
            'log_name' => 'lead',
            'subject_id' => $lead->id,
            'causer_id' => $marketing->id,
            'event' => 'cancelled',
        ]);
    }

    public function test_paid_invoice_prevents_the_entire_cancellation_transaction(): void
    {
        $marketing = User::factory()->create();
        $marketing->assignRole('Marketing');
        $lead = $this->createPartnerLead($marketing);
        $lead->invoices()->first()->update(['status' => InvoiceStatus::PAID]);

        try {
            app(CancelLeadAction::class)->execute($lead, $marketing, 'Pembatalan tidak valid.');
            $this->fail('Pembatalan seharusnya ditolak.');
        } catch (ValidationException $exception) {
            $this->assertStringContainsString('invoice yang sudah lunas', $exception->getMessage());
        }

        $this->assertSame(LeadStatus::DRAFT, $lead->fresh()->status);
        $this->assertTrue($lead->invoices()->where('status', InvoiceStatus::DRAFT)->exists());
    }

    private function createPartnerLead(User $marketing): Lead
    {
        return Lead::query()->create([
            'company_name' => 'PT Mitra Pembatalan',
            'pic_name' => 'PIC Pembatalan',
            'pic_phone' => '081234567890',
            'client_type' => ClientType::PARTNER,
            'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR,
            'client_nominal' => 10_000_000,
            'partner_nominal' => 2_000_000,
            'payment_scheme' => PaymentScheme::SINGLE_PAYMENT,
            'installment_count' => 1,
            'marketing_id' => $marketing->id,
            'status' => LeadStatus::DRAFT,
        ]);
    }
}
