<?php

namespace App\Domain\Payments\Services;

use App\Domain\Invoices\Support\FinanceAuthorization;
use App\Domain\Projects\Actions\EvaluateProjectCompletionAction;
use App\Enums\InvoiceStatus;
use App\Enums\PaymentStatus;
use App\Events\PaymentVerified;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class VerifyPaymentService
{
    public function __construct(
        private readonly EvaluateProjectCompletionAction $evaluateProjectCompletion,
    ) {}

    public function execute(Payment $payment, string $userId, ?string $notes = null): void
    {
        $actor = User::findOrFail($userId);
        FinanceAuthorization::ensureProjectOwnership($payment->invoice?->project, $actor, 'Verify:Payments');

        $project = DB::transaction(function () use ($payment, $userId, $notes) {
            $lockedPayment = Payment::query()->lockForUpdate()->findOrFail($payment->id);

            if ($lockedPayment->status !== PaymentStatus::PENDING) {
                throw new \Exception('Pembayaran ini sudah diproses dan tidak dapat diverifikasi kembali.');
            }

            $invoice = Invoice::where('id', $lockedPayment->invoice_id)->lockForUpdate()->firstOrFail();

            if ($invoice->status === InvoiceStatus::DRAFT) {
                throw new \InvalidArgumentException('Invoice masih berupa draf. Terbitkan Invoice sebelum memverifikasi pembayaran.');
            }

            if (in_array($invoice->status, [InvoiceStatus::PAID, InvoiceStatus::CANCELLED], true)) {
                throw new \InvalidArgumentException('Invoice yang lunas atau dibatalkan tidak dapat menerima verifikasi pembayaran.');
            }

            if ((float) $lockedPayment->amount <= 0) {
                throw new \InvalidArgumentException('Nominal pembayaran harus lebih dari nol.');
            }

            $verifiedBefore = (float) Payment::where('invoice_id', $invoice->id)
                ->where('status', PaymentStatus::VERIFIED)
                ->sum('amount');

            if ($verifiedBefore + (float) $lockedPayment->amount > (float) $invoice->total) {
                throw new \InvalidArgumentException('Pembayaran melebihi sisa tagihan Invoice.');
            }

            $lockedPayment->update([
                'status' => PaymentStatus::VERIFIED,
                'verified_by' => $userId,
                'verified_at' => now(),
                'verification_notes' => $notes,
            ]);

            $totalPaid = Payment::where('invoice_id', $invoice->id)
                ->where('status', PaymentStatus::VERIFIED)
                ->sum('amount');

            $newStatus = InvoiceStatus::PARTIAL;
            if ($totalPaid >= $invoice->total) {
                $newStatus = InvoiceStatus::PAID;
            }

            $invoice->update([
                'status' => $newStatus,
            ]);

            DB::afterCommit(fn () => event(new PaymentVerified($lockedPayment, $invoice)));

            return $invoice->project;
        });

        $this->evaluateProjectCompletion->execute($project);
    }
}
