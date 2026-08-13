<?php

namespace Tests\Feature;

use App\Domain\Invoices\Services\CreateActivationInvoiceService;
use App\Enums\ClientType;
use App\Enums\FinancialDirection;
use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\InvoiceType;
use App\Enums\PackageType;
use App\Enums\PaymentMethod;
use App\Enums\PaymentScheme;
use App\Enums\PaymentStatus;
use App\Enums\ProjectStatus;
use App\Enums\ServiceType;
use App\Enums\TaskStatus;
use App\Enums\TaskType;
use App\Filament\Resources\Invoices\Pages\ListInvoices;
use App\Filament\Resources\Invoices\Tables\InvoiceTableActions;
use App\Filament\Resources\Invoices\Tables\InvoiceTableColumns;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Payment;
use App\Models\Project;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Filament\Actions\Testing\TestAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Tests\TestCase;

class InvoiceTableActionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_invoice_worklist_has_no_manual_create_action(): void
    {
        $actionNames = collect(InvoiceTableActions::make())
            ->map(fn ($action): string => $action->getName())
            ->all();

        $this->assertSame(['view'], $actionNames);

        $detailAction = InvoiceTableActions::make()[0];
        $this->assertSame('Detail & Proses', $detailAction->getLabel());
        $this->assertTrue($detailAction->isButton());

        $this->assertSame([
            'row_number',
            'id_klien',
            'project_number',
            'company_name',
            'client_type',
            'finance_pic',
            'current_term',
            'current_term_status',
            'current_term_due_date',
            'government_invoice_payment',
        ], collect(InvoiceTableColumns::make())->map(fn ($column): string => $column->getName())->all());
    }

    public function test_partner_row_shows_both_invoice_numbers_and_unused_terms_are_empty(): void
    {
        Storage::fake('public');
        $this->seed(RolePermissionSeeder::class);
        $finance = User::factory()->create();
        $finance->assignRole('Finance');
        $marketing = User::factory()->create();
        $marketing->assignRole('Marketing');
        $lead = Lead::create([
            'company_name' => 'Usaha Dua Invoice',
            'client_type' => ClientType::PARTNER,
            'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR,
            'client_nominal' => 12_000_000,
            'partner_nominal' => 2_000_000,
            'payment_scheme' => PaymentScheme::SINGLE_PAYMENT,
            'installment_count' => 1,
            'pic_name' => 'PIC',
            'marketing_id' => $marketing->id,
        ]);
        $invoices = $lead->invoices()->get()->keyBy(fn ($invoice): string => $invoice->audience->value);

        Livewire::actingAs($finance)
            ->test(ListInvoices::class)
            ->assertSee('Detail &amp; Proses', false)
            ->assertTableColumnStateSet('current_term', 'Sekali Bayar 1/1', $lead)
            ->assertTableColumnStateSet('current_term_status', InvoiceStatus::DRAFT, $lead)
            ->assertTableColumnStateSet('current_term_due_date', $invoices['CLIENT']->due_date, $lead)
            ->mountTableAction('view', $lead)
            ->assertMountedActionModalSee([
                'Ringkasan Penagihan',
                'Penerbitan &amp; Pengaturan Invoice',
                'Pembayaran &amp; Konfirmasi',
                'Unduh Invoice',
                'Invoice Klien &amp; Mitra',
                $invoices['CLIENT']->invoice_number,
                $invoices['PARTNER']->invoice_number,
            ], escape: false);

        $invoices->each->update([
            'status' => InvoiceStatus::PUBLISHED,
            'published_at' => now(),
        ]);

        Livewire::actingAs($finance)
            ->test(ListInvoices::class)
            ->mountTableAction('view', $lead->fresh())
            ->assertActionDoesNotExist(TestAction::make('record_cashback')
                ->schemaComponent('payment_actions', 'mountedActionSchema0'))
            ->mountAction(TestAction::make('record_payment')
                ->schemaComponent('payment_actions', 'mountedActionSchema0'))
            ->setActionData([
                'invoice_id' => $invoices['PARTNER']->id,
                'payment_method' => PaymentMethod::BANK_TRANSFER->value,
                'payment_date' => '2026-09-22',
                'reference_number' => 'REF-MITRA-01',
                'notes' => 'Pembayaran melalui form yang sama',
                'proof' => UploadedFile::fake()->image('bukti-mitra.jpg'),
            ])
            ->callMountedAction()
            ->assertHasNoActionErrors();

        $this->assertDatabaseHas('payments', [
            'invoice_id' => $invoices['PARTNER']->id,
            'payment_date' => '2026-09-22 00:00:00',
            'reference_number' => 'REF-MITRA-01',
            'notes' => 'Pembayaran melalui form yang sama',
            'status' => PaymentStatus::VERIFIED->value,
        ]);
        $this->assertDatabaseMissing('payments', [
            'invoice_id' => $invoices['CLIENT']->id,
        ]);
        $partnerPayment = Payment::query()->where('invoice_id', $invoices['PARTNER']->id)->firstOrFail();
        $lead->refresh();
        $this->assertStringStartsWith(
            "clients/{$lead->reserved_client_id}/projects/incoming-{$lead->lead_number}/invoices/",
            $partnerPayment->getFirstMedia('payment-proofs')->getPathRelativeToRoot(),
        );
    }

    public function test_finance_can_review_edit_and_publish_a_draft_from_the_worklist(): void
    {
        $this->seed(RolePermissionSeeder::class);
        $finance = User::factory()->create();
        $finance->assignRole('Finance');
        $marketing = User::factory()->create();
        $marketing->assignRole('Marketing');

        $lead = Lead::create([
            'company_name' => 'Usaha Invoice',
            'company_type' => 'PT',
            'business_sector' => 'Food',
            'client_type' => ClientType::DIRECT,
            'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR,
            'client_nominal' => 12_000_000,
            'payment_scheme' => PaymentScheme::SINGLE_PAYMENT,
            'installment_count' => 1,
            'address' => 'Alamat',
            'city' => 'Kota',
            'province' => 'Provinsi',
            'postal_code' => '12345',
            'pic_name' => 'PIC',
            'pic_phone' => '0812',
            'pic_email' => 'pic@example.test',
            'marketing_id' => $marketing->id,
        ]);
        $invoice = app(CreateActivationInvoiceService::class)->execute($lead);
        $invoice->update([
            'due_date' => '2026-09-15',
            'notes' => 'Catatan draft awal',
        ]);

        Livewire::actingAs($finance)
            ->test(ListInvoices::class)
            ->assertTableActionExists('view')
            ->mountTableAction('view', $lead)
            ->assertMountedActionModalSee([
                'Ringkasan Penagihan',
                'Nominal Klien',
                'Termin 1',
                $invoice->invoice_number,
                'Siapkan / Atur Invoice Draft',
                'Atur Tenggat & Ubah Draft',
                'Terbitkan Invoice',
            ])
            ->mountAction(TestAction::make('edit_draft_invoice')
                ->schemaComponent('invoice_management_actions', 'mountedActionSchema0'))
            ->assertActionDataSet([
                'sequence' => 1,
                'invoice_number' => $invoice->invoice_number,
                'due_date' => '2026-09-15',
                'notes' => 'Catatan draft awal',
            ])
            ->assertMountedActionModalSee([
                'Invoice yang Dipilih',
                'Tenggat Waktu',
                'Catatan Invoice',
            ]);

        Livewire::actingAs($finance)
            ->test(ListInvoices::class)
            ->mountTableAction('view', $lead)
            ->mountAction(TestAction::make('edit_draft_invoice')
                ->schemaComponent('invoice_management_actions', 'mountedActionSchema0'))
            ->setActionData([
                'sequence' => 1,
                'due_date' => '2026-09-25',
                'notes' => 'Tenggat ditentukan manual',
            ])
            ->callMountedAction()
            ->assertHasNoActionErrors();

        $invoice->refresh();
        $this->assertSame('2026-09-25', $invoice->due_date->toDateString());
        $this->assertSame('Tenggat ditentukan manual', $invoice->notes);

        Livewire::actingAs($finance)
            ->test(ListInvoices::class)
            ->mountTableAction('view', $lead)
            ->mountAction(TestAction::make('publish_invoice')
                ->schemaComponent('invoice_management_actions', 'mountedActionSchema0'))
            ->setActionData([
                'sequence' => 1,
                'due_date' => '2026-09-30',
                'notes' => 'Final sebelum terbit',
            ])
            ->callMountedAction()
            ->assertHasNoActionErrors();

        $invoice->refresh();
        $this->assertSame('PUBLISHED', $invoice->status->value);
        $this->assertSame('2026-09-30', $invoice->due_date->toDateString());
        $this->assertSame('Final sebelum terbit', $invoice->notes);

        Livewire::actingAs($finance)
            ->test(ListInvoices::class)
            ->mountTableAction('view', $lead->fresh())
            ->mountAction(TestAction::make('record_payment')
                ->schemaComponent('payment_actions', 'mountedActionSchema0'))
            ->assertActionDataSet([
                'invoice_id' => $invoice->id,
                'invoice_number' => $invoice->invoice_number,
                'invoice_audience' => 'Klien',
                'invoice_sequence' => 1,
                'invoice_total' => '12000000.00',
                'verified_total' => 0,
                'remaining_amount' => 12_000_000.0,
            ])
            ->assertMountedActionModalSee([
                'Invoice yang Dibayar',
                'Ringkasan Invoice',
                'Jenis Invoice',
                'Total Invoice',
                'Terverifikasi',
                'Sisa / Nominal Pembayaran',
                'Bukti Pembayaran',
            ]);
    }

    public function test_payment_verification_visibility_follows_shield_permission(): void
    {
        Storage::fake('public');
        $this->seed(RolePermissionSeeder::class);
        $verifierRole = Role::findOrCreate('Payment Verifier', 'web');
        $verifierRole->givePermissionTo('Verify:Payments');
        $verifier = User::factory()->create();
        $verifier->assignRole($verifierRole);
        $marketing = User::factory()->create();
        $marketing->assignRole('Marketing');

        $lead = Lead::create([
            'company_name' => 'Usaha Verifikasi',
            'client_type' => ClientType::DIRECT,
            'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR,
            'client_nominal' => 5_000_000,
            'payment_scheme' => PaymentScheme::SINGLE_PAYMENT,
            'installment_count' => 1,
            'pic_name' => 'PIC',
            'marketing_id' => $marketing->id,
        ]);
        $invoice = app(CreateActivationInvoiceService::class)->execute($lead);
        $invoice->update([
            'status' => InvoiceStatus::PUBLISHED,
            'published_at' => now(),
        ]);
        $payment = Payment::create([
            'invoice_id' => $invoice->id,
            'payment_number' => 'PAY/2026/VERIFY01',
            'payment_date' => '2026-09-20',
            'amount' => 5_000_000,
            'payment_method' => PaymentMethod::BANK_TRANSFER,
            'reference_number' => 'REF-VERIFY-01',
            'status' => PaymentStatus::PENDING,
        ]);
        $payment->addMedia(UploadedFile::fake()->image('proof.jpg'))->toMediaCollection('payment-proofs');

        Livewire::actingAs($verifier)
            ->test(ListInvoices::class)
            ->mountTableAction('view', $lead)
            ->assertMountedActionModalSee([
                'Riwayat Pembayaran &amp; Konfirmasi',
                'PAY/2026/VERIFY01',
                'Lihat Bukti Transfer',
                'Verifikasi Pembayaran Termin 1',
                'Tolak Pembayaran Termin 1',
            ], escape: false)
            ->assertActionVisible(TestAction::make('verify_payment_1')
                ->schemaComponent('payment_actions', 'mountedActionSchema0'))
            ->assertActionVisible(TestAction::make('reject_payment_1')
                ->schemaComponent('payment_actions', 'mountedActionSchema0'))
            ->assertActionDoesNotExist(TestAction::make('edit_draft_invoice')
                ->schemaComponent('invoice_management_actions', 'mountedActionSchema0'))
            ->assertActionDoesNotExist(TestAction::make('publish_invoice')
                ->schemaComponent('invoice_management_actions', 'mountedActionSchema0'))
            ->assertActionDoesNotExist(TestAction::make('record_payment')
                ->schemaComponent('payment_actions', 'mountedActionSchema0'))
            ->mountAction(TestAction::make('verify_payment_1')
                ->schemaComponent('payment_actions', 'mountedActionSchema0'))
            ->assertActionDataSet([
                'payment_number' => 'PAY/2026/VERIFY01',
                'invoice_number' => $invoice->invoice_number,
                'amount' => '5000000.00',
                'payment_date' => '2026-09-20',
                'reference_number' => 'REF-VERIFY-01',
            ])
            ->assertMountedActionModalSee([
                'Ringkasan Pembayaran',
                'Verifikasi Diterima',
                'Catatan Verifikasi',
            ])
            ->setActionData(['notes' => 'Pembayaran sesuai bukti'])
            ->callMountedAction()
            ->assertHasNoActionErrors();

        $this->assertSame(PaymentStatus::VERIFIED, $payment->fresh()->status);
        $this->assertSame($verifier->id, $payment->fresh()->verified_by);
    }

    public function test_government_invoice_uses_the_same_payment_form_and_opens_certificate_upload_after_verification(): void
    {
        Storage::fake('public');
        $this->seed(RolePermissionSeeder::class);
        $finance = User::factory()->create();
        $finance->assignRole('Finance');
        $marketing = User::factory()->create();
        $marketing->assignRole('Marketing');
        $lead = Lead::create([
            'company_name' => 'Usaha Invoice Negara',
            'client_type' => ClientType::DIRECT,
            'service_type' => ServiceType::HALAL,
            'package_type' => PackageType::REGULAR,
            'client_nominal' => 5_000_000,
            'payment_scheme' => PaymentScheme::SINGLE_PAYMENT,
            'installment_count' => 1,
            'pic_name' => 'PIC',
            'marketing_id' => $marketing->id,
        ]);
        $project = Project::factory()->create(['status' => ProjectStatus::WAITING_CERTIFICATE]);
        $lead->invoices()->firstOrFail()->update(['project_id' => $project->id]);
        $governmentInvoice = Invoice::create([
            'project_id' => $project->id,
            'invoice_number' => 'BPJPH-FIN-001',
            'invoice_type' => InvoiceType::GOVERNMENT,
            'billing_group_id' => Str::uuid(),
            'audience' => InvoiceAudience::GOVERNMENT,
            'financial_direction' => FinancialDirection::PAYABLE,
            'billing_snapshot' => ['issuer_name' => 'BPJPH', 'issuer_type' => 'GOVERNMENT'],
            'sequence' => 1,
            'subtotal' => 750_000,
            'discount_total' => 0,
            'status' => InvoiceStatus::PUBLISHED,
            'issued_at' => now(),
            'due_date' => now()->addWeek(),
        ]);

        Livewire::actingAs($finance)
            ->test(ListInvoices::class)
            ->assertTableColumnStateSet('government_invoice_payment', 'Menunggu Pembayaran', $lead)
            ->mountTableAction('view', $lead)
            ->mountAction(TestAction::make('record_payment')
                ->schemaComponent('payment_actions', 'mountedActionSchema0'))
            ->assertActionDataSet([
                'invoice_id' => $governmentInvoice->id,
                'invoice_number' => 'BPJPH-FIN-001',
                'invoice_audience' => 'Pemerintah',
                'remaining_amount' => 750_000.0,
            ])
            ->setActionData([
                'invoice_id' => $governmentInvoice->id,
                'payment_method' => PaymentMethod::BANK_TRANSFER->value,
                'payment_date' => '2026-08-12',
                'reference_number' => 'REF-BPJPH-001',
                'proof' => UploadedFile::fake()->image('bukti-negara.jpg'),
            ])
            ->callMountedAction()
            ->assertHasNoActionErrors();

        $payment = Payment::query()->where('invoice_id', $governmentInvoice->id)->firstOrFail();
        $this->assertSame(PaymentStatus::PENDING, $payment->status);

        Livewire::actingAs($finance)
            ->test(ListInvoices::class)
            ->assertTableColumnStateSet('government_invoice_payment', 'Menunggu Verifikasi', $lead)
            ->mountTableAction('view', $lead)
            ->assertActionVisible(TestAction::make('verify_government_payment')
                ->schemaComponent('payment_actions', 'mountedActionSchema0'))
            ->mountAction(TestAction::make('verify_government_payment')
                ->schemaComponent('payment_actions', 'mountedActionSchema0'))
            ->setActionData(['notes' => 'Pembayaran negara sesuai bukti'])
            ->callMountedAction()
            ->assertHasNoActionErrors();

        $this->assertSame(InvoiceStatus::PAID, $governmentInvoice->fresh()->status);
        $this->assertSame(PaymentStatus::VERIFIED, $payment->fresh()->status);
        $this->assertDatabaseHas('tasks', [
            'project_id' => $project->id,
            'task_type' => TaskType::CERTIFICATE_UPLOAD->value,
            'status' => TaskStatus::TODO->value,
        ]);
    }
}
