<?php

namespace App\Domain\Payments\Services;

use App\Domain\Invoices\Support\FinanceAuthorization;
use App\Domain\Payments\Actions\GeneratePaymentNumberAction;
use App\Domain\Projects\Actions\EvaluateProjectCompletionAction;
use App\Enums\InvoiceAudience;
use App\Enums\InvoiceStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class RecordPartnerCashbackService
{
    public function __construct(
        private readonly GeneratePaymentNumberAction $generatePaymentNumber,
        private readonly EvaluateProjectCompletionAction $evaluateProjectCompletion,
    ) {}

    public function execute(
        Invoice $invoice,
        User $actor,
        string $paymentDate,
        PaymentMethod|string $method,
        UploadedFile $proof,
        ?string $referenceNumber = null,
        ?string $notes = null,
    ): Payment {
        FinanceAuthorization::ensureProjectOwnership($invoice->project, $actor, 'Manage:Invoices');

        $payment = DB::transaction(function () use ($invoice, $actor, $paymentDate, $method, $proof, $referenceNumber, $notes): Payment {
            $lockedInvoice = Invoice::query()->lockForUpdate()->findOrFail($invoice->id);

            if ($lockedInvoice->audience !== InvoiceAudience::PARTNER) {
                throw new InvalidArgumentException('Cashback hanya dapat dicatat pada Invoice Mitra.');
            }
            if (! in_array($lockedInvoice->status, [InvoiceStatus::PUBLISHED, InvoiceStatus::PARTIAL], true)) {
                throw new InvalidArgumentException('Invoice Cashback harus diterbitkan dan belum lunas.');
            }

            $remaining = $lockedInvoice->remainingAmount();
            $payment = Payment::create([
                'invoice_id' => $lockedInvoice->id,
                'payment_number' => $this->generatePaymentNumber->execute(),
                'payment_date' => $paymentDate,
                'amount' => $remaining,
                'payment_method' => $method instanceof PaymentMethod ? $method : PaymentMethod::from($method),
                'reference_number' => $referenceNumber,
                'notes' => filled($notes) ? trim($notes) : null,
                'status' => PaymentStatus::VERIFIED,
                'verified_by' => $actor->id,
                'verified_at' => now(),
                'verification_notes' => 'Pembayaran Cashback Mitra dicatat oleh Finance.',
            ]);
            $payment->addMedia($proof)->toMediaCollection('payment-proofs');

            $lockedInvoice->update([
                'status' => InvoiceStatus::PAID,
                'paid_at' => $paymentDate,
            ]);

            return $payment;
        });

        if ($invoice->project_id) {
            $this->evaluateProjectCompletion->execute($invoice->project);
        }

        return $payment;
    }
}
