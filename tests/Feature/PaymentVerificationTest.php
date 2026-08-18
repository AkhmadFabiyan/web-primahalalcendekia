<?php

namespace Tests\Feature;

use App\Domain\Payments\Services\RecordInvoicePaymentService;
use App\Domain\Payments\Services\VerifyPaymentService;
use App\Enums\InvoiceStatus;
use App\Enums\PaymentStatus;
use App\Events\PaymentVerified;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Project;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class PaymentVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolePermissionSeeder::class);

        $this->clientId = Str::uuid()->toString();
        $this->projectId = Str::uuid()->toString();
        $this->invoiceId = Str::uuid()->toString();

        DB::table('clients')->insert([
            'id' => $this->clientId,
            'business_id' => 'PHC-HAL-2026-0001',
            'company_name' => 'Test Company',
            'company_type' => 'PT',
            'business_sector' => 'F&B',
            'address' => 'Test Address',
            'city' => 'Jakarta',
            'province' => 'DKI Jakarta',
            'postal_code' => '12345',
            'pic_name' => 'John Doe',
            'pic_phone' => '081234567890',
            'pic_email' => 'john@test.com',
            'client_type' => 'DIRECT',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Insert a dummy project to satisfy FK
        DB::table('projects')->insert([
            'id' => $this->projectId,
            'client_id' => $this->clientId,
            'project_number' => 'PRJ/PHC/2026/0001-01',
            'project_name' => 'Project Test',
            'service_type' => 'HALAL',
            'package_type' => 'REGULAR',
            'status' => 'WAITING_ACTIVATION',
            'installment_count' => 1,
            'client_nominal' => 1000000,
            'payment_scheme' => 'SINGLE_PAYMENT',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('invoices')->insert([
            'id' => $this->invoiceId,
            'project_id' => $this->projectId,
            'invoice_number' => 'INV-TEST-001',
            'invoice_type' => 'ACTIVATION',
            'billing_group_id' => Str::uuid()->toString(),
            'audience' => 'CLIENT',
            'billing_snapshot' => json_encode(['foo' => 'bar']),
            'sequence' => 1,
            'subtotal' => 1000000,
            'discount_total' => 0,
            'status' => InvoiceStatus::PUBLISHED->value,
            'issued_at' => now(),
            'due_date' => now()->addDays(7),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public function test_verify_payment_updates_invoice_to_partial()
    {
        Event::fake();
        Storage::fake('public');

        $user = User::factory()->create();
        $user->assignRole('Finance');

        $payment = Payment::create([
            'payment_number' => 'PAY-TEST-001',
            'invoice_id' => $this->invoiceId,
            'payment_method' => 'BANK_TRANSFER',
            'payment_date' => now(),
            'amount' => 500000, // half of total
            'status' => PaymentStatus::PENDING,
        ]);

        $payment->addMediaFromString('test file')->toMediaCollection('payment-proofs');

        app(VerifyPaymentService::class)->execute($payment, $user->id, 'looks good');

        $this->assertEquals(PaymentStatus::VERIFIED, $payment->fresh()->status);
        $this->assertEquals($user->id, $payment->fresh()->verified_by);
        $this->assertEquals('looks good', $payment->fresh()->verification_notes);

        $invoice = Invoice::find($this->invoiceId);
        $this->assertEquals(InvoiceStatus::PARTIAL, $invoice->status);

        Event::assertDispatched(PaymentVerified::class, function ($e) use ($payment) {
            return $e->payment->id === $payment->id;
        });
    }

    public function test_verify_payment_updates_invoice_to_paid_if_fully_paid()
    {
        Event::fake();

        $user = User::factory()->create();
        $user->assignRole('Finance');

        $payment = Payment::create([
            'payment_number' => 'PAY-TEST-002',
            'invoice_id' => $this->invoiceId,
            'payment_method' => 'BANK_TRANSFER',
            'payment_date' => now(),
            'amount' => 1000000, // full total
            'status' => PaymentStatus::PENDING,
        ]);

        app(VerifyPaymentService::class)->execute($payment, $user->id);

        $invoice = Invoice::find($this->invoiceId);
        $this->assertEquals(InvoiceStatus::PAID, $invoice->status);
    }

    public function test_cannot_verify_non_pending_payment()
    {
        $user = User::factory()->create();
        $user->assignRole('Finance');

        $payment = Payment::create([
            'payment_number' => 'PAY-TEST-003',
            'invoice_id' => $this->invoiceId,
            'payment_method' => 'BANK_TRANSFER',
            'payment_date' => now(),
            'amount' => 1000000,
            'status' => PaymentStatus::REJECTED,
        ]);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Pembayaran ini sudah diproses dan tidak dapat diverifikasi kembali.');

        app(VerifyPaymentService::class)->execute($payment, $user->id);
    }

    public function test_cannot_verify_payment_for_draft_invoice(): void
    {
        Invoice::findOrFail($this->invoiceId)->update(['status' => InvoiceStatus::DRAFT]);
        $user = User::factory()->create();
        $user->assignRole('Finance');
        $payment = Payment::create([
            'payment_number' => 'PAY-TEST-004',
            'invoice_id' => $this->invoiceId,
            'payment_method' => 'BANK_TRANSFER',
            'payment_date' => now(),
            'amount' => 1000000,
            'status' => PaymentStatus::PENDING,
        ]);

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invoice masih berupa draf. Terbitkan Invoice sebelum memverifikasi pembayaran.');

        app(VerifyPaymentService::class)->execute($payment, $user->id);
    }

    public function test_records_payment_with_amount_from_published_invoice(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $user->assignRole('Finance');
        $invoice = Invoice::findOrFail($this->invoiceId);

        $payment = app(RecordInvoicePaymentService::class)->execute(
            $invoice,
            $user,
            now()->toDateString(),
            'BANK_TRANSFER',
            UploadedFile::fake()->image('proof.jpg'),
            'BANK-001',
        );

        $this->assertSame('1000000.00', $payment->amount);
        $this->assertSame(PaymentStatus::PENDING, $payment->status);
        $this->assertTrue($payment->hasMedia('payment-proofs'));
    }

    public function test_records_only_remaining_invoice_amount_after_verified_partial_payment(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $user->assignRole('Finance');
        Payment::create([
            'payment_number' => 'PAY-VERIFIED-001',
            'invoice_id' => $this->invoiceId,
            'payment_method' => 'BANK_TRANSFER',
            'payment_date' => now(),
            'amount' => 400000,
            'status' => PaymentStatus::VERIFIED,
            'verified_by' => $user->id,
            'verified_at' => now(),
        ]);
        Invoice::findOrFail($this->invoiceId)->update(['status' => InvoiceStatus::PARTIAL]);

        $payment = app(RecordInvoicePaymentService::class)->execute(
            Invoice::findOrFail($this->invoiceId),
            $user,
            now()->toDateString(),
            'BANK_TRANSFER',
            UploadedFile::fake()->image('remaining-proof.jpg'),
        );

        $this->assertSame('600000.00', $payment->amount);
    }

    public function test_custom_role_with_shield_permission_can_record_payment(): void
    {
        Storage::fake('public');
        $role = Role::findOrCreate('Billing Operator', 'web');
        $role->givePermissionTo('Manage:Invoices');
        $user = User::factory()->create();
        $user->assignRole($role);

        $payment = app(RecordInvoicePaymentService::class)->execute(
            Invoice::findOrFail($this->invoiceId),
            $user,
            now()->toDateString(),
            'BANK_TRANSFER',
            UploadedFile::fake()->image('custom-role-proof.jpg'),
        );

        $this->assertSame(PaymentStatus::PENDING, $payment->status);
        $this->assertTrue($payment->hasMedia('payment-proofs'));
    }

    public function test_non_finance_user_cannot_record_or_verify_payment(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $invoice = Invoice::findOrFail($this->invoiceId);

        $this->expectException(AuthorizationException::class);

        app(RecordInvoicePaymentService::class)->execute(
            $invoice,
            $user,
            now()->toDateString(),
            'BANK_TRANSFER',
            UploadedFile::fake()->image('proof.jpg'),
        );
    }

    public function test_project_payments_are_resolved_through_invoices(): void
    {
        $payment = Payment::create([
            'payment_number' => 'PAY-RELATION-001',
            'invoice_id' => $this->invoiceId,
            'payment_method' => 'BANK_TRANSFER',
            'payment_date' => now(),
            'amount' => 1000000,
            'status' => PaymentStatus::PENDING,
        ]);

        $project = Project::findOrFail($this->projectId);

        $this->assertTrue($project->payments->contains($payment));
    }
}
