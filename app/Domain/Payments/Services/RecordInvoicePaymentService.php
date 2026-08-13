<?php

namespace App\Domain\Payments\Services;

use App\Domain\Invoices\Support\FinanceAuthorization;
use App\Domain\Payments\Actions\GeneratePaymentNumberAction;
use App\Enums\InvoiceStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class RecordInvoicePaymentService
{
    public function __construct(
        private readonly GeneratePaymentNumberAction $generatePaymentNumber,
    ) {}

    public function execute(
        Invoice $invoice,
        User $actor,
        string $paymentDate,
        PaymentMethod|string $paymentMethod,
        UploadedFile $proof,
        ?string $referenceNumber = null,
        ?string $notes = null,
    ): Payment {
        FinanceAuthorization::ensureProjectOwnership($invoice->project, $actor, 'Manage:Invoices');

        return DB::transaction(function () use (
            $invoice,
            $paymentDate,
            $paymentMethod,
            $proof,
            $referenceNumber,
            $notes,
        ): Payment {
            $lockedInvoice = Invoice::query()->lockForUpdate()->findOrFail($invoice->id);

            if (! in_array($lockedInvoice->status, [InvoiceStatus::PUBLISHED, InvoiceStatus::PARTIAL], true)) {
                throw ValidationException::withMessages([
                    'invoice' => 'Pembayaran hanya dapat dicatat untuk Invoice yang sudah diterbitkan dan belum lunas.',
                ]);
            }

            if ($lockedInvoice->payments()->where('status', PaymentStatus::PENDING)->exists()) {
                throw ValidationException::withMessages([
                    'invoice' => 'Masih ada pembayaran yang menunggu verifikasi untuk Invoice ini.',
                ]);
            }

            $verifiedTotal = (float) $lockedInvoice->payments()
                ->where('status', PaymentStatus::VERIFIED)
                ->sum('amount');
            $remainingAmount = max(round((float) $lockedInvoice->total - $verifiedTotal, 2), 0);

            if ($remainingAmount <= 0) {
                throw ValidationException::withMessages([
                    'invoice' => 'Invoice sudah lunas dan tidak memiliki sisa tagihan.',
                ]);
            }

            $payment = Payment::create([
                'invoice_id' => $lockedInvoice->id,
                'payment_number' => $this->generatePaymentNumber->execute(),
                'payment_date' => $paymentDate,
                'amount' => $remainingAmount,
                'payment_method' => $paymentMethod instanceof PaymentMethod ? $paymentMethod : PaymentMethod::from($paymentMethod),
                'reference_number' => filled($referenceNumber) ? trim($referenceNumber) : null,
                'notes' => filled($notes) ? trim($notes) : null,
                'status' => PaymentStatus::PENDING,
            ]);

            $payment->addMedia($proof)->toMediaCollection('payment-proofs');

            return $payment;
        });
    }
}
