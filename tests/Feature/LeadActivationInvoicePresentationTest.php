<?php

namespace Tests\Feature;

use App\Domain\Invoices\Services\CreateActivationInvoiceService;
use App\Domain\Invoices\Services\PublishBillingGroupService;
use App\Domain\Payments\Services\ApproveTermPaymentService;
use App\Enums\ClientType;
use App\Enums\InvoiceStatus;
use App\Enums\LeadStatus;
use App\Enums\PackageType;
use App\Enums\PaymentScheme;
use App\Enums\PaymentStatus;
use App\Enums\ServiceType;
use App\Filament\Resources\Leads\Pages\CreateLead;
use App\Filament\Resources\Leads\Pages\ListLeads;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Payment;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Filament\Forms\Components\TextInput;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

class LeadActivationInvoicePresentationTest extends TestCase
{
    use RefreshDatabase;

    public function test_partner_lead_form_only_asks_type_and_nominal_without_partner_identity(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $marketing = User::factory()->create();
        $marketing->assignRole('Marketing');

        Livewire::actingAs($marketing)
            ->test(CreateLead::class)
            ->fillForm(['client_type' => ClientType::PARTNER->value])
            ->assertFormFieldExists('partner_nominal', checkFieldUsing: fn (TextInput $field): bool => ! $field->isHidden())
            ->assertFormFieldDoesNotExist('partner_id')
            ->assertFormFieldDoesNotExist('partner_name')
            ->assertFormFieldDoesNotExist('partner_pic_name')
            ->assertFormFieldDoesNotExist('partner_phone')
            ->assertFormFieldDoesNotExist('partner_email');

        $lead = Lead::create([
            'company_name' => 'Usaha Mitra', 'company_type' => 'PT', 'business_sector' => 'Food',
            'client_type' => ClientType::PARTNER, 'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR, 'client_nominal' => 10_000_000,
            'partner_nominal' => 2_000_000, 'payment_scheme' => PaymentScheme::INSTALLMENT,
            'installment_count' => 2, 'status' => LeadStatus::DRAFT, 'address' => 'Alamat',
            'city' => 'Kota', 'province' => 'Provinsi', 'postal_code' => '12345',
            'pic_name' => 'PIC', 'pic_phone' => '0812', 'pic_email' => 'pic@example.test',
            'marketing_id' => $marketing->id,
        ]);

        Livewire::actingAs($marketing)
            ->test(ListLeads::class)
            ->mountTableAction('edit', $lead)
            ->assertFormFieldExists('partner_nominal', checkFieldUsing: fn (TextInput $field): bool => ! $field->isHidden())
            ->assertFormFieldDoesNotExist('partner_id')
            ->assertFormFieldDoesNotExist('partner_name')
            ->assertFormFieldDoesNotExist('partner_pic_name')
            ->assertFormFieldDoesNotExist('partner_phone')
            ->assertFormFieldDoesNotExist('partner_email')
            ->assertTableActionDataSet([
                'partner_nominal' => '2000000.00',
                'installment_count' => 2,
            ])
            ->fillForm([
                'client_nominal' => 10_000_000,
                'partner_nominal' => 2_000_000,
            ])
            ->callMountedAction()
            ->assertHasNoTableActionErrors();

        $this->assertEquals(2_000_000, $lead->fresh()->partner_nominal);
    }

    public function test_client_id_and_pdf_follow_activation_approval_lifecycle(): void
    {
        Storage::fake('public');
        $this->seed(RolePermissionSeeder::class);
        $marketing = User::factory()->create();
        $marketing->assignRole('Marketing');
        $finance = User::factory()->create();
        $finance->assignRole('Finance');
        $lead = Lead::create([
            'company_name' => 'Usaha Aktivasi', 'company_type' => 'PT', 'business_sector' => 'Food',
            'client_type' => ClientType::DIRECT, 'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR, 'client_nominal' => 10_000_000,
            'payment_scheme' => PaymentScheme::SINGLE_PAYMENT, 'installment_count' => 1,
            'status' => LeadStatus::DRAFT, 'address' => 'Alamat', 'city' => 'Kota',
            'province' => 'Provinsi', 'postal_code' => '12345', 'pic_name' => 'PIC',
            'pic_phone' => '0812', 'pic_email' => 'pic@example.test', 'marketing_id' => $marketing->id,
        ]);

        $this->assertNull($lead->display_client_id);
        app(CreateActivationInvoiceService::class)->execute($lead);
        $lead->refresh();
        $this->actingAs($marketing)
            ->get('/dashboard/leads')
            ->assertOk()
            ->assertSee('Nominal Klien')
            ->assertSee('Lihat Semua Data')
            ->assertSee('Ubah Semua Data')
            ->assertSee('navigator.clipboard.writeText', false);
        Livewire::actingAs($marketing)
            ->test(ListLeads::class)
            ->assertTableActionExists('view')
            ->assertTableActionExists('edit')
            ->mountTableAction('view', $lead)
            ->assertMountedActionModalSee([
                'Informasi Perusahaan',
                'Alamat',
                'Kontak Penanggung Jawab',
                'Informasi Mitra',
                'Informasi Marketing',
                'Komersial',
                'Nominal Klien',
            ])
            ->unmountTableAction()
            ->mountTableAction('edit', $lead)
            ->assertMountedActionModalSee([
                'Informasi Perusahaan',
                'Alamat',
                'Kontak Penanggung Jawab',
                'Informasi Mitra',
                'Informasi Marketing',
                'Komersial',
                'Nominal Klien',
            ]);
        $invoice = Invoice::query()->where('lead_id', $lead->id)->where('audience', 'CLIENT')->firstOrFail();
        $this->assertNotNull($lead->reserved_client_id);
        $this->assertNull($lead->display_client_id);
        $this->actingAs($marketing)->get(route('invoice.print', $invoice))->assertNotFound();

        app(PublishBillingGroupService::class)->execute($invoice, $finance, '2026-09-30');
        $this->assertSame('2026-09-30', $invoice->fresh()->due_date->toDateString());
        $this->actingAs($marketing)->get(route('invoice.print', $invoice->fresh()))->assertOk();

        $payment = Payment::create([
            'invoice_id' => $invoice->id, 'payment_number' => 'PAY/2026/ACT001',
            'payment_date' => now(), 'amount' => 10_000_000, 'payment_method' => 'BANK_TRANSFER',
            'status' => PaymentStatus::PENDING,
        ]);
        $payment->addMedia(UploadedFile::fake()->image('proof.jpg'))->toMediaCollection('payment-proofs');
        app(ApproveTermPaymentService::class)->execute($payment, $finance);

        $lead->refresh()->load('client');
        $this->assertSame(LeadStatus::DEAL, $lead->status);
        $this->assertSame($lead->reserved_client_id, $lead->display_client_id);
        $this->assertSame(InvoiceStatus::PAID, $invoice->fresh()->status);
    }
}
